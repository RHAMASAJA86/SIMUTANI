<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return redirect()->to(session()->has('user') ? 'dashboard' : 'login');
    }
}