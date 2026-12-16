<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function unduh(Dokumen $dokumen)
    {
        Gate::authorize('view', $dokumen);

        $ekstensi = pathinfo($dokumen->nama_file ?: $dokumen->path_file, PATHINFO_EXTENSION) ?: 'pdf';
        $namaUnduh = 'dokumen-' . $dokumen->id_dokumen . '.' . $ekstensi;

        if (! empty($dokumen->isi_file)) {
            $konten = base64_decode($dokumen->isi_file, true);
            abort_if($konten === false, 404);

            $mime = $dokumen->mime_type ?: ($ekstensi === 'pdf' ? 'application/pdf' : 'image/jpeg');

            return response($konten, 200, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="' . $namaUnduh . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        abort_unless(Storage::disk('local')->exists($dokumen->path_file), 404);

        return Storage::disk('local')->response(
            $dokumen->path_file,
            $namaUnduh,
            ['X-Content-Type-Options' => 'nosniff']
        );
    }
}