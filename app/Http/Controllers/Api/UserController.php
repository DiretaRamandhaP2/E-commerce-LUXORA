<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    // public function show(Request $request)
    // {
    //     $query = User::with('roles');

    //     // Filters
    //     if ($request->has('name')) {
    //         $query->where('name', 'LIKE', '%' . $request->name . '%');
    //     }
    //     if ($request->has('username')) {
    //         $query->where('username', 'LIKE', '%' . $request->username . '%');
    //     }
    //     if ($request->has('email')) {
    //         $query->where('email', 'LIKE', '%' . $request->email . '%');
    //     }
    //     if ($request->has('role')) {
    //         $query->whereHas('roles', function ($q) use ($request) {
    //             $q->where('roles', $request->role);
    //         });
    //     }
    //     if ($request->has('gender')) {
    //         $query->where('gender', $request->gender);
    //     }

    //     // Sorting
    //     $sort = $request->get('sort', 'created_at');
    //     $direction = $request->get('direction', 'asc');
    //     $query->orderBy($sort, $direction);

    //     // Pagination
    //     $perPage = $request->get('per_page', 10);
    //     $users = $query->paginate($perPage);

    //     // Format Data
    //     $data = $users->map(function ($user) {
    //         return [
    //             'id' => $user->id,
    //             'name' => $user->name,
    //             'username' => $user->username,
    //             'gender' => $user->gender,
    //             'birth' => $user->date_of_birth,
    //             'address' => $user->address,
    //             'no_phone' => $user->no_phone,
    //             'role' => $user->roles ? [
    //                 'roleId' => $user->roles->id,
    //                 'role' => $user->roles->roles,
    //             ] : null,
    //         ];
    //     });

    //     return response()->json([
    //         'status' => 'Show User Success',
    //         'filters' => [
    //             'name' => $request->get('name'),
    //             'username' => $request->get('username'),
    //             'email' => $request->get('email'),
    //             'gender' => $request->get('gender'),
    //             'role' => $request->get('role'),
    //         ],
    //         'sorting' => [
    //             'sort_by' => $sort,
    //             'direction' => $direction,
    //         ],
    //         'pagination' => [
    //             'current_page' => $users->currentPage(),
    //             'per_page' => $users->perPage(),
    //             'total' => $users->total(),
    //             'last_page' => $users->lastPage(),
    //         ],
    //         'data' => $data,
    //     ], 200);
    // }


    // public function create(Request $request)
    // {
    //     $validate = Validator::make(
    //         $request->all(),
    //         [
    //             'name' => 'required|string|max:255',
    //             'username' => 'required|string|max:255|unique:users,username',
    //             'email' => 'required|email|unique:users,email',
    //             'gender' => 'required|in:pria,wanita',
    //             'no_phone' => 'required|numeric',
    //             'role' => 'required|in:buyer,seller,admin',
    //             'address' => 'required|string',
    //             'date_of_birth' => 'required|',
    //             'password' => ['required', 'confirmed', Password::min(6)->numbers()],
    //         ],
    //         [
    //             'password.required' => 'Password harus di isi',
    //             'password.confirmed' => 'Konfirmasi password tidak cocok',
    //         ]
    //     );

    //     if ($validate->fails()) {
    //         return response()->json(['Errors' => $validate->errors()], 422);
    //     }

    //     $user = new User();
    //     $user->name = $request->name;
    //     $user->username = $request->username;
    //     $user->email = $request->email;
    //     $user->gender = $request->gender;
    //     $user->no_phone = $request->no_phone;
    //     $user->address = $request->address;
    //     $user->date_of_birth = $request->date_of_birth;
    //     $user->password = Hash::make($request->password);
    //     $user->save();

    //     $role = new Role();
    //     $role->roles = $request->role;
    //     $role->user_id = $user->id;
    //     $role->save();

    //     $data = [$user, $role];

    //     return response()->json(
    //         [
    //             'status' => 'success created user',
    //             'data' => $data,
    //         ],
    //         200
    //     );
    // }

    // public function edit(Request $request)
    // {
    //     $validate = Validator::make(
    //         $request->all(),
    //         [
    //             'name' => 'required|string|max:255',
    //             'username' => 'required|string|max:255|unique:users,username,'.$request->id,
    //             'email' => 'required|email|unique:users,email,'.$request->id,
    //             'gender' => 'required|in:pria,wanita',
    //             'no_phone' => 'required|numeric',
    //             'role' => 'required|in:buyer,seller,admin',
    //             'address' => 'required|string',
    //             'date_of_birth' => 'required|',
    //             'password' => ['required', 'confirmed', Password::min(6)->numbers()],
    //         ],
    //         [
    //             'password.required' => 'password hapus di isi',
    //             'password.confirmed' => 'konfirmasi password tidak cocok',
    //         ]
    //     );

    //     if ($validate->fails()) {
    //         return response()->json(['Errors' => $validate->errors()], 422);
    //     }

    //     $user = User::findOrFail($request->id);

    //     $user->update([
    //         'name' => $request->name,
    //         'username' => $request->username,
    //         'email' => $request->email,
    //         'gender' => $request->gender,
    //         'no_phone' => $request->no_phone,
    //         'address' => $request->address,
    //         'date_of_birth' => $request->date_of_birth,
    //         'password' => $request->filled('password') ? bcrypt($request->password) : $user->password,
    //     ]);

    //     // Update Role
    //     $role = \App\Models\Role::updateOrCreate(
    //         ['user_id' => $user->id],
    //         ['roles' => $request->role]
    //     );

    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'User updated successfully',
    //         'data' => [
    //             'user' => $user,
    //             'role' => $role
    //         ],
    //     ], 200);
    // }
}
