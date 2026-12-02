<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentDownloadController extends Controller
{
    public function __invoke(Request $request, Publication $publication): BinaryFileResponse
    {
        abort_unless(
            $publication->document_path && Storage::disk('local')->exists($publication->document_path),
            404,
            'Dokumen lampiran belum tersedia untuk publikasi ini.'
        );

        $extension = pathinfo($publication->document_path, PATHINFO_EXTENSION);

        return response()->download(
            Storage::disk('local')->path($publication->document_path),
            $publication->slug.'.'.$extension
        );
    }

    public function preview(Request $request, Publication $publication): BinaryFileResponse
    {
        abort_unless(
            $publication->document_path && Storage::disk('local')->exists($publication->document_path),
            404,
            'Dokumen lampiran belum tersedia untuk pratinjau.'
        );

        return response()->file(
            Storage::disk('local')->path($publication->document_path)
        );
    }
}
