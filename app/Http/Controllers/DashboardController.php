<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\DailyAssignment;
use App\Models\DailyAttendanceStatus;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $selectedDate = $request->date ?? now()->toDateString();
        $activeShift = $this->getActiveShift();
        $dashboardWorkDate = $this->resolveDashboardWorkDate($activeShift, $selectedDate);

        $users = User::with([
                'group',
                'line',
                'positions' => function ($query) {
                    $query->wherePivot('is_active', true);
                },
            ])
            ->where('role', 'user')
            ->where('is_active', true)
            ->orderBy('group_id')
            ->orderBy('employee_code')
            ->get();

        $attendances = Attendance::with('user')
            ->where('work_date', $dashboardWorkDate)
            ->where('shift_code', $activeShift)
            ->orderByDesc('checkin_at')
            ->get();

        $attendancesByUser = $attendances->keyBy('user_id');

        $dailyStatuses = DailyAttendanceStatus::where('work_date', $dashboardWorkDate)
            ->get()
            ->keyBy('user_id');

        $dailyAssignments = DailyAssignment::with('assignedGroup')
            ->where('work_date', $dashboardWorkDate)
            ->get()
            ->keyBy('user_id');

        $recentAttendances = $attendances->take(10);

        // Effective group, kalau nanti dipakai lagi di dashboard
        $groupedUsers = $users->groupBy(function ($user) use ($dailyAssignments) {
            $assignment = $dailyAssignments->get($user->id);

            return $assignment?->assignedGroup?->name
                ?? optional($user->group)->name
                ?? 'Tanpa Group';
        });

        $totalHC = $users->count();

        $activeShiftUserIds = $attendances
            ->pluck('user_id')
            ->unique();

        $totalHadirSaatIni = $activeShiftUserIds->count();
        $belumAbsen = max($totalHC - $totalHadirSaatIni, 0);
        $hadirPct = $totalHC > 0 ? round(($totalHadirSaatIni / $totalHC) * 100) : 0;

        // Gender dari yang hadir di shift aktif
        $maleCount = 0;
        $femaleCount = 0;

        // Tipe karyawan dari yang hadir di shift aktif
        $typeCount = [
            'KT' => 0,
            'PKWT' => 0,
            'MG80%' => 0,
            'PRAKERIN' => 0,
        ];

        foreach ($users as $user) {
            if (!$activeShiftUserIds->contains($user->id)) {
                continue;
            }

            $gender = strtoupper((string) ($user->gender ?? $user->sex ?? ''));

            if (in_array($gender, ['L', 'M', 'MALE', 'LAKI-LAKI'])) {
                $maleCount++;
            } elseif (in_array($gender, ['P', 'F', 'FEMALE', 'PEREMPUAN'])) {
                $femaleCount++;
            }

            $category = strtolower((string) $user->category);

            if ($category === 'kt') {
                $typeCount['KT']++;
            } elseif ($category === 'pkwt') {
                $typeCount['PKWT']++;
            } elseif ($category === 'mg80') {
                $typeCount['MG80%']++;
            } elseif ($category === 'prakerin') {
                $typeCount['PRAKERIN']++;
            }
        }

        $totalGenderAktif = $maleCount + $femaleCount;
        $malePct = $totalGenderAktif > 0 ? round(($maleCount / $totalGenderAktif) * 100) : 0;
        $femalePct = $totalGenderAktif > 0 ? 100 - $malePct : 0;

        $monthStart = \Carbon\Carbon::parse($selectedDate)->startOfMonth();
        $monthEnd = \Carbon\Carbon::parse($selectedDate)->endOfMonth();

        $daysInMonth = $monthStart->daysInMonth;

        $monthlyHadir = array_fill(1, $daysInMonth, 0);
        $monthlyAlpha = array_fill(1, $daysInMonth, 0);

        $monthlyAttendances = Attendance::whereBetween('work_date', [
                $monthStart->toDateString(),
                $monthEnd->toDateString()
            ])
            ->get()
            ->groupBy(function ($item) {
                return \Carbon\Carbon::parse($item->work_date)->day;
            });

        $monthlyStatuses = DailyAttendanceStatus::whereBetween('work_date', [
                $monthStart->toDateString(),
                $monthEnd->toDateString()
            ])
            ->get()
            ->groupBy(function ($item) {
                return \Carbon\Carbon::parse($item->work_date)->day;
            });

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dayAttendances = $monthlyAttendances->get($day, collect());
            $dayStatuses = $monthlyStatuses->get($day, collect());

            $monthlyHadir[$day] = $dayAttendances->pluck('user_id')->unique()->count();
            $monthlyAlpha[$day] = $dayStatuses->where('status_code', 'alpha')->count();
        }

        $chartLabels = range(1, $daysInMonth);
        $chartHadir = array_values($monthlyHadir);
        $chartAlpha = array_values($monthlyAlpha);

        return view('dashboard', compact(
            'selectedDate',
            'recentAttendances',
            'totalHC',
            'totalHadirSaatIni',
            'belumAbsen',
            'hadirPct',
            'maleCount',
            'femaleCount',
            'malePct',
            'femalePct',
            'typeCount',
            'activeShift',
            'chartLabels',
            'chartHadir',
            'chartAlpha',
            'monthStart',
        ));
    }

    private function getActiveShift(): ?string
    {
        $now = now()->format('H:i:s');

        if ($now >= '04:55:00' && $now < '13:50:00') {
            return 'A';
        }

        if ($now >= '13:50:00' && $now < '21:20:00') {
            return 'B';
        }

        return 'C';
    }

    private function resolveDashboardWorkDate(string $activeShift, string $selectedDate): string
    {
        // kalau user pilih tanggal manual, tetap pakai tanggal pilihan user
        if (request()->has('date') && request('date')) {
            return $selectedDate;
        }

        // untuk shift C setelah tengah malam, work_date dianggap hari sebelumnya
        if ($activeShift === 'C') {
            $now = now()->format('H:i:s');

            if ($now >= '00:00:00' && $now < '04:55:00') {
                return now()->subDay()->toDateString();
            }
        }

        return $selectedDate;
    }
}