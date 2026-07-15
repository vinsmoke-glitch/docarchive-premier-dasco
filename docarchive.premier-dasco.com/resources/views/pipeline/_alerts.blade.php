{{-- Flash success --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Reminder deadline --}}
@if ($this->reminders->isNotEmpty())
    <div class="alert alert-warning rounded-4 mb-4 reminder-banner">
        <div class="d-flex align-items-center mb-2">
            <span class="reminder-icon me-2">⏰</span>
            <strong>Reminder Deadline</strong>
        </div>
        <ul class="mb-0 ps-3">
            @foreach ($this->reminders as $r)
                @php $sisa = $r->daysUntilDeadline(); @endphp
                <li>
                    <strong>{{ $r->pekerjaan }}</strong> — PIC: {{ $r->pic }}
                    @if ($sisa < 0)
                        <span class="badge bg-danger ms-1">Overdue {{ abs($sisa) }} hari</span>
                    @elseif ($sisa === 0)
                        <span class="badge bg-danger ms-1">Deadline hari ini!</span>
                    @else
                        <span class="badge bg-warning text-dark ms-1">{{ $sisa }} days left</span>
                    @endif
                    <span class="text-muted small">({{ $r->tanggal_selesai->format('d M Y') }})</span>
                </li>
            @endforeach
        </ul>
    </div>
@endif