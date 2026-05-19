<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RespondentRecord; // Memanggil model yang kita buat tadi

class AudioController extends Controller
{
    // Menampilkan halaman web perekam
    public function index()
    {
        return view('welcome');
    }

    // Memproses data suara yang dikirim
    public function store(Request $request)
    {
        // Pastikan ada file audio yang dikirim
        if ($request->hasFile('audio_data')) {
            $file = $request->file('audio_data');
            $nama_responden = $request->input('name');
            $kondisi = $request->input('condition');

            // Membuat nama file yang unik (Contoh: 167890123_Budi_lelah.wav)
            $nama_bersih = preg_replace('/\s+/', '_', $nama_responden); // ganti spasi jadi underscore
            $filename = time() . '_' . $nama_bersih . '_' . $kondisi . '.wav';

            // Pindahkan file audio ke folder 'public/uploads/audio' di dalam project Laravel-mu
            $file->move(public_path('uploads/audio'), $filename);

            // Simpan data ke Database
            RespondentRecord::create([
                'nama_responden' => $nama_responden,
                'kondisi' => $kondisi,
                'file_audio' => $filename
            ]);

            return response()->json(['status' => 'success', 'message' => 'Data berhasil disimpan!']);
        }

        return response()->json(['status' => 'error', 'message' => 'File audio tidak ditemukan.'], 400);
    }
}