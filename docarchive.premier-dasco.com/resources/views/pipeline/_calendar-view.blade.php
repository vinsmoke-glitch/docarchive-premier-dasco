 @if ($activeView === 'calendar')
            @php
                $monthNames = ['','Januari','Februari','Maret','April','Mei','Juni',
                               'Juli','Agustus','September','Oktober','November','Desember'];
                $dayNames   = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
                $today      = now()->format('Y-m-d');

                $monthDate   = \Carbon\Carbon::create($calendarYear, $calendarMonth, 1);
                $daysInMonth = $monthDate->daysInMonth;
                $startDay    = ($monthDate->dayOfWeek + 6) % 7;

                $calDays = [];
                for ($i = 0; $i < $startDay; $i++) $calDays[] = null;
                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $calDays[] = \Carbon\Carbon::create($calendarYear, $calendarMonth, $d);
                }
                while (count($calDays) % 7 !== 0) $calDays[] = null;
                $weeks = array_chunk($calDays, 7);

                $statusColors = [
                    'Proposal' => ['solid'=>'#6c757d','light'=>'#6c757d22','text'=>'#fff','textLight'=>'#495057'],
                    'Meeting'  => ['solid'=>'#0dcaf0','light'=>'#0dcaf022','text'=>'#000','textLight'=>'#087990'],
                    'Pending'  => ['solid'=>'#ffc107','light'=>'#ffc10722','text'=>'#000','textLight'=>'#7a5c00'],
                    'Progress' => ['solid'=>'#0d6efd','light'=>'#0d6efd22','text'=>'#fff','textLight'=>'#0d6efd'],
                    'Done'     => ['solid'=>'#198754','light'=>'#19875422','text'=>'#fff','textLight'=>'#198754'],
                ];
                $defaultColor = ['solid'=>'#adb5bd','light'=>'#adb5bd22','text'=>'#fff','textLight'=>'#495057'];

                $allCalPipelines = $this->calendarPipelines;
                $weekEvents = [];

                foreach ($weeks as $wi => $week) {
                    $realDays = array_filter($week, fn($d) => $d !== null);
                    if (empty($realDays)) { $weekEvents[$wi] = []; continue; }

                    $weekStart = reset($realDays);
                    $weekEnd   = end($realDays);

                    $weekEvents[$wi] = [];
                    foreach ($allCalPipelines as $pipeline) {
                        $pStart = $pipeline->tanggal_mulai;
                        $pEnd   = $pipeline->tanggal_selesai;

                        if ($pEnd->lt($weekStart) || $pStart->gt($weekEnd)) continue;

                        $effectiveStart = $pStart->lt($weekStart) ? $weekStart : $pStart;
                        $effectiveEnd   = $pEnd->gt($weekEnd)     ? $weekEnd   : $pEnd;

                        $colStart = null;
                        foreach ($week as $ci => $day) {
                            if ($day && $day->format('Y-m-d') === $effectiveStart->format('Y-m-d')) {
                                $colStart = $ci + 1;
                                break;
                            }
                        }
                        if ($colStart === null) continue;

                        $colSpan = (int) $effectiveStart->diffInDays($effectiveEnd) + 1;

                        $weekEvents[$wi][] = [
                            'pipeline'         => $pipeline,
                            'col_start'        => $colStart,
                            'col_span'         => $colSpan,
                            'continues_before' => $pStart->lt($weekStart),
                            'continues_after'  => $pEnd->gt($weekEnd),
                        ];
                    }
                }
            @endphp

            <div class="card border-0 shadow-sm rounded-4 pipeline-card">
                <div class="card-body p-4">

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <button wire:click="prevMonth" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            ← Prev
                        </button>
                        <div class="text-center">
                            <h5 class="fw-bold mb-0">{{ $monthNames[$calendarMonth] }} {{ $calendarYear }}</h5>
                            <button wire:click="goToday" class="btn btn-link btn-sm p-0 text-muted" style="font-size:12px;">
                                Today
                            </button>
                        </div>
                        <button wire:click="nextMonth" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            Next →
                        </button>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($statusColors as $s => $c)
                            <span class="cal-legend" style="background:{{ $c['light'] }}; border-left:3px solid {{ $c['solid'] }}; color:{{ $c['textLight'] }}">
                                {{ $s }}
                            </span>
                        @endforeach
                        {{-- Hot prospect legend on calendar --}}
                        <span class="cal-legend" style="background:rgba(239,68,68,0.1); border-left:3px solid #ef4444; color:#b91c1c;">
                            🔥 Hot
                        </span>
                    </div>

                    <div class="cal-header-row">
                        @foreach($dayNames as $d)
                            <div class="cal-header-cell">{{ $d }}</div>
                        @endforeach
                    </div>

                    @foreach($weeks as $wi => $week)
                        <div class="cal-week-wrap">
                            <div class="cal-days-row">
                                @foreach($week as $day)
                                    @php
                                        $dk      = $day ? $day->format('Y-m-d') : null;
                                        $isToday = $dk === $today;
                                        $isEmpty = $day === null;
                                    @endphp
                                    <div class="cal-day-num-cell {{ $isEmpty ? 'cal-empty' : '' }}">
                                        @if(!$isEmpty)
                                            <span class="cal-date-num {{ $isToday ? 'cal-date-today' : '' }}">
                                                {{ $day->day }}
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            @if(!empty($weekEvents[$wi]))
                                <div class="cal-events-row">
                                    @foreach($weekEvents[$wi] as $evt)
                                        @php
                                            $pipe  = $evt['pipeline'];
                                            // Hot prospect override color
                                            if ($pipe->is_hot_prospect) {
                                                $c = ['solid'=>'#ef4444','light'=>'#ef444422','text'=>'#fff','textLight'=>'#b91c1c'];
                                            } else {
                                                $c = $statusColors[$pipe->status] ?? $defaultColor;
                                            }
                                            $bRadius = $evt['continues_before'] && $evt['continues_after']
                                                ? '0'
                                                : ($evt['continues_before'] ? '0 6px 6px 0'
                                                : ($evt['continues_after']  ? '6px 0 0 6px' : '6px'));
                                            $marginL = $evt['continues_before'] ? '0' : '3px';
                                            $marginR = $evt['continues_after']  ? '0' : '3px';
                                        @endphp
                                        <div class="cal-span-event {{ $pipe->is_hot_prospect ? 'cal-event-hot' : '' }}"
                                             style="
                                                grid-column: {{ $evt['col_start'] }} / span {{ $evt['col_span'] }};
                                                background: {{ $c['solid'] }};
                                                color: {{ $c['text'] }};
                                                border-radius: {{ $bRadius }};
                                                margin-left: {{ $marginL }};
                                                margin-right: {{ $marginR }};
                                             "
                                             wire:click="showPipelineDetail({{ $pipe->id }})"
                                             title="{{ $pipe->pekerjaan }} | PIC: {{ $pipe->pic }}">

                                            @if($pipe->is_hot_prospect)
                                                <span class="cal-hot-icon">🔥</span>
                                            @endif

                                            @if(!$evt['continues_before'])
                                                <span class="cal-event-text">{{ Str::limit($pipe->pekerjaan, 24) }}</span>
                                            @else
                                                <span class="cal-event-text opacity-75">↩ {{ Str::limit($pipe->pekerjaan, 18) }}</span>
                                            @endif
                                            @if($evt['continues_after'])
                                                <span class="cal-event-arrow">→</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="cal-events-row-empty"></div>
                            @endif

                        </div>
                    @endforeach

                </div>
            </div>

            @php
                $noDates = $this->pipelines->filter(fn($p) => !$p->tanggal_mulai || !$p->tanggal_selesai)->count();
            @endphp
            @if($noDates > 0)
                <div class="text-muted small mt-3">
                    <i class="bi bi-info-circle me-1"></i>
                    {{ $noDates }} pipelines have no start/end date and are not shown in the calendar.
                </div>
            @endif
        @endif