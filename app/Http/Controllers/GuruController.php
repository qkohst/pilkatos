<?php

namespace App\Http\Controllers;

use App\Imports\GuruImport;
use App\User;
use App\Guru;
use App\Voting;
use Illuminate\Http\Request;
use Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public static $columnames = [
        0 => 'aksi',
        1 => 'kode',
        2 => 'nama',
    ];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $title = 'Guru & Tendik';
        $pagejs = 'guru.js';
        if ($request->ajax()) {
            // FILTER
            $filter_record = (isset($request->filter_record)) ? $request->filter_record : '';
            $params_array = [];
            parse_str($filter_record, $params_array);
            $filter = '';
            if (!empty($params_array)) {
                foreach ($params_array as $key => $value) {
                    if ($value != null && $value != "" && $key == "filter_kode") {
                        $filter .= " AND kode LIKE '%" . $value . "%'";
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
                    kode LIKE '%" . $search . "%' OR
                    nama LIKE '%" . $search . "%'
                )";
            }

            // SORTING & LIMIT
            $sorting = " ORDER BY " . self::$columnames[$request->order[0]['column']] . " " . $request->order[0]['dir'];
            $limit = " LIMIT " . $request->length . " OFFSET " . $request->start;

            // MAIN QUERY
            $query = 'SELECT id, kode, nama, user_id  
                        FROM guru
                        where is_delete = 0';

            $all_guru = DB::select($query);
            $totalData = count($all_guru);
            $guru_filtered = DB::select($query . $searching . $filter);
            $totalFiltered = count($guru_filtered);

            $data_guru = DB::select($query . $searching . $filter . $sorting . $limit);

            // RETURN DATA
            $resultData = collect();
            foreach ($data_guru as $guru) {
                $arr = [];
                // cek data 
                $is_used = Voting::where("is_delete", false)->where("user_id", $guru->user_id)->count();
                $can_delete = '';
                if ($is_used > 0) {
                    $can_delete = 'disabled';
                }

                $actionButtons = '<div class="form-button-action">
                                 <button data-id="' . $guru->id . '" title="Edit" class="btn btn-edit btn-action btn-sm btn-primary ml-1" data-toggle="modal" data-target="#modalEditData">
                                     <i class="fa fa-pen"></i>
                                 </button>
                                 <button type="button" ' . $can_delete . ' data-id="' . $guru->id . '" title="Hapus" class="btn btn-delete btn-action btn-sm btn-danger ml-1">
                                     <i class="fa fa-trash"></i>
                                 </button>
                             </div>';

                $arr['action'] = $actionButtons;
                $arr['kode'] = $guru->kode;
                $arr['nama'] = $guru->nama;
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
        return view('guru.index', compact('title', 'pagejs'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $is_duplicate = Guru::where('kode', strtolower($request->kode))->where('is_delete', false)->first();
        if (!is_null($is_duplicate)) {
            $response = [
                'status'  => 'error',
                'message' => 'Kode ' . $request->kode . ' telah digunakan'
            ];
            return response()->json($response, 200);
        }

        $kode = $request->kode;
        if ($request->kode == '<AUTO GENERATE>') {
            $kode = Guru::getKodeGuru();
        }

        // Save data user
        $user = new User();
        $user->nama = $request->nama_lengkap;
        $user->username = $kode;
        $user->password = bcrypt('guru123456');
        $user->role = '2';
        $user->save();

        // Save data guru
        $guru = new Guru();
        $guru->user_id = $user->id;
        $guru->kode = $kode;
        $guru->nama = $request->nama_lengkap;
        $guru->save();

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
        $guru = Guru::findorfail($id);
        $response = [
            'guru_id'  => $guru->id,
            'kode' => $guru->kode,
            'nama_lengkap' => $guru->nama,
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
        $guru = Guru::findorfail($id);
        $guru->nama = $request->nama_lengkap;
        $guru->save();

        $user = User::findorfail($guru->user_id);
        $user->nama = $request->nama_lengkap;
        $user->save();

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
        $guru = Guru::findorfail($id);
        // cek data 
        $is_used = Voting::where("is_delete", false)->where("user_id", $guru->user_id)->count();
        if ($is_used > 0) {
            $response = [
                'status'  => 'error',
                'message' => 'Data guru tidak dapat dihapus karena telah digunakan pada proses voting'
            ];
            return response()->json($response, 200);
        }

        $guru->is_delete = true;
        $guru->save();

        $user = User::findorfail($guru->user_id);
        $user->is_delete = true;
        $user->save();

        $response = [
            'status'  => 'success',
            'message' => 'Data berhasil dihapus'
        ];
        return response()->json($response, 200);
    }

    public function download_format_import()
    {
        $file = public_path() . "/format_import/format_import_gtk.xlsx";
        $headers = array(
            'Content-Type: application/xlsx',
        );
        return Response::download($file, 'format_import_gtk ' . date('Y-m-d H_i_s') . '.xlsx', $headers);
    }

    public function import(Request $request)
    {
        // get array data
        $file = $request->file('file_import');
        $filePath = $file->store('temp');
        $import = new GuruImport();
        Excel::import($import, $filePath);
        Storage::delete($filePath);
        $importedData = $import->getData();
        if (count($importedData) == 0) {
            $response = [
                'status'  => 'error',
                'message' => 'Data pada file import tidak ditemukan, silahkan perbaiki data anda dan import ulang'
            ];
            return response()->json($response, 200);
        }

        // cek apakah data sudah ada 
        foreach ($importedData as $data) {
            $is_duplicate_kode = Guru::where('kode', $data['kode'])
                ->where('is_delete', false)->first();
            if (!is_null($is_duplicate_kode)) {
                $response = [
                    'status'  => 'error',
                    'message' => 'Data guru dengan Kode ' . $data['kode'] . ' telah terdata di sistem, silahkan perbaiki data anda dan import ulang'
                ];
                return response()->json($response, 200);
            }

            if ($data['nama_lengkap'] == '' || $data['nama_lengkap'] == null) {
                $response = [
                    'status'  => 'error',
                    'message' => 'Kolom nama lengkap tidak boleh kosong, silahkan perbaiki data anda dan import ulang'
                ];
                return response()->json($response, 200);
            }
        }

        // loop save data
        foreach ($importedData as $data) {
            $kode = $data['kode'];
            if ($kode == '' || $kode == null) {
                $kode = Guru::getKodeGuru();
            }

            // Save data user
            $user = new User();
            $user->nama = $data['nama_lengkap'];
            $user->username = $kode;
            $user->password = bcrypt('guru123456');
            $user->role = '2';
            $user->save();

            // Save data user
            $guru = new Guru();
            $guru->user_id = $user->id;
            $guru->kode = $kode;
            $guru->nama = $data['nama_lengkap'];
            $guru->save();
        }

        $response = [
            'status'  => 'success',
            'message' => 'Data berhasil disimpan'
        ];
        return response()->json($response, 200);
    }
}
