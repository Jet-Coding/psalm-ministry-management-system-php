<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [];

        return view('admin.settings.index', compact('settings'));
    }
}
