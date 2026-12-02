<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentDownloadController extends Controller
{
    public function __invoke(Request $request, Publication $publication): StreamedResponse
    {
        abort_unless(
            $publication->document_path && Storage::disk('local')->exists($publication->document_path),
            404,
            'Dokumen lampiran belum tersedia untuk publikasi ini.'
        );

        return Storage::disk('local')->download(
            $publication->document_path,
            $publication->slug.'.'.pathinfo($publication->document_path, PATHINFO_EXTENSION)
        );
    }
}
