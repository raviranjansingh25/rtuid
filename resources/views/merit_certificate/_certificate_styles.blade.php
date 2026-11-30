<style>
.merit-cert-wrap { width: 100%; max-width: 520px; margin: 0 auto; }
.merit-cert-frame {
    position: relative;
    width: 100%;
    aspect-ratio: 724 / 1024;
    background-size: 100% 100%;
    background-repeat: no-repeat;
    background-position: center;
    box-shadow: 0 8px 24px rgba(0,0,0,.15);
    container-type: inline-size;
}
.merit-cert-frame .mc-serial,
.merit-cert-frame .mc-org,
.merit-cert-frame .mc-header-title,
.merit-cert-frame .mc-header-subtitle,
.merit-cert-frame .mc-name,
.merit-cert-frame .mc-course,
.merit-cert-frame .mc-place,
.merit-cert-frame .mc-from,
.merit-cert-frame .mc-on {
    position: absolute;
    font-family: "Arial Narrow", Arial, Helvetica, sans-serif;
    color: #141414;
    font-weight: 700;
    text-align: center;
}
.merit-cert-frame .mc-serial {
    top: 5.2%;
    left: 55%;
    width: 40%;
    text-align: right;
    padding-right: 3%;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: 2.2cqi;
    line-height: 1.1;
}
.merit-cert-frame .mc-org {
    top: 18.5%;
    left: 10%;
    width: 80%;
    color: #22449e;
    font-size: 3.2cqi;
    line-height: 1.1;
}
.merit-cert-frame .mc-header-title {
    top: 22.9%;
    left: 10%;
    width: 80%;
    color: #194a8d;
    font-family: "Arial Black", "Arial Narrow", Arial, Helvetica, sans-serif;
    font-size: 5.2cqi;
    font-weight: 900;
    letter-spacing: -0.02em;
    line-height: 1.0;
    height: 3.7%;
    margin-bottom: 1.2%;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.merit-cert-frame .mc-header-subtitle {
    top: 29.1%;
    left: 8%;
    width: 84%;
    color: #194a8d;
    font-family: "Arial Black", "Arial Narrow", Arial, Helvetica, sans-serif;
    font-size: 3.0cqi;
    font-weight: 900;
    letter-spacing: -0.02em;
    line-height: 1.0;
    height: 2.2%;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.merit-cert-frame .mc-name {
    top: 37.5%;
    left: 12%;
    width: 76%;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: 4.4cqi;
    font-weight: 800;
}
.merit-cert-frame.tpl-2 .mc-header-title {
    top: 27.1%;
    left: 10%;
    width: 80%;
    font-size: 5.2cqi;
}
.merit-cert-frame.tpl-2 .mc-header-subtitle {
    top: 34.0%;
    left: 8%;
    width: 84%;
    font-size: 3.0cqi;
}
.merit-cert-frame.tpl-2 .mc-name { top: 45.5%; }
.merit-cert-frame .mc-course.tpl1 {
    top: 46.5%;
    left: 7%;
    width: 86%;
    line-height: 1.25;
    font-size: 2.7cqi;
    font-weight: 900;
    font-family: "Arial Black", "Arial Narrow", Arial, Helvetica, sans-serif;
    white-space: normal;
}
.merit-cert-frame .mc-place.tpl1 {
    top: 56.8%;
    left: 52%;
    width: 40%;
    text-align: left;
    font-size: 2.9cqi;
    font-weight: 800;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.merit-cert-frame .mc-from.tpl1 {
    top: 59.8%;
    left: 28%;
    width: 55%;
    text-align: left;
    font-size: 2.9cqi;
    font-weight: 800;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.merit-cert-frame .mc-course.tpl2 {
    top: 54.0%;
    left: 7%;
    width: 86%;
    line-height: 1.25;
    font-size: 2.7cqi;
    font-weight: 900;
    font-family: "Arial Black", "Arial Narrow", Arial, Helvetica, sans-serif;
    white-space: normal;
}
.merit-cert-frame .mc-on.tpl2 {
    top: 62.0%;
    left: 42%;
    width: 40%;
    text-align: left;
    font-size: 2.9cqi;
    font-weight: 800;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
</style>
