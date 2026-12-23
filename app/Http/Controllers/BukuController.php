<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BukuController extends Controller
{
    public function index()
    {
        $buku = DB::table('bukus')->get();
        return view('buku.buku', ['buku' => $buku]);
    }

    public function store(Request $request)
    {
        $messages = [
            'kode_buku.required' => 'Kode Buku wajib diisi',
            'kode_buku.integer' => 'Kode Buku harus berupa angka',
            'kode_buku.unique' => 'Kode Buku sudah ada',
            'judul_buku.required' => 'Judul Buku wajib diisi',
            'tahun_terbit.required' => 'Tahun Terbit wajib diisi',
            'tahun_terbit.integer' => 'Tahun Terbit harus berupa angka',
            'jumlah.required' => 'Jumlah wajib diisi',
            'jumlah.integer' => 'Jumlah harus berupa angka',
            'pengarang_id.required' => 'ID Pengarang wajib diisi',
            'pengarang_id.integer' => 'ID Pengarang harus berupa angka',
            'penerbit_id.required' => 'ID Penerbit wajib diisi',
            'penerbit_id.integer' => 'ID Penerbit harus berupa angka',
            'rak_kode_rak.required' => 'Kode Rak wajib diisi',
            'rak_kode_rak.integer' => 'Kode Rak harus berupa angka',
        ];

        $validator = Validator::make($request->all(), [
            'kode_buku' => 'required|integer|unique:bukus',
            'judul_buku' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'jumlah' => 'required|integer|min:0',
            'pengarang_id' => 'required|integer|min:0',
            'penerbit_id' => 'required|integer|min:0',
            'rak_kode_rak' => 'required|integer|min:0',
        ], $messages);

        if ($validator->passes()) {
            DB::table('bukus')->insert([
                'kode_buku' => $request->kode_buku,
                'judul_buku' => $request->judul_buku,
                'tahun_terbit' => $request->tahun_terbit,
                'jumlah' => $request->jumlah,
                'pengarang_id' => $request->pengarang_id,
                'penerbit_id' => $request->penerbit_id,
                'rak_kode_rak' => $request->rak_kode_rak,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['success' => 'Data buku berhasil ditambahkan.']);
        }

        return response()->json(['error' => $validator->errors()->all()], 422);
    }

    public function edit($id)
    {
        $buku = DB::table('bukus')->where('id', $id)->first();
        return response()->json(['data' => $buku]);
    }

    public function update(Request $request)
    {
        $messages = [
            'kode_buku.required' => 'Kode Buku wajib diisi',
            'kode_buku.integer' => 'Kode Buku harus berupa angka',
            'kode_buku.unique' => 'Kode Buku sudah ada',
            'judul_buku.required' => 'Judul Buku wajib diisi',
            'tahun_terbit.required' => 'Tahun Terbit wajib diisi',
            'tahun_terbit.integer' => 'Tahun Terbit harus berupa angka',
            'jumlah.required' => 'Jumlah wajib diisi',
            'jumlah.integer' => 'Jumlah harus berupa angka',
            'pengarang_id.required' => 'ID Pengarang wajib diisi',
            'pengarang_id.integer' => 'ID Pengarang harus berupa angka',
            'penerbit_id.required' => 'ID Penerbit wajib diisi',
            'penerbit_id.integer' => 'ID Penerbit harus berupa angka',
            'rak_kode_rak.required' => 'Kode Rak wajib diisi',
            'rak_kode_rak.integer' => 'Kode Rak harus berupa angka',
        ];

        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'kode_buku' => 'required|integer|unique:bukus,kode_buku,' . $request->id,
            'judul_buku' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'jumlah' => 'required|integer|min:0',
            'pengarang_id' => 'required|integer|min:0',
            'penerbit_id' => 'required|integer|min:0',
            'rak_kode_rak' => 'required|integer|min:0',
        ], $messages);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->all()], 422);
        }

        try {
            $ubah = DB::table('bukus')->where('id', $request->id)->update([
                'kode_buku' => $request->kode_buku,
                'judul_buku' => $request->judul_buku,
                'tahun_terbit' => $request->tahun_terbit,
                'jumlah' => $request->jumlah,
                'pengarang_id' => $request->pengarang_id,
                'penerbit_id' => $request->penerbit_id,
                'rak_kode_rak' => $request->rak_kode_rak,
                'updated_at' => now(),
            ]);

            return response()->json(['data' => $ubah], 200);
        } catch (Exception $e) {
            return response()->json(['error' => [$e->getMessage()]], 500);
        }
    }

    public function destroy($id)
    {
        $hapus = DB::table('bukus')->where('id', $id)->delete();
        return response()->json(['data' => $hapus], 200);
    }
}