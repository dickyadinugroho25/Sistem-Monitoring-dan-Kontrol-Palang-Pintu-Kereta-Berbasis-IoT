<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'jadwal' => 'required|file|mimes:pdf|max:10240', // max 10 MB
        ], [
            'jadwal.required' => 'Pilih file PDF terlebih dahulu.',
            'jadwal.mimes'    => 'File harus berformat PDF.',
            'jadwal.max'      => 'Ukuran file maksimal 10 MB.',
        ]);

        try {
            $file = $request->file('jadwal');

            
            $file->move(public_path(), 'jadwal_kereta.pdf');

            return redirect()->route('dashboard')
                ->with('jadwal_success', 'Jadwal berhasil diperbarui: ' . $file->getClientOriginalName());

        } catch (\Exception $e) {

            return redirect()->route('dashboard')
                ->with('jadwal_error', 'Gagal upload: ' . $e->getMessage());
        }
    }
}