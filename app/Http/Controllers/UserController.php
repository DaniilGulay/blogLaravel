<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Routing\Controller;
use App\Http\Requests\UserAdminRequest;
use App\Http\Requests\UserUpdateRequest;

class UserController extends Controller
{
    public function user()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(UserAdminRequest $request)
    {
        $data = $request->validated();
        User::firstOrcreate($data);
        return redirect()->route('admin.categories.index');
    }

    public function show(User $user)
    {
        return view('admin.user.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.user.edit', compact('user'));

    }

    public function update(UserUpdateRequest $request, User $user)
    {
        $token = $request->session()->token();
        $token = csrf_token();

        $data = $request->validated();
        $user->update($data);
        return view('admin.user.show', compact('user'));
    }

    public function delete( $post)
    {
        $post->delete();
        return redirect()->route('admin.user.index');
    }
}
