    @if($showDetail && $detailData)
        <div class="modal-backdrop-custom" wire:click="closeDetail"></div>
        <div class="detail-modal {{ $detailData['is_hot_prospect'] ? 'detail-modal-hot' : '' }}"
             style="width:min(780px,96vw); max-height:90vh;">

            <div class="detail-modal-header {{ $detailData['is_hot_prospect'] ? 'detail-header-hot' : '' }}">
                <div>
                    @if($detailData['is_hot_prospect'])
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="hot-modal-badge">🔥 HOT PROSPECT</span>
                        </div>
                    @endif
                    <h6 class="fw-bold mb-0">{{ $detailData['pekerjaan'] }}</h6>
                </div>
                <button wire:click="closeDetail" class="btn-close btn-close-white"></button>
            </div>

            <div class="detail-modal-body" style="overflow-y:auto;">
                @php
                    $sc = match($detailData['status']) {
                        'Proposal'=>'#6c757d','Meeting'=>'#0dcaf0','Pending'=>'#ffc107','Progress'=>'#0d6efd','Done'=>'#198754',default=>'#6c757d',
                    };
                @endphp
                <span class="badge mb-3 px-3 py-2" style="background:{{ $sc }}">{{ $detailData['status'] }}</span>

                {{-- 2-COLUMN INFO GRID --}}
                <div class="row g-0 mb-3" style="border:1px solid #e9ecef;border-radius:10px;overflow:hidden;">
                    <div class="col-6" style="border-right:1px solid #e9ecef;">
                        <div class="detail-cell">
                            <span class="detail-cell-label">Client</span>
                            <span class="detail-cell-value">{{ $detailData['pemberi_kerja'] }}</span>
                        </div>
                        <div class="detail-cell">
                            <span class="detail-cell-label">Job Type</span>
                            <span class="detail-cell-value">{{ $detailData['jenis_pekerjaan'] }}</span>
                        </div>
                        <div class="detail-cell">
                            <span class="detail-cell-label">Industry</span>
                            <span class="detail-cell-value">
                                @if($detailData['industry_category'])
                                    <span class="badge bg-light text-dark border fw-normal">{{ $detailData['industry_category'] }}</span>
                                @else <span class="text-muted">—</span> @endif
                            </span>
                        </div>
                        <div class="detail-cell">
                            <span class="detail-cell-label">Start Date</span>
                            <span class="detail-cell-value">{{ $detailData['tanggal_mulai'] ?: '—' }}</span>
                        </div>
                        <div class="detail-cell" style="border-bottom:none;">
                            <span class="detail-cell-label">Estimate Value</span>
                            <span class="detail-cell-value fw-semibold text-primary">{{ $detailData['nilai_rupiah'] }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="detail-cell">
                            <span class="detail-cell-label">Real Value</span>
                            <span class="detail-cell-value fw-semibold {{ $detailData['real_value_rupiah'] !== '-' ? 'text-success' : 'text-muted' }}">
                                {{ $detailData['real_value_rupiah'] }}
                            </span>
                        </div>
                        <div class="detail-cell">
                            <span class="detail-cell-label">Deadline</span>
                            <span class="detail-cell-value">
                                {{ $detailData['tanggal_selesai'] ?: '—' }}
                                @if($detailData['is_overdue'])
                                    <span class="badge bg-danger ms-1">Overdue {{ abs($detailData['days_left']) }}d</span>
                                @elseif($detailData['days_left'] !== null && $detailData['days_left'] >= 0 && $detailData['days_left'] <= 30)
                                    <span class="badge bg-warning text-dark ms-1">{{ $detailData['days_left'] }} days left</span>
                                @endif
                            </span>
                        </div>
                        <div class="detail-cell" style="border-bottom:none;">
                            <span class="detail-cell-label">
                                Internal PIC
                                <span class="badge bg-dark text-white ms-1" style="font-size:9px;">Our Co.</span>
                            </span>
                            <span class="detail-cell-value fw-semibold">{{ $detailData['internal_pic'] ?: '—' }}</span>
                        </div>
                        <div class="detail-cell" style="border-bottom:none;visibility:hidden;"><span class="detail-cell-label">-</span><span class="detail-cell-value">-</span></div>
                        <div class="detail-cell" style="border-bottom:none;visibility:hidden;"><span class="detail-cell-label">-</span><span class="detail-cell-value">-</span></div>
                    </div>
                </div>

                {{-- CONTACT PERSONS --}}
                <div class="mb-1">
                    <small class="text-muted fw-semibold" style="text-transform:uppercase;letter-spacing:.05em;">👥 Contact Persons</small>
                </div>
                <div class="row g-2 mb-3">
                    @foreach ([
                        ['num'=>1,'name'=>$detailData['cp1_name'],'jabatan'=>$detailData['cp1_jabatan'],'hp'=>$detailData['cp1_hp'],'email'=>$detailData['cp1_email']],
                        ['num'=>2,'name'=>$detailData['cp2_name'],'jabatan'=>$detailData['cp2_jabatan'],'hp'=>$detailData['cp2_hp'],'email'=>$detailData['cp2_email']],
                        ['num'=>3,'name'=>$detailData['cp3_name'],'jabatan'=>$detailData['cp3_jabatan'],'hp'=>$detailData['cp3_hp'],'email'=>$detailData['cp3_email']],
                    ] as $cp)
                        @if($cp['name'])
                            @php
                                $cpCount = collect([$detailData['cp1_name'],$detailData['cp2_name'],$detailData['cp3_name']])->filter()->count();
                                $colClass = $cpCount === 3 ? 'col-4' : ($cpCount === 2 ? 'col-6' : 'col-12');
                            @endphp
                            <div class="{{ $colClass }}">
                                <div class="p-2 rounded-3 border h-100" style="background:#f8f9fa;">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="badge {{ $cp['num']===1 ? 'bg-primary' : 'bg-secondary' }} rounded-pill" style="font-size:10px;">CP {{ $cp['num'] }}</span>
                                        <span class="fw-semibold" style="font-size:13px;">{{ $cp['name'] }}</span>
                                    </div>
                                    @if($cp['jabatan'])<div class="text-muted small mb-1">{{ $cp['jabatan'] }}</div>@endif
                                    @if($cp['hp'])<div class="small">📱 <a href="tel:{{ $cp['hp'] }}" class="text-decoration-none">{{ $cp['hp'] }}</a></div>@endif
                                    @if($cp['email'])<div class="small">✉️ <a href="mailto:{{ $cp['email'] }}" class="text-decoration-none text-break">{{ $cp['email'] }}</a></div>@endif
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                @if(auth()->user()->isAdmin())
                    <div class="d-flex gap-2 flex-wrap">
                        <button wire:click="edit({{ $detailData['id'] }})" class="btn btn-sm btn-outline-primary rounded-pill px-3">✏️ Edit</button>
                        <button wire:click="toggleHotProspect({{ $detailData['id'] }})"
                                class="btn btn-sm rounded-pill px-3 {{ $detailData['is_hot_prospect'] ? 'btn-danger' : 'btn-outline-danger' }}">
                            🔥 {{ $detailData['is_hot_prospect'] ? 'Remove Hot' : 'Mark Hot' }}
                        </button>
                        <button wire:click="delete({{ $detailData['id'] }})"
                                wire:confirm="Are you sure you want to delete this pipeline?"
                                class="btn btn-sm btn-outline-danger rounded-pill px-3">🗑 Delete</button>
                    </div>
                @endif
            </div>
        </div>

        <style>
        .detail-cell { display:flex; justify-content:space-between; align-items:center; padding:10px 14px; border-bottom:1px solid #e9ecef; gap:8px; min-height:46px; }
        .detail-cell-label { font-size:12px; color:#6c757d; font-weight:500; flex-shrink:0; white-space:nowrap; }
        .detail-cell-value { font-size:13px; color:#212529; text-align:right; }
        </style>
    @endif
