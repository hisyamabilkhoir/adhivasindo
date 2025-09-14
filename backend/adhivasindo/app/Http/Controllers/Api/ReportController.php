<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Resources\ReportResource;
use App\Models\Reports;
//import facade Validator
use Illuminate\Support\Facades\Validator;

//import facade Storage
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /**
     * index
     *
     * @param Request $request
     * @return void
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 5);

        // query dasar + eager load user & class
        $query = Reports::with(['user', 'class', 'modul']);

        if ($search) {
            $query->where('point', 'like', "%{$search}%");
        }

        $report = $query->latest()->paginate($perPage);

        $report->appends($request->all());

        return new ReportResource(true, 'List Data report', $report);
    }

    /**
     * store
     *
     * @param  mixed $request
     * @return void
     */
    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'user_id'   => 'required|exists:users,id',
            'class_id'  => 'required|exists:classes,id',
            'modul_id'  => 'required|exists:moduls,id',
            'point'   => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // simpan
        $report = Reports::create([
            'user_id'        => $request->user_id,
            'class_id'        => $request->class_id,
            'modul_id'        => $request->modul_id,
            'point' => $request->point,
        ]);

        //return response
        return new ReportResource(true, 'Data report Berhasil Ditambahkan!', $report);
    }

    /**
     * show
     *
     * @param  mixed $id
     * @return void
     */
    public function show($id)
    {
        // find report by ID + relasi user & class
        $report = Reports::with(['user', 'class', 'modul'])->find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Data report tidak ditemukan',
            ], 404);
        }

        // return single report as a resource
        return new ReportResource(true, 'Detail Data report!', $report);
    }


    /**
     * update
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'user_id'   => 'required|exists:users,id',
            'class_id'  => 'required|exists:classes,id',
            'modul_id'  => 'required|exists:moduls,id',
            'point'   => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //find report by ID
        $report = Reports::find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Data report tidak ditemukan',
            ], 404);
        }

        //update
        $report->update([
            'user_id'        => $request->user_id,
            'class_id'        => $request->class_id,
            'modul_id'        => $request->modul_id,
            'point' => $request->point,
        ]);


        //return response
        return new ReportResource(true, 'Data report Berhasil Diubah!', $report);
    }

    /**
     * destroy
     *
     * @param  mixed $id
     * @return void
     */
    public function destroy($id)
    {
        //find report by ID
        $report = Reports::find($id);

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Data report tidak ditemukan',
            ], 404);
        }

        //delete report
        $report->delete();

        //return response
        return new ReportResource(true, 'Data report Berhasil Dihapus!', null);
    }
}
