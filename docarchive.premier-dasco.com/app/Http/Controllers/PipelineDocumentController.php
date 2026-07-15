<?php

namespace App\Http\Controllers;

use App\Models\Pipeline;
use App\Models\PipelineDocument;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PipelineDocumentController extends Controller
{
    /**
     * Upload dokumen baru untuk pipeline.
     */
    public function store(Request $request, Pipeline $pipeline): RedirectResponse
    {
        // Hanya admin yang bisa upload
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Aksi ini hanya bisa dilakukan oleh admin.');
        }

        $request->validate([
            'fase'    => 'required|string|in:Proposal,Meeting,Ongoing,Done,Lainnya',
            'judul'   => 'required|string|max:255',
            'catatan' => 'nullable|string|max:1000',
            'file'    => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,zip,rar|max:10240',
        ], [
            'fase.required'  => 'Fase wajib dipilih.',
            'judul.required' => 'Judul dokumen wajib diisi.',
            'file.required'  => 'File wajib diupload.',
            'file.mimes'     => 'Format tidak didukung. Gunakan PDF, Word, Excel, PPT, gambar, atau ZIP.',
            'file.max'       => 'Ukuran file maksimal 10 MB.',
        ]);

        $file         = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $size         = $file->getSize();
        $storedPath   = $file->storeAs(
            'pipeline-docs/' . $pipeline->id,
            time() . '_' . $originalName,
            'local'
        );

        PipelineDocument::create([
            'pipeline_id' => $pipeline->id,
            'fase'        => $request->fase,
            'judul'       => $request->judul,
            'catatan'     => $request->catatan ?: null,
            'file_path'   => $storedPath,
            'file_name'   => $originalName,
            'file_size'   => $size,
            'uploaded_by' => auth()->id(),
        ]);

        ActivityLog::record('uploaded', 'document', $request->judul, 
            'Document "' . $request->judul . '" uploaded to pipeline "' . $pipeline->pekerjaan . '".');

        return redirect()
            ->route('pipeline.docs', $pipeline->id)
            ->with('success', 'Dokumen berhasil diupload.');
    }

    /**
     * Download dokumen pipeline secara aman (private storage).
     */
    public function download(Pipeline $pipeline, PipelineDocument $doc): StreamedResponse
    {
        abort_if($doc->pipeline_id !== $pipeline->id, 404);

        if (! Storage::disk('local')->exists($doc->file_path)) {
            abort(404, 'File tidak ditemukan di server.');
        }

        ActivityLog::record('downloaded', 'document', $doc->judul,
            'Document "' . $doc->judul . '" downloaded from pipeline "' . $pipeline->pekerjaan . '".');

        return Storage::disk('local')->download($doc->file_path, $doc->file_name);
    }

    /**
     * Hapus dokumen pipeline.
     */
    public function destroy(Pipeline $pipeline, PipelineDocument $doc): RedirectResponse
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Aksi ini hanya bisa dilakukan oleh admin.');
        }

        abort_if($doc->pipeline_id !== $pipeline->id, 403);

        if (Storage::disk('local')->exists($doc->file_path)) {
            Storage::disk('local')->delete($doc->file_path);
        }

        $doc->delete();

        ActivityLog::record('deleted', 'document', $doc->judul,
            'Document "' . $doc->judul . '" deleted from pipeline "' . $pipeline->pekerjaan . '".');

        return redirect()
            ->route('pipeline.docs', $pipeline->id)
            ->with('success', 'Dokumen berhasil dihapus.');
    }
}
