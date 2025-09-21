<?php

namespace App\Http\Controllers;


use App\SettingGlobal;
use App\Kandidat;
use Illuminate\Http\Request;

class QuickCountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Quick Count';
        $pagejs = 'dashboard.js';
        $data_kandidat = Kandidat::where('is_delete', false)->get();
        $setting_global = SettingGlobal::first();
        return view('quick_count.index', compact('title', 'pagejs', 'data_kandidat', 'setting_global'));
    }
}
