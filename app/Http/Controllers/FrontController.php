<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Setting;

class FrontController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $settings = Setting::pluck('value', 'key');
        return view('landing.index', compact('services', 'settings'));
    }

    public function services()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        return view('landing.services', compact('services'));
    }
}
