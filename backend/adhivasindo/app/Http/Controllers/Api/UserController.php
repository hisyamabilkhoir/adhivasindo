<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Resources\UserResource;
use App\Models\User;
//import facade Validator
use Illuminate\Support\Facades\Validator;

//import facade Storage
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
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
        $role = $request->input('role'); // ambil role dari query
        $perPage = $request->input('per_page', 5);

        // query dasar + eager load user & class
        $query = User::orderBy('name', 'asc');

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        }

        // filter role
        if ($role) {
            $query->where('role', $role);
        }

        $user = $query->latest()->paginate($perPage);

        $user->appends($request->all());

        return new UserResource(true, 'List Data user', $user);
    }
}
