<?php

namespace App\Http\Controllers;

use App\Kandidat;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Dashboard';
        $pagejs = 'dashboard.js';
        $data_kandidat = Kandidat::where('is_delete', false)->get();
        return view('dashboard.index', compact('title', 'pagejs', 'data_kandidat'));
    }

    public function get_rekap_data()
    {

        $last_update = now()->format('d/m/Y H:i:s');
        $sudah_memilih = User::where('is_delete', false)->where('is_voted', true)->where('role', '!=', 1)->count();
        $belum_memilih = User::where('is_delete', false)->where('is_voted', false)->where('role', '!=', 1)->count();
        $total = $sudah_memilih+$belum_memilih;

        // REKAP PEROLEHAN SUARA
        $query = 'SELECT k.id,
                    (SELECT COUNT(*) FROM voting WHERE kandidat_id = k.id AND is_delete = 0) as value
                    FROM kandidat as k 
                    WHERE k.is_delete = 0';

        $result_data = DB::select($query);
        $perolehan_suara = collect();
        foreach ($result_data as $suara) {
            $arr = [];
            $arr['id'] = $suara->id;
            $arr['value'] = $suara->value;
            $perolehan_suara->push($arr);
        }

        $result = [
            'pemilih' => [
                'sudah_memilih' => $sudah_memilih,
                'belum_memilih' => $belum_memilih,
                'total' => $total
            ],
            'perolehan_suara' => $perolehan_suara,
            'last_update' => $last_update
        ];

        $response = [
            'status'  => 'success',
            'message' => 'Data berhasil dimuat',
            'data' => $result
        ];
        return response()->json($response, 200);
    }
}
