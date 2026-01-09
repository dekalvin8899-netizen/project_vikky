<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function index(Request $request)
    {
        $search = $request->input('search');

        $admin = User::query()
        ->with('karyawan')
        ->join('karyawan', 'users.id_karyawan', '=', 'karyawan.id')
        ->select('users.id','karyawan.nik','karyawan.nama','users.email')
        ->when($search, function ($query, $search) {
            $query->where('karyawan.nama', 'like', '%' . $search . '%');
        })
        ->orderBy('karyawan.nama', 'asc')
        
        ->paginate(10)
        ->withQueryString(); 

        return view('admin.admin-index', compact('admin', 'search'));

    }

    public function create()
    {
        return view('admin.admin-create');

    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'id_karyawan' => 'required|numeric|exists:karyawan,id|unique:users,id_karyawan',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:3|confirmed',
        ]);

        User::create($validasi);

        return redirect()->route('admin.index')->with('success', 'Data Admin berhasil ditambahkan.');

    }

    public function edit(User $admin)
    {
        return view('admin.admin-edit',compact('admin'));
    }

    public function update(Request $request , User $admin)
    {
        $validasi = $request->validate([
            'email' => 'required|email|unique:users,email,'. $admin->id,
            'password' => 'required|min:3|confirmed',
        ]);

        $admin->update([
            'email' => $validasi['email'],
            'password' => $validasi['password']
        ]);

        return redirect()->route('admin.index')->with('success', 'Data Admin berhasil diedit.');

    }

    public function destroy(User $admin)
    {
        $admin->delete();
        return redirect()->route('admin.index')->with('success', 'Data Admin berhasil dihapus.');
    }

}
