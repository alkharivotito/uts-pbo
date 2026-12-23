<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengarang;

class PengarangController extends Controller
{
    public function index()
    {
        $pengarang = Pengarang::all();
        return view('pengarang.index', ['post' => $pengarang]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'kebangsaan' => 'nullable|string|max:100',
            'biodata'    => 'nullable|string',
        ]);

        // Cek apakah nama sudah ada agar tidak duplikat menggunakan firstOrCreate
        $pengarang = Pengarang::firstOrCreate(
            ['nama' => trim($request->nama)],
            [
                'kebangsaan' => $request->kebangsaan,
                'biodata'    => $request->biodata,
            ]
        );

        // Jika data ternyata sudah ada sebelumnya (bukan baru dibuat)
        if (!$pengarang->wasRecentlyCreated) {
            return response()->json([
                'error' => ['Nama pengarang sudah ada di database!']
            ], 422);
        }

        return response()->json(['success' => 'Data pengarang berhasil ditambahkan.']);
    }

    public function edit($id)
    {
        $pengarang = Pengarang::find($id);
        return response()->json(['data' => $pengarang]);
    }

    public function update(Request $request, Pengarang $pengarang)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:255|unique:pengarangs,nama,' . $pengarang->id,
            'kebangsaan' => 'nullable|string|max:100',
            'biodata'    => 'nullable|string',
        ]);

        $pengarang->update($validated);

        return response()->json([
            'success' => 'Data pengarang berhasil diperbarui.'
        ]);
    }

    public function destroy(Pengarang $pengarang)
    {
        $pengarang->delete();

        return response()->json([
            'success' => 'Data pengarang berhasil dihapus.'
        ]);
    }
}