<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MahasiswasExport;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class MahasiswaController extends Controller
{
    // 🔍 Tampilkan daftar mahasiswa + pencarian + pagination
    public function index(Request $request)
    {
        $query = Mahasiswa::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($qry) use ($q) {
                $qry->where('nama', 'like', "%{$q}%")
                    ->orWhere('nim', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $perPage = $request->get('per_page', 10);
        $mahasiswas = $query->orderBy('created_at', 'desc')
                            ->paginate($perPage)
                            ->appends($request->except('page'));

        return view('mahasiswa.index', compact('mahasiswas'));
    }

    // 📋 Form tambah data
    public function create()
    {
        return view('mahasiswa.create');
    }

    // 💾 Simpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:mahasiswas,nim',
            'email' => 'required|email|unique:mahasiswas,email',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    // ✏️ Form edit data
public function edit($id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);
    return view('mahasiswa.edit', compact('mahasiswa'));
}


    // 🔁 Update data
    public function update(Request $request, $id)
    {
        $mhs = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:mahasiswas,nim,' . $id,
            'email' => 'required|email|unique:mahasiswas,email,' . $id,
        ]);

        $mhs->update($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil diperbarui.');
    }

    // 🗑️ Hapus data
    public function destroy($id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        $mhs->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus.');
    }

    // 📤 Export ke Excel
    public function exportExcel(Request $request)
    {
        $fileName = 'mahasiswa_export_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new MahasiswasExport($request->q ?? null), $fileName);
    }

    // 📄 Export ke PDF
    public function exportPdf(Request $request)
    {
        $q = $request->q ?? null;
        $query = Mahasiswa::query();

        if ($q) {
            $query->where(function($qry) use ($q) {
                $qry->where('nama', 'like', "%{$q}%")
                    ->orWhere('nim', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $mahasiswas = $query->orderBy('created_at', 'desc')->get();

        $pdf = \PDF::loadView('mahasiswa.pdf', compact('mahasiswas'))
                   ->setPaper('a4', 'portrait');

        $fileName = 'mahasiswa_export_' . now()->format('Ymd_His') . '.pdf';
        return $pdf->download($fileName);
    }
}
