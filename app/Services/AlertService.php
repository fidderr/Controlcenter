<?php

namespace App\Services;

class AlertService
{
    public static function create($type, $message, $time = null)
    {
        $data = session()->get('alerts');
        $data[] = ['type' => $type, 'message' => __($message), 'time' => $time];
        session()->put('alerts', $data);
    }

    public static function get()
    {
        return session()->get('alerts');
    }
}
