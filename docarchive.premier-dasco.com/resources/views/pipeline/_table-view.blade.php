 @if ($activeView === 'table')

            <div class="card border-0 shadow-sm rounded-4 mb-3 pipeline-card">
                <div class="card-body p-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">🔍</span>
                                <input type="text" class="form-control border-start-0 ps-0"
                                       wire:model.live.debounce.300ms="search" placeholder="Search job, client, contact...">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" wire:model.live="filterStatus">
                                <option value="">All Status</option>
                                <option value="Proposal">Proposal</option>
                                <option value="Meeting">Meeting</option>
                                <option value="Pending">Pending</option>
                                <option value="Progress">Progress</option>
                                <option value="Done">Done</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" wire:model.live="filterJenis">
                                <option value="">All Types</option>
                                <option value="Tender">Tender</option>
                                <option value="Maintenance">Maintenance</option>
                                <option value="Supply">Supply</option>
                                <option value="Service">Service</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" wire:model.live="filterIndustry">
                                <option value="">All Industries</option>
                                <option value="Coal & Mineral Mine">Coal &amp; Mineral Mine</option>
                                <option value="Fertilizer & Petrochemical">Fertilizer &amp; Petrochemical</option>
                                <option value="Oil & Gas">Oil &amp; Gas</option>
                                <option value="Utility & Power Generation">Utility &amp; Power Generation</option>
                                <option value="Palm Oil">Palm Oil</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            @if($search || $filterStatus || $filterJenis || $filterIndustry)
                                <button wire:click="resetFilters" class="btn btn-outline-secondary w-100 rounded-pill" title="Reset">✕</button>
                            @endif
                        </div>
                    </div>
                    @if($search || $filterStatus || $filterJenis || $filterIndustry)
                        <div class="mt-2 small text-muted">
                            Showing <strong>{{ $this->pipelines->total() }}</strong> pipelines
                            @if($search) — "<strong>{{ $search }}</strong>" @endif
                            @if($filterStatus) — <strong>{{ $filterStatus }}</strong> @endif
                            @if($filterJenis) — <strong>{{ $filterJenis }}</strong> @endif
                            @if($filterIndustry) — <strong>{{ $filterIndustry }}</strong> @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 pipeline-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="pipeline-table-head">
                                <tr>
                                    <th>No</th>
                                    <th>Job</th>
                                    <th>Type</th>
                                    <th>Industry</th>
                                    <th>Client</th>
                                    <th>Estimate Value</th>
                                    <th>Real Value</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Contact Person</th>
                                    <th class="text-center">Docs</th>
                                    <th class="text-center">Comments</th>
                                    @if (auth()->user()->isAdmin())
                                        <th class="text-center">Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($this->pipelines as $index => $pipeline)
                                    @php
                                        $sisa      = $pipeline->daysUntilDeadline();
                                        $isOverdue = $pipeline->isOverdue();
                                        $isDueSoon = $pipeline->isDueSoon(7);
                                        $rowClass  = $pipeline->is_hot_prospect ? 'row-hot-prospect'
                                                   : ($isOverdue ? 'row-overdue'
                                                   : ($isDueSoon ? 'row-due-soon' : ''));
                                    @endphp
                                    <tr class="{{ $rowClass }}">
                                        <td>
                                            @if ($pipeline->is_hot_prospect)
                                                <span class="hot-number-badge">{{ $this->pipelines->firstItem() + $index }}</span>
                                            @else
                                                {{ $this->pipelines->firstItem() + $index }}
                                            @endif
                                        </td>
                                        <td class="fw-semibold">
                                            @if ($pipeline->is_hot_prospect)
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="hot-flame-badge"><span class="flame-anim">🔥</span></span>
                                                    <span class="hot-pekerjaan-text">{{ $pipeline->pekerjaan }}</span>
                                                </div>
                                            @else
                                                {{ $pipeline->pekerjaan }}
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge-jenis badge-jenis-{{ strtolower($pipeline->jenis_pekerjaan) }}">
                                                {{ $pipeline->jenis_pekerjaan ?: '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($pipeline->industry_category)
                                                <span class="badge bg-light text-dark border small fw-normal">{{ $pipeline->industry_category }}</span>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td>{{ $pipeline->pemberi_kerja ?: '-' }}</td>
                                        <td class="text-nowrap">
                                            <span class="fw-semibold text-primary">{{ $pipeline->nilai_rupiah }}</span>
                                            @if ($pipeline->nilai_pekerjaan)
                                                <div class="small text-muted" style="font-size:10px;">Estimate</div>
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($pipeline->real_value)
                                                <span class="fw-semibold text-success">{{ $pipeline->real_value_rupiah }}</span>
                                                <div class="small text-muted" style="font-size:10px;">Confirmed</div>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            @if ($pipeline->tanggal_selesai)
                                                <div>{{ $pipeline->tanggal_selesai->format('d M Y') }}</div>
                                                @if ($pipeline->status !== 'Done')
                                                    @if ($isOverdue)
                                                        <span class="badge bg-danger mt-1">Overdue {{ abs($sisa) }}d</span>
                                                    @elseif ($sisa === 0)
                                                        <span class="badge bg-danger mt-1">Today!</span>
                                                    @elseif ($isDueSoon)
                                                        <span class="badge bg-warning text-dark mt-1">{{ $sisa }} days left</span>
                                                    @endif
                                                @endif
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statusClass = match($pipeline->status) {
                                                    'Proposal' => 'bg-secondary', 'Meeting' => 'bg-info text-dark',
                                                    'Pending'  => 'bg-warning text-dark', 'Progress' => 'bg-primary',
                                                    'Done'     => 'bg-success', default => 'bg-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $statusClass }} px-3 py-2">{{ $pipeline->status }}</span>
                                        </td>
                                        <td>
                                            @php $hasDetail = $pipeline->cp1_jabatan || $pipeline->cp1_hp || $pipeline->cp1_email || $pipeline->cp2_name || $pipeline->cp3_name || $pipeline->internal_pic; @endphp
                                            <div class="d-flex align-items-center gap-1">
                                                <span class="fw-semibold">{{ $pipeline->cp1_name ?: '—' }}</span>
                                                @if($hasDetail)
                                                    <span wire:click="showPipelineDetail({{ $pipeline->id }})"
                                                          style="cursor:pointer;display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;background:#111;border-radius:50%;color:#fff;font-size:11px;font-weight:bold;font-style:italic;line-height:1;flex-shrink:0;">i</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <a wire:navigate href="{{ route('pipeline.docs', $pipeline->id) }}"
                                               class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Document Trail">📎</a>
                                        </td>
                                        <td class="text-center">
                                            <button wire:click="openCommentModal({{ $pipeline->id }})"
                                                    class="btn btn-sm btn-outline-warning rounded-pill px-2" title="Comments">
                                                💬
                                                @php $cc = $pipeline->pipelineComments->count(); @endphp
                                                @if($cc > 0)
                                                    <span class="badge bg-warning text-dark ms-1" style="font-size:10px;">{{ $cc }}</span>
                                                @endif
                                            </button>
                                        </td>
                                        @if (auth()->user()->isAdmin())
                                            <td class="text-center text-nowrap">
                                                <button wire:click="toggleHotProspect({{ $pipeline->id }})"
                                                        class="btn btn-sm rounded-pill px-2 me-1 {{ $pipeline->is_hot_prospect ? 'btn-danger' : 'btn-outline-danger' }}"
                                                        title="{{ $pipeline->is_hot_prospect ? 'Remove Hot' : 'Mark Hot' }}">🔥</button>
                                                <button wire:click="edit({{ $pipeline->id }})"
                                                        class="btn btn-sm btn-outline-primary rounded-pill px-3">Edit</button>
                                                <button wire:click="delete({{ $pipeline->id }})"
                                                        wire:confirm="Are you sure you want to delete '{{ $pipeline->pekerjaan }}'?"
                                                        class="btn btn-sm btn-outline-danger rounded-pill px-3 ms-1">Delete</button>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->isAdmin() ? 13 : 12 }}" class="text-center py-5 text-muted">
                                            <div style="font-size:2rem">📋</div>
                                            No pipeline data yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-3 mt-3 small text-muted">
                <span><span class="legend-dot" style="background:#ef4444;"></span> Overdue</span>
                <span><span class="legend-dot" style="background:#f59e0b;"></span> Due within 7 days</span>
                <span><span class="legend-dot hot-legend-dot"></span> 🔥 Hot Prospect</span>
            </div>

            @if ($this->pipelines->lastPage() > 1)
                <div class="d-flex align-items-center justify-content-between mt-3 flex-wrap gap-2">
                    <div class="small text-muted">
                        Showing {{ $this->pipelines->firstItem() }}–{{ $this->pipelines->lastItem() }}
                        of <strong>{{ $this->pipelines->total() }}</strong> pipeline
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <button wire:click="prevPage" class="btn btn-sm btn-outline-secondary rounded-pill px-3" {{ $currentPage <= 1 ? 'disabled' : '' }}>‹ Prev</button>
                        @for ($p = 1; $p <= $this->pipelines->lastPage(); $p++)
                            <button wire:click="goToPage({{ $p }})" class="btn btn-sm rounded-pill px-3 {{ $currentPage === $p ? 'btn-golden' : 'btn-outline-secondary' }}">{{ $p }}</button>
                        @endfor
                        <button wire:click="nextPage" class="btn btn-sm btn-outline-secondary rounded-pill px-3" {{ $currentPage >= $this->pipelines->lastPage() ? 'disabled' : '' }}>Next ›</button>
                    </div>
                </div>
            @endif

        @endif
