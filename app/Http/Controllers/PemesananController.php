<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    // Menampilkan semua data pemesanan
    public function index()
    {
        $pemesanan = Pemesanan::all();
        return view('table', compact('pemesanan'));
    }

    public function create()
    {
        return view('form'); 
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Nama_Pemesanan'      => 'required|string|max:255',
            'Jenis_Kelamin'       => 'required|in:Laki-laki,Perempuan',
            'Nomor_Identitas'     => 'required|string|max:50',
            'Tipe_Kamar'          => 'required|string|max:100',
            'Harga'               => 'required|numeric',
            'Tanggal_Pesan'       => 'required|date',
            'Durasi_Menginap'     => 'required|integer|min:1',
            'Termasuk_Breakfeast' => 'nullable|boolean', 
            'Total_Bayar'         => 'required|numeric',
        ]);

        $validated['Discount'] = $validated['Durasi_Menginap'] > 3 ? 10 : 0;

        Pemesanan::create($validated);

        return redirect()->route('pemesanan.index')->with('success', 'Data pemesanan berhasil disimpan!');
    }

    // Menampilkan detail 1 data
    public function show($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);
        return response()->json($pemesanan);
    }

    // Mengupdate data
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'Nama_Pemesanan'      => 'required|string|max:255',
            'Jenis_Kelamin'       => 'required|in:Laki-laki,Perempuan',
            'Nomor_Identitas'     => 'required|string|max:50',
            'Tipe_Kamar'          => 'required|string|max:100',
            'Harga'               => 'required|numeric',
            'Tanggal_Pesan'       => 'required|date',
            'Durasi_Menginap'     => 'required|integer|min:1',
            'Termasuk_Breakfeast' => 'nullable|boolean',
            'Total_Bayar'         => 'required|numeric',
        ]);

        $validated['Discount'] = $validated['Durasi_Menginap'] > 3 ? 10 : 0;

        $pemesanan = Pemesanan::findOrFail($id);
        $pemesanan->update($validated);

        return redirect()->route('pemesanan.index')
            ->with('success', 'Data berhasil diupdate!');
    }

    // Menghapus data
    public function destroy($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);
        $pemesanan->delete();

        return response()->json([
            'message' => 'Data pemesanan berhasil dihapus'
        ]);
    }
}
