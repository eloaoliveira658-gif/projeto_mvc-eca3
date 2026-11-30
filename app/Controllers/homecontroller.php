<?php
namespace App\Controllers;

class HomeController extends PageController
{
    public function index(): void
    {
        $this->render('home/index', 'inicio');
    }
}