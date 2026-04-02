<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $query = Materi::query();

        // FITUR PENCARIAN YANG BENAR (WAJIB JALAN)
        if ($request->has('q') && trim($request->q) != '') {
            $search = trim($request->q);
            
            // Mencari di Judul ATAU Isi ATAU Kategori
            $query->where(function($qBuilder) use ($search) {
                $qBuilder->where('judul', 'like', '%' . $search . '%')
                         ->orWhere('isi', 'like', '%' . $search . '%')
                         ->orWhere('kategori', 'like', '%' . $search . '%');
            });
        }

        // Ambil hasil yang sudah di-filter (Diurutkan dari yang paling awal dibuat)
        $materis = $query->orderBy('id', 'asc')->get();

        return view('pages.materi', compact('materis'));
    }
}