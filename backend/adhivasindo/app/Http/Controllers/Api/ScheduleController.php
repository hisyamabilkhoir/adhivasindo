<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Resources\ScheduleResource;
use App\Models\Schedules;
//import facade Validator
use Illuminate\Support\Facades\Validator;

//import facade Storage
use Illuminate\Support\Facades\Storage;

class ScheduleController extends Controller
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
        $query = Schedules::with(['user']);

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        $schedule = $query->latest()->paginate($perPage);

        $schedule->appends($request->all());

        return new ScheduleResource(true, 'List Data schedule', $schedule);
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
            'name'   => 'required',
            'description'   => 'required',
            'date'   => 'required',
            'start_time'   => 'required',
            'end_time'   => 'required',
            'image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // upload image ke disk public
        $image = $request->file('image');
        $image->storeAs('schedules', $image->hashName(), 'public');

        // simpan
        $schedule = Schedules::create([
            'user_id'        => $request->user_id,
            'name'        => $request->name,
            'description'        => $request->description,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'image'       => $image->hashName(),
        ]);

        //return response
        return new ScheduleResource(true, 'Data schedule Berhasil Ditambahkan!', $schedule);
    }

    /**
     * show
     *
     * @param  mixed $id
     * @return void
     */
    public function show($id)
    {
        // find schedule by ID + relasi user & class
        $schedule = Schedules::with(['user'])->find($id);

        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'Data schedule tidak ditemukan',
            ], 404);
        }

        // return single schedule as a resource
        return new ScheduleResource(true, 'Detail Data schedule!', $schedule);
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
            'name'   => 'required',
            'description'   => 'required',
            'date'   => 'required',
            'start_time'   => 'required',
            'end_time'   => 'required',
            'image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //find schedule by ID
        $schedule = Schedules::find($id);

        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'Data schedule tidak ditemukan',
            ], 404);
        }

        //check if image is uploaded
        if ($request->hasFile('image')) {
            $image = $request->file('image');

            //upload image ke disk public
            $image->storeAs('schedules', $image->hashName(), 'public');

            if ($schedule->getRawOriginal('image') && Storage::disk('public')->exists('schedules/' . $schedule->getRawOriginal('image'))) {
                Storage::disk('public')->delete('schedules/' . $schedule->getRawOriginal('image'));
            }

            //update dengan image baru
            $schedule->update([
                'user_id'        => $request->user_id,
                'name'        => $request->name,
                'description'        => $request->description,
                'date' => $request->date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'image'       => $image->hashName(),
            ]);
        } else {
            //update tanpa ganti image
            $schedule->update([
                'user_id'        => $request->user_id,
                'name'        => $request->name,
                'description'        => $request->description,
                'date' => $request->date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
            ]);
        }

        //return response
        return new ScheduleResource(true, 'Data schedule Berhasil Diubah!', $schedule);
    }

    /**
     * destroy
     *
     * @param  mixed $id
     * @return void
     */
    public function destroy($id)
    {
        //find schedule by ID
        $schedule = Schedules::find($id);

        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'Data schedule tidak ditemukan',
            ], 404);
        }

        Storage::disk('public')->delete('schedules/' . $schedule->getRawOriginal('image'));

        //delete schedule
        $schedule->delete();

        //return response
        return new ScheduleResource(true, 'Data schedule Berhasil Dihapus!', null);
    }
}
