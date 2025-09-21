<?php

namespace App\Http\Controllers;

use App\SettingGlobal;
use App\Kandidat;
use App\Voting;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VotingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Voting';
        $pagejs = 'voting.js';
        $data_kandidat = Kandidat::where('is_delete', false)->get();
        $setting_global = SettingGlobal::first();

        return view('voting.index', compact('title', 'pagejs', 'data_kandidat', 'setting_global'));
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
        if (now()->gt($setting_global->waktu_pemilihan_selesai)) {
            $response = [
                'status'  => 'error',
                'message' => 'Waktu pemilihan telah berakhir'
            ];
            return response()->json($response, 200);
        }

        if (now()->lt($setting_global->waktu_pemilihan_mulai)) {
            $response = [
                'status'  => 'error',
                'message' => 'Waktu pemilihan belum dimulai'
            ];
            return response()->json($response, 200);
        }

        if(Auth::user()->is_voted == 1){
            $response = [
                'status'  => 'error',
                'message' => 'Terdeteksi anda telah melakukan pemilihan kandidat'
            ];
            return response()->json($response, 200);
        }

        // Save data voting
        $voting = new Voting();
        $voting->kandidat_id = $request->kandidat_id;
        $voting->user_id = Auth::user()->id;
        $voting->save();

        $user = User::findorfail(Auth::user()->id);
        $user->is_voted = true;
        $user->save();

        $response = [
            'status'  => 'success',
            'message' => 'Pilihan anda berhasil disimpan'
        ];
        return response()->json($response, 200);

    }

}
