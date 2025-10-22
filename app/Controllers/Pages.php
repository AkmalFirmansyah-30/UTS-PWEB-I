<?php
namespace App\Controllers;

class Pages extends BaseController
{
    public function index(): string
    {
        return view(name: 'layout/header')
        . view(name: 'layout/home')
        . view(name: 'layout/footer');
    }
}
?>
