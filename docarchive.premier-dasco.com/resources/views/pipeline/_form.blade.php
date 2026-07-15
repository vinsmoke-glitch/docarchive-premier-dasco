        @if (auth()->user()->isAdmin())
            <div class="card border-0 shadow-sm rounded-4 mb-4 pipeline-card">
                <div class="card-body p-4">

                    @if ($editId)
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">✏️ Edit Mode — pipeline #{{ $editId }}</span>
                            <button wire:click="cancelEdit" type="button" class="btn btn-sm btn-outline-secondary rounded-pill">Cancel</button>
                        </div>
                    @else
                        <h6 class="fw-bold mb-3 text-muted">Add New Pipeline</h6>
                    @endif

                    <form wire:submit="save">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Job Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('pekerjaan') is-invalid @enderror"
                                       wire:model="pekerjaan" placeholder="Job / project name">
                                @error('pekerjaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Job Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('jenis_pekerjaan') is-invalid @enderror" wire:model="jenis_pekerjaan">
                                    <option value="">— Select Type —</option>
                                    <option value="Tender">Tender</option>
                                    <option value="Maintenance">Maintenance</option>
                                    <option value="Supply">Supply</option>
                                    <option value="Service">Service</option>
                                </select>
                                @error('jenis_pekerjaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Industry Category</label>
                                <select class="form-select" wire:model="industry_category">
                                    <option value="">— Select Industry —</option>
                                    <option value="Coal & Mineral Mine">Coal &amp; Mineral Mine</option>
                                    <option value="Fertilizer & Petrochemical">Fertilizer &amp; Petrochemical</option>
                                    <option value="Oil & Gas">Oil &amp; Gas</option>
                                    <option value="Utility & Power Generation">Utility &amp; Power Generation</option>
                                    <option value="Palm Oil">Palm Oil</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Client <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('pemberi_kerja') is-invalid @enderror"
                                       wire:model="pemberi_kerja" placeholder="Company / institution name">
                                @error('pemberi_kerja')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Estimate Value (Rp)
                                    <span class="badge bg-light text-muted border ms-1" style="font-size:10px;">Ongoing / negotiation</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" min="0" step="1"
                                           class="form-control @error('nilai_pekerjaan') is-invalid @enderror"
                                           wire:model="nilai_pekerjaan" placeholder="0">
                                    @error('nilai_pekerjaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                @if ($nilai_pekerjaan && is_numeric($nilai_pekerjaan))
                                    <div class="form-text text-primary fw-semibold">{{ 'Rp ' . number_format((int)$nilai_pekerjaan, 0, ',', '.') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Real Value (Rp)
                                    <span class="badge bg-success text-white border ms-1" style="font-size:10px;">Deal confirmed</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" min="0" step="1"
                                           class="form-control @error('real_value') is-invalid @enderror"
                                           wire:model="real_value" placeholder="0">
                                    @error('real_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                @if ($real_value && is_numeric($real_value))
                                    <div class="form-text text-success fw-semibold">{{ 'Rp ' . number_format((int)$real_value, 0, ',', '.') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control @error('tanggal_mulai') is-invalid @enderror" wire:model="tanggal_mulai">
                                @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">End Date (Deadline) <span class="badge bg-light text-muted border ms-1" style="font-size:10px;">⏰ Auto reminder</span></label>
                                <input type="date" class="form-control @error('tanggal_selesai') is-invalid @enderror" wire:model="tanggal_selesai">
                                @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" wire:model="status">
                                    <option value="Proposal">Proposal</option>
                                    <option value="Meeting">Meeting</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Progress">Progress</option>
                                    <option value="Done">Done</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Internal PIC
                                    <span class="badge bg-dark text-white ms-1" style="font-size:10px;">Our Company</span>
                                </label>
                                <input type="text" class="form-control" wire:model="internal_pic" placeholder="Person in charge from our side">
                                <div class="form-text">Only visible in detail modal, not in table</div>
                            </div>

                            {{-- CONTACT PERSONS --}}
                            <div class="col-12">
                                <hr class="my-1">
                                <p class="fw-semibold text-muted mb-3" style="font-size:13px;">
                                    👥 Contact Persons <span class="fw-normal">(client side) — CP1 name shows in table</span>
                                </p>
                            </div>

                            @foreach ([
                                ['n'=>'cp1','label'=>'CP 1','badge'=>'bg-primary','note'=>'Primary — name shows in table','req'=>true],
                                ['n'=>'cp2','label'=>'CP 2','badge'=>'bg-secondary','note'=>'Optional','req'=>false],
                                ['n'=>'cp3','label'=>'CP 3','badge'=>'bg-secondary','note'=>'Optional','req'=>false],
                            ] as $cp)
                            <div class="col-12">
                                <div class="border rounded-3 p-3 {{ $cp['req'] ? 'bg-light' : '' }}">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge {{ $cp['badge'] }} rounded-pill px-3">{{ $cp['label'] }}</span>
                                        <small class="text-muted">{{ $cp['note'] }}</small>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <label class="form-label form-label-sm">Name {{ $cp['req'] ? '*' : '' }}</label>
                                            <input type="text" class="form-control form-control-sm @error($cp['n'].'_name') is-invalid @enderror"
                                                   wire:model="{{ $cp['n'] }}_name" placeholder="Full name">
                                            @error($cp['n'].'_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label form-label-sm">Position</label>
                                            <input type="text" class="form-control form-control-sm"
                                                   wire:model="{{ $cp['n'] }}_jabatan" placeholder="e.g. Project Manager">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label form-label-sm">Phone</label>
                                            <input type="text" class="form-control form-control-sm"
                                                   wire:model="{{ $cp['n'] }}_hp" placeholder="08xx-xxxx-xxxx">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label form-label-sm">Email</label>
                                            <input type="email" class="form-control form-control-sm @error($cp['n'].'_email') is-invalid @enderror"
                                                   wire:model="{{ $cp['n'] }}_email" placeholder="email@company.com">
                                            @error($cp['n'].'_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            @if (auth()->user()->isAdmin())
                                <div class="col-md-6">
                                    <label class="form-label">Hot Prospect <span class="badge bg-danger ms-1" style="font-size:10px;">Admin Only</span></label>
                                    <div class="hot-prospect-toggle-wrap">
                                        <label class="hot-toggle-label">
                                            <input type="checkbox" wire:model="is_hot_prospect" class="hot-toggle-input">
                                            <span class="hot-toggle-track"><span class="hot-toggle-thumb"></span></span>
                                            <span class="hot-toggle-text">
                                                @if ($is_hot_prospect) <span class="fire-icon">🔥</span> Active — this project is Hot Prospect
                                                @else Mark as Hot Prospect @endif
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            @endif

                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-golden px-4">
                                    <span wire:loading wire:target="save" class="spinner-border spinner-border-sm me-1"></span>
                                    {{ $editId ? 'UPDATE PIPELINE' : 'SAVE PIPELINE' }}
                                </button>
                                @if ($editId)
                                    <button type="button" wire:click="cancelEdit" class="btn btn-outline-secondary px-4">Cancel</button>
                                @endif
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        @endif
