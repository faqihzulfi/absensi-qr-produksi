<x-app-layout>
<x-slot name="title">Dashboard PCB</x-slot>
<div class="py-8">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

    {{-- ═══ HEADER ═══ --}}
    <div class="bg-white shadow-sm rounded-2xl p-6 border border-gray-100">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 bg-gray-50 border border-gray-200 rounded-2xl flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="max-h-16 object-contain">
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
                    <p class="text-sm text-gray-500 mt-1">Ringkasan manpower dan absensi harian.</p>
                    <p class="text-sm text-gray-400 mt-1">{{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}</p>
                </div>
            </div>
            <div class="text-left sm:text-right">
                <p class="text-xs uppercase tracking-wide text-gray-400">Waktu Saat Ini</p>
                <h2 id="liveClock" class="text-3xl font-bold text-blue-600 mt-1">--:--:--</h2>
                <p id="liveDate" class="text-sm text-gray-400 mt-1">-</p>
            </div>
        </div>
    </div>

    {{-- ═══ STAT CARDS ═══ --}}
    @php
        $totalHC = $totalHC ?? 0;
        $totalHadirSaatIni = $totalHadirSaatIni ?? 0;
        $belumAbsen = $belumAbsen ?? 0;
        $hadirPct = $hadirPct ?? 0;

        $maleCount = $maleCount ?? 0;
        $femaleCount = $femaleCount ?? 0;
        $malePct = $malePct ?? 0;
        $femalePct = $femalePct ?? 0;

        $typeCount = $typeCount ?? [
            'KT' => 0,
            'PKWT' => 0,
            'MG80%' => 0,
            'PRAKERIN' => 0,
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        {{-- CARD 1: Hadir Shift Ini --}}
        <div class="rounded-2xl p-5 text-white" style="background:#2d5fa6;">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide"
                    style="color:rgba(255,255,255,0.65);">
                        Hadir Shift Ini
                    </p>

                    <h3 class="text-6xl font-extrabold mt-2 tracking-tight"
                        style="text-shadow: 0 4px 12px rgba(0,0,0,0.25);">
                        {{ $totalHadirSaatIni }}
                    </h3>

                    <p class="text-sm mt-1" style="color:rgba(255,255,255,0.7);">
                        Orang
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                    style="background:rgba(255,255,255,0.14);">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M2 20c0-4 3.1-7 7-7s7 3 7 7"/>
                        <circle cx="17" cy="9" r="3"/>
                        <path d="M22 20c0-3-2.3-5.5-5-5.5"/>
                    </svg>
                </div>
            </div>

            <div class="w-full rounded-full h-2 mt-5" style="background:rgba(255,255,255,0.2);">
                <div class="h-2 rounded-full transition-all duration-500"
                    style="background:#60a5fa; width:{{ $hadirPct }}%;"></div>
            </div>
        </div>

        {{-- CARD 2: Rasio Male / Female --}}
        <div class="rounded-2xl p-5 text-white" style="background:#1e4d94;">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide" style="color:rgba(255,255,255,0.65);">Rasio Male / Female</p>
                    <h3 class="text-4xl font-bold mt-1">
                        {{ $malePct }}%
                        <span class="text-base font-normal" style="opacity:0.65;">M</span>
                    </h3>
                </div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background:rgba(255,255,255,0.14);">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="10" cy="8" r="4"/><path d="M2 20c0-4 3.6-7 8-7"/>
                        <circle cx="17" cy="11" r="3"/><path d="M14 20c0-3 1.3-5 3-5s3 2 3 5"/>
                    </svg>
                </div>
            </div>

            {{-- Gender bar --}}
            <div class="w-full rounded-full h-1.5 mb-2 overflow-hidden flex" style="background:rgba(255,255,255,0.2);">
                <div style="background:#60a5fa; width:{{ $malePct }}%;"></div>
                <div style="background:#f9a8d4; width:{{ $femalePct }}%;"></div>
            </div>
            <div class="flex justify-between text-xs mb-3" style="color:rgba(255,255,255,0.6);">
                <span class="flex items-center gap-1">
                    <span class="inline-block w-2 h-2 rounded-full" style="background:#60a5fa;"></span>
                    Male · {{ $maleCount }}
                </span>
                <span class="flex items-center gap-1">
                    <span class="inline-block w-2 h-2 rounded-full" style="background:#f9a8d4;"></span>
                    Female · {{ $femaleCount }}
                </span>
            </div>

            <div class="grid grid-cols-3 gap-2 mb-3">
                <div>
                    <div class="text-lg font-bold">{{ ($typeCount['KT'] ?? 0) + ($typeCount['PKWT'] ?? 0) }}</div>
                    <div class="text-xs" style="color:rgba(255,255,255,0.5);">KT + PKWT</div>
                </div>
                <div>
                    <div class="text-lg font-bold">{{ $typeCount['MG80%'] ?? 0 }}</div>
                    <div class="text-xs" style="color:rgba(255,255,255,0.5);">MG80%</div>
                </div>
                <div>
                    <div class="text-lg font-bold">{{ $typeCount['PRAKERIN'] ?? 0 }}</div>
                    <div class="text-xs" style="color:rgba(255,255,255,0.5);">Prakerin</div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-3" style="border-top:1px solid rgba(255,255,255,0.14);">
                <span class="text-xs" style="color:rgba(255,255,255,0.55);">Total HC · {{ $totalHC }}</span>
            </div>
        </div>

        {{-- CARD 3: Shift Aktif Sekarang --}}
        <div class="rounded-2xl p-5 text-white" style="background:#163d7a;">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide" style="color:rgba(255,255,255,0.65);">Shift Aktif Sekarang</p>
                    <h3 id="shiftLabel" class="text-4xl font-bold mt-1">—</h3>
                </div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background:rgba(255,255,255,0.14);">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                    </svg>
                </div>
            </div>

            {{-- Shift badges --}}
            <div class="flex gap-2 flex-wrap mb-3">
                <span id="badge-a" class="text-xs font-semibold px-3 py-1 rounded-lg" style="background:rgba(255,255,255,0.12);color:rgba(255,255,255,0.5);">
                    A · 06:55–15:50
                </span>
                <span id="badge-b" class="text-xs font-semibold px-3 py-1 rounded-lg" style="background:rgba(255,255,255,0.12);color:rgba(255,255,255,0.5);">
                    B · 15:50–23:20
                </span>
                <span id="badge-c" class="text-xs font-semibold px-3 py-1 rounded-lg" style="background:rgba(255,255,255,0.12);color:rgba(255,255,255,0.5);">
                    C · 23:25–06:55
                </span>
            </div>

            <p id="shiftRemaining" class="text-xs mb-3" style="color:rgba(255,255,255,0.5);">Menghitung...</p>

            <div class="flex items-center justify-between pt-3" style="border-top:1px solid rgba(255,255,255,0.14);">
                <span class="text-xs" style="color:rgba(255,255,255,0.55);">Berdasarkan jam saat ini</span>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white shadow-sm rounded-2xl p-6 border border-gray-100">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Monthly Attendance Report</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $monthStart->format('F Y') }}
                        </p>
                    </div>

                    <span class="px-3 py-1 rounded-xl bg-blue-50 text-blue-700 text-sm font-semibold">
                        {{ $monthStart->format('F Y') }}
                    </span>
                </div>

                <div class="h-80">
                    <canvas id="monthlyAttendanceChart"></canvas>
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-2xl p-6 border border-gray-100">
                <div class="flex items-center justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Aktivitas Hari Ini</h2>
                        <p class="text-sm text-gray-500 mt-1">Scan terbaru hari ini.</p>
                    </div>

                    <a href="{{ route('admin.records') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-700">
                        Lihat semua
                    </a>
                </div>

                <div class="space-y-4">
                    @forelse ($recentAttendances->take(5) as $attendance)
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold text-sm shrink-0">
                                {{ strtoupper(substr($attendance->user->name ?? 'U', 0, 2)) }}
                            </div>

                            <div class="min-w-0">
                                <div class="font-medium text-gray-900 truncate">
                                    {{ $attendance->user->name ?? '-' }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $attendance->checkin_at ? $attendance->checkin_at->format('H:i') : '--:--' }}
                                    · Shift {{ $attendance->shift_code ?? '-' }}
                                    · {{ optional($attendance->user->group)->name ?? 'Tanpa Group' }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500">
                            Belum ada aktivitas hari ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
</div>
</div>

<script src="{{ asset('js/chart.js') }}"></script>

<script>
    function pad(n) { return String(n).padStart(2, '0'); }

    function getShift(h, m) {
        const t = h * 60 + m;
        if (t >= 6*60+55 && t < 15*60+50) return 'A';
        if (t >= 14*60+55 && t < 23*60+50) return 'B';
        if (t >= 22*60+55 || t < 7*60+50) return 'C';
        return null;
    }

    function shiftEndMinutes(shift) {
        if (shift === 'A') return 15*60+50;
        if (shift === 'B') return 23*60+50;
        if (shift === 'C') return 7*60+50;
        return null;
    }

    const BADGE_ACTIVE = 'background:#fff;color:#1a2a4a;';
    const BADGE_OFF = 'background:rgba(255,255,255,0.12);color:rgba(255,255,255,0.5);';

    function updateDashboard() {
        const now = new Date();
        const h = now.getHours();
        const m = now.getMinutes();
        const s = now.getSeconds();

        document.getElementById('liveClock').textContent =
            pad(h) + ':' + pad(m) + ':' + pad(s);

        document.getElementById('liveDate').textContent =
            now.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });

        const shift = getShift(h, m);

        document.getElementById('badge-a').style.cssText =
            `font-size:12px;font-weight:600;padding:4px 12px;border-radius:8px;` + (shift === 'A' ? BADGE_ACTIVE : BADGE_OFF);
        document.getElementById('badge-b').style.cssText =
            `font-size:12px;font-weight:600;padding:4px 12px;border-radius:8px;` + (shift === 'B' ? BADGE_ACTIVE : BADGE_OFF);
        document.getElementById('badge-c').style.cssText =
            `font-size:12px;font-weight:600;padding:4px 12px;border-radius:8px;` + (shift === 'C' ? BADGE_ACTIVE : BADGE_OFF);

        if (shift) {
            document.getElementById('shiftLabel').textContent = 'Shift ' + shift;

            let endMin = shiftEndMinutes(shift);
            let nowMin = h * 60 + m;

            if (shift === 'C' && nowMin > endMin) {
                endMin += 24 * 60;
            }

            const diff = endMin - nowMin;
            const rh = Math.floor(diff / 60);
            const rm = diff % 60;

            document.getElementById('shiftRemaining').textContent =
                'Sisa: ' + rh + ' jam ' + rm + ' menit lagi';
        } else {
            document.getElementById('shiftLabel').textContent = 'Di luar shift';
            document.getElementById('shiftRemaining').textContent = 'Tidak ada shift aktif saat ini';
        }
    }

    updateDashboard();
    setInterval(updateDashboard, 1000);

    const ctx = document.getElementById('monthlyAttendanceChart');

    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    {
                        label: 'Hadir',
                        data: @json($chartHadir),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.12)',
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3,
                    },
                    {
                        label: 'Alpha',
                        data: @json($chartAlpha),
                        borderColor: '#f87171',
                        backgroundColor: 'rgba(248, 113, 113, 0.08)',
                        tension: 0.35,
                        borderDash: [4, 4],
                        fill: false,
                        pointRadius: 2,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }
</script>
</x-app-layout>
