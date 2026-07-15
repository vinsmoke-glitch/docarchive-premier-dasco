<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Pipeline;
use App\Models\PipelineComment;
use App\Models\ActivityLog;
use Carbon\Carbon;

new #[Title('Pipeline')] class extends Component {

    public string $activeView   = 'table';
    public int    $calendarMonth;
    public int    $calendarYear;

    public string $search         = '';
    public string $filterStatus   = '';
    public string $filterJenis    = '';
    public string $filterIndustry = '';

    public int $currentPage = 1;
    public int $perPage     = 6;

    public ?int   $editId            = null;
    public string $pekerjaan         = '';
    public string $jenis_pekerjaan   = '';
    public string $industry_category = '';
    public string $pemberi_kerja     = '';
    public string $nilai_pekerjaan   = '';
    public string $real_value        = '';
    public string $tanggal_mulai     = '';
    public string $tanggal_selesai   = '';
    public string $status            = 'Pending';
    public bool   $is_hot_prospect   = false;
    public string $internal_pic      = '';

    public string $cp1_name = ''; public string $cp1_jabatan = ''; public string $cp1_hp = ''; public string $cp1_email = '';
    public string $cp2_name = ''; public string $cp2_jabatan = ''; public string $cp2_hp = ''; public string $cp2_email = '';
    public string $cp3_name = ''; public string $cp3_jabatan = ''; public string $cp3_hp = ''; public string $cp3_email = '';

    public bool   $showDetail = false;
    public ?array $detailData = null;

    public bool   $showCommentModal     = false;
    public ?int   $commentPipelineId    = null;
    public string $commentPipelineTitle = '';
    public string $newPipelineComment   = '';
    public array  $pipelineComments     = [];

    // ── Confirm modal ───────────────────────────────
    public bool   $showConfirmModal    = false;
    public string $confirmType         = '';
    public ?int   $confirmPipelineId   = null;
    public string $confirmPipelineName = '';

    // ── Toast notification ──────────────────────────
    public bool   $showToast    = false;
    public string $toastType    = 'success';
    public string $toastMessage = '';

    public function mount(): void
    {
        $this->calendarMonth = (int) now()->format('m');
        $this->calendarYear  = (int) now()->format('Y');
    }

    protected function rules(): array
    {
        return [
            'pekerjaan'         => 'required|string|max:255',
            'jenis_pekerjaan'   => 'required|string',
            'industry_category' => 'nullable|string|max:100',
            'pemberi_kerja'     => 'required|string|max:255',
            'nilai_pekerjaan'   => 'nullable|numeric|min:0',
            'real_value'        => 'nullable|numeric|min:0',
            'tanggal_mulai'     => 'nullable|date',
            'tanggal_selesai'   => 'nullable|date|after_or_equal:tanggal_mulai',
            'status'            => 'required|string',
            'cp1_name'          => 'required|string|max:255',
            'cp1_jabatan'       => 'nullable|string|max:255',
            'cp1_hp'            => 'nullable|string|max:50',
            'cp1_email'         => 'nullable|email|max:255',
            'cp2_name'          => 'nullable|string|max:255',
            'cp2_jabatan'       => 'nullable|string|max:255',
            'cp2_hp'            => 'nullable|string|max:50',
            'cp2_email'         => 'nullable|email|max:255',
            'cp3_name'          => 'nullable|string|max:255',
            'cp3_jabatan'       => 'nullable|string|max:255',
            'cp3_hp'            => 'nullable|string|max:50',
            'cp3_email'         => 'nullable|email|max:255',
            'internal_pic'      => 'nullable|string|max:255',
            'is_hot_prospect'   => 'boolean',
        ];
    }

    protected array $messages = [
        'pekerjaan.required'   => 'Job name is required.',
        'jenis_pekerjaan.required' => 'Job type is required.',
        'pemberi_kerja.required'   => 'Client name is required.',
        'cp1_name.required'        => 'Contact Person 1 name is required.',
        'cp1_email.email'          => 'CP1 email format is invalid.',
        'cp2_email.email'          => 'CP2 email format is invalid.',
        'cp3_email.email'          => 'CP3 email format is invalid.',
        'tanggal_selesai.after_or_equal' => 'End date cannot be before start date.',
    ];

    public function save(): void
    {
        $this->guardAdmin();
        $data = $this->validate();
        $data['tanggal_mulai']   = $data['tanggal_mulai']   ?: null;
        $data['tanggal_selesai'] = $data['tanggal_selesai'] ?: null;
        $data['nilai_pekerjaan'] = $data['nilai_pekerjaan'] ? (int) str_replace('.', '', $data['nilai_pekerjaan']) : 0;
        $data['real_value']      = $data['real_value']      ? (int) str_replace('.', '', $data['real_value'])      : 0;
        if (!auth()->user()->isAdmin()) unset($data['is_hot_prospect']);

        if ($this->editId) {
            Pipeline::findOrFail($this->editId)->update($data);
            ActivityLog::record('updated', 'pipeline', $this->pekerjaan, 'Pipeline "'.$this->pekerjaan.'" was updated.');
            $this->toastType = 'success'; $this->toastMessage = 'Pipeline "'.$this->pekerjaan.'" updated successfully.'; $this->showToast = true;
        } else {
            Pipeline::create($data);
            ActivityLog::record('created', 'pipeline', $this->pekerjaan, 'New pipeline "'.$this->pekerjaan.'" was added.');
            $this->toastType = 'success'; $this->toastMessage = 'Pipeline "'.$this->pekerjaan.'" added successfully.'; $this->showToast = true;
        }
        $this->resetForm();
    }

    public function confirmEdit(int $id): void
    {
        $this->guardAdmin();
        $p = Pipeline::findOrFail($id);
        $this->confirmType         = 'edit';
        $this->confirmPipelineId   = $id;
        $this->confirmPipelineName = $p->pekerjaan;
        $this->showConfirmModal    = true;
    }

    public function edit(int $id): void
    {
        $this->guardAdmin();
        $p = Pipeline::findOrFail($id);
        $this->editId            = $p->id;
        $this->pekerjaan         = $p->pekerjaan;
        $this->jenis_pekerjaan   = $p->jenis_pekerjaan;
        $this->industry_category = $p->industry_category ?? '';
        $this->pemberi_kerja     = $p->pemberi_kerja;
        $this->nilai_pekerjaan   = $p->nilai_pekerjaan ? (string) $p->nilai_pekerjaan : '';
        $this->real_value        = $p->real_value       ? (string) $p->real_value       : '';
        $this->tanggal_mulai     = $p->tanggal_mulai?->format('Y-m-d') ?? '';
        $this->tanggal_selesai   = $p->tanggal_selesai?->format('Y-m-d') ?? '';
        $this->status            = $p->status;
        $this->is_hot_prospect   = (bool) $p->is_hot_prospect;
        $this->internal_pic      = $p->internal_pic ?? '';
        $this->cp1_name = $p->cp1_name ?? ''; $this->cp1_jabatan = $p->cp1_jabatan ?? ''; $this->cp1_hp = $p->cp1_hp ?? ''; $this->cp1_email = $p->cp1_email ?? '';
        $this->cp2_name = $p->cp2_name ?? ''; $this->cp2_jabatan = $p->cp2_jabatan ?? ''; $this->cp2_hp = $p->cp2_hp ?? ''; $this->cp2_email = $p->cp2_email ?? '';
        $this->cp3_name = $p->cp3_name ?? ''; $this->cp3_jabatan = $p->cp3_jabatan ?? ''; $this->cp3_hp = $p->cp3_hp ?? ''; $this->cp3_email = $p->cp3_email ?? '';
        $this->showDetail = false;
        $this->showConfirmModal = false;
        $this->activeView = 'table';
    }

    public function cancelEdit(): void { $this->resetForm(); }

    public function confirmDelete(int $id): void
    {
        $this->guardAdmin();
        $p = Pipeline::findOrFail($id);
        $this->confirmType         = 'delete';
        $this->confirmPipelineId   = $id;
        $this->confirmPipelineName = $p->pekerjaan;
        $this->showConfirmModal    = true;
    }

    public function confirmAction(): void
    {
        $this->guardAdmin();
        if ($this->confirmType === 'delete') {
            $this->delete($this->confirmPipelineId);
        } elseif ($this->confirmType === 'edit') {
            $this->edit($this->confirmPipelineId);
        }
        $this->showConfirmModal = false;
    }

    public function cancelConfirm(): void
    {
        $this->showConfirmModal    = false;
        $this->confirmPipelineId   = null;
        $this->confirmPipelineName = '';
        $this->confirmType         = '';
    }

    public function delete(int $id): void
    {
        $this->guardAdmin();
        $pipe = Pipeline::findOrFail($id);
        $name = $pipe->pekerjaan;
        $pipe->delete();
        $lastPage = $this->buildQuery()->paginate($this->perPage)->lastPage();
        if ($this->currentPage > $lastPage) $this->currentPage = max(1, $lastPage);
        ActivityLog::record('deleted', 'pipeline', $name, 'Pipeline "'.$name.'" was deleted.');
        $this->toastType = 'success';
        $this->toastMessage = 'Pipeline "'.$name.'" has been deleted.';
        $this->showToast = true;
    }

    public function toggleHotProspect(int $id): void
    {
        if (!auth()->user()->isAdmin()) abort(403);
        $p = Pipeline::findOrFail($id);
        $p->update(['is_hot_prospect' => !$p->is_hot_prospect]);
        ActivityLog::record($p->is_hot_prospect ? 'marked_hot' : 'unmarked_hot', 'pipeline', $p->pekerjaan, '"'.$p->pekerjaan.'" '.($p->is_hot_prospect ? 'marked as Hot Prospect 🔥' : 'removed from Hot Prospect').'.');
        session()->flash('success', $p->is_hot_prospect ? "'{$p->pekerjaan}' marked as Hot Prospect! 🔥" : "'{$p->pekerjaan}' removed from Hot Prospect.");
    }

    public function prevMonth(): void { $d = Carbon::create($this->calendarYear,$this->calendarMonth,1)->subMonth(); $this->calendarMonth=(int)$d->format('m'); $this->calendarYear=(int)$d->format('Y'); }
    public function nextMonth(): void { $d = Carbon::create($this->calendarYear,$this->calendarMonth,1)->addMonth(); $this->calendarMonth=(int)$d->format('m'); $this->calendarYear=(int)$d->format('Y'); }
    public function goToday(): void   { $this->calendarMonth=(int)now()->format('m'); $this->calendarYear=(int)now()->format('Y'); }

    public function showPipelineDetail(int $id): void
    {
        $p = Pipeline::findOrFail($id);
        $this->detailData = [
            'id'=>$p->id,'pekerjaan'=>$p->pekerjaan,'jenis_pekerjaan'=>$p->jenis_pekerjaan,
            'industry_category'=>$p->industry_category??'','pemberi_kerja'=>$p->pemberi_kerja,
            'nilai_rupiah'=>$p->nilai_rupiah,'real_value_rupiah'=>$p->real_value_rupiah,
            'tanggal_mulai'=>$p->tanggal_mulai?->format('d M Y')??'-','tanggal_selesai'=>$p->tanggal_selesai?->format('d M Y')??'-',
            'status'=>$p->status,
            'cp1_name'=>$p->cp1_name??'','cp1_jabatan'=>$p->cp1_jabatan??'','cp1_hp'=>$p->cp1_hp??'','cp1_email'=>$p->cp1_email??'',
            'cp2_name'=>$p->cp2_name??'','cp2_jabatan'=>$p->cp2_jabatan??'','cp2_hp'=>$p->cp2_hp??'','cp2_email'=>$p->cp2_email??'',
            'cp3_name'=>$p->cp3_name??'','cp3_jabatan'=>$p->cp3_jabatan??'','cp3_hp'=>$p->cp3_hp??'','cp3_email'=>$p->cp3_email??'',
            'internal_pic'=>$p->internal_pic??'',
            'days_left'=>$p->daysUntilDeadline(),'is_overdue'=>$p->isOverdue(),'is_hot_prospect'=>$p->is_hot_prospect,
        ];
        $this->showDetail = true;
    }

    public function closeDetail(): void { $this->showDetail = false; $this->detailData = null; }

    public function openCommentModal(int $pipelineId): void
    {
        $pipeline = Pipeline::findOrFail($pipelineId);
        $this->commentPipelineId    = $pipelineId;
        $this->commentPipelineTitle = $pipeline->pekerjaan;
        $this->newPipelineComment   = '';
        $this->loadPipelineComments();
        $this->showCommentModal = true;
    }

    public function closeCommentModal(): void
    {
        $this->showCommentModal = false; $this->commentPipelineId = null;
        $this->commentPipelineTitle = ''; $this->newPipelineComment = ''; $this->pipelineComments = [];
    }

    public function loadPipelineComments(): void
    {
        if ($this->commentPipelineId) {
            $this->pipelineComments = PipelineComment::where('pipeline_id', $this->commentPipelineId)
                ->with('user')->latest()->get()->toArray();
        }
    }

    public function addPipelineComment(): void
    {
        $this->validate(['newPipelineComment'=>'required|min:1|max:1000'],['newPipelineComment.required'=>'Comment cannot be empty.','newPipelineComment.max'=>'Max 1000 characters.']);
        PipelineComment::create(['pipeline_id'=>$this->commentPipelineId,'user_id'=>auth()->id(),'content'=>$this->newPipelineComment]);
        $this->newPipelineComment = '';
        $this->loadPipelineComments();
    }

    public function deletePipelineComment(int $commentId): void
    {
        $comment = PipelineComment::findOrFail($commentId);
        if (auth()->user()->role !== 'superadmin' && $comment->user_id !== auth()->id()) abort(403);
        $comment->delete();
        $this->loadPipelineComments();
    }

    private function buildQuery()
    {
        return Pipeline::with(['pipelineComments'])->oldest()
            ->when($this->search, fn($q) => $q->where(fn($q2) => $q2->where('pekerjaan','like',"%{$this->search}%")->orWhere('pemberi_kerja','like',"%{$this->search}%")->orWhere('cp1_name','like',"%{$this->search}%")->orWhere('cp2_name','like',"%{$this->search}%")->orWhere('cp3_name','like',"%{$this->search}%")))
            ->when($this->filterStatus,   fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterJenis,    fn($q) => $q->where('jenis_pekerjaan', $this->filterJenis))
            ->when($this->filterIndustry, fn($q) => $q->where('industry_category', $this->filterIndustry));
    }

    public function getPipelinesProperty() { return $this->buildQuery()->paginate($this->perPage, ['*'], 'pipeline_page', $this->currentPage); }

    public function resetFilters(): void { $this->search=''; $this->filterStatus=''; $this->filterJenis=''; $this->filterIndustry=''; $this->currentPage=1; }
    public function updatingSearch(): void         { $this->currentPage=1; }
    public function updatingFilterStatus(): void   { $this->currentPage=1; }
    public function updatingFilterJenis(): void    { $this->currentPage=1; }
    public function updatingFilterIndustry(): void { $this->currentPage=1; }
    public function nextPage(): void { $this->currentPage++; }
    public function prevPage(): void { if($this->currentPage>1) $this->currentPage--; }
    public function goToPage(int $page): void { $this->currentPage=$page; }

    public function getRemindersProperty() { return Pipeline::whereNotNull('tanggal_selesai')->where('status','!=','Done')->whereDate('tanggal_selesai','<=',now()->addDays(7))->orderBy('tanggal_selesai')->get(); }
    public function getCalendarPipelinesProperty() { $s=Carbon::create($this->calendarYear,$this->calendarMonth,1)->startOfDay(); $e=Carbon::create($this->calendarYear,$this->calendarMonth,1)->endOfMonth()->endOfDay(); return Pipeline::whereNotNull('tanggal_mulai')->whereNotNull('tanggal_selesai')->where('tanggal_mulai','<=',$e)->where('tanggal_selesai','>=',$s)->orderBy('tanggal_mulai')->get(); }

    public function dismissToast(): void { $this->showToast = false; $this->toastMessage = ''; }

    private function guardAdmin(): void { if(!auth()->user()->isAdmin()) abort(403); }

    private function resetForm(): void
    {
        $this->reset(['editId','pekerjaan','jenis_pekerjaan','industry_category','pemberi_kerja','nilai_pekerjaan','real_value','tanggal_mulai','tanggal_selesai','internal_pic','is_hot_prospect','cp1_name','cp1_jabatan','cp1_hp','cp1_email','cp2_name','cp2_jabatan','cp2_hp','cp2_email','cp3_name','cp3_jabatan','cp3_hp','cp3_email']);
        $this->status = 'Pending';
        $this->resetValidation();
    }
};
?>

<div>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" wire:navigate href="{{ route('home') }}">
                <img src="{{ asset('asset/images/logoo.png') }}" alt="logo" class="brand-logo">
            </a>
            <div class="d-flex align-items-center gap-2">
                <a wire:navigate href="{{ route('home') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">← Home</a>
            </div>
        </div>
    </nav>

    <section class="container py-5">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div class="pipeline-header">
                <h2 class="fw-bold mb-0">PROJECT PIPELINE</h2>
                <p class="text-muted mb-0">Monitor and track company project progress</p>
            </div>
            <div class="view-toggle">
                <button wire:click="$set('activeView','table')" class="toggle-btn {{ $activeView==='table' ? 'active' : '' }}"><i class="bi bi-table me-1"></i> Table</button>
                <button wire:click="$set('activeView','calendar')" class="toggle-btn {{ $activeView==='calendar' ? 'active' : '' }}"><i class="bi bi-calendar3 me-1"></i> Calendar</button>
            </div>
        </div>

        @include('pipeline._alerts')
        @include('pipeline._form')
        @include('pipeline._table-view')
        @include('pipeline._calendar-view')
    </section>

    @include('pipeline._detail-modal')
    @include('pipeline._comment-modal')
    @include('pipeline._confirm-toast')

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} PT. Premier Dasco Tradaservices. All rights reserved.</p>
        </div>
    </footer>

    @include('pipeline._styles')
</div>
