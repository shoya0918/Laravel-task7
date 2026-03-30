<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    public function edit(Request $request)
    {
        $user = Auth::user();
        return view('user.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'profile_img' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('profile_img')) {
            $path = $request->file('profile_img')->store('profile_images', 'public');
            $user->profile_img = $path;
        }

        $user->update([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'profile_img' => $user->profile_img,
        ]);

        return redirect()->route('posts.index');
    }
}
