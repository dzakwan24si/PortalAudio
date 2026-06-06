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

    public function upload(Request $request)
    {
        // 1. Validasi semua data yang dikirim dari form
        $request->validate([
            'nama_responden' => 'required|string|max:255',
            'pekerjaan'      => 'required|string',
            'waktu_rekam'    => 'required|in:pagi,siang,sore',
            'skor_fatigue'   => 'required|integer',
            'label_fatigue'  => 'required|in:low,medium,high',
            'audio_data'     => 'required|file',
        ]);

        if ($request->hasFile('audio_data')) {
            $file = $request->file('audio_data');

            // 2. Format variabel untuk nama file (huruf kecil, tanpa spasi)
            $skor = $request->skor_fatigue;
            $label = strtolower($request->label_fatigue);
            $pekerjaan = strtolower(str_replace(' ', '', $request->pekerjaan));
            $waktu = strtolower($request->waktu_rekam);

            // 3. Merangkai nama file sesuai standar Dosen: audio_score_label_occupation_recordtime.wav
            $fileName = "audio_{$skor}_{$label}_{$pekerjaan}_{$waktu}.wav";

            // 4. Simpan file audio ke folder public/uploads/audio
            $file->move(public_path('uploads/audio'), $fileName);

            // 5. Simpan seluruh rekam jejak ke database
            RespondentRecord::create([
                'nama_responden' => $request->nama_responden,
                'pekerjaan'      => $request->pekerjaan,
                'waktu_rekam'    => $request->waktu_rekam,
                'skor_fatigue'   => $request->skor_fatigue,
                'label_fatigue'  => $request->label_fatigue,
                'file_audio'     => $fileName,
            ]);

            return response()->json(['message' => 'Data dan audio berhasil disimpan secara standar!'], 200);
        }

        return response()->json(['error' => 'File audio gagal diterima server'], 400);
    }


}