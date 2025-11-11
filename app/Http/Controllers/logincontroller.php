<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class logincontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showLogin()
{
    if (Auth::check()) {
        return redirect('/');
    } else {
        return view('home.login');
    }
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function actionLogin(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ], [
        'email.required' => 'Email tidak boleh kosong',
        'email.email' => 'Format email tidak valid',
        'password.required' => 'Password tidak boleh kosong',
    ]);

    $data = [
        'email'    => $request->email,
        'password' => $request->password,
    ];

    if (Auth::attempt($data)) {
        return redirect('/')->with(['success' => 'Login Berhasil']);
    } else {
        return redirect('/login')->with(['error' => 'Email atau Password salah !!!']);
    }
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function actionlogout()
{
    Auth::logout();
    return redirect('/login')->with(['success' => 'Anda Berhasil Logout']);
}

}
