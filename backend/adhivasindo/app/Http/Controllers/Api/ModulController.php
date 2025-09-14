<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Resources\ModulResource;
use App\Models\Moduls;
//import facade Validator
use Illuminate\Support\Facades\Validator;

//import facade Storage
use Illuminate\Support\Facades\Storage;

class ModulController extends Controller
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
        $query = Moduls::with(['user', 'class']);

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('synopsis', 'like', "%{$search}%");
        }

        $modul = $query->latest()->paginate($perPage);

        $modul->appends($request->all());

        return new ModulResource(true, 'List Data modul', $modul);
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
            'name'      => 'required|string|max:255',
            'synopsis'   => 'required',
            'content'   => 'required',
            'active'   => 'required',
            'code'   => 'required|string|max:50',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // simpan
        $modul = Moduls::create([
            'user_id'        => $request->user_id,
            'class_id'        => $request->class_id,
            'name'        => $request->name,
            'synopsis' => $request->synopsis,
            'content' => $request->content,
            'active' => $request->active,
            'code' => $request->code,
            'date' => date('Y-m-d')
        ]);

        //return response
        return new ModulResource(true, 'Data modul Berhasil Ditambahkan!', $modul);
    }

    /**
     * show
     *
     * @param  mixed $id
     * @return void
     */
    public function show($id)
    {
        // find modul by ID + relasi user & class
        $modul = Moduls::with(['user', 'class'])->find($id);

        if (!$modul) {
            return response()->json([
                'success' => false,
                'message' => 'Data modul tidak ditemukan',
            ], 404);
        }

        // return single modul as a resource
        return new ModulResource(true, 'Detail Data modul!', $modul);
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
            'name'      => 'required|string|max:255',
            'synopsis'   => 'required',
            'content'   => 'required',
            'active'   => 'required',
            'code'   => 'required|string|max:50',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //find modul by ID
        $modul = Moduls::find($id);

        if (!$modul) {
            return response()->json([
                'success' => false,
                'message' => 'Data modul tidak ditemukan',
            ], 404);
        }

        //update
        $modul->update([
            'user_id'        => $request->user_id,
            'class_id'        => $request->class_id,
            'name'        => $request->name,
            'synopsis' => $request->synopsis,
            'content' => $request->content,
            'active' => $request->active,
            'code' => $request->code,
        ]);


        //return response
        return new ModulResource(true, 'Data modul Berhasil Diubah!', $modul);
    }

    /**
     * destroy
     *
     * @param  mixed $id
     * @return void
     */
    public function destroy($id)
    {
        //find modul by ID
        $modul = Moduls::find($id);

        if (!$modul) {
            return response()->json([
                'success' => false,
                'message' => 'Data modul tidak ditemukan',
            ], 404);
        }

        //delete modul
        $modul->delete();

        //return response
        return new ModulResource(true, 'Data modul Berhasil Dihapus!', null);
    }
}
