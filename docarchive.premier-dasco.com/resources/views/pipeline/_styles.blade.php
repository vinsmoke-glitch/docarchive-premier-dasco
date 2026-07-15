<style>

/* ── Toggle view button ──────────────────────── */
.view-toggle {
    display: flex;
    background: #f1f3f5;
    border-radius: 12px;
    padding: 4px;
    gap: 4px;
}
.toggle-btn {
    border: none;
    background: transparent;
    padding: 8px 20px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 500;
    color: #6c757d;
    cursor: pointer;
    transition: all 0.2s;
}
.toggle-btn.active {
    background: #fff;
    color: #2c3e50;
    box-shadow: 0 1px 4px rgba(0,0,0,.12);
    font-weight: 600;
}
.toggle-btn:hover:not(.active) { background: #e9ecef; }

/* ── Layout ──────────────────────────────────── */
.pipeline-header h2 { color: #2c3e50; }
.pipeline-card { overflow: hidden; }

/* ── Table ───────────────────────────────────── */
.pipeline-table-head { background: #f8f9fa; }
.pipeline-table-head th {
    padding: 14px 16px;
    font-size: 13px;
    font-weight: 600;
    border-bottom: 2px solid #e9ecef;
    white-space: nowrap;
}
.table td {
    padding: 14px 16px;
    vertical-align: middle;
    font-size: 14px;
    border-bottom: 1px solid #f0f0f0;
}
.row-overdue  { background-color: #fff5f5; }
.row-due-soon { background-color: #fffbeb; }

/* ══════════════════════════════════════════════
   HOT PROSPECT — baris yang ngejer client paling potensial
   Glow merah-oranye, border kiri tebal, nama bergerak subtle
   ══════════════════════════════════════════════ */
@keyframes hotRowPulse {
    0%, 100% {
        background-color: rgba(239, 68, 68, 0.04);
        box-shadow: inset 3px 0 0 #ef4444;
    }
    50% {
        background-color: rgba(239, 68, 68, 0.10);
        box-shadow: inset 3px 0 0 #f97316,
                    inset 0 0 20px rgba(249, 115, 22, 0.08);
    }
}

@keyframes flameFlicker {
    0%, 100% { transform: scaleY(1) rotate(-3deg); opacity: 1; }
    25%       { transform: scaleY(1.1) rotate(2deg);  opacity: 0.9; }
    50%       { transform: scaleY(0.95) rotate(-1deg); opacity: 1; }
    75%       { transform: scaleY(1.05) rotate(3deg);  opacity: 0.85; }
}

@keyframes hotTextShimmer {
    0%, 100% { color: #b91c1c; }
    50%       { color: #ea580c; }
}

@keyframes hotBadgePop {
    0%, 100% { transform: scale(1); }
    50%       { transform: scale(1.12); }
}

.row-hot-prospect {
    animation: hotRowPulse 2.4s ease-in-out infinite;
    position: relative;
}

/*  badge merah kecil */
.hot-number-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    background: #ef4444;
    color: white;
    border-radius: 50%;
    font-size: 11px;
    font-weight: 700;
}

/* Badge api di kolom nama */
.hot-flame-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    animation: hotBadgePop 1.8s ease-in-out infinite;
    flex-shrink: 0;
}

.flame-anim {
    display: inline-block;
    animation: flameFlicker 0.7s ease-in-out infinite;
    font-size: 16px;
    transform-origin: bottom center;
    filter: drop-shadow(0 0 4px rgba(249,115,22,0.6));
}

.hot-pekerjaan-text {
    animation: hotTextShimmer 2.4s ease-in-out infinite;
    font-weight: 700;
}

/* Legenda hot prospect */
.hot-legend-dot {
    display: inline-block;
    width: 12px;
    height: 12px;
    border-radius: 3px;
    margin-right: 4px;
    vertical-align: middle;
    background: linear-gradient(135deg, #ef4444, #f97316);
}

/* ── Link Meeting button ──────────────────────── */
.btn-meeting-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 12px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white !important;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    white-space: nowrap;
    border: none;
    box-shadow: 0 2px 6px rgba(59,130,246,0.3);
}
.btn-meeting-link:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59,130,246,0.4);
    background: linear-gradient(135deg, #2563eb, #1e3a8a);
    color: white !important;
}
.btn-meeting-link-sm {
    padding: 4px 10px;
    font-size: 11px;
}

/* ── Hot prospect toggle in form ─────────────── */
.hot-prospect-toggle-wrap {
    padding: 12px 16px;
    background: #fff5f5;
    border: 2px solid #fecaca;
    border-radius: 10px;
    transition: all 0.3s;
}
.hot-prospect-toggle-wrap:has(.hot-toggle-input:checked) {
    background: #fef2f2;
    border-color: #ef4444;
    box-shadow: 0 0 0 3px rgba(239,68,68,0.1);
}
.hot-toggle-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    margin: 0;
    user-select: none;
}
.hot-toggle-input { display: none; }
.hot-toggle-track {
    position: relative;
    width: 40px;
    height: 22px;
    background: #d1d5db;
    border-radius: 11px;
    transition: background 0.2s;
    flex-shrink: 0;
}
.hot-toggle-label:has(.hot-toggle-input:checked) .hot-toggle-track {
    background: #ef4444;
}
.hot-toggle-thumb {
    position: absolute;
    top: 2px;
    left: 2px;
    width: 18px;
    height: 18px;
    background: white;
    border-radius: 50%;
    transition: transform 0.2s;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}
.hot-toggle-label:has(.hot-toggle-input:checked) .hot-toggle-thumb {
    transform: translateX(18px);
}
.hot-toggle-text {
    font-size: 13px;
    font-weight: 600;
    color: #374151;
}
.fire-icon { font-size: 15px; }

/* ── Badge jenis ─────────────────────────────── */
.badge-jenis {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.badge-jenis-tender      { background: #e8f4fd; color: #1a6fad; }
.badge-jenis-maintenance { background: #fef3e2; color: #c27400; }
.badge-jenis-supply      { background: #e8f8f0; color: #1a7a4a; }
.badge-jenis-jasa        { background: #f3e8ff; color: #6b21a8; }

/* ── Buttons ─────────────────────────────────── */
.btn-golden {
    background: #c2a25d;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    transition: background 0.2s;
}
.btn-golden:hover { background: #b18f4e; color: #fff; }

/* ── Form ────────────────────────────────────── */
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

/* ── Reminder banner ─────────────────────────── */
.reminder-banner {
    border-left: 4px solid #f59e0b;
    background: #fffbeb;
}
.reminder-icon { font-size: 1.2rem; }

/* ── Legenda ─────────────────────────────────── */
.legend-dot {
    display: inline-block;
    width: 12px;
    height: 12px;
    border-radius: 3px;
    margin-right: 4px;
    vertical-align: middle;
    opacity: 0.7;
}

/* ── Calendar ────────────────────────────────── */
.cal-legend {
    font-size: 11px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 20px;
}
.cal-header-row {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    border-bottom: 2px solid #e9ecef;
    margin-bottom: 2px;
}
.cal-header-cell {
    text-align: center;
    font-size: 12px;
    font-weight: 700;
    color: #6c757d;
    padding: 8px 0;
    text-transform: uppercase;
    letter-spacing: .05em;
}
.cal-week-wrap { border-bottom: 1px solid #f0f0f0; }
.cal-week-wrap:last-child { border-bottom: none; }
.cal-days-row {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
}
.cal-day-num-cell {
    min-height: 36px;
    padding: 6px 8px 2px;
    border-right: 1px solid #f5f5f5;
    background: #fff;
}
.cal-day-num-cell:last-child { border-right: none; }
.cal-day-num-cell.cal-empty  { background: #fafafa; }
.cal-date-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    font-size: 13px;
    font-weight: 600;
    color: #495057;
}
.cal-date-today {
    background: #ffc107;
    color: #000 !important;
    font-weight: 700;
}
.cal-events-row {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    padding: 3px 0 6px;
    gap: 2px 0;
    min-height: 30px;
}
.cal-events-row-empty { min-height: 10px; }
.cal-span-event {
    height: 24px;
    padding: 0 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    white-space: nowrap;
    overflow: hidden;
    transition: opacity 0.15s, filter 0.15s;
    box-shadow: 0 1px 3px rgba(0,0,0,.15);
}
.cal-span-event:hover { opacity: 0.88; filter: brightness(1.08); }

/* Hot event on calendar */
@keyframes calEventHotPulse {
    0%, 100% { box-shadow: 0 1px 3px rgba(0,0,0,.15), 0 0 0 0 rgba(239,68,68,0); }
    50% { box-shadow: 0 1px 3px rgba(0,0,0,.15), 0 0 6px 2px rgba(239,68,68,0.5); }
}
.cal-event-hot {
    animation: calEventHotPulse 2s ease-in-out infinite;
}
.cal-hot-icon { font-size: 11px; margin-right: 3px; flex-shrink: 0; }
.cal-event-text { overflow: hidden; text-overflow: ellipsis; flex: 1; }
.cal-event-arrow { margin-left: 4px; opacity: 0.8; flex-shrink: 0; }

/* ── Detail modal ────────────────────────────── */
.modal-backdrop-custom {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.4);
    z-index: 1040;
}
.detail-modal {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 440px;
    max-width: 95vw;
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    z-index: 1050;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
}
/* Hot prospect modal — border merah berkilau */
@keyframes modalHotBorder {
    0%, 100% { box-shadow: 0 20px 60px rgba(0,0,0,.2), 0 0 0 2px rgba(239,68,68,0.3); }
    50%       { box-shadow: 0 20px 60px rgba(0,0,0,.2), 0 0 0 3px rgba(249,115,22,0.6); }
}
.detail-modal-hot {
    animation: modalHotBorder 2s ease-in-out infinite;
}
.detail-modal-header {
    background: #2c3e50;
    color: #fff;
    padding: 16px 20px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}
.detail-header-hot {
    background: linear-gradient(135deg, #7f1d1d, #b91c1c);
}
.hot-modal-badge {
    background: rgba(255,255,255,0.15);
    color: white;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    letter-spacing: 0.05em;
}
.detail-modal-body { padding: 20px; }
.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
    font-size: 14px;
    gap: 12px;
}
.detail-row:last-of-type { border-bottom: none; }
.detail-label { color: #6c757d; font-size: 13px; min-width: 110px; }
.detail-value { text-align: right; }

</style>