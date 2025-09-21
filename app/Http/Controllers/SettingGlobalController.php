<?php

namespace App\Http\Controllers;

use App\SettingGlobal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class SettingGlobalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Setting Global';
        $pagejs = 'setting_global.js';
        $setting_global = SettingGlobal::first();
        return view('setting_global.index', compact('title', 'setting_global', 'pagejs'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $setting_global = SettingGlobal::first();
        $setting_global->nama_sekolah = $request->nama_sekolah;
        $setting_global->periode = $request->periode;
        $setting_global->waktu_pemilihan_mulai = $request->waktu_pemilihan_mulai;
        $setting_global->waktu_pemilihan_selesai = $request->waktu_pemilihan_selesai;
        if ($request->logo != 'undefined' && $request->has('logo')) {
            $img_file = $request->file('logo');
            $img_name = 'img-' . date('dmYHis') . '.' . $img_file->getClientOriginalExtension();
            $img_file->move('assets/img/logo/', $img_name);
            $setting_global->logo = $img_name;
        }
        $setting_global->save();

        $response = [
            'status'  => 'success',
            'message' => 'Data berhasil disimpan'
        ];
        return response()->json($response, 200);
    }

    public function reset_data(Request $request)
    {
        DB::table('siswa')->update(['is_delete' => 1]);
        DB::table('guru')->update(['is_delete' => 1]);
        DB::table('voting')->update(['is_delete' => 1]);
        DB::table('user')->where('role', '!=', 1)->update(['is_delete' => 1]);

        $response = [
            'status'  => 'success',
            'message' => 'Data berhasil direset'
        ];
        
        return response()->json($response, 200);
    }
}
