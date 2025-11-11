<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\user;

class usercontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = user::all();
        return view('layouts.user.index',compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('layouts.user.tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'alamat' => 'required',
            'password' => 'required',
        ], [
            'name.required' => 'tolong di isi',
            'email.required' => 'tolong di isi',
            'alamat.required' => 'tolong di isi',
            'password.required' => 'tolong di isi',
        ]);

        user::create([
            'name' => $request->name,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'password' => bcrypt($request->password),
        ]);

        return redirect('/user')->with('success', 'Pembeli berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = user::find($id);
        return view('layouts.user.edit', compact('user'));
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
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'alamat' => 'required',
            'password' => 'required',
        ], [
            'name.required' => 'tolong di isi',
            'email.required' => 'tolong di isi',
            'alamat.required' => 'tolong di isi',
            'password.required' => 'tolong di isi',
        ]);

        $user = user::find($id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'password' => bcrypt($request->password),
        ]);
        return redirect('/user')->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = user::find($id);
$user->delete();
return redirect('/user')->with(['success' =>'Data Berhasil Dihapus!' ]);
    }
}
