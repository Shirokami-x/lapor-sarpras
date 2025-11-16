<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    /**
     * Serve an attachment stored on the public disk by its relative path.
     */
    public function show(Request $request, string $path)
    {
        $disk = Storage::disk('public');

        if (!$disk->exists($path)) {
            abort(404);
        }

        $stream = $disk->readStream($path);
        $mime = $disk->mimeType($path) ?? 'application/octet-stream';
        $size = $disk->size($path);
        $filename = basename($path);

        return response()->stream(function() use ($stream) {
            if ($stream) {
                fpassthru($stream);
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
        }, 200, [
            'Content-Type' => $mime,
            'Content-Length' => $size,
            'Content-Disposition' => 'inline; filename="' . addslashes($filename) . '"',
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }

    /**
     * Upload temporary attachment (AJAX).
     * Stores file in public/tmp and returns JSON with path and url.
     */
    public function uploadTemp(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:5120', // max 5 MB
        ]);

        $file = $request->file('file');
        // sanitize filename
        $base = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $base = preg_replace('/[^A-Za-z0-9\-_\.]/', '_', $base);
        $filename = time() . '_' . $base . '.' . $file->getClientOriginalExtension();

        // store in 'tmp' folder on public disk
        $path = $file->storeAs('tmp', $filename, 'public');

        return response()->json([
            'path' => $path,            // e.g. tmp/123_filename.jpg
            'url'  => Storage::url($path) // e.g. /storage/tmp/123_filename.jpg
        ]);
    }
}
