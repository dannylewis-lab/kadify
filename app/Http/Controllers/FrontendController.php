<?php

namespace App\Http\Controllers;
use Illuminate\Contracts\View\View;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    //


    public function home(): View
    {
        return view('welcome');
    }


    public function about(): View
    {
        return view('frontend.about');
    }

    public function contact(): View
    {
        return view('frontend.contact');
    }

    public function service(): View
    {
        return view('frontend.services');
    }

    public function project(): View
    {
        return view('frontend.project');
    }
}
