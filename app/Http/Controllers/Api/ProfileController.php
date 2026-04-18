<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return $this->success(new UserResource($request->user()->load('roles')));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'   => ['sometimes','string','max:255'],
            'phone'  => ['nullable','string','max:30'],
            'avatar' => ['nullable','string','max:255'],
        ]);
        $user = $request->user();
        $user->update($data);
        return $this->success(new UserResource($user->fresh('roles')), 'Profile updated');
    }
}
