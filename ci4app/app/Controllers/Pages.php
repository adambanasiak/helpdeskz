<?php
namespace App\Controllers;

class Pages extends BaseController
{
    public function maintenance()
    {
        if($this->settings->config('maintenance') == '0'){
            return redirect()->route('home');
        }
        return view('client/maintenance',[
            'body' => $this->settings->config('maintenance_message'),
        ]);
    }
}
