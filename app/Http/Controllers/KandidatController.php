<?php

namespace App\Http\Controllers;

use App\Kandidat;
use App\Voting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class KandidatController extends Controller
{
    public static $columnames = [
        0 => 'aksi',
        1 => 'nomor_urut',
        2 => 'nama',
    ];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $title = 'Kandidat';
        $pagejs = 'kandidat.js';
        if ($request->ajax()) {
            // FILTER
            $filter_record = (isset($request->filter_record)) ? $request->filter_record : '';
            $params_array = [];
            parse_str($filter_record, $params_array);
            $filter = '';
            if (!empty($params_array)) {
                foreach ($params_array as $key => $value) {
                    if ($value != null && $value != "" && $key == "filter_nomor_urut") {
                        $filter .= " AND nomor_urut LIKE '%" . $value . "%'";
                    }
                    if ($value != null && $value != "" && $key == "filter_nama") {
                        $filter .= " AND nama LIKE '%" . $value . "%'";
                    }
                }
            }

            // SEARCHING
            $search = $request->search['value'];
            $searching = '';
            if (!empty($search)) {
                $searching = " AND (
                    nomor_urut LIKE '%" . $search . "%' OR
                    nama LIKE '%" . $search . "%'
                )";
            }

            // SORTING & LIMIT
            $sorting = " ORDER BY " . self::$columnames[$request->order[0]['column']] . " " . $request->order[0]['dir'];
            $limit = " LIMIT " . $request->length . " OFFSET " . $request->start;

            // MAIN QUERY
            $query = 'SELECT id, nomor_urut, nama
                        FROM kandidat
                        where is_delete = 0';

            $all_kandidat = DB::select($query);
            $totalData = count($all_kandidat);
            $kandidat_filtered = DB::select($query . $searching . $filter);
            $totalFiltered = count($kandidat_filtered);

            $data_kandidat = DB::select($query . $searching . $filter . $sorting . $limit);

            // RETURN DATA
            $resultData = collect();
            foreach ($data_kandidat as $kandidat) {
                $arr = [];
                // cek data 
                $is_used = Voting::where("is_delete", false)->where("kandidat_id", $kandidat->id)->count();
                $can_delete = '';
                if ($is_used > 0) {
                    $can_delete = 'disabled';
                }

                $actionButtons = '<div class="form-button-action">
                                 <button data-id="' . $kandidat->id . '" title="Edit" class="btn btn-edit btn-action btn-sm btn-primary ml-1" data-toggle="modal" data-target="#modalEditData">
                                     <i class="fa fa-pen"></i>
                                 </button>
                                 <button type="button" ' . $can_delete . ' data-id="' . $kandidat->id . '" title="Hapus" class="btn btn-delete btn-action btn-sm btn-danger ml-1">
                                     <i class="fa fa-trash"></i>
                                 </button>
                             </div>';

                $arr['action'] = $actionButtons;
                $arr['nomor_urut'] = $kandidat->nomor_urut;
                $arr['nama'] = $kandidat->nama;
                $resultData->push($arr);
            }

            $response = [
                "draw" => intval($request->draw),
                "recordsTotal" => $totalData,
                "recordsFiltered" => $totalFiltered,
                "data" => $resultData,
            ];

            return response()->json($response);
        };
        return view('kandidat.index', compact('title', 'pagejs'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $kandidate = new Kandidat();
        $kandidate->nomor_urut = $request->nomor_urut;
        $kandidate->nama = $request->nama_paslon;
        $kandidate->visi = $request->visi;
        $kandidate->misi = $request->misi;
        if ($request->foto != 'undefined' && $request->has('foto')) {
            $img_file = $request->file('foto');
            $img_name = 'img-' . date('dmYHis') . '.' . $img_file->getClientOriginalExtension();
            $img_file->move('assets/img/kandidat/', $img_name);
            $kandidate->foto = $img_name;
        }
        $kandidate->save();

        $response = [
            'status'  => 'success',
            'message' => 'Data berhasil disimpan'
        ];
        return response()->json($response, 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $kandidat = Kandidat::findorfail($id);
        $response = [
            'kandidat_id'  => $kandidat->id,
            'nomor_urut' => $kandidat->nomor_urut,
            'nama_paslon' => $kandidat->nama,
            'visi' => $kandidat->visi,
            'misi' => $kandidat->misi,
            'foto' => $kandidat->foto,
        ];

        return response()->json($response, 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $kandidat = Kandidat::findorfail($id);
        $kandidat->nomor_urut = $request->nomor_urut;
        $kandidat->nama = $request->nama_paslon;
        $kandidat->visi = $request->visi;
        $kandidat->misi = $request->misi;
        if ($request->foto != 'undefined' && $request->has('foto')) {
            $img_file = $request->file('foto');
            $img_name = 'img-' . date('dmYHis') . '.' . $img_file->getClientOriginalExtension();
            $img_file->move('assets/img/kandidat/', $img_name);
            $kandidat->foto = $img_name;
        }
        $kandidat->save();

        $response = [
            'status'  => 'success',
            'message' => 'Data berhasil disimpan'
        ];
        return response()->json($response, 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $kandidat = Kandidat::findorfail($id);
        // cek data 
        $is_used = Voting::where("is_delete", false)->where("kandidat_id", $kandidat->id)->count();
        if ($is_used > 0) {
            $response = [
                'status'  => 'error',
                'message' => 'Data kandidat tidak dapat dihapus karena telah digunakan pada proses voting'
            ];
            return response()->json($response, 200);
        }

        $kandidat->is_delete = true;
        $kandidat->save();

        $response = [
            'status'  => 'success',
            'message' => 'Data berhasil dihapus'
        ];
        return response()->json($response, 200);
    }
}
