<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithPagination;
use App\Models\Document;
use App\Models\Division;
use App\Models\User;
use App\Models\Pipeline;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts::dashboard')] #[Title('Dashboard')] class extends Component {
    use WithPagination;

    // ── Stat counts ────────────────────────────────
    public $totalDocuments  = 0;
    public $totalDivisions  = 0;
    public $totalUsers      = 0;
    public $recentUploads   = 0;
    public $totalPipelines  = 0;
    public $pipelineOverdue = 0;
    public $totalNilaiPipeline  = 0;
    public $totalEstimateValue   = 0;
    public $totalRealValue       = 0;

    // ── Chart data ─────────────────────────────────
    public array $pipelineStatusData  = [];
    public array $dokumenPerDivisi    = [];
    public array $nilaiPerJenis       = [];

    // ── Filter & search ────────────────────────────
    public $search           = '';
    public $selectedDivision = null;
    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        // Stat counts
        $this->totalDocuments  = Document::count();
        $this->totalDivisions  = Division::count();
        $this->totalUsers      = User::count();
        $this->recentUploads   = Document::whereDate('created_at', today())->count();
        $this->totalPipelines  = Pipeline::count();
        $this->totalNilaiPipeline = Pipeline::sum('nilai_pekerjaan');
        $this->totalEstimateValue  = Pipeline::sum('nilai_pekerjaan');
        $this->totalRealValue      = Pipeline::sum('real_value');
        $this->pipelineOverdue = Pipeline::whereNotNull('tanggal_selesai')
            ->where('status', '!=', 'Done')
            ->whereDate('tanggal_selesai', '<', today())
            ->count();

        // Chart: Pipeline per status
        $statuses = ['Proposal', 'Meeting', 'Pending', 'Progress', 'Done'];
        $counts   = [];
        foreach ($statuses as $s) {
            $counts[] = Pipeline::where('status', $s)->count();
        }
        $this->pipelineStatusData = [
            'labels' => $statuses,
            'data'   => $counts,
            'colors' => ['#6c757d', '#0dcaf0', '#ffc107', '#0d6efd', '#198754'],
        ];

        // Chart: Dokumen per divisi
        $divisions = Division::withCount('documents')->get();
        $this->dokumenPerDivisi = [
            'labels' => $divisions->pluck('name')->toArray(),
            'data'   => $divisions->pluck('documents_count')->toArray(),
        ];

        // Chart: Total nilai pipeline per jenis
        $jenisList = ['Tender', 'Maintenance', 'Supply', 'Jasa'];
        $nilaiList = [];
        foreach ($jenisList as $j) {
            $nilaiList[] = (int) Pipeline::where('jenis_pekerjaan', $j)->sum('nilai_pekerjaan');
        }
        $this->nilaiPerJenis = [
            'labels' => $jenisList,
            'data'   => $nilaiList,
            'colors' => ['#0d6efd', '#ffc107', '#198754', '#dc3545'],
        ];
    }

    public function updatedSearch()        { $this->resetPage(); }
    public function updatedSelectedDivision() { $this->resetPage(); }

    public function documents()
    {
        $query = Document::with('division');
        if ($this->search) {
            $query->where(fn($q) =>
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('content', 'like', '%' . $this->search . '%')
            );
        }
        if ($this->selectedDivision) {
            $query->where('division_id', $this->selectedDivision);
        }
        return $query->latest()->paginate(10);
    }
};
?>

<div class="dashboard-container">

    {{-- Chart data passed via data attributes --}}
    <div id="chart-data"
         data-pipeline='@json($pipelineStatusData)'
         data-divisi='@json($dokumenPerDivisi)'
         data-nilai='@json($nilaiPerJenis)'
         style="display:none"></div>

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Selamat datang kembali, {{ Auth::user()->name ?? 'User' }}!</p>
        </div>
    </div>

    {{-- ── STAT CARDS ── --}}
    <div class="stats-grid">

        <div class="stat-card-dash stat-primary-dash">
            <div class="stat-icon-dash"><i class="fas fa-file-alt"></i></div>
            <div class="stat-content">
                <p class="stat-label-dash">Total Dokumen</p>
                <h3 class="stat-value-dash">{{ $totalDocuments }}</h3>
            </div>
        </div>

        <div class="stat-card-dash stat-success-dash">
            <div class="stat-icon-dash"><i class="fas fa-building"></i></div>
            <div class="stat-content">
                <p class="stat-label-dash">Total Divisi</p>
                <h3 class="stat-value-dash">{{ $totalDivisions }}</h3>
            </div>
        </div>

        <div class="stat-card-dash stat-warning-dash">
            <div class="stat-icon-dash"><i class="fas fa-upload"></i></div>
            <div class="stat-content">
                <p class="stat-label-dash">Upload Hari Ini</p>
                <h3 class="stat-value-dash">{{ $recentUploads }}</h3>
            </div>
        </div>

        <div class="stat-card-dash stat-info-dash">
            <div class="stat-icon-dash"><i class="fas fa-users"></i></div>
            <div class="stat-content">
                <p class="stat-label-dash">Total Pengguna</p>
                <h3 class="stat-value-dash">{{ $totalUsers }}</h3>
            </div>
        </div>

        <div class="stat-card-dash stat-pipeline-dash">
            <div class="stat-icon-dash"><i class="fas fa-project-diagram"></i></div>
            <div class="stat-content">
                <p class="stat-label-dash">Total Pipeline</p>
                <h3 class="stat-value-dash">{{ $totalPipelines }}</h3>
                @if($pipelineOverdue > 0)
                    <span class="stat-badge-danger">{{ $pipelineOverdue }} overdue</span>
                @endif
            </div>
        </div>

        <div class="stat-card-dash stat-estimate-dash">
            <div class="stat-icon-dash"><i class="fas fa-file-invoice-dollar"></i></div>
            <div class="stat-content">
                <p class="stat-label-dash">Total Estimate Value</p>
                <h3 class="stat-value-dash stat-value-sm">
                    Rp {{ number_format($totalEstimateValue, 0, ',', '.') }}
                </h3>
                <span class="stat-badge-info">Ongoing / Negotiation</span>
            </div>
        </div>

        <div class="stat-card-dash stat-realvalue-dash">
            <div class="stat-icon-dash"><i class="fas fa-check-circle"></i></div>
            <div class="stat-content">
                <p class="stat-label-dash">Total Real Value</p>
                <h3 class="stat-value-dash stat-value-sm">
                    Rp {{ number_format($totalRealValue, 0, ',', '.') }}
                </h3>
                <span class="stat-badge-success">Deal Confirmed</span>
            </div>
        </div>

    </div>

    {{-- Flash --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ── CHARTS SECTION ── --}}
    <div class="charts-grid">

        {{-- Chart 1: Pipeline per Status (Doughnut) --}}
        <div class="chart-card">
            <div class="chart-header">
                <h3 class="chart-title"><i class="fas fa-chart-pie me-2"></i>Pipeline per Status</h3>
                <span class="chart-sub">Total: {{ $totalPipelines }} pipeline</span>
            </div>
            <div class="chart-body">
                <canvas id="pipelineStatusChart"></canvas>
            </div>
            {{-- Legend manual --}}
            <div class="chart-legend">
                @foreach($pipelineStatusData['labels'] as $i => $label)
                    <div class="legend-item">
                        <span class="legend-dot-chart" style="background:{{ $pipelineStatusData['colors'][$i] }}"></span>
                        <span class="legend-label">{{ $label }}</span>
                        <span class="legend-val">{{ $pipelineStatusData['data'][$i] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Chart 2: Dokumen per Divisi (Bar) --}}
        <div class="chart-card">
            <div class="chart-header">
                <h3 class="chart-title"><i class="fas fa-chart-bar me-2"></i>Dokumen per Divisi</h3>
                <span class="chart-sub">Total: {{ $totalDocuments }} dokumen</span>
            </div>
            <div class="chart-body">
                <canvas id="dokumenDivisiChart"></canvas>
            </div>
        </div>

        {{-- Chart 3: Nilai Pipeline per Jenis (Bar horizontal) --}}
        <div class="chart-card chart-card-wide">
            <div class="chart-header">
                <h3 class="chart-title"><i class="fas fa-chart-bar me-2"></i>Total Nilai Pipeline per Jenis</h3>
                <span class="chart-sub">dalam Rupiah</span>
            </div>
            <div class="chart-body chart-body-wide">
                <canvas id="nilaiJenisChart"></canvas>
            </div>
        </div>

    </div>

    {{-- ── DOCUMENTS TABLE ── --}}
    <div class="table-card">
        <div class="table-header">
            <h2 class="table-title">
                <i class="fas fa-folder-open"></i> Data Dokumen
            </h2>
            <div class="table-filters">
                <div class="filter-group">
                    <input type="text" class="filter-input" placeholder="Cari dokumen..."
                        wire:model.live.debounce.300ms="search">
                </div>
                <div class="filter-group">
                    <select class="filter-select" wire:model.live="selectedDivision">
                        <option value="">Semua Divisi</option>
                        @foreach (Division::all() as $division)
                            <option value="{{ $division->id }}">{{ $division->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="30%">Judul Dokumen</th>
                        <th width="20%">Divisi</th>
                        <th width="25%">Deskripsi</th>
                        <th width="10%">Tanggal</th>
                        <th width="10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->documents() as $index => $document)
                        <tr>
                            <td>{{ $this->documents()->firstItem() + $index }}</td>
                            <td>
                                <div class="document-title-cell">
                                    <div class="doc-icon"><i class="fas fa-file"></i></div>
                                    <span>{{ $document->title }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge-table badge-division-table">
                                    <i class="fas fa-building"></i>
                                    {{ $document->division->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted-table">{{ Str::limit($document->content, 50) }}</span>
                            </td>
                            <td>
                                <span class="date-text">{{ $document->created_at->format('d M Y') }}</span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ asset('storage/' . $document->file_path) }}"
                                        class="btn-action-table btn-download" download title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-state-table">
                                    <i class="fas fa-inbox"></i>
                                    <p>Tidak ada dokumen ditemukan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div class="showing-info">
                Menampilkan {{ $this->documents()->firstItem() ?? 0 }} - {{ $this->documents()->lastItem() ?? 0 }}
                dari {{ $this->documents()->total() }} dokumen
            </div>
            <div class="pagination-wrapper">
                {{ $this->documents()->links() }}
            </div>
        </div>
    </div>

</div>

{{-- ── STYLES ── --}}
<style>
.dashboard-container { max-width: 100%; }

/* ── Header ── */
.page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; flex-wrap:wrap; gap:20px; }
.page-title  { font-size:2rem; font-weight:700; color:#2c3e50; margin:0; }
.page-subtitle { color:#7f8c8d; margin:5px 0 0; }

/* ── Stats ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}
.stat-card-dash {
    background: white;
    border-radius: 16px;
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,.08);
    transition: all .3s ease;
    border-left: 4px solid transparent;
}
.stat-card-dash:hover { transform:translateY(-5px); box-shadow:0 8px 25px rgba(0,0,0,.12); }
.stat-primary-dash  { border-left-color:#c2a25d; }
.stat-success-dash  { border-left-color:#28a745; }
.stat-warning-dash  { border-left-color:#ffc107; }
.stat-info-dash     { border-left-color:#17a2b8; }
.stat-pipeline-dash  { border-left-color:#6f42c1; }
.stat-estimate-dash  { border-left-color:#e83e8c; }
.stat-realvalue-dash { border-left-color:#198754; }

.stat-icon-dash {
    width:70px; height:70px; border-radius:14px;
    display:flex; align-items:center; justify-content:center;
    font-size:2rem; flex-shrink:0;
}
.stat-primary-dash  .stat-icon-dash { background:rgba(194,162,93,.15); color:#c2a25d; }
.stat-success-dash  .stat-icon-dash { background:rgba(40,167,69,.15);  color:#28a745; }
.stat-warning-dash  .stat-icon-dash { background:rgba(255,193,7,.15);  color:#e6ac00; }
.stat-info-dash     .stat-icon-dash { background:rgba(23,162,184,.15); color:#17a2b8; }
.stat-pipeline-dash  .stat-icon-dash { background:rgba(111,66,193,.15); color:#6f42c1; }
.stat-estimate-dash  .stat-icon-dash { background:rgba(232,62,140,.15); color:#e83e8c; }
.stat-realvalue-dash .stat-icon-dash { background:rgba(25,135,84,.15);  color:#198754; }

.stat-content { flex:1; }
.stat-label-dash  { color:#7f8c8d; font-size:.85rem; margin:0 0 6px; font-weight:500; }
.stat-value-dash  { font-size:2rem; font-weight:700; color:#2c3e50; margin:0 0 4px; }
.stat-value-sm    { font-size:1.2rem; }
.stat-badge-danger  { background:#ffe0e0; color:#c0392b; font-size:11px; font-weight:600; padding:2px 8px; border-radius:20px; }
.stat-badge-info    { background:#e0f0ff; color:#0d6efd;  font-size:11px; font-weight:600; padding:2px 8px; border-radius:20px; }
.stat-badge-success { background:#d1f7e0; color:#198754;  font-size:11px; font-weight:600; padding:2px 8px; border-radius:20px; }

/* ── Charts ── */
.charts-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}
.chart-card-wide {
    grid-column: 1 / -1;
}
.chart-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,.08);
    overflow: hidden;
}
.chart-header {
    padding: 20px 24px 12px;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 12px;
}
.chart-title {
    font-size: 1rem;
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
}
.chart-title i { color: #c2a25d; }
.chart-sub { font-size: 12px; color: #adb5bd; }
.chart-body {
    padding: 20px;
    height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.chart-body-wide { height: 180px; }
.chart-body canvas { max-height: 100% !important; }

/* legend */
.chart-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 16px;
    padding: 0 20px 16px;
}
.legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
}
.legend-dot-chart {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}
.legend-label { color: #555; }
.legend-val   { font-weight: 700; color: #2c3e50; margin-left: 2px; }

/* ── Table ── */
.table-card { background:white; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,.08); overflow:hidden; }
.table-header { padding:25px 30px; border-bottom:2px solid #f0f0f0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:20px; }
.table-title  { font-size:1.3rem; font-weight:700; color:#2c3e50; margin:0; display:flex; align-items:center; gap:10px; }
.table-title i { color:#c2a25d; }
.table-filters { display:flex; gap:15px; flex-wrap:wrap; }
.filter-input, .filter-select { padding:10px 15px; border:2px solid #e0e0e0; border-radius:8px; font-size:.9rem; transition:all .3s; min-width:200px; }
.filter-input:focus, .filter-select:focus { outline:none; border-color:#c2a25d; box-shadow:0 0 0 3px rgba(194,162,93,.1); }
.data-table { width:100%; border-collapse:collapse; }
.data-table thead { background:#f8f9fa; }
.data-table th { padding:15px 20px; text-align:left; font-weight:600; color:#2c3e50; font-size:.9rem; border-bottom:2px solid #e0e0e0; white-space:nowrap; }
.data-table td { padding:18px 20px; border-bottom:1px solid #f0f0f0; color:#555; font-size:.9rem; }
.data-table tbody tr:hover { background:#fafafa; }
.document-title-cell { display:flex; align-items:center; gap:12px; }
.doc-icon { width:40px; height:40px; background:linear-gradient(135deg,#c2a25d,#a88a4d); border-radius:8px; display:flex; align-items:center; justify-content:center; color:white; flex-shrink:0; }
.badge-table { padding:6px 12px; border-radius:20px; font-size:.8rem; font-weight:500; display:inline-flex; align-items:center; gap:5px; }
.badge-division-table { background:#e8f4f8; color:#17a2b8; }
.text-muted-table { color:#6c757d; font-size:.85rem; }
.date-text { color:#7f8c8d; font-size:.85rem; }
.action-buttons { display:flex; gap:8px; justify-content:center; }
.btn-action-table { width:35px; height:35px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; border:none; cursor:pointer; transition:all .2s; text-decoration:none; }
.btn-download { background:#e8f5e9; color:#4caf50; }
.btn-download:hover { background:#4caf50; color:white; }
.empty-state-table { padding:40px 20px; text-align:center; color:#999; }
.empty-state-table i { font-size:3rem; color:#ddd; margin-bottom:15px; }
.table-footer { padding:20px 30px; border-top:1px solid #f0f0f0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; }
.showing-info { color:#7f8c8d; font-size:.9rem; }
.pagination-wrapper .pagination { margin:0; }
.pagination .page-link { color:#c2a25d !important; border:1px solid #e0e0e0; padding:8px 14px; margin:0 3px; border-radius:8px; }
.pagination .page-link:hover { background:#c2a25d !important; color:white !important; border-color:#c2a25d !important; }
.pagination .page-item.active .page-link { background:#c2a25d !important; border-color:#c2a25d !important; color:white !important; }
.alert { border-radius:12px; padding:15px 20px; margin-bottom:25px; display:flex; align-items:center; gap:10px; }

@media (max-width:768px) {
    .charts-grid { grid-template-columns:1fr; }
    .chart-card-wide { grid-column:1; }
    .stats-grid { grid-template-columns:1fr; }
    .table-header { flex-direction:column; align-items:flex-start; }
    .table-filters { width:100%; flex-direction:column; }
    .filter-input, .filter-select { width:100%; }
    .table-footer { flex-direction:column; align-items:flex-start; }
}
</style>

{{-- ── CHART.JS ── --}}
<script>
function initDashboardCharts() {
    if (typeof Chart === 'undefined') {
        setTimeout(initDashboardCharts, 150);
        return;
    }

    const el = document.getElementById('pipelineStatusChart');
    if (!el) { setTimeout(initDashboardCharts, 150); return; }
    if (el._chart_done) return;
    el._chart_done = true;

    const raw          = document.getElementById('chart-data').dataset;
    const pipelineData = JSON.parse(raw.pipeline);
    const divisiData   = JSON.parse(raw.divisi);
    const nilaiData    = JSON.parse(raw.nilai);

    // ── Chart 1: Doughnut pipeline per status
    const ctx1 = document.getElementById('pipelineStatusChart');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: pipelineData.labels,
                datasets: [{
                    data: pipelineData.data,
                    backgroundColor: pipelineData.colors,
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ` ${ctx.label}: ${ctx.raw} pipeline`
                        }
                    }
                }
            }
        });
    }

    // ── Chart 2: Bar dokumen per divisi
    const ctx2 = document.getElementById('dokumenDivisiChart');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: divisiData.labels,
                datasets: [{
                    label: 'Jumlah Dokumen',
                    data: divisiData.data,
                    backgroundColor: 'rgba(194,162,93,0.8)',
                    borderColor: '#c2a25d',
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: '#f0f0f0' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // ── Chart 3: Horizontal bar nilai per jenis
    const ctx3 = document.getElementById('nilaiJenisChart');
    if (ctx3) {
        new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: nilaiData.labels,
                datasets: [{
                    label: 'Total Nilai (Rp)',
                    data: nilaiData.data,
                    backgroundColor: nilaiData.colors.map(c => c + 'cc'),
                    borderColor: nilaiData.colors,
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ' Rp ' + ctx.raw.toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            callback: val => 'Rp ' + (val >= 1e9
                                ? (val/1e9).toFixed(1) + 'M'
                                : val >= 1e6
                                    ? (val/1e6).toFixed(0) + 'jt'
                                    : val.toLocaleString('id-ID'))
                        },
                        grid: { color: '#f0f0f0' }
                    },
                    y: { grid: { display: false } }
                }
            }
        });
    }

    // Chart.js perlu di-import via CDN di layout
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDashboardCharts);
} else {
    initDashboardCharts();
}
</script>
