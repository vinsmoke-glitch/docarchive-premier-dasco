<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\ActivityLog;

new #[Title('Activity Log')] class extends Component {

    public string $search      = '';
    public string $filterType  = '';   // pipeline / document
    public string $filterAction = '';  // created, updated, deleted, uploaded, downloaded
    public int    $perPage     = 20;
    public int    $currentPage = 1;

    public function updatingSearch():      void { $this->currentPage = 1; }
    public function updatingFilterType():  void { $this->currentPage = 1; }
    public function updatingFilterAction(): void { $this->currentPage = 1; }

    public function getLogsProperty()
    {
        return ActivityLog::with('user')
            ->when($this->search, fn($q) =>
                $q->where(fn($q2) =>
                    $q2->where('user_name', 'like', "%{$this->search}%")
                       ->orWhere('subject_label', 'like', "%{$this->search}%")
                       ->orWhere('description', 'like', "%{$this->search}%")
                )
            )
            ->when($this->filterType,   fn($q) => $q->where('subject_type', $this->filterType))
            ->when($this->filterAction, fn($q) => $q->where('action', $this->filterAction))
            ->latest()
            ->paginate($this->perPage, ['*'], 'log_page', $this->currentPage);
    }

    public function nextPage(): void { $this->currentPage++; }
    public function prevPage(): void { if ($this->currentPage > 1) $this->currentPage--; }
    public function goToPage(int $p): void { $this->currentPage = $p; }

};

?>

<div>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg" style="border-bottom:1px solid #eee;background:#fff;">
        <div class="container">
            <a class="navbar-brand" wire:navigate href="{{ route('home') }}">
                <img src="{{ asset('asset/images/logoo.png') }}" alt="logo" style="height:48px;">
            </a>
            <a wire:navigate href="{{ route('home') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                ← Home
            </a>
        </div>
    </nav>

    <section class="container py-5">

        {{-- HEADER --}}
        <div class="mb-4">
            <h2 class="fw-bold mb-1">📋 Activity Log</h2>
            <p class="text-muted mb-0">All user activities — pipeline & document actions</p>
        </div>

        {{-- FILTER --}}
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <input type="text" class="form-control" wire:model.live.debounce.300ms="search"
                           placeholder="🔍 Search user, file, pipeline...">
                </div>
                <div class="col-md-3">
                    <select class="form-select" wire:model.live="filterType">
                        <option value="">All Types</option>
                        <option value="pipeline">Pipeline</option>
                        <option value="document">Document</option>
                        <option value="user">User Access</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" wire:model.live="filterAction">
                        <option value="">All Actions</option>
                        <option value="created">Created</option>
                        <option value="updated">Updated</option>
                        <option value="deleted">Deleted</option>
                        <option value="uploaded">Uploaded</option>
                        <option value="downloaded">Downloaded</option>
                        <option value="marked_hot">Marked Hot</option>
                        <option value="unmarked_hot">Unmarked Hot</option>
                        <option value="access_updated">Access Updated</option>
                        <option value="access_granted_all">Access Granted All</option>
                        <option value="access_revoked_all">Access Revoked All</option>
                    </select>
                </div>
                <div class="col-md-1">
                    @if($search || $filterType || $filterAction)
                        <button wire:click="$set('search','');$set('filterType','');$set('filterAction','')"
                                class="btn btn-outline-secondary btn-sm w-100">✕</button>
                    @endif
                </div>
            </div>
        </div>

        {{-- LOG LIST --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            @forelse($this->logs as $log)
                @php
                    $icons = [
                        'created'             => ['🟢', '#dcfce7', '#16a34a'],
                        'updated'             => ['🔵', '#dbeafe', '#2563eb'],
                        'deleted'             => ['🔴', '#fee2e2', '#dc2626'],
                        'uploaded'            => ['📤', '#f3e8ff', '#7c3aed'],
                        'downloaded'          => ['📥', '#fef9c3', '#ca8a04'],
                        'marked_hot'          => ['🔥', '#fff7ed', '#ea580c'],
                        'unmarked_hot'        => ['❄️', '#f0f9ff', '#0284c7'],
                        'access_updated'      => ['🔑', '#f0fdf4', '#15803d'],
                        'access_granted_all'  => ['✅', '#f0fdf4', '#15803d'],
                        'access_revoked_all'  => ['🚫', '#fff1f2', '#be123c'],
                    ];
                    [$icon, $bg, $color] = $icons[$log->action] ?? ['⚪', '#f3f4f6', '#6b7280'];
                @endphp
                <div class="d-flex align-items-start gap-3 px-4 py-3" style="border-bottom:1px solid #f1f5f9;">
                    {{-- Icon --}}
                    <div style="width:38px;height:38px;border-radius:50%;background:{{ $bg }};display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">
                        {{ $icon }}
                    </div>

                    {{-- Content --}}
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="fw-semibold">{{ $log->user_name }}</span>
                            <span class="badge rounded-pill" style="background:{{ $bg }};color:{{ $color }};font-size:11px;">
                                {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                            </span>
                            <span class="badge rounded-pill bg-light text-secondary" style="font-size:11px;">
                                {{ ucfirst($log->subject_type) }}
                            </span>
                        </div>
                        <div class="text-dark mt-1" style="font-size:14px;">
                            {{ $log->subject_label }}
                        </div>
                        @if($log->description)
                            <div class="text-muted" style="font-size:12px;">{{ $log->description }}</div>
                        @endif
                    </div>

                    {{-- Time --}}
                    <div class="text-muted text-end flex-shrink-0" style="font-size:12px;min-width:90px;">
                        {{ $log->created_at->diffForHumans() }}<br>
                        <span style="font-size:11px;">{{ $log->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-5">
                    <div style="font-size:40px;">📭</div>
                    <p class="mt-2">No activity recorded yet.</p>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if($this->logs->lastPage() > 1)
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="text-muted small">
                    Showing {{ $this->logs->firstItem() }}–{{ $this->logs->lastItem() }}
                    of <strong>{{ $this->logs->total() }}</strong> activities
                </span>
                <div class="d-flex gap-1">
                    <button wire:click="prevPage" class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                            {{ $currentPage <= 1 ? 'disabled' : '' }}>‹ Prev</button>
                    @for($i = 1; $i <= $this->logs->lastPage(); $i++)
                        <button wire:click="goToPage({{ $i }})"
                                class="btn btn-sm rounded-pill px-3 {{ $currentPage == $i ? 'btn-dark' : 'btn-outline-secondary' }}">
                            {{ $i }}
                        </button>
                    @endfor
                    <button wire:click="nextPage" class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                            {{ $currentPage >= $this->logs->lastPage() ? 'disabled' : '' }}>Next ›</button>
                </div>
            </div>
        @endif

    </section>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} PT. Premier Dasco Tradaservices. All rights reserved.</p>
        </div>
    </footer>

</div>
