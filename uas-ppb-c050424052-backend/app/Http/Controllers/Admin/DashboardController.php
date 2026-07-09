<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Todo;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $statusCounts = Todo::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $kategoriCounts = Kategori::withCount('todos')->orderBy('nama_kategori')->get();

        return view('admin.dashboard', compact('statusCounts', 'kategoriCounts'));
    }
}
