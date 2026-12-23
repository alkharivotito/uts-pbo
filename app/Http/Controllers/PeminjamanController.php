<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Buku;
use App\Models\Pinjam;
use App\Models\DetilPinjam;

class PeminjamanController extends Controller
{
    public function index()
    {
        return view('pinjam.pinjam');
    }

    public function aksiAutoComplete(Request $request)
    {
        $search = $request->search;
        if ($search == '') {
            $cari = DB::table('mahasiswas')->orderBy('nama', 'asc')->select('nama', 'nim')->limit(5)->get();
        } else {
            $cari = DB::table('mahasiswas')->orderBy('nama', 'asc')->select('nama', 'nim')
                ->where('nama', 'like', '%' . $search . '%')->limit(5)->get();
        }

        $response = [];
        foreach ($cari as $mhs) {
            $response[] = [
                'value' => $mhs->nim,
                'label' => $mhs->nama,
            ];
        }

        return response()->json($response);
    }

    public function getDataBuku(Request $request)
    {
        $search = $request->search;
        if ($search == '') {
            $buku = Buku::orderBy('judul_buku', 'asc')->select('kode_buku', 'judul_buku', 'jumlah')->limit(5)->get();
        } else {
            $buku = Buku::orderBy('judul_buku', 'asc')->select('kode_buku', 'judul_buku', 'jumlah')
                ->where('judul_buku', 'like', '%' . $search . '%')->limit(5)->get();
        }

        $response = [];
        foreach ($buku as $item) {
            $response[] = [
                'value'  => $item->kode_buku,
                'label'  => $item->judul_buku,
                'jumlah' => $item->jumlah,
            ];
        }

        return response()->json($response);
    }

    public function laporan()
    {
        $peminjaman = Pinjam::with(['mahasiswa', 'detil'])->orderBy('id', 'desc')->get();
        return view('pinjam.laporan', ['peminjaman' => $peminjaman]);
    }

    public function indexKembali()
    {
        return view('pinjam.kembali');
    }

    public function show($nim)
    {
        $judul = DetilPinjam::with('tampil', 'balik_detil')
            ->where('status', 1)
            ->whereRelation('balik_detil', 'nim', $nim)
            ->get();

        return response()->json($judul);
    }

    public function showKembali(Request $request)
    {
        $urutan     = $request->input('row', []);
        $checked    = $request->input('kembali', []);
        $id         = $request->input('id', []);
        $kode_buku  = $request->input('kode_buku', []);
        $jml_pinjam = $request->input('jml_pinjam', []);

        for ($i = 0; $i < count($urutan); $i++) {
            if (in_array($urutan[$i], $checked)) {
                DetilPinjam::where('id', $id[$i])->update(['status' => '2']);

                $buku = Buku::where('kode_buku', $kode_buku[$i])->first();
                if ($buku) {
                    $buku->update([
                        'jumlah' => $buku->jumlah + $jml_pinjam[$i]
                    ]);
                }
            }
        }

        return redirect('/kembali')->with('success', 'Buku berhasil dikembalikan!');
    }

    public function store(Request $request)
    {
        $pinjam = Pinjam::create([
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'nim'             => $request->nim,
            'pegawai_id'      => $request->pegawai_id,
        ]);

        $kode_buku  = $request->input('kode_buku', []);
        $jml_pinjam = $request->input('jml_pinjam', []);
        $status     = $request->input('status', []);
        $jumlah     = $request->input('sisa', []);

        for ($i = 0; $i < count($kode_buku); $i++) {
            if ($kode_buku[$i] != '') {
                $pinjam->detil()->attach($kode_buku[$i], [
                    'jml_pinjam' => $jml_pinjam[$i],
                    'status'     => $status[$i],
                ]);

                Buku::where('kode_buku', $kode_buku[$i])->update([
                    'jumlah' => $jumlah[$i],
                ]);
            }
        }

        return redirect('/peminjaman')->with('success', 'Transaksi peminjaman berhasil disimpan!');
    }
}