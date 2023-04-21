<?php
namespace App\Services;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class AlertService {

    static function create($type, $message, $time=null) {
        $data = Session::get('alerts');
        $data[] = ['type' => $type , 'message' => $message, 'time' => $time];
        Session::put('alerts', $data);
    }

}
