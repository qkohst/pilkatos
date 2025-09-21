<?php

namespace App\Http\Controllers;


use App\Imports\SiswaImport;
use App\User;
use App\Siswa;
use App\Voting;
use Illuminate\Http\Request;
use Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public static $columnames = [
        0 => 'aksi',
        1 => 'nisn',
        2 => 'nama',
        3 => 'kelas',
    ];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $title = 'Siswa';
        $pagejs = 'siswa.js';
        if ($request->ajax()) {
            // FILTER
            $filter_record = (isset($request->filter_record)) ? $request->filter_record : '';
            $params_array = [];
            parse_str($filter_record, $params_array);
            $filter = '';
            if (!empty($params_array)) {
                foreach ($params_array as $key => $value) {
                    if ($value != null && $value != "" && $key == "filter_nisn") {
                        $filter .= " AND nisn LIKE '%" . $value . "%'";
                    }
                    if ($value != null && $value != "" && $key == "filter_nama") {
                        $filter .= " AND nama LIKE '%" . $value . "%'";
                    }
                    if ($value != null && $value != "" && $key == "filter_kelas") {
                        $filter .= " AND kelas LIKE '%" . $value . "%'";
                    }
                }
            }

            // SEARCHING
            $search = $request->search['value'];
            $searching = '';
            if (!empty($search)) {
                $searching = " AND (
                    nisn LIKE '%" . $search . "%' OR
                    nama LIKE '%" . $search . "%' OR
                    kelas LIKE '%" . $search . "%'
                )";
            }

            // SORTING & LIMIT
            $sorting = " ORDER BY " . self::$columnames[$request->order[0]['column']] . " " . $request->order[0]['dir'];
            $limit = " LIMIT " . $request->length . " OFFSET " . $request->start;

            // MAIN QUERY
            $query = 'SELECT id, nisn, nama, kelas, user_id  
                        FROM siswa
                        where is_delete = 0';

            $all_siswa = DB::select($query);
            $totalData = count($all_siswa);
            $siswa_filtered = DB::select($query . $searching . $filter);
            $totalFiltered = count($siswa_filtered);

            $data_siswa = DB::select($query . $searching . $filter . $sorting . $limit);

            // RETURN DATA
            $resultData = collect();
            foreach ($data_siswa as $siswa) {
                $arr = [];
                // cek data 
                $is_used = Voting::where("is_delete", false)->where("user_id", $siswa->user_id)->count();
                $can_delete = '';
                if ($is_used > 0) {
                    $can_delete = 'disabled';
                }

                $actionButtons = '<div class="form-button-action">
                                 <button data-id="' . $siswa->id . '" title="Edit" class="btn btn-edit btn-action btn-sm btn-primary ml-1" data-toggle="modal" data-target="#modalEditData">
                                     <i class="fa fa-pen"></i>
                                 </button>
                                 <button type="button" ' . $can_delete . ' data-id="' . $siswa->id . '" title="Hapus" class="btn btn-delete btn-action btn-sm btn-danger ml-1">
                                     <i class="fa fa-trash"></i>
                                 </button>
                             </div>';

                $arr['action'] = $actionButtons;
                $arr['nisn'] = $siswa->nisn;
                $arr['nama'] = $siswa->nama;
                $arr['kelas'] = $siswa->kelas;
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
        return view('siswa.index', compact('title', 'pagejs'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $is_duplicate = Siswa::where('nisn', strtolower($request->nisn))->where('is_delete', false)->first();
        if (!is_null($is_duplicate)) {
            $response = [
                'status'  => 'error',
                'message' => 'NISN ' . $request->nisn . ' telah digunakan'
            ];
            return response()->json($response, 200);
        }

        $nisn = $request->nisn;
        if ($request->nisn == '<AUTO GENERATE>') {
            $nisn = Siswa::getNISN();
        }

        // Save data user
        $user = new User();
        $user->nama = $request->nama_lengkap;
        $user->username = $nisn;
        $user->password = bcrypt('siswa123456');
        $user->role = '3';
        $user->save();

        // Save data siswa
        $siswa = new Siswa();
        $siswa->user_id = $user->id;
        $siswa->nisn = $nisn;
        $siswa->nama = $request->nama_lengkap;
        $siswa->kelas = $request->kelas;
        $siswa->save();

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
        $siswa = Siswa::findorfail($id);
        $response = [
            'siswa_id'  => $siswa->id,
            'nisn' => $siswa->nisn,
            'nama_lengkap' => $siswa->nama,
            'kelas' => $siswa->kelas,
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
        $siswa = Siswa::findorfail($id);
        $siswa->nama = $request->nama_lengkap;
        $siswa->kelas = $request->kelas;
        $siswa->save();

        $user = User::findorfail($siswa->user_id);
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
        $siswa = Siswa::findorfail($id);
        // cek data 
        $is_used = Voting::where("is_delete", false)->where("user_id", $siswa->user_id)->count();
        if ($is_used > 0) {
            $response = [
                'status'  => 'error',
                'message' => 'Data siswa tidak dapat dihapus karena telah digunakan pada proses voting'
            ];
            return response()->json($response, 200);
        }

        $siswa->is_delete = true;
        $siswa->save();

        $user = User::findorfail($siswa->user_id);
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
        $file = public_path() . "/format_import/format_import_siswa.xlsx";
        $headers = array(
            'Content-Type: application/xlsx',
        );
        return Response::download($file, 'format_import_siswa ' . date('Y-m-d H_i_s') . '.xlsx', $headers);
    }

    public function import(Request $request)
    {
        // get array data
        $file = $request->file('file_import');
        $filePath = $file->store('temp');
        $import = new SiswaImport();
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

        // dd($importedData);
        // cek apakah data sudah ada 
        foreach ($importedData as $data) {
            $is_duplicate_nisn = Siswa::where('nisn', $data['nisn'])
                ->where('is_delete', false)->first();
            if (!is_null($is_duplicate_nisn)) {
                $response = [
                    'status'  => 'error',
                    'message' => 'Data siswa dengan nisn ' . $data['nisn'] . ' telah terdata di sistem, silahkan perbaiki data anda dan import ulang'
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

            if ($data['kelas'] == '' || $data['kelas'] == null) {
                $response = [
                    'status'  => 'error',
                    'message' => 'Kolom kelas tidak boleh kosong, silahkan perbaiki data anda dan import ulang'
                ];
                return response()->json($response, 200);
            }
        }

        // loop save data
        foreach ($importedData as $data) {
            $nisn = $data['nisn'];
            if ($nisn == '' || $nisn == null) {
                $nisn = Siswa::getNISN();
            }

            // Save data user
            $user = new User();
            $user->nama = $data['nama_lengkap'];
            $user->username = $nisn;
            $user->password = bcrypt('siswa123456');
            $user->role = '3';
            $user->save();

            // Save data siswa
            $siswa = new Siswa();
            $siswa->user_id = $user->id;
            $siswa->nisn = $nisn;
            $siswa->nama = $data['nama_lengkap'];
            $siswa->kelas = $data['kelas'];
            $siswa->save();
        }

        $response = [
            'status'  => 'success',
            'message' => 'Data berhasil disimpan'
        ];
        return response()->json($response, 200);
    }
}
