<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manpower Board TV</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Barlow', sans-serif;
            background: #e5e7eb;
            color: #111827;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .board-wrap {
            padding: 8px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        /* ─── HEADER ─────────────────────────────────────── */
        .board-header {
            background: #0ea5e9;
            border: 1px solid #0284c7;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 4px;
        }

        .board-header h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #fff;
            margin: 0;
            text-transform: uppercase;
        }

        .board-header .date-badge {
            font-size: 13px;
            font-weight: 600;
            color: #e0f2fe;
            margin-top: 2px;
        }

        .brand-badge {
            background: #fff;
            border: 2px solid #1e40af;
            padding: 6px 18px;
            border-radius: 3px;
        }

        .brand-badge span {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 26px;
            font-weight: 800;
            color: #1e3a8a;
            letter-spacing: 2px;
            font-style: italic;
        }

        /* ─── LEGEND BAR ─────────────────────────────────── */
        .legend-bar {
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .legend-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #6b7280;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .legend-pills { display: flex; gap: 5px; flex-wrap: wrap; }

        .pill {
            padding: 4px 12px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 3px;
            letter-spacing: 0.5px;
            border: 1px solid rgba(0,0,0,0.1);
        }

        .pill-hadir  { background: #fde68a; color: #92400e; }
        .pill-ct     { background: #bfdbfe; color: #1e3a8a; }
        .pill-cb     { background: #bbf7d0; color: #14532d; }
        .pill-sd     { background: #e5e7eb; color: #374151; }
        .pill-ijin   { background: #e2e8f0; color: #475569; }
        .pill-alpha  { background: #fecaca; color: #7f1d1d; }
        .pill-dispen { background: #e9d5ff; color: #4c1d95; }
        .pill-kosong { background: #f3f4f6; color: #9ca3af; border: 1px solid #d1d5db; }

        /* ─── SECTION WRAPPER ────────────────────────────── */
        .section-wrap {
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            overflow: hidden;
        }

        .section-header {
            background: #1e293b;
            padding: 7px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .section-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: #f1f5f9;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .pola-row { display: flex; gap: 8px; align-items: center; }
        .pola-label { font-size: 10px; color: #94a3b8; font-weight: 600; }

        .shift-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
            letter-spacing: 0.5px;
        }
        .sb-a   { background: #0ea5e9; color: #fff; }
        .sb-b   { background: #a855f7; color: #fff; }
        .sb-c   { background: #f97316; color: #fff; }
        .sb-off { background: #374151; color: #9ca3af; }

        .section-body { padding: 6px; }

        /* ─── 4-COLUMN ROTATING GRID ─────────────────────── */
        .rotating-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 5px;
        }

        .group-card {
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid #d1d5db;
        }

        /* Header backgrounds — warna pastel sesuai screenshot awal */
        .gc-a .group-card-header { background: #fbcfe8; }  /* pink-200 */
        .gc-b .group-card-header { background: #bbf7d0; }  /* green-200 */
        .gc-c .group-card-header { background: #fef08a; }  /* yellow-200 */
        .gc-d .group-card-header { background: #bfdbfe; }  /* blue-200 */

        /* Border accent */
        .gc-a   { border-color: #f472b6; }
        .gc-b   { border-color: #4ade80; }
        .gc-c   { border-color: #facc15; }
        .gc-d   { border-color: #60a5fa; }

        /* Row backgrounds per group */
        .gc-a  .group-emp-table tbody tr { background: #fdf2f8; }
        .gc-b  .group-emp-table tbody tr { background: #f0fdf4; }
        .gc-c  .group-emp-table tbody tr { background: #fefce8; }
        .gc-d  .group-emp-table tbody tr { background: #eff6ff; }

        .group-card-header {
            padding: 5px 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .group-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 14px;
            font-weight: 800;
            color: #111827;
            letter-spacing: 0.5px;
        }

        .group-hc { font-size: 10px; color: #374151; font-weight: 600; }

        /* Employee table */
        .group-emp-table { width: 100%; border-collapse: collapse; font-size: 10.5px; }

        .group-emp-table thead tr th {
            background: #f3f4f6;
            color: #6b7280;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 3px 5px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .group-emp-table tbody tr td {
            padding: 3px 6px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
            color: #111827;
            line-height: 1.2;
        }

        .group-emp-table tbody tr:last-child td { border-bottom: none; }
        .group-emp-table tbody tr:hover td { filter: brightness(0.96); }

        .emp-name {
            font-weight: 800;
            font-size: 11px;
            color: #000000;
            text-transform: uppercase;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 130px;
        }

        .emp-sub { font-size: 9px; color: #6b7280; text-transform: uppercase; }

        .status-chip {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-align: center;
            min-width: 42px;
            border: 1px solid rgba(0,0,0,0.08);
        }

        .sc-hadir  { background: #fde68a; color: #92400e; }
        .sc-ct     { background: #bfdbfe; color: #1e3a8a; }
        .sc-cb     { background: #bbf7d0; color: #14532d; }
        .sc-sd     { background: #e5e7eb; color: #374151; }
        .sc-ijin   { background: #e2e8f0; color: #475569; }
        .sc-alpha  { background: #fecaca; color: #7f1d1d; }
        .sc-dispen { background: #e9d5ff; color: #4c1d95; }
        .sc-kosong { background: #f3f4f6; color: #9ca3af; }

        .tag-kt {
            font-size: 10px;
            font-weight: 700;
            color: #1d4ed8;
            background: #dbeafe;
            padding: 2px 6px;
            border-radius: 6px;
            margin-top: 2px;
            display: inline-block;
        }

        .tag-pkwt {
            font-size: 10px;
            font-weight: 700;
            color: #92400e;
            background: #fef3c7;
            padding: 2px 6px;
            border-radius: 6px;
            margin-top: 2px;
            display: inline-block;
        }

        .tag-mg {
            font-size: 10px;
            font-weight: 700;
            color: #065f46;
            background: #d1fae5;
            padding: 2px 6px;
            border-radius: 6px;
            margin-top: 2px;
            display: inline-block;
        }

        .tag-pr {
            font-size: 10px;
            font-weight: 700;
            color: #6b21a8;
            background: #ede9fe;
            padding: 2px 6px;
            border-radius: 6px;
            margin-top: 2px;
            display: inline-block;
        }

        /* ─── STATIC GROUPS ──────────────────────────────── */
        .regular-groups {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 5px;
        }

        .regular-group-card {
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid #d1d5db;
        }

        .regular-group-header {
            background: #f3f4f6;
            border-bottom: 1px solid #d1d5db;
            padding: 5px 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .regular-group-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 14px;
            font-weight: 800;
            color: #111827;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* ─── FOOTER ─────────────────────────────────────── */
        .board-footer {
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 6px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .footer-total { display: flex; gap: 16px; align-items: center; }

        .ft-item { font-size: 11px; font-weight: 600; }
        .ft-total { font-size: 13px; font-weight: 800; color: #111827; }
        .ft-kt    { color: #1e40af; }
        .ft-pkwt  { color: #92400e; }
        .ft-mg    { color: #065f46; }
        .ft-pr    { color: #6b21a8; }

        .live-indicator {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: #9ca3af;
        }

        .live-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #22c55e;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
    </style>
</head>
<body>
    @php
        $statusMap = [
            'hadir'       => ['label' => 'HADIR',  'chip' => 'sc-hadir'],
            'ct'          => ['label' => 'CT',     'chip' => 'sc-ct'],
            'cb'          => ['label' => 'CB',     'chip' => 'sc-cb'],
            'sd'          => ['label' => 'SD',     'chip' => 'sc-sd'],
            'ijin'        => ['label' => 'IJIN',   'chip' => 'sc-ijin'],
            'alpha'       => ['label' => 'ALPHA',  'chip' => 'sc-alpha'],
            'ijin_dispen' => ['label' => 'DISPEN', 'chip' => 'sc-dispen'],
            'kosong'      => ['label' => '-',      'chip' => 'sc-kosong'],
        ];

        $groupDisplayNames = [
            'Group A' => 'Group 1',
            'Group B' => 'Group 2',
            'Group C' => 'Group 3',
            'Group D' => 'Group 4',
        ];

        $rotatingGroupKeys = ['Group A', 'Group B', 'Group C', 'Group D'];

        /*
         * $shiftAssignment dikirim dari controller:
         * [
         *   'Group A' => 'A',
         *   'Group B' => 'B',
         *   'Group C' => 'C',
         *   'Group D' => 'LIBUR',
         * ]
         */
        $shiftAssignment = $shiftAssignment ?? [];

        $shiftBadgeClass = [
            'A'     => 'sb-a',
            'B'     => 'sb-b',
            'C'     => 'sb-c',
            'LIBUR' => 'sb-off',
        ];

        $groupCardClass = [
            'Group A' => 'gc-a',
            'Group B' => 'gc-b',
            'Group C' => 'gc-c',
            'Group D' => 'gc-d',
        ];

        /* Totals */
        $totalHC     = 0;
        $typeSummary = ['KT' => 0, 'PKWT' => 0, 'MG80' => 0, 'PRAKERIN' => 0];

        foreach ($groupedByShift as $shiftGroups) {
            foreach ($shiftGroups as $groupUsers) {
                foreach ($groupUsers as $u) {
                    $totalHC++;
                    $t = strtolower($u->category ?? '');

                    if ($t === 'kt') {
                        $typeSummary['KT']++;
                    } elseif ($t === 'pkwt') {
                        $typeSummary['PKWT']++;
                    } elseif ($t === 'mg80') {
                        $typeSummary['MG80']++;
                    } elseif ($t === 'prakerin') {
                        $typeSummary['PRAKERIN']++;
                    }
                }
            }
        }

        $resolveStatus = function($user) use ($attendances, $dailyStatuses, $statusMap) {
            $att = $attendances->get($user->id);
            $ms  = $dailyStatuses->get($user->id);
            $key = ($ms && $ms->status_code) ? $ms->status_code : ($att ? 'hadir' : 'kosong');
            return $statusMap[$key];
        };

        $resolveType = function($user) {
            return match(strtolower($user->category ?? '')) {
                'kt'       => ['label' => 'KT',   'class' => 'tag-kt'],
                'pkwt'     => ['label' => 'PKWT', 'class' => 'tag-pkwt'],
                'mg80'     => ['label' => 'MG',   'class' => 'tag-mg'],
                'prakerin' => ['label' => 'PKR',  'class' => 'tag-pr'],
                default    => null,
            };
        };
    @endphp

    <div class="board-wrap">

        {{-- ═══ HEADER ═══ --}}
        <div class="board-header">
            <div>
                <h1>Absence PCB Assembly Department</h1>
                <div class="date-badge">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}</div>
            </div>
            <div class="brand-badge">
                <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="max-h-16 object-contain">
            </div>
        </div>

        {{-- ═══ LEGEND BAR ═══ --}}
        <div class="legend-bar">
            <span class="legend-title">Keterangan Status</span>
            <div class="legend-pills">
                <span class="pill pill-hadir">HADIR</span>
                <span class="pill pill-ct">CT</span>
                <span class="pill pill-cb">CB</span>
                <span class="pill pill-sd">SD</span>
                <span class="pill pill-ijin">IJIN</span>
                <span class="pill pill-alpha">ALPHA</span>
                <span class="pill pill-dispen">DISPEN</span>
                <span class="pill pill-kosong">KOSONG</span>
            </div>
        </div>

        {{-- ═══ 4 ROTATING GROUPS ═══ --}}
        <div class="section-wrap">
            <div class="section-header">
                <div class="section-title">⟳ &nbsp;4 Group Rotating Shift</div>
                <div class="pola-row">
                    <span class="pola-label">POLA HARI INI :</span>
                    @foreach($rotatingGroupKeys as $gk)
                        @php $as = $shiftAssignment[$gk] ?? null; @endphp
                        @if($as && $as !== 'LIBUR')
                            <span style="font-size:10px; font-weight:700; color:#94a3b8;">
                                {{ $groupDisplayNames[$gk] ?? $gk }}
                                <span class="shift-badge {{ $shiftBadgeClass[$as] ?? 'sb-off' }}">{{ $as }}</span>
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="section-body">
                <div class="rotating-grid">
                    @foreach($rotatingGroupKeys as $gk)
                        @php
                            $as = $shiftAssignment[$gk] ?? null;
                            $cc = $groupCardClass[$gk] ?? '';
                            $groupUsers = $groupedUsers[$gk] ?? collect();
                        @endphp

                        <div class="group-card {{ $cc }}">
                            <div class="group-card-header">
                                <div style="display:flex; align-items:center; gap:6px;">
                                    <span class="group-name">{{ $groupDisplayNames[$gk] ?? $gk }}</span>

                                    @if($as && $as !== 'LIBUR')
                                        <span class="shift-badge {{ $shiftBadgeClass[$as] ?? 'sb-off' }}">
                                            {{ $as }}
                                        </span>
                                    @endif
                                </div>

                                <span class="group-hc">HC {{ $groupUsers->count() }}</span>
                            </div>

                            <table class="group-emp-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NAMA</th>
                                        <th>POSISI</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groupUsers as $idx => $user)
                                        @php
                                            $st  = $resolveStatus($user);
                                            $typ = $resolveType($user);
                                            $pos = $user->positions->firstWhere('pivot.is_primary', true);
                                        @endphp
                                        <tr>
                                            <td style="color:#9ca3af; width:18px;">{{ $idx + 1 }}</td>
                                            <td>
                                                <div class="emp-name">{{ $user->name }}</div>
                                                @if($typ)
                                                    <span class="{{ $typ['class'] }}">{{ $typ['label'] }}</span>
                                                @endif
                                            </td>
                                            <td class="emp-sub">{{ $pos->name ?? '-' }}</td>
                                            <td>
                                                <span class="status-chip {{ $st['chip'] }}">{{ $st['label'] }}</span>
                                            </td>
                                        </tr>
                                    @endforeach

                                    @if($groupUsers->count() === 0)
                                        <tr>
                                            <td colspan="5" style="text-align:center; color:#9ca3af; padding:10px;">
                                                -
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ═══ STATIC GROUPS (1G1S, PRAKERIN, dll.) ═══ --}}
        @php
            $staticGroups = [];
            foreach ($groupedByShift as $shiftCode => $shiftGroups) {
                foreach ($shiftGroups as $groupName => $users) {
                    if (!in_array($groupName, $rotatingGroupKeys)) {
                        if (!isset($staticGroups[$groupName])) {
                            $staticGroups[$groupName] = collect();
                        }

                        $staticGroups[$groupName] = $staticGroups[$groupName]->merge($users)->unique('id')->values();
                    }
                }
            }
        @endphp

        @if(count($staticGroups) > 0)
            <div class="section-wrap">
                <div class="section-header">
                    <div class="section-title">1G1S</div>
                </div>
                <div class="section-body">
                    <div class="regular-groups">
                        @foreach($staticGroups as $groupName => $users)
                            <div class="regular-group-card">
                                <div class="regular-group-header">
                                    <span class="regular-group-name">{{ $groupName }}</span>
                                    <span style="font-size:10px; color:#6b7280; font-weight:600;">HC {{ $users->count() }}</span>
                                </div>
                                <table class="group-emp-table" style="background:#fff;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>NAMA</th>
                                            <th>POSISI</th>
                                            <th>STATUS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $idx => $user)
                                            @php
                                                $st  = $resolveStatus($user);
                                                $typ = $resolveType($user);
                                                $pos = $user->positions->firstWhere('pivot.is_primary', true);
                                            @endphp
                                            <tr style="background:#fff;">
                                                <td style="color:#9ca3af; width:18px;">{{ $idx + 1 }}</td>
                                                <td>
                                                    <div class="emp-name">{{ $user->name }}</div>
                                                    @if($typ)<span class="{{ $typ['class'] }}">{{ $typ['label'] }}</span>@endif
                                                </td>
                                                <td class="emp-sub">{{ $pos->name ?? '-' }}</td>
                                                <td><span class="status-chip {{ $st['chip'] }}">{{ $st['label'] }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- ═══ FOOTER ═══ --}}
        <div class="board-footer">
            <div class="footer-total">
                <div class="ft-item ft-total">TOTAL HC : {{ $totalHC }}</div>
                <div class="ft-item ft-kt"><span style="color:#9ca3af;">KT : </span>{{ $typeSummary['KT'] }}</div>
                <div class="ft-item ft-pkwt"><span style="color:#9ca3af;">PKWT : </span>{{ $typeSummary['PKWT'] }}</div>
                <div class="ft-item ft-mg"><span style="color:#9ca3af;">MG80% : </span>{{ $typeSummary['MG80'] }}</div>
                <div class="ft-item ft-pr"><span style="color:#9ca3af;">PRAKERIN : </span>{{ $typeSummary['PRAKERIN'] }}</div>
            </div>
            <div class="live-indicator">
                <div class="live-dot"></div>
                Auto-refresh setiap 60 detik &nbsp;|&nbsp; Last update: {{ now()->format('H:i:s') }}
            </div>
        </div>

    </div>

    <script>
        setTimeout(() => { window.location.reload(); }, 60000);

        document.addEventListener('keydown', function (e) {
        const isBack =
            e.key === 'Escape' ||
            e.key === 'Backspace' ||
            (e.altKey && e.key === 'ArrowLeft');

        if (isBack) {
            e.preventDefault();
            window.history.back();
        }
    });
    </script>
</body>
</html>
