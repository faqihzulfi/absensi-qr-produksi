<?php

namespace App\Http\Controllers;
  
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;
use App\Models\DailyChecklist;
use App\Models\DailyAttendanceStatus;
use App\Exports\DailyChecklistExport;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function scan(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|string',
        ]);

        $user = User::with('group')->where('qr_token', $request->qr_token)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        if (!$user->is_active) {
            return response()->json([
                'message' => 'User tidak aktif',
            ], 400);
        }

        if (!$user->group) {
            return response()->json([
                'message' => 'User belum memiliki group',
            ], 400);
        }

        $now = now();

        $shiftCode = $this->detectShiftCode($user, $now);
        $shiftSource = $this->detectShiftSource($user);
        $workDate = $this->detectWorkDate($shiftCode, $now);

        // anti double scan 5 detik
        $lastAttendance = Attendance::where('user_id', $user->id)
            ->latest('checkin_at')
            ->first();

        if ($lastAttendance && $lastAttendance->checkin_at->diffInSeconds($now) < 5) {
            return response()->json([
                'message' => 'Scan terlalu cepat, tunggu sebentar',
            ], 429);
        }

        $attendance = Attendance::where('user_id', $user->id)
            ->where('work_date', $workDate)
            ->where('shift_code', $shiftCode)
            ->first();

        // CHECK-IN
        if (!$attendance) {
            $request->validate([
                'wrist_ab_checked' => 'required|accepted',
                'wrist_bc_checked' => 'required|accepted',
                'shoes_right_checked' => 'required|accepted',
                'shoes_left_checked' => 'required|accepted',
                'cap_checked' => 'required|accepted',
            ], [
                'wrist_ab_checked.required' => 'Wajib check WS, ES, dan Cap sebelum check-in',
                'wrist_bc_checked.required' => 'Wajib check WS, ES, dan Cap sebelum check-in',
                'shoes_right_checked.required' => 'Wajib check WS, ES, dan Cap sebelum check-in',
                'shoes_left_checked.required' => 'Wajib check WS, ES, dan Cap sebelum check-in',
                'cap_checked.required' => 'Wajib check WS, ES, dan Cap sebelum check-in',
            ]);

            $attendance = Attendance::create([
                'user_id' => $user->id,
                'work_date' => $workDate,
                'shift_code' => $shiftCode,
                'shift_source' => $shiftSource,
                'checkin_at' => $now,
            ]);

            DailyChecklist::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'work_date' => $workDate,
                ],
                [
                    'wrist_ab_checked' => true,
                    'wrist_bc_checked' => true,
                    'shoes_right_checked' => true,
                    'shoes_left_checked' => true,
                    'cap_checked' => true,
                ]
            );

            DailyAttendanceStatus::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'work_date' => $workDate,
                ],
                [
                    'status_code' => 'hadir',
                ]
            );

            return response()->json([
                'message' => 'Check-in berhasil',
                'type' => 'checkin',
                'name' => $user->name,
                'shift' => $attendance->shift_code,
                'work_date' => $attendance->work_date->format('Y-m-d'),
                'time' => $attendance->checkin_at->format('H:i:s'),
                'shift_source' => $attendance->shift_source,
            ]);
        }

        // CHECK-OUT
        if (is_null($attendance->checkout_at)) {
            if ($attendance->checkin_at->diffInMinutes($now) < 30) {
                return response()->json([
                    'message' => 'Belum bisa checkout (minimal 30 menit setelah check-in)',
                ], 400);
            }

            $attendance->update([
                'checkout_at' => $now,
            ]);

            return response()->json([
                'message' => 'Check-out berhasil',
                'type' => 'checkout',
                'name' => $user->name,
                'shift' => $attendance->shift_code,
                'work_date' => $attendance->work_date->format('Y-m-d'),
                'time' => $attendance->checkout_at->format('H:i:s'),
                'shift_source' => $attendance->shift_source,
            ]);
        }

        return response()->json([
            'message' => 'Attendance untuk shift ini sudah lengkap',
            'name' => $user->name,
            'shift' => $attendance->shift_code,
            'work_date' => $attendance->work_date->format('Y-m-d'),
        ], 400);
    }

    private function detectShiftCode(User $user, Carbon $scanTime): string
    {
        $user->loadMissing('group');

        if ($user->group && $user->group->is_fixed_shift && $user->group->fixed_shift_code) {
            return $user->group->fixed_shift_code;
        }

        $time = $scanTime->format('H:i:s');

        // toleransi 2 jam sebelum shift mulai
        if ($time >= '04:55:00' && $time < '13:50:00') {
            return 'A';
        }

        if ($time >= '13:50:00' && $time < '21:20:00') {
            return 'B';
        }

        return 'C';
    }

    private function detectShiftSource(User $user): string
    {
        $user->loadMissing('group');

        if ($user->group && $user->group->is_fixed_shift) {
            return 'fixed_group';
        }

        return 'time_auto';
    }

    private function detectWorkDate(string $shiftCode, Carbon $scanTime): string
    {
        if ($shiftCode !== 'C') {
            return $scanTime->toDateString();
        }

        $time = $scanTime->format('H:i:s');

        // sebelum 04:55 masih dianggap shift C hari sebelumnya
        if ($time >= '00:00:00' && $time < '04:55:00') {
            return $scanTime->copy()->subDay()->toDateString();
        }

        return $scanTime->toDateString();
    }

    public function dailyChecklistWristStrapKtPkwt(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        $users = User::with('group')
            ->where('role', 'user')
            ->where('is_active', true)
            ->whereIn('category', ['kt', 'pkwt'])
            ->orderBy('employee_code')
            ->get();

        $checklists = DailyChecklist::whereBetween('work_date', [
                $startDate->toDateString(),
                $endDate->toDateString()
            ])
            ->get()
            ->groupBy(function ($item) {
                return $item->user_id . '_' . Carbon::parse($item->work_date)->day;
            });

        $title = 'Daily Check List Wrist Strap (Karyawan Tetap)';
        $routeName = 'admin.daily-checklist.wrist-strap.kt-pkwt';

        return view('admin.daily-checklist.wrist-strap', compact(
            'month',
            'startDate',
            'daysInMonth',
            'users',
            'checklists',
            'title',
            'routeName'
        ));
    }

    public function dailyChecklistWristStrapMagangPrakerin(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        $users = User::with('group')
            ->where('role', 'user')
            ->where('is_active', true)
            ->whereIn('category', ['mg80', 'prakerin'])
            ->orderBy('employee_code')
            ->get();

        $checklists = DailyChecklist::whereBetween('work_date', [
                $startDate->toDateString(),
                $endDate->toDateString()
            ])
            ->get()
            ->groupBy(function ($item) {
                return $item->user_id . '_' . Carbon::parse($item->work_date)->day;
            });

        $title = 'Daily Check List Wrist Strap (Magang + Prakerin)';
        $routeName = 'admin.daily-checklist.wrist-strap.magang-prakerin';

        return view('admin.daily-checklist.wrist-strap', compact(
            'month',
            'startDate',
            'daysInMonth',
            'users',
            'checklists',
            'title',
            'routeName'
        ));
    }

     public function exportDailyChecklistWristStrapKtPkwt(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        $users = User::with('group')
            ->where('role', 'user')
            ->where('is_active', true)
            ->whereIn('category', ['kt', 'pkwt'])
            ->orderBy('employee_code')
            ->get();

        $checklists = DailyChecklist::whereBetween('work_date', [
                $startDate->toDateString(),
                $endDate->toDateString()
            ])
            ->get()
            ->groupBy(function ($item) {
                return $item->user_id . '_' . Carbon::parse($item->work_date)->day;
            });

        $title = 'Daily Check List Wrist Strap (Karyawan Tetap)';
        $filename = 'daily-checklist-kt-pkwt-' . $month . '.xlsx';

        return Excel::download(
            new DailyChecklistExport($users, $checklists, $daysInMonth, $startDate, $title),
            $filename
        );
    }

    public function exportDailyChecklistWristStrapMagangPrakerin(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        $users = User::with('group')
            ->where('role', 'user')
            ->where('is_active', true)
            ->whereIn('category', ['mg80', 'prakerin'])
            ->orderBy('employee_code')
            ->get();

        $checklists = DailyChecklist::whereBetween('work_date', [
                $startDate->toDateString(),
                $endDate->toDateString()
            ])
            ->get()
            ->groupBy(function ($item) {
                return $item->user_id . '_' . Carbon::parse($item->work_date)->day;
            });

        $title = 'Daily Check List Wrist Strap (Magang + Prakerin)';
        $filename = 'daily-checklist-magang-prakerin-' . $month . '.xlsx';

        return Excel::download(
            new DailyChecklistExport($users, $checklists, $daysInMonth, $startDate, $title),
            $filename
        );
    }

    public function records(Request $request)
    {
        $query = \App\Models\Attendance::with(['user.group']);

        // FILTER DATE
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('work_date', [$request->start_date, $request->end_date]);
        } else {
            // default hari ini
            $query->whereDate('work_date', now());
        }

        // FILTER GROUP
        if ($request->group) {
            $query->whereHas('user.group', function ($q) use ($request) {
                $q->where('name', $request->group);
            });
        }

        // SEARCH NAMA / NIK
        if ($request->search) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('employee_code', 'like', '%' . $request->search . '%');
            });
        }

        $attendances = $query->orderByDesc('checkin_at')->paginate(20);

        return view('admin.records.index', compact('attendances'));
    }

        public function clearToday(Request $request)
    {
        $date = $request->date ?? now()->toDateString();

        \App\Models\Attendance::whereDate('work_date', $date)->delete();
        \App\Models\DailyAttendanceStatus::whereDate('work_date', $date)->delete();
        \App\Models\DailyAssignment::whereDate('work_date', $date)->delete();
        \App\Models\DailyChecklist::whereDate('work_date', $date)->delete();

        return redirect()
            ->back()
            ->with('success', 'Absensi tanggal ' . $date . ' berhasil di-clear.');
    }
}