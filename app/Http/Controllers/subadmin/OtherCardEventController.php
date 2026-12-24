<?php

namespace App\Http\Controllers\subadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ApplyTournament;
use App\Models\Tournament;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Exports\ApplyedEventexport;
use App\Http\Controllers\subadmin\Concerns\HandlesSubadminPermissions;
use Maatwebsite\Excel\Facades\Excel;
use DataTables;
use Validator;
use File;

class OtherCardEventController extends Controller
{
    use HandlesSubadminPermissions;

    public function reg_form_single($id){
        $decrypted_id = get_decrypted_value($id, true);
        $event = ApplyTournament::find($decrypted_id);
        $tur = Tournament::find($event->turnament_id);
        $userdata = User::with('get_dist')->find($event->user_id);
        
        $data = array(
        	'saveurl' =>url('other/single-event-apply/'.$id),
            'title' => 'Dashboard',
            'user' => $userdata,
            'event' => $event,
            'tur' => $tur
         );
    
        return view('subadmin.card.reg_form')->with($data);
    }

    public function single_card($id){
        $decrypted_id = get_decrypted_value($id, true);
        $apply = ApplyTournament::where('id',$decrypted_id)->first();
       
        $tur = Tournament::find($apply->turnament_id);
        $userdata = User::find($apply->user_id);
        
        $data = array(
            'title' => 'Dashboard',
            'user' => $userdata,
            'tur' => $tur,
            'apply' => $apply
         );
        return view('subadmin.card.single_card')->with($data);
    }

    public function all_single_reg_form(Request $request,$id){
        return view('subadmin.card.all_single_reg_form')->with($this->cardDownloadData($id));
    }

    public function all_single_card(Request $request,$id){
        return view('subadmin.card.all_single_card')->with($this->cardDownloadData($id));
    }

    private function cardDownloadData($id)
    {
        $decrypted_id = get_decrypted_value($id, true);
        $tournament = Tournament::find($decrypted_id);
        $apply = collect();

        if ($tournament) {
            $ids = Tournament::where('title', $tournament->title)->where('status', 1)->pluck('id')->toArray();
            $query = ApplyTournament::with(['get_waight_cat', 'get_user'])
                ->whereIn('turnament_id', $ids)
                ->where('status', '<', 3);

            $subadmin = $this->subadmin();
            if ($subadmin && !$this->canAccessAllDistricts($subadmin)) {
                $query->whereHas('get_user', function ($q) use ($subadmin) {
                    $q->where('district', $subadmin->district);
                });
            }

            $apply = $query->get();
        }

        return array(
            'title' => 'Applied Group Tournament',
            'event_id' => $id,
            'apply' => $apply,
        );
    }
}
