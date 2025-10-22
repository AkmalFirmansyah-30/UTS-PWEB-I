<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        // arahkan ke view home.php
        return view('home', $data);
    }
}
