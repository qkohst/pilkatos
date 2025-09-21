<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public static $columnames = [
        0 => 'nama',
        1 => 'username',
        2 => 'role_str',
        3 => 'status_str',
    ];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $title = 'User';
        $pagejs = 'user.js';
        if ($request->ajax()) {
            // FILTER
            $filter_record = (isset($request->filter_record)) ? $request->filter_record : '';
            $params_array = [];
            parse_str($filter_record, $params_array);
            $filter = '';
            if (!empty($params_array)) {
                foreach ($params_array as $key => $value) {
                    if ($value != null && $value != "" && $key == "filter_nama") {
                        $filter .= " AND nama LIKE '%" . $value . "%'";
                    }
                    if ($value != null && $value != "" && $key == "filter_username") {
                        $filter .= " AND username LIKE '%" . $value . "%'";
                    }
                     if ($value != null && $value != "" && $key == "filter_role") {
                        $filter .= " AND role = " . $value . "";
                    }
                    if ($value != null && $value != "" && $key == "filter_status") {
                        $filter .= " AND status = " . $value . "";
                    }
                }
            }

            // SEARCHING
            $search = $request->search['value'];
            $searching = '';
            if (!empty($search)) {
                $searching = " AND (
                    nama LIKE '%" . $search . "%' OR
                    username LIKE '%" . $search . "%' OR
                    IF(status = 1, 'Aktif', 'Non Aktif') LIKE '%" . $search . "%'
                )";
            }

            // SORTING & LIMIT
            $sorting = " ORDER BY " . self::$columnames[$request->order[0]['column']] . " " . $request->order[0]['dir'];
            $limit = " LIMIT " . $request->length . " OFFSET " . $request->start;

            // MAIN QUERY
            $query = 'SELECT id, nama, username, 
                        IF(role = 1, "Admin", IF(role = 2, "Guru", "Siswa")) AS role_str,
                        IF(status = 1, "Aktif", "Non Aktif") AS status_str  
                        FROM user
                        where is_delete = 0 ';

            $all_user = DB::select($query);
            $totalData = count($all_user);
            $user_filtered = DB::select($query . $searching . $filter);
            $totalFiltered = count($user_filtered);

            $data_user = DB::select($query . $searching . $filter . $sorting . $limit);

            // RETURN DATA
            $resultData = collect();
            foreach ($data_user as $user) {
                $arr = [];
                $arr['nama'] = $user->nama;
                $arr['username'] = $user->username;
                $arr['role_str'] =  $user->role_str;
                $arr['status_str'] =  $user->status_str;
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
        return view('user.index', compact('title', 'pagejs'));
    }
}
