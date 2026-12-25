<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\DailyAttendanceStatus;
use App\Models\DailyChecklist;
use App\Models\User;
use App\Models\Group;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\DailyChecklistExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\DailyAssignment;

class AttendanceController extends Controller
{
   public function index(Request $request)
    {
        $selectedDate = $request->date ?? now()->toDateString();
        $selectedGroup = $request->group_id;

        $usersQuery = User::with([
                'group',
                'line',
                'positions' => function ($query) {
                    $query->wherePivot('is_active', true);
                },
            ])
            ->where('role', 'user')
            ->where('is_active', true);

        if (!empty($selectedGroup)) {
            $usersQuery->where('group_id', $selectedGroup);
        }

        $users = $usersQuery
            ->orderBy('group_id')
            ->orderBy('employee_code')
            ->get();

        $attendances = Attendance::where('work_date', $selectedDate)
            ->get()
            ->keyBy('user_id');

        $dailyStatuses = DailyAttendanceStatus::where('work_date', $selectedDate)
            ->get()
            ->keyBy('user_id');
        
        $dailyAssignments = DailyAssignment::with('assignedGroup')
            ->where('work_date', $selectedDate)
            ->get()
            ->keyBy('user_id');

        $groupedUsers = $users->groupBy(function ($user) {
            return optional($user->group)->name ?? 'Tanpa Group';
        });

        $groups = Group::where('is_active', true)->orderBy('name')->get();

        return view('admin.attendance.index', compact(
            'selectedDate',
            'selectedGroup',
            'groups',
            'groupedUsers',
            'attendances',
            'dailyStatuses',
            'dailyAssignments'
        ));
    }

    public function destroy(Attendance $attendance)
    {
            $date = request('date');

    // hapus status manual dulu
    DailyAttendanceStatus::where('user_id', $attendance->user_id)
        ->whereDate('work_date', $attendance->work_date)
        ->delete();

    // lalu hapus attendance
    $attendance->delete();

        return redirect()->route('admin.attendance.index', ['date' => request('date')])
            ->with('success', 'Data absensi berhasil dihapus.');
    }

    public function clearToday(Request $request)
    {
        $date = $request->date ?? now()->toDateString();

        \App\Models\Attendance::whereDate('work_date', $date)->delete();
        \App\Models\DailyAttendanceStatus::whereDate('work_date', $date)->delete();
        \App\Models\DailyAssignment::whereDate('work_date', $date)->delete();

        return redirect()
            ->back()
            ->with('success', 'Absensi tanggal ' . $date . ' berhasil di-clear.');
    }

    public function editNoteForm(Attendance $attendance)
    {
        $attendance->load('user');

        return view('admin.attendance.note', compact('attendance'));
    }

    public function updateNote(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'note' => 'nullable|string|max:1000',
        ]);

        $attendance->update([
            'note' => $validated['note'],
        ]);

        return redirect()->route('admin.attendance.index', ['date' => $attendance->work_date->format('Y-m-d')])
            ->with('success', 'Catatan absensi berhasil disimpan.');
    }

    public function board(Request $request)
    {
        $selectedDate = $request->date ?? now()->toDateString();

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

        $attendances = Attendance::where('work_date', $selectedDate)
            ->get()
            ->keyBy('user_id');

        $dailyStatuses = DailyAttendanceStatus::where('work_date', $selectedDate)
            ->get()
            ->keyBy('user_id');

        $groupedUsers = $users->groupBy(function ($user) {
            return optional($user->group)->name ?? 'Tanpa Group';
        });

        return view('admin.attendance.board', compact(
            'selectedDate',
            'groupedUsers',
            'attendances',
            'dailyStatuses'
        ));
    }

    public function boardTv(Request $request)
    {
        $selectedDate = $request->date ?? now()->toDateString();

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

        $attendances = Attendance::where('work_date', $selectedDate)
            ->get()
            ->keyBy('user_id');

        $dailyStatuses = DailyAttendanceStatus::where('work_date', $selectedDate)
            ->get()
            ->keyBy('user_id');

        $dailyAssignments = DailyAssignment::with('assignedGroup')
            ->where('work_date', $selectedDate)
            ->get()
            ->keyBy('user_id');

        $shiftBuckets = [
            'A' => collect(),
            'B' => collect(),
            'C' => collect(),
            'UNASSIGNED' => collect(),
        ];

        foreach ($users as $user) {
            $attendance = $attendances->get($user->id);

            if ($attendance && $attendance->shift_code) {
                $shiftBuckets[$attendance->shift_code] = $shiftBuckets[$attendance->shift_code]->push($user);
                continue;
            }

            $shiftBuckets['UNASSIGNED'] = $shiftBuckets['UNASSIGNED']->push($user);
        }

        $groupedByShift = [];
        foreach ($shiftBuckets as $shift => $shiftUsers) {
            $groupedByShift[$shift] = $shiftUsers->groupBy(function ($user) {
                return optional($user->group)->name ?? 'Tanpa Group';
            });
        }

        $groupedUsers = $users->groupBy(function ($user) use ($dailyAssignments) {
            $assignment = $dailyAssignments->get($user->id);

            return $assignment?->assignedGroup?->name
                ?? optional($user->group)->name
                ?? 'Tanpa Group';
        });

        // shift badge per group diambil dari scan pertama yang masuk hari itu
        $shiftAssignment = [];

        foreach (['Group A', 'Group B', 'Group C', 'Group D'] as $groupName) {
            $groupUsers = $groupedUsers[$groupName] ?? collect();

            $firstAttendance = $groupUsers
                ->map(function ($user) use ($attendances) {
                    return $attendances->get($user->id);
                })
                ->filter()
                ->sortBy('checkin_at')
                ->first();

            $shiftAssignment[$groupName] = $firstAttendance?->shift_code;
        }

        return view('admin.attendance.board-tv', compact(
            'selectedDate',
            'groupedByShift',
            'groupedUsers',
            'attendances',
            'dailyStatuses',
            'shiftAssignment'
        ));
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

    public function assignToday(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'work_date' => 'required|date',
            'assigned_group_id' => 'required|exists:groups,id',
            'note' => 'nullable|string|max:500',
        ]);

        DailyAssignment::updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'work_date' => $validated['work_date'],
            ],
            [
                'assigned_group_id' => $validated['assigned_group_id'],
                'note' => $validated['note'] ?? null,
            ]
        );

        return redirect()->back()->with('success', 'Penugasan harian berhasil disimpan.');
    }

    public function removeAssignment(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'work_date' => 'required|date',
        ]);

        DailyAssignment::where('user_id', $validated['user_id'])
            ->where('work_date', $validated['work_date'])
            ->delete();

        return redirect()->back()->with('success', 'Penugasan harian berhasil dihapus.');
    }

    public function records(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $groupId = $request->group_id;
        $search = trim((string) $request->search);

        $query = \App\Models\Attendance::with([
            'user.group',
        ]);

        if ($startDate && $endDate) {
            $query->whereBetween('work_date', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('work_date', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('work_date', '<=', $endDate);
        } else {
            $query->whereDate('work_date', now()->toDateString());
        }

        if ($groupId) {
            $query->whereHas('user', function ($q) use ($groupId) {
                $q->where('group_id', $groupId);
            });
        }

        if ($search !== '') {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                ->orWhere('employee_code', 'like', '%' . $search . '%');
            });
        }

        $attendances = $query
            ->orderByDesc('work_date')
            ->orderByDesc('checkin_at')
            ->paginate(20)
            ->withQueryString();

        $groups = \App\Models\Group::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.records.index', compact(
            'attendances',
            'groups',
            'startDate',
            'endDate',
            'groupId',
            'search'
        ));
    }
}