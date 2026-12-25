<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyAttendanceStatus;
use Illuminate\Http\Request;

class DailyAttendanceStatusController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'work_date' => 'required|date',
            'status_code' => 'nullable|in:ct,cb,sd,ijin,alpha,ijin_dispen',
            'note' => 'nullable|string|max:1000',
        ]);

        // kalau status kosong, hapus record agar kembali kosong
        if (empty($validated['status_code'])) {
            DailyAttendanceStatus::where('user_id', $validated['user_id'])
                ->where('work_date', $validated['work_date'])
                ->delete();

            return back()->with('success', 'Status dikosongkan.');
        }

        DailyAttendanceStatus::updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'work_date' => $validated['work_date'],
            ],
            [
                'status_code' => $validated['status_code'],
                'note' => $validated['note'] ?? null,
                'set_by' => auth()->id(),
            ]
        );

        return back()->with('success', 'Status berhasil diupdate.');
    }
}