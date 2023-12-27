<?php

namespace App\Services;

class AlertService
{
    public static function create($type, $message, $time = null)
    {
        $data = session()->get('alerts');
        $data[] = ['type' => $type, 'message' => $message, 'time' => $time];
        session()->put('alerts', $data);
    }
}
