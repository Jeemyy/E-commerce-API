<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = User::with('roles');
        if ($search = $request->query('search')) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%"));
        }
        if ($role = $request->query('role')) {
            $q->whereHas('roles', fn ($w) => $w->where('name', $role));
        }
        return response()->json([
            'success' => true,
            'message' => 'OK',
            'data'    => UserResource::collection($q->latest()->paginate(20))->response()->getData(true),
        ]);
    }

    public function show(User $user)
    {
        return $this->success(new UserResource($user->load('roles','addresses')));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'      => ['sometimes','string','max:255'],
            'is_active' => ['boolean'],
            'role'      => ['nullable','in:admin,vendor,customer'],
        ]);
        if (isset($data['name']) || array_key_exists('is_active', $data)) {
            $user->update(array_intersect_key($data, ['name' => true, 'is_active' => true]));
        }
        if (! empty($data['role'])) {
            $user->roles()->detach();
            $user->assignRole($data['role']);
        }
        return $this->success(new UserResource($user->fresh('roles')), 'User updated');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return $this->success(null, 'User deleted');
    }
}
