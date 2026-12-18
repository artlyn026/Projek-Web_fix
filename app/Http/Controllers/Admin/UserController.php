<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    public function create() {
        return view('admin.user.create');
    }

    public function store(Request $r) {
        User::create([
            'username'=>$r->username,
            'nama_lengkap'=>$r->nama_lengkap,
            'password'=>bcrypt($r->password),
            'role'=>$r->role,
            'status'=>'aktif'
        ]);
        return redirect()->route('user.index');
    }

    public function edit(User $user) {
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $r, User $user){
        // 1. Siapkan data yang akan diupdate (selain password)
        $data = [
            'username'     => $r->username,
            'nama_lengkap' => $r->nama_lengkap,
            'role'         => $r->role,
            'status'       => $r->status,
        ];

        // 2. Cek apakah Admin mengisi password baru?
        if ($r->filled('password')) {
            // Jika diisi, enkripsi password baru dan masukkan ke data update
            $data['password'] = bcrypt($r->password);
        }

        // 3. Lakukan Update ke Database
        $user->update($data);

        return redirect()->route('user.index');
    }

    public function destroy(User $user) {
        $user->delete();
        return back();
    }
}
