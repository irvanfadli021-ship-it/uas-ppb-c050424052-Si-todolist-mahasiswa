<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        $todos = $mahasiswa->todos()->get();

        $summary = [
            'belum_dikerjakan' => $todos->where('status', 'belum_dikerjakan')->count(),
            'sedang_dikerjakan' => $todos->where('status', 'sedang_dikerjakan')->count(),
            'selesai' => $todos->where('status', 'selesai')->count(),
        ];

        $upcomingTodos = $mahasiswa->todos()
            ->whereNotNull('deadline')
            ->orderBy('deadline')
            ->limit(5)
            ->get();

        return view('mahasiswa.dashboard', compact('summary', 'upcomingTodos'));
    }
}
