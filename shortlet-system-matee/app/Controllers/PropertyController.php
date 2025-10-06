<?php

namespace App\Controllers;

class PropertyController
{
    public function index()
    {
        // This will eventually render the home page.
        require_once __DIR__ . '/../../public/pages/home.php';
    }
}