<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RespondentRecord;
use Illuminate\Support\Facades\Storage; // Tambahan wajib untuk S3

class AudioController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function upload(Request $request)
    {
        // 1. Validasi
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

            // 2. Format nama file
            $skor = $request->skor_fatigue;
            $label = strtolower($request->label_fatigue);
            $pekerjaan = strtolower(str_replace(' ', '', $request->pekerjaan));
            $waktu = strtolower($request->waktu_rekam);

            $fileName = "audio_{$skor}_{$label}_{$pekerjaan}_{$waktu}.wav";

            // 3. Simpan audio ke brankas Supabase S3
            $isUploaded = Storage::disk('s3')->put($fileName, file_get_contents($file), 'public');

            // JIKA GAGAL UPLOAD SUARA, STOP! Jangan simpan ke database
            if (!$isUploaded) {
                return response()->json(['error' => 'Gagal terhubung ke brankas S3!'], 500);
            }

            // 4. Jika suara SUKSES masuk brankas, baru simpan ke database
            RespondentRecord::create([
                'nama_responden' => $request->nama_responden,
                'pekerjaan'      => $request->pekerjaan,
                'waktu_rekam'    => $request->waktu_rekam,
                'skor_fatigue'   => $request->skor_fatigue,
                'label_fatigue'  => $request->label_fatigue,
                'file_audio'     => $fileName,
            ]);

            return response()->json(['message' => 'Data dan audio berhasil disimpan permanen ke Supabase!'], 200);
        }

        return response()->json(['error' => 'File audio gagal diterima server'], 400);
    }
}