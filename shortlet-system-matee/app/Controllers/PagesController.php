<?php

namespace App\Controllers;

class PagesController
{
    public function home()
    {
        return view('index');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function booking()
    {
        return view('booking');
    }

    public function properties()
    {
        return view('properties');
    }
}