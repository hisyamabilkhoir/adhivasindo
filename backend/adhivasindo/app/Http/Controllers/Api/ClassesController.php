<?php

namespace App\Http\Controllers\Api;

use App\Models\Classes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Resources\ClassesResource;

//import facade Validator
use Illuminate\Support\Facades\Validator;

//import facade Storage
use Illuminate\Support\Facades\Storage;

class ClassesController extends Controller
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

        $query = Classes::with('moduls'); // eager load moduls

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        $classes = $query->latest()->paginate($perPage);
        $classes->appends($request->all());

        return new ClassesResource(true, 'List Data classes', $classes);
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
            'image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'name'     => 'required',
            'description'   => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // upload image ke disk public
        $image = $request->file('image');
        $image->storeAs('classes', $image->hashName(), 'public');

        // simpan nama file saja di DB
        $class = Classes::create([
            'image'       => $image->hashName(),
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        //return response
        return new ClassesResource(true, 'Data Class Berhasil Ditambahkan!', $class);
    }

    /**
     * show
     *
     * @param  mixed $id
     * @return void
     */
    public function show($id)
    {
        $class = Classes::with('moduls')->find($id);

        if (!$class) {
            return response()->json([
                'success' => false,
                'message' => 'Data class tidak ditemukan',
            ], 404);
        }

        return new ClassesResource(true, 'Detail Data class!', $class);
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
            'name'        => 'required',
            'description' => 'required',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //find class by ID
        $class = Classes::find($id);

        if (!$class) {
            return response()->json([
                'success' => false,
                'message' => 'Data class tidak ditemukan',
            ], 404);
        }

        //check if image is uploaded
        if ($request->hasFile('image')) {
            $image = $request->file('image');

            //upload image ke disk public
            $image->storeAs('classes', $image->hashName(), 'public');

            if ($class->getRawOriginal('image') && Storage::disk('public')->exists('classes/' . $class->getRawOriginal('image'))) {
                Storage::disk('public')->delete('classes/' . $class->getRawOriginal('image'));
            }

            //update dengan image baru
            $class->update([
                'image'       => $image->hashName(),
                'name'        => $request->name,
                'description' => $request->description,
            ]);
        } else {
            //update tanpa ganti image
            $class->update([
                'name'        => $request->name,
                'description' => $request->description,
            ]);
        }

        //return response
        return new ClassesResource(true, 'Data Class Berhasil Diubah!', $class);
    }

    /**
     * destroy
     *
     * @param  mixed $id
     * @return void
     */
    public function destroy($id)
    {

        //find class by ID
        $class = Classes::find($id);

        Storage::disk('public')->delete('classes/' . $class->getRawOriginal('image'));

        //delete class
        $class->delete();

        //return response
        return new ClassesResource(true, 'Data Class Berhasil Dihapus!', null);
    }
}
