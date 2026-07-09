<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;

class UserController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with('user')->orderBy('nim')->get();

        return view('admin.users.index', compact('mahasiswas'));
    }
}
