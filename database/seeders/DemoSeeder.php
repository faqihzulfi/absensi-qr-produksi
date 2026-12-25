<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\DailyAttendanceStatus;
use App\Models\DailyChecklist;
use App\Models\Group;
use App\Models\Line;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Data fiktif untuk demo lokal. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'employee_code' => 'ADM001',
            'name' => 'Admin Demo',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();

        $lines = Line::pluck('id');
        $groups = Group::pluck('id');

        foreach (range(1, 40) as $i) {
            User::create([
                'employee_code' => sprintf('DEMO%03d', $i),
                'name' => "Karyawan Demo $i",
                'role' => 'user',
                'category' => ['kt', 'pkwt', 'mg80', 'prakerin'][$i % 4],
                'gender' => $i % 2 ? 'male' : 'female',
                'line_id' => $lines[$i % $lines->count()],
                'group_id' => $groups[$i % $groups->count()],
            ]);
        }

        $this->seedAttendance();
    }

    /** Absensi fiktif dari awal bulan sampai saat seeder dijalankan. */
    private function seedAttendance(): void
    {
        mt_srand(2026);
        $starts = ['A' => '06:55', 'B' => '15:50', 'C' => '23:20'];
        $users = User::with('group')->where('role', 'user')->get();

        for ($day = now()->startOfMonth(); $day->lte(now()); $day->addDay()) {
            if ($day->isSunday()) {
                continue;
            }

            $date = $day->toDateString();

            foreach ($users as $user) {
                $shift = $user->group->fixed_shift_code
                    ?? (['A' => 'A', 'B' => 'B', 'C' => 'C'][$user->group->code] ?? 'A');
                $checkin = $day->copy()->setTimeFromTimeString($starts[$shift])->subMinutes(mt_rand(3, 25));

                if ($checkin->isFuture()) {
                    continue;
                }

                $key = ['user_id' => $user->id, 'work_date' => $date];

                if (mt_rand(1, 100) <= 8) {
                    DailyAttendanceStatus::create($key + ['status_code' => ['alpha', 'ijin'][mt_rand(0, 1)]]);
                    continue;
                }

                $checkout = $checkin->copy()->addMinutes(mt_rand(510, 540));

                Attendance::create($key + [
                    'shift_code' => $shift,
                    'shift_source' => $user->group->is_fixed_shift ? 'fixed_group' : 'time_auto',
                    'checkin_at' => $checkin,
                    'checkout_at' => $checkout->isFuture() ? null : $checkout,
                ]);
                DailyChecklist::create($key + [
                    'wrist_ab_checked' => true,
                    'wrist_bc_checked' => true,
                    'shoes_right_checked' => true,
                    'shoes_left_checked' => true,
                    'cap_checked' => true,
                ]);
                DailyAttendanceStatus::create($key + ['status_code' => 'hadir']);
            }
        }
    }
}