<?php
namespace App\Services;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class AlertService {

    static function create($type, $message) {
        $data = Session::get('alerts');
        $data[] = ['type' => $type , 'message' => $message];
        Session::put('alerts', $data);
    }

}
