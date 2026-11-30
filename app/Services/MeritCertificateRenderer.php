<?php

namespace App\Services;

use App\Models\MeritCertificate;
use App\Models\MeritCertificateBatch;

class MeritCertificateRenderer
{
    public static function blankPath(int $template): string
    {
        $n = $template === 2 ? 2 : 1;
        return public_path('certificates/merit_certificate_blank_' . $n . '.jpg');
    }

    public static function blankUrl(int $template): string
    {
        $n = $template === 2 ? 2 : 1;
        $path = self::blankPath($n);
        $v = is_file($path) ? filemtime($path) : time();
        $file = 'merit_certificate_blank_' . $n . '.jpg';

        $appUrl = rtrim((string) config('app.url'), '/');
        if (preg_match('#localhost|127\.0\.0\.1#i', $appUrl)) {
            return $appUrl . '/rtuid/public/certificates/' . $file . '?v=' . $v;
        }

        return $appUrl . '/public/certificates/' . $file . '?v=' . $v;
    }

    public static function resolveFontPath(bool $bold = false): string
    {
        return BestTestCertificateRenderer::resolveFontPath($bold);
    }

    /** Heavy bold for title + subtitle (both must look bold). */
    public static function resolveHeaderFontPath(): string
    {
        $locals = [
            public_path('fonts/ArialBlack.ttf'),
            public_path('fonts/ArialNarrowBold.ttf'),
        ];
        foreach ($locals as $local) {
            if (is_file($local)) {
                return $local;
            }
        }
        $cands = [
            '/System/Library/Fonts/Supplemental/Arial Black.ttf',
            '/System/Library/Fonts/Supplemental/Arial Bold.ttf',
            '/System/Library/Fonts/Supplemental/Arial Narrow Bold.ttf',
            '/Library/Fonts/Arial Black.ttf',
            'C:/Windows/Fonts/ariblk.ttf',
            'C:/Windows/Fonts/arialbd.ttf',
        ];
        foreach ($cands as $f) {
            if (is_file($f)) {
                return $f;
            }
        }

        return self::resolveFontPath(true);
    }

    public static function recipientName(MeritCertificate $row): string
    {
        $person = $row->recipient();
        return strtoupper(trim((string) ($person->name ?? '')));
    }

    public static function orgName(): string
    {
        return 'RAJASTHAN TAEKWONDO';
    }

    /**
     * Clean title/subtitle so "RAJASTHAN TAEKWONDO" is not repeated.
     * Header: org + title(BIG) + subtitle(small)
     * Body: one full line without duplicates
     */
    public static function titleParts(MeritCertificateBatch $batch): array
    {
        $org = self::orgName();
        $title = strtoupper(trim((string) ($batch->course_title ?? '')));
        $subtitle = strtoupper(trim((string) ($batch->course_subtitle ?? '')));

        $stripOrg = static function (string $text) use ($org): string {
            $text = trim($text);
            $text = preg_replace('/^' . preg_quote($org, '/') . '\s*/i', '', $text) ?? $text;
            return trim($text);
        };

        $title = $stripOrg($title);
        $subtitle = $stripOrg($subtitle);

        // If user put everything in title, try split on common subtitle start
        if ($subtitle === '' && preg_match('/^(.*?)\s(&\s*REFRESHER\b.*)$/i', $title, $m)) {
            $title = trim($m[1]);
            $subtitle = trim($m[2]);
        }

        $bodyBits = [];
        foreach ([$org, $title, $subtitle] as $bit) {
            if ($bit === '') {
                continue;
            }
            $bodyBits[] = $bit;
        }
        $body = trim(implode(' ', $bodyBits));
        $body = preg_replace('/\b(' . preg_quote($org, '/') . ')(\s+\1)+\b/i', '$1', $body) ?? $body;

        return [
            'org' => $org,
            'title' => $title,
            'subtitle' => $subtitle,
            'body' => trim($body),
        ];
    }

    public static function fullCourseTitle(MeritCertificateBatch $batch): string
    {
        return self::titleParts($batch)['body'];
    }

    public static function payload(MeritCertificateBatch $batch, MeritCertificate $row): array
    {
        $parts = self::titleParts($batch);

        return [
            'serial' => (string) ($row->serial_no ?: $row->id),
            'name' => self::recipientName($row),
            'org' => $parts['org'],
            'title' => $parts['title'],
            'subtitle' => $parts['subtitle'],
            'course' => $parts['body'],
            'place' => strtoupper(trim((string) ($batch->place ?? ''))),
            'date_from' => trim((string) ($batch->date_from ?? '')),
            'date_on' => trim((string) ($batch->date_on ?? '')),
            'issue_date' => $batch->issue_date ? $batch->issue_date->format('d-m-Y') : date('d-m-Y'),
            'template' => (int) $batch->template,
            'blank_url' => self::blankUrl((int) $batch->template),
        ];
    }

    public static function renderJpg(MeritCertificateBatch $batch, MeritCertificate $row): string
    {
        $template = (int) $batch->template === 2 ? 2 : 1;
        $blank = self::blankPath($template);
        if (!file_exists($blank)) {
            throw new \RuntimeException('Certificate blank template missing.');
        }

        $img = @imagecreatefromjpeg($blank);
        if (!$img) {
            throw new \RuntimeException('Unable to read certificate blank template.');
        }

        $w = imagesx($img);
        $black = imagecolorallocate($img, 20, 20, 20);
        $blue = imagecolorallocate($img, 25, 74, 141); // sample screenshot navy
        $font = self::resolveFontPath(false);
        $fontBold = self::resolveFontPath(true);
        $fontHeader = self::resolveHeaderFontPath();
        $data = self::payload($batch, $row);

        $sizeName = max(13, (int) round($w * 0.019));
        $sizeSmall = max(10, (int) round($w * 0.014));
        $sizeBodyTitle = max(12, (int) round($w * 0.0155));

        // Serial: wipe printed "Sr. No:...." (match local bg — white or cream) and redraw
        $bgSample = imagecolorat($img, (int) round($w * 0.70), 35);
        $bgR = ($bgSample >> 16) & 0xFF;
        $bgG = ($bgSample >> 8) & 0xFF;
        $bgB = $bgSample & 0xFF;
        $wipe = imagecolorallocate($img, $bgR, $bgG, $bgB);
        imagefilledrectangle($img, (int) round($w * 0.58), 48, $w - 22, 80, $wipe);
        $serialText = 'Sr. No: ' . $data['serial'];
        $serialSize = $sizeSmall;
        $serialBox = imagettfbbox($serialSize, 0, $font, $serialText);
        $serialW = abs($serialBox[2] - $serialBox[0]);
        $serialMax = (int) round($w * 0.38);
        while ($serialW > $serialMax && $serialSize > 8) {
            $serialSize--;
            $serialBox = imagettfbbox($serialSize, 0, $font, $serialText);
            $serialW = abs($serialBox[2] - $serialBox[0]);
        }
        imagettftext($img, $serialSize, 0, $w - 28 - $serialW, 68, $black, $font, $serialText);

        if ($template === 1) {
            // Exact blank: keep printed RAJASTHAN TAEKWONDO + badge.
            // Header: clear center gaps — org(~216) → gap → title → gap → subtitle → badge(~331)
            self::drawExactHeightCentered($img, $fontHeader, $data['title'], $w, 38, 235, $blue, (int) round($w * 0.80));
            self::drawExactHeightCentered($img, $fontHeader, $data['subtitle'], $w, 22, 298, $blue, (int) round($w * 0.84));

            // Name — larger bold on underline (~405)
            self::drawCentered($img, $fontBold, max(15, $sizeName + 2), $data['name'], $w, 398, $black, 0.12, 0.88);

            // Body course block (reference): full org+title+subtitle, 2 bold lines,
            // clear gap after "Completed the" (~463) and before "in accordance" (~528)
            $bodyCourse = trim((string) $data['course']);
            if ($bodyCourse === '') {
                $bodyCourse = trim($data['title'] . ($data['subtitle'] !== '' ? ' ' . $data['subtitle'] : ''));
            }
            self::drawBodyCourseBlock($img, $fontHeader, $bodyCourse, $w, $black, 472, 522);
            // Place + dates — bold, sit cleanly on their underlines
            $dynSize = max(12, $sizeSmall + 1);
            if ($data['place'] !== '') {
                imagettftext($img, $dynSize, 0, 335, 595, $black, $fontBold, $data['place']);
            }
            self::drawCentered($img, $fontBold, $dynSize, $data['date_from'], $w, 630, $black, 0.22, 0.82);
        } else {
            // Coach cream blank: same treatment as referee — keep printed org + badge.
            // Org ends ~267, badge ~391 — title/subtitle with clear center gap.
            self::drawExactHeightCentered($img, $fontHeader, $data['title'], $w, 38, 278, $blue, (int) round($w * 0.80));
            self::drawExactHeightCentered($img, $fontHeader, $data['subtitle'], $w, 22, 348, $blue, (int) round($w * 0.84));

            // Name on underline (~485)
            self::drawCentered($img, $fontBold, max(15, $sizeName + 2), $data['name'], $w, 478, $black, 0.12, 0.88);

            // Body course after "Completed the" (~543), before "in accordance" (~608)
            $bodyCourse = trim((string) $data['course']);
            if ($bodyCourse === '') {
                $bodyCourse = trim($data['title'] . ($data['subtitle'] !== '' ? ' ' . $data['subtitle'] : ''));
            }
            self::drawBodyCourseBlock($img, $fontHeader, $bodyCourse, $w, $black, 548, 592);

            // Date on "on ____" underline (x~302–612, y~654)
            $dynSize = max(12, $sizeSmall + 1);
            if ($data['date_on'] !== '') {
                imagettftext($img, $dynSize, 0, 310, 650, $black, $fontBold, $data['date_on']);
            }
        }

        ob_start();
        imagejpeg($img, null, 92);
        $binary = ob_get_clean();
        imagedestroy($img);

        return $binary;
    }

    protected static function drawText($img, string $font, int $size, string $text, int $x, int $y, $color): void
    {
        if ($text === '') {
            return;
        }
        imagettftext($img, $size, 0, $x, $y, $color, $font, $text);
    }

    protected static function drawCentered($img, string $font, int $size, string $text, int $w, int $y, $color, float $left = 0.15, float $right = 0.85): void
    {
        if ($text === '') {
            return;
        }
        $box = imagettfbbox($size, 0, $font, $text);
        $textW = abs($box[2] - $box[0]);
        $areaL = (int) round($w * $left);
        $areaR = (int) round($w * $right);
        $x = (int) round($areaL + (($areaR - $areaL) - $textW) / 2);
        imagettftext($img, $size, 0, max($areaL, $x), $y, $color, $font, $text);
    }

    /**
     * Body course like reference: heavy bold, 2 centered lines, tight leading,
     * with breathing room above/below inside the blank gap (~470–520).
     */
    protected static function drawBodyCourseBlock($img, string $font, string $text, int $w, $color, int $gapTop = 472, int $gapBot = 522): void
    {
        if ($text === '') {
            return;
        }

        $maxW = (int) round($w * 0.86);
        $size = 14;
        $lines = self::splitBodyCourseLines($font, $size, $text, $maxW);
        // Fit size so longest line fits width
        while ($size > 10) {
            $ok = true;
            foreach ($lines as $line) {
                $box = imagettfbbox($size, 0, $font, $line);
                if (abs($box[2] - $box[0]) > $maxW) {
                    $ok = false;
                    break;
                }
            }
            if ($ok) {
                break;
            }
            $size--;
            $lines = self::splitBodyCourseLines($font, $size, $text, $maxW);
        }

        $lineHeight = (int) round($size * 1.25);
        $blockH = count($lines) * $lineHeight;
        $startY = $gapTop + (int) round((($gapBot - $gapTop) - $blockH) / 2) + $size;

        $y = $startY;
        foreach ($lines as $line) {
            $box = imagettfbbox($size, 0, $font, $line);
            $tw = abs($box[2] - $box[0]);
            $x = (int) round(($w - $tw) / 2);
            imagettftext($img, $size, 0, max(20, $x), $y, $color, $font, $line);
            $y += $lineHeight;
        }
    }

    protected static function splitBodyCourseLines(string $font, int $size, string $text, int $maxW): array
    {
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        $box = imagettfbbox($size, 0, $font, $text);
        if (abs($box[2] - $box[0]) <= $maxW) {
            return [$text];
        }

        // Prefer split after "&"
        if (preg_match('/^(.*?&)\s+(.+)$/u', $text, $m)) {
            $a = trim($m[1]);
            $b = trim($m[2]);
            $ba = imagettfbbox($size, 0, $font, $a);
            $bb = imagettfbbox($size, 0, $font, $b);
            if (abs($ba[2] - $ba[0]) <= $maxW && abs($bb[2] - $bb[0]) <= $maxW) {
                return [$a, $b];
            }
        }

        $words = preg_split('/\s+/', $text) ?: [];
        $line1 = '';
        $line2 = '';
        foreach ($words as $word) {
            $trial = $line1 === '' ? $word : $line1 . ' ' . $word;
            $box = imagettfbbox($size, 0, $font, $trial);
            if (abs($box[2] - $box[0]) <= $maxW && $line2 === '') {
                $line1 = $trial;
            } else {
                $line2 = $line2 === '' ? $word : $line2 . ' ' . $word;
            }
        }
        $lines = array_values(array_filter([$line1, $line2], static fn ($l) => $l !== ''));

        return $lines !== [] ? $lines : [$text];
    }

    /**
     * Draw centered text scaled to an exact pixel height (sample-matched).
     * $topY = top of glyph box on the destination image.
     */
    protected static function drawExactHeightCentered($img, string $font, string $text, int $canvasW, int $targetH, int $topY, $color, int $maxW): void
    {
        if ($text === '' || $targetH < 4) {
            return;
        }

        $renderSize = 96;
        $box = imagettfbbox($renderSize, 0, $font, $text);
        $textW = abs($box[2] - $box[0]);
        $textH = abs($box[7] - $box[1]);
        $pad = 6;
        $tw = max(10, $textW + $pad * 2);
        $th = max(10, $textH + $pad * 2);
        $tmp = imagecreatetruecolor($tw, $th);
        $white = imagecolorallocate($tmp, 255, 255, 255);
        imagefilledrectangle($tmp, 0, 0, $tw, $th, $white);

        $ri = imagecolorsforindex($img, $color);
        $draw = imagecolorallocate($tmp, $ri['red'], $ri['green'], $ri['blue']);
        $baseline = $pad - $box[7];
        $baseX = $pad - $box[0];
        // Faux extra-bold: stamp text with small offsets so title AND subtitle stay heavy after scale-down
        foreach ([[0, 0], [1, 0], [0, 1], [1, 1], [-1, 0], [0, -1]] as $off) {
            imagettftext($tmp, $renderSize, 0, $baseX + $off[0], $baseline + $off[1], $draw, $font, $text);
        }

        // Trim to non-white ink
        $minX = $tw;
        $maxX = 0;
        $minY = $th;
        $maxY = 0;
        for ($y = 0; $y < $th; $y++) {
            for ($x = 0; $x < $tw; $x++) {
                $rgb = imagecolorat($tmp, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                if ($r < 250 || $g < 250 || $b < 250) {
                    if ($x < $minX) {
                        $minX = $x;
                    }
                    if ($x > $maxX) {
                        $maxX = $x;
                    }
                    if ($y < $minY) {
                        $minY = $y;
                    }
                    if ($y > $maxY) {
                        $maxY = $y;
                    }
                }
            }
        }
        if ($maxX < $minX || $maxY < $minY) {
            imagedestroy($tmp);
            return;
        }

        $cropW = $maxX - $minX + 1;
        $cropH = $maxY - $minY + 1;
        $cropped = imagecrop($tmp, ['x' => $minX, 'y' => $minY, 'width' => $cropW, 'height' => $cropH]);
        imagedestroy($tmp);
        if (!$cropped) {
            return;
        }

        $outH = $targetH;
        $outW = (int) max(1, round($cropW * ($outH / $cropH)));
        if ($outW > $maxW) {
            // Keep exact height; gently compress width to fit (no height shrink)
            $outW = $maxW;
        }
        $scaled = imagecreatetruecolor($outW, $outH);
        $bg = imagecolorallocate($scaled, 255, 255, 255);
        imagefilledrectangle($scaled, 0, 0, $outW, $outH, $bg);
        imagecopyresampled($scaled, $cropped, 0, 0, 0, 0, $outW, $outH, $cropW, $cropH);
        imagedestroy($cropped);

        // Copy non-white pixels onto destination (preserve certificate background)
        $dstX = (int) round(($canvasW - $outW) / 2);
        for ($y = 0; $y < $outH; $y++) {
            for ($x = 0; $x < $outW; $x++) {
                $rgb = imagecolorat($scaled, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                if ($r > 245 && $g > 245 && $b > 245) {
                    continue;
                }
                $c = imagecolorallocate($img, $r, $g, $b);
                imagesetpixel($img, $dstX + $x, $topY + $y, $c);
            }
        }
        imagedestroy($scaled);
    }

    protected static function drawCenteredFit($img, string $font, int $size, string $text, int $w, int $y, $color, float $left = 0.08, float $right = 0.92): void
    {
        if ($text === '') {
            return;
        }
        $areaL = (int) round($w * $left);
        $areaR = (int) round($w * $right);
        $maxW = max(40, $areaR - $areaL);
        while ($size > 10) {
            $box = imagettfbbox($size, 0, $font, $text);
            if (abs($box[2] - $box[0]) <= $maxW) {
                break;
            }
            $size--;
        }
        self::drawCentered($img, $font, $size, $text, $w, $y, $color, $left, $right);
    }

    protected static function drawWrappedCentered(
        $img,
        string $font,
        int $size,
        string $text,
        int $w,
        int $startY,
        $color,
        float $left = 0.10,
        float $right = 0.90,
        int $lineHeight = 18,
        int $maxLines = 3
    ): void {
        if ($text === '') {
            return;
        }

        $areaL = (int) round($w * $left);
        $areaR = (int) round($w * $right);
        $maxW = max(40, $areaR - $areaL);
        $words = preg_split('/\s+/', $text) ?: [];
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $trial = $current === '' ? $word : $current . ' ' . $word;
            $box = imagettfbbox($size, 0, $font, $trial);
            $trialW = abs($box[2] - $box[0]);
            if ($trialW <= $maxW) {
                $current = $trial;
                continue;
            }
            if ($current !== '') {
                $lines[] = $current;
            }
            $current = $word;
            if (count($lines) >= $maxLines) {
                break;
            }
        }
        if ($current !== '' && count($lines) < $maxLines) {
            $lines[] = $current;
        }
        if (count($lines) > $maxLines) {
            $lines = array_slice($lines, 0, $maxLines);
        }

        $y = $startY;
        foreach ($lines as $line) {
            $box = imagettfbbox($size, 0, $font, $line);
            $textW = abs($box[2] - $box[0]);
            $x = (int) round($areaL + (($maxW - $textW) / 2));
            imagettftext($img, $size, 0, max($areaL, $x), $y, $color, $font, $line);
            $y += $lineHeight;
        }
    }
}
