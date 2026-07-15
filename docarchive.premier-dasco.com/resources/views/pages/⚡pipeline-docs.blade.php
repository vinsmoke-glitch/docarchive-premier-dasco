<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Pipeline;
use App\Models\PipelineDocument;
use Illuminate\Support\Facades\Storage;

new #[Title('Document Trail')] class extends Component {

    // ── Route model binding ─────────────────────
    public int $pipelineId;

    // ── Upload form toggle ──────────────────────
    public bool $uploading = false;

    public function mount(Pipeline $pipeline): void
    {
        $this->pipelineId = $pipeline->id;
    }

    // ── Computed properties ─────────────────────

    public function getPipelineProperty(): Pipeline
    {
        return Pipeline::findOrFail($this->pipelineId);
    }

    public function getDocsGroupedProperty(): array
    {
        $faseOrder = ['Proposal', 'Meeting', 'Ongoing', 'Done', 'Lainnya'];

        $all = PipelineDocument::where('pipeline_id', $this->pipelineId)
            ->with('uploader')
            ->orderBy('created_at')
            ->get()
            ->groupBy('fase');

        $result = [];
        foreach ($faseOrder as $fase) {
            if ($all->has($fase)) {
                $result[$fase] = $all[$fase];
            }
        }
        foreach ($all as $fase => $items) {
            if (! isset($result[$fase])) {
                $result[$fase] = $items;
            }
        }

        return $result;
    }

    // ── Delete (tetap di Livewire, tidak perlu reload halaman penuh) ───

    public function deleteDoc(int $docId): void
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $doc = PipelineDocument::findOrFail($docId);
        abort_if($doc->pipeline_id !== $this->pipelineId, 403);

        if (Storage::disk('local')->exists($doc->file_path)) {
            Storage::disk('local')->delete($doc->file_path);
        }

        $doc->delete();
        session()->flash('success', 'Dokumen berhasil dihapus.');
    }

};

?>

<div>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg" style="background:#fff; border-bottom:1px solid #eee; padding:12px 0;">
        <div class="container">
            <a class="navbar-brand" wire:navigate href="{{ route('home') }}">
                <img src="{{ asset('asset/images/logoo.png') }}" alt="logo" style="height:36px;">
            </a>
            <div class="d-flex align-items-center gap-2">
                <a wire:navigate href="{{ route('pipeline') }}"
                   class="btn btn-outline-dark btn-sm rounded-pill px-3">
                    ← Pipeline
                </a>
            </div>
        </div>
    </nav>

    <section class="container py-5">

        {{-- FLASH MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- PIPELINE INFO HEADER --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4"
             style="background:linear-gradient(135deg,#2c3e50,#34495e); color:#fff;">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            @if ($this->pipeline->is_hot_prospect)
                                <span style="font-size:1.3rem;">🔥</span>
                            @endif
                            <h4 class="fw-bold mb-0">{{ $this->pipeline->pekerjaan }}</h4>
                        </div>
                        <div class="text-white-50 small mb-3">{{ $this->pipeline->pemberi_kerja }}</div>
                        <div class="d-flex flex-wrap gap-2">
                            @php
                                $sc = match($this->pipeline->status) {
                                    'Proposal' => '#6c757d',
                                    'Meeting'  => '#0dcaf0',
                                    'Pending'  => '#ffc107',
                                    'Progress' => '#0d6efd',
                                    'Done'     => '#198754',
                                    default    => '#6c757d',
                                };
                            @endphp
                            <span class="badge px-3 py-2" style="background:{{ $sc }};">
                                {{ $this->pipeline->status }}
                            </span>
                            <span class="badge bg-light text-dark px-3 py-2">
                                {{ $this->pipeline->jenis_pekerjaan }}
                            </span>
                            @if ($this->pipeline->nilai_pekerjaan)
                                <span class="badge px-3 py-2" style="background:rgba(255,255,255,0.15);">
                                    {{ $this->pipeline->nilai_rupiah }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="text-end text-white-50 small">
                        <div>PIC: <strong class="text-white">{{ $this->pipeline->pic }}</strong></div>
                        @if ($this->pipeline->tanggal_selesai)
                            <div>Deadline:
                                <strong class="text-white">
                                    {{ $this->pipeline->tanggal_selesai->format('d M Y') }}
                                </strong>
                            </div>
                        @endif
                        <div class="mt-2">
                            <span class="badge" style="background:rgba(255,255,255,0.1); font-size:11px;">
                                {{ $this->docsGrouped
                                    ? array_sum(array_map(fn($d) => count($d), $this->docsGrouped))
                                    : 0 }}
                                dokumen
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOMBOL UPLOAD (admin only) --}}
        @if (auth()->user()->isAdmin())
            @if (! $uploading)
                <div class="mb-4">
                    <button wire:click="$set('uploading', true)" class="btn btn-golden px-4">
                        <i class="bi bi-upload me-2"></i> Upload Dokumen
                    </button>
                </div>
            @endif

            {{-- FORM UPLOAD — pakai HTML form biasa (bukan Livewire file upload) --}}
            @if ($uploading)
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 text-muted">Upload Dokumen Baru</h6>

                        <form action="{{ route('pipeline.docs.upload', $this->pipelineId) }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3">

                                <div class="col-md-4">
                                    <label class="form-label">
                                        Fase <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('fase') is-invalid @enderror"
                                            name="fase">
                                        @foreach (['Proposal','Meeting','Ongoing','Done','Lainnya'] as $opt)
                                            <option value="{{ $opt }}"
                                                {{ old('fase', 'Proposal') === $opt ? 'selected' : '' }}>
                                                {{ $opt }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('fase')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label">
                                        Judul Dokumen <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           name="judul"
                                           value="{{ old('judul') }}"
                                           class="form-control @error('judul') is-invalid @enderror"
                                           placeholder="Contoh: MoM Meeting 1, Surat Penawaran, BAST Final">
                                    @error('judul')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label">
                                        Catatan
                                        <span class="text-muted small">(opsional)</span>
                                    </label>
                                    <input type="text"
                                           name="catatan"
                                           value="{{ old('catatan') }}"
                                           class="form-control @error('catatan') is-invalid @enderror"
                                           placeholder="Keterangan singkat dokumen ini">
                                    @error('catatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        File <span class="text-danger">*</span>
                                    </label>
                                    <input type="file"
                                           name="file"
                                           class="form-control @error('file') is-invalid @enderror"
                                           accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.zip,.rar">
                                    <div class="form-text">
                                        PDF, Word, Excel, PPT, Gambar, ZIP — maks. 10 MB
                                    </div>
                                    @error('file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 d-flex gap-2">
                                    <button type="submit" class="btn btn-golden px-4">
                                        <i class="bi bi-upload me-1"></i> Upload
                                    </button>
                                    <button type="button"
                                            wire:click="$set('uploading', false)"
                                            class="btn btn-outline-secondary px-4">
                                        Batal
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endif

        {{-- DOCUMENT TRAIL --}}
        @if (empty($this->docsGrouped))
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center py-5 text-muted">
                    <div style="font-size:2.5rem;">📂</div>
                    <div class="mt-2">Belum ada dokumen untuk pipeline ini.</div>
                    @if (auth()->user()->isAdmin())
                        <div class="small mt-1">
                            Gunakan tombol "Upload Dokumen" di atas untuk mulai menambahkan.
                        </div>
                    @endif
                </div>
            </div>
        @else
            @foreach ($this->docsGrouped as $fase => $docs)
                @php
                    $faseColor = match($fase) {
                        'Proposal' => ['bg' => '#6c757d', 'light' => '#f8f9fa'],
                        'Meeting'  => ['bg' => '#0dcaf0', 'light' => '#e8fbff'],
                        'Ongoing'  => ['bg' => '#0d6efd', 'light' => '#eef3ff'],
                        'Done'     => ['bg' => '#198754', 'light' => '#edfaf3'],
                        default    => ['bg' => '#adb5bd', 'light' => '#f8f9fa'],
                    };
                @endphp

                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge px-3 py-2 rounded-pill"
                              style="background:{{ $faseColor['bg'] }}; font-size:13px;">
                            {{ $fase }}
                        </span>
                        <span class="text-muted small">{{ count($docs) }} dokumen</span>
                        <hr class="flex-grow-1 my-0">
                    </div>

                    <div class="card border-0 shadow-sm rounded-4"
                         style="background:{{ $faseColor['light'] }};">
                        <div class="card-body p-0">
                            @foreach ($docs as $doc)
                                <div class="d-flex align-items-center gap-3 px-4 py-3
                                            {{ ! $loop->last ? 'border-bottom' : '' }}">

                                    <div style="font-size:1.6rem; flex-shrink:0;">
                                        <i class="bi {{ $doc->file_icon }}"></i>
                                    </div>

                                    <div class="flex-grow-1 min-w-0">
                                        <div class="fw-semibold text-truncate">{{ $doc->judul }}</div>
                                        @if ($doc->catatan)
                                            <div class="text-muted small text-truncate">
                                                {{ $doc->catatan }}
                                            </div>
                                        @endif
                                        <div class="text-muted" style="font-size:11px;">
                                            <span>{{ $doc->file_name }}</span>
                                            <span class="mx-1">·</span>
                                            <span>{{ $doc->file_size_human }}</span>
                                            <span class="mx-1">·</span>
                                            <span>{{ $doc->created_at->format('d M Y, H:i') }}</span>
                                            <span class="mx-1">·</span>
                                            <span>oleh
                                                <strong>{{ $doc->uploader->name ?? '-' }}</strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2 flex-shrink-0">
                                        <a href="{{ route('pipeline.docs.download', [$this->pipelineId, $doc->id]) }}"
                                           class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                           title="Download">
                                            <i class="bi bi-download me-1"></i> Download
                                        </a>
                                        @if (auth()->user()->isAdmin())
                                            <button
                                                wire:click="deleteDoc({{ $doc->id }})"
                                                wire:confirm="Yakin ingin menghapus '{{ $doc->judul }}'?"
                                                wire:loading.attr="disabled"
                                                class="btn btn-sm btn-outline-danger rounded-pill px-2">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        @endif
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

    </section>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">
                &copy; {{ date('Y') }} PT. Premier Dasco Tradaservices. All rights reserved.
            </p>
        </div>
    </footer>

<style>
.btn-golden {
    background: #c2a25d;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    transition: background 0.2s;
}
.btn-golden:hover { background: #b18f4e; color: #fff; }

.form-control, .form-select {
    border-radius: 10px;
    border: 1px solid #ddd;
    padding: 10px 14px;
    font-size: 14px;
}
.form-control:focus, .form-select:focus {
    border-color: #c2a25d;
    box-shadow: 0 0 0 0.2rem rgba(194,162,93,.2);
}
</style>

</div>
