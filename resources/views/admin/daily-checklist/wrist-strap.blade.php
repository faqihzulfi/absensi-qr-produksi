<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css'])
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 16px;
            color: #000;
            font-size: 12px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .topbar-left {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        .btn {
            padding: 7px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            border: 1px solid #d1d5db;
            background: white;
            color: #111827;
            cursor: pointer;
            display: inline-block;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .btn-active {
            background: #1e40af;
            color: white;
            border-color: #1e40af;
        }

        .sheet {
            background: #fff;
            border: 1px solid #000;
            padding: 14px;
            overflow: hidden;
        }

        .doc-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .doc-company-left {
            font-size: 15px;
            font-weight: 700;
            color: #1d4ed8;
            min-width: 90px;
        }

        .doc-company-center {
            flex: 1;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: #111;
            padding: 0 12px;
        }

        .doc-spacer { min-width: 90px; }

        .doc-title {
            text-align: center;
            font-weight: 700;
            font-size: 16px;
            text-decoration: underline;
            margin-bottom: 2px;
        }

        .doc-subtitle {
            text-align: center;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .standart-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 10px;
            font-size: 11px;
        }

        .standart-title {
            font-weight: 700;
            margin-bottom: 2px;
        }

        .checklist-wrap {
            overflow: auto;
            width: 100%;
        }

        .checklist-inner {
            width: max-content;
        }

        table.checklist {
            border-collapse: separate;
            border-spacing: 0;
            width: max-content;
            font-size: 10px;
            table-layout: fixed;
        }

        table.checklist th,
        table.checklist td {
            border: 0;
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 2px 3px;
            text-align: center;
            white-space: nowrap;
            background: #fff;
        }

        table.checklist tr > *:first-child {
            border-left: 1px solid #000;
        }

        table.checklist thead tr:first-child > * {
            border-top: 1px solid #000;
        }

        table.checklist th {
            background: #f1f5f9;
            font-weight: 700;
        }

        table.checklist td.left,
        table.checklist th.left {
            text-align: left;
            padding-left: 5px;
        }

        .sticky-col {
            position: sticky;
            background: #fff !important;
            background-clip: padding-box;
            z-index: 5;
        }

        thead .sticky-col {
            background: #f1f5f9 !important;
            z-index: 10;
        }

        .sticky-col-1 { left: 0; }
        .sticky-col-2 { left: 24px; }
        .sticky-col-3 { left: 82px; }
        .sticky-col-4 {
            left: 222px;
            box-shadow: 2px 0 0 #000;
        }

        .col-no   { width: 24px;  min-width: 24px; }
        .col-id   { width: 58px;  min-width: 58px; }
        .col-user { width: 140px; min-width: 140px; }
        .col-date { width: 34px;  min-width: 34px; }

        .th-day {
            background: #dbeafe !important;
            font-size: 10px;
            width: 18px;
            min-width: 18px;
        }

        .th-ws { background: #dcfce7 !important; }
        .th-es { background: #fef9c3 !important; }
        .th-c  { background: #fee2e2 !important; }

        .th-sub {
            background: #f8fafc !important;
            font-size: 9px;
            width: 18px;
            min-width: 18px;
        }

        .td-check {
            width: 18px;
            min-width: 18px;
            font-weight: 700;
            font-size: 11px;
        }

        tbody tr:nth-child(even) td { background: #f9fafb; }
        tbody tr:nth-child(odd) td  { background: #fff; }

        tbody tr:nth-child(even) td.sticky-col { background: #f9fafb !important; }
        tbody tr:nth-child(odd) td.sticky-col  { background: #fff !important; }

        tbody tr:hover td {
            background: #f3f4f6;
        }

        tbody tr:hover td.sticky-col {
            background: #f3f4f6 !important;
        }

        @media print {
            body    { background: white; padding: 0; }
            .topbar { display: none; }
            .sheet  { border: none; padding: 0; overflow: visible; }
            .checklist-wrap { overflow: visible; }
            .checklist-inner { width: auto; min-width: auto; }
        }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="topbar-left">
            <a href="{{ route('dashboard') }}" class="btn">← Kembali</a>
            <a href="{{ route('admin.daily-checklist.wrist-strap.kt-pkwt') }}"
               class="btn {{ request()->routeIs('admin.daily-checklist.wrist-strap.kt-pkwt') ? 'btn-active' : '' }}">
                KT + PKWT
            </a>
            <a href="{{ route('admin.daily-checklist.wrist-strap.magang-prakerin') }}"
               class="btn {{ request()->routeIs('admin.daily-checklist.wrist-strap.magang-prakerin') ? 'btn-active' : '' }}">
                Magang + Prakerin
            </a>
        </div>

        <form method="GET" action="{{ route($routeName) }}" class="topbar-left">
            <input type="month" name="month" value="{{ $month }}" class="btn">
            <button type="submit" class="btn btn-primary">Filter</button>
            @if ($routeName === 'admin.daily-checklist.wrist-strap.kt-pkwt')
                <a href="{{ route('admin.daily-checklist.wrist-strap.kt-pkwt.export', ['month' => $month]) }}"
                   class="btn btn-primary">
                    ⬇ Export Excel
                </a>
            @elseif ($routeName === 'admin.daily-checklist.wrist-strap.magang-prakerin')
                <a href="{{ route('admin.daily-checklist.wrist-strap.magang-prakerin.export', ['month' => $month]) }}"
                   class="btn btn-primary">
                    ⬇ Export Excel
                </a>
            @endif
        </form>
    </div>

    <div class="sheet">

        <div class="doc-header">
            <div class="doc-company-left">Contoh</div>
            <div class="doc-company-center">
                PT Contoh Manufaktur Indonesia
            </div>
            <div class="doc-spacer"></div>
        </div>

        <div class="doc-title">{{ $title }}</div>
        <div class="doc-subtitle">
            Month : {{ $startDate->format('F') }}
            &nbsp;&nbsp;&nbsp;
            Year : {{ $startDate->format('Y') }}
        </div>

        <div class="standart-grid">
            <div>
                <div class="standart-title">Standart WS :</div>
                <div>Point A - B &nbsp;( OK / ✓ )</div>
                <div>*. Warna hijau ( Good ) ON</div>
                <div>*. Warna merah ( Low &amp; High ) OFF</div>
            </div>
            <div>
                <div class="standart-title">Point B - C &nbsp;( OK / ✓ )</div>
                <div>*. Warna hijau ( Good ) ON</div>
                <div>*. Warna merah ( Low ) ON</div>
                <div>*. Warna merah ( High ), hijau ( Good ) ON bergantian/bersamaan</div>
            </div>
        </div>

        <div class="checklist-wrap">
            <div class="checklist-inner">
                <table class="checklist">
                    <thead>
                        <tr>
                            <th rowspan="4" class="col-no sticky-col sticky-col-1">No.</th>
                            <th rowspan="4" class="col-id sticky-col sticky-col-2">No. ID</th>
                            <th rowspan="4" class="col-user left sticky-col sticky-col-3">User</th>
                            <th rowspan="4" class="col-date sticky-col sticky-col-4">Date.</th>
                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                <th colspan="5" class="th-day">{{ $day }}</th>
                            @endfor
                        </tr>

                        <tr>
                            <th colspan="{{ $daysInMonth * 5 }}" style="background:#f0f9ff; font-size:10px;">
                                Judgment
                            </th>
                        </tr>

                        <tr>
                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                <th colspan="2" class="th-ws">WS</th>
                                <th colspan="2" class="th-es">ES</th>
                                <th class="th-c">C</th>
                            @endfor
                        </tr>

                        <tr>
                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                <th class="th-sub">A-B</th>
                                <th class="th-sub">B-C</th>
                                <th class="th-sub">Right</th>
                                <th class="th-sub">Left</th>
                                <th class="th-sub">OK</th>
                            @endfor
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr>
                                <td class="sticky-col sticky-col-1">{{ $index + 1 }}</td>
                                <td class="sticky-col sticky-col-2">{{ $user->employee_code }}</td>
                                <td class="left sticky-col sticky-col-3">{{ $user->name }}</td>
                                <td class="sticky-col sticky-col-4"></td>

                                @for ($day = 1; $day <= $daysInMonth; $day++)
                                    @php
                                        $key = $user->id . '_' . $day;
                                        $checklist = $checklists->get($key)?->first();
                                    @endphp

                                    <td class="td-check">{{ $checklist?->wrist_ab_checked ? '✓' : '' }}</td>
                                    <td class="td-check">{{ $checklist?->wrist_bc_checked ? '✓' : '' }}</td>
                                    <td class="td-check">{{ $checklist?->shoes_right_checked ? '✓' : '' }}</td>
                                    <td class="td-check">{{ $checklist?->shoes_left_checked ? '✓' : '' }}</td>
                                    <td class="td-check">{{ $checklist?->cap_checked ? '✓' : '' }}</td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>