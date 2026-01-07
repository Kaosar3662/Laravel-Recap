<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Signup;
use Illuminate\Support\Facades\Storage;

class SignupController
{
    public function create()
    {
        return view('signup');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:signups,email',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $validated['image'] = $path;
        }

        Signup::create($validated);

        return redirect('/signup')->with('success', 'Signup successful!');
    }

    public function index()
    {
        $signups = Signup::orderBy('created_at', 'desc')->get();
        return view('home', compact('signups'));
    }
}
