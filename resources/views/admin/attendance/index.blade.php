<x-app-layout>
    <x-slot name="title">Attendance</x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-100">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

                    {{-- KIRI: FILTER --}}
                    <form id="attendance-filter-form"
                        action="{{ route('admin.attendance.index') }}"
                        method="GET"
                        class="flex items-center gap-2 flex-wrap">

                        <input
                            type="date"
                            name="date"
                            value="{{ $selectedDate }}"
                            class="border border-gray-300 rounded-lg px-3 py-2"
                            onchange="this.form.submit()"
                        >

                        <select
                            name="group_id"
                            class="border border-gray-300 rounded-lg px-3 py-2"
                            onchange="this.form.submit()"
                        >
                            <option value="">All Groups</option>
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}" {{ (string) $selectedGroup === (string) $group->id ? 'selected' : '' }}>
                                    {{ $group->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    {{-- KANAN: CLEAR --}}
                    <form action="{{ route('admin.attendance.clearToday') }}" method="POST"
                        onsubmit="return confirm('Yakin mau clear absensi untuk tanggal ini?')">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="date" value="{{ $selectedDate }}">

                        <button type="submit"
                                class="px-6 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition">
                            Clear Absensi Hari Ini
                        </button>
                    </form>

                </div>

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @forelse ($groupedUsers as $groupName => $users)
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-3">
                            {{ $groupName }}
                        </h2>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm border rounded-lg overflow-hidden">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-600">
                                        <th class="px-4 py-2 text-left">No</th>
                                        <th class="px-4 py-2 text-left">Emp Code</th>
                                        <th class="px-4 py-2 text-left">Nama</th>
                                        <th class="px-4 py-2 text-left">Line</th>
                                        <th class="px-4 py-2 text-left">Posisi</th>
                                        <th class="px-4 py-2 text-left">Shift</th>
                                        <th class="px-4 py-2 text-left">Check In</th>
                                        <th class="px-4 py-2 text-left">Check Out</th>
                                        <th class="px-4 py-2 text-left">Status</th>
                                        <th class="px-4 py-2 text-left">Note</th>
                                        <th class="px-4 py-2 text-left">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($users as $user)
                                        @php
                                            $assignment = $dailyAssignments->get($user->id);
                                            $attendance = $attendances->get($user->id);
                                            $manualStatus = $dailyStatuses->get($user->id);
                                            $primaryPosition = $user->positions->firstWhere('pivot.is_primary', true);

                                            $statusText = '-';
                                            $badgeClass = 'bg-gray-100 text-gray-500';

                                            if ($manualStatus && $manualStatus->status_code) {
                                                switch ($manualStatus->status_code) {
                                                    case 'hadir':
                                                        $statusText = 'Hadir';
                                                        $badgeClass = 'bg-yellow-100 text-yellow-700';
                                                        break;
                                                    case 'ct':
                                                        $statusText = 'CT';
                                                        $badgeClass = 'bg-blue-100 text-blue-700';
                                                        break;
                                                    case 'cb':
                                                        $statusText = 'CB';
                                                        $badgeClass = 'bg-green-100 text-green-700';
                                                        break;
                                                    case 'sd':
                                                        $statusText = 'SD';
                                                        $badgeClass = 'bg-gray-200 text-gray-700';
                                                        break;
                                                    case 'ijin':
                                                        $statusText = 'Ijin';
                                                        $badgeClass = 'bg-slate-100 text-slate-700';
                                                        break;
                                                    case 'alpha':
                                                        $statusText = 'Alpha';
                                                        $badgeClass = 'bg-red-100 text-red-700';
                                                        break;
                                                    case 'ijin_dispen':
                                                        $statusText = 'Dispen';
                                                        $badgeClass = 'bg-purple-100 text-purple-700';
                                                        break;
                                                }
                                            } elseif ($attendance) {
                                                $statusText = 'Hadir';
                                                $badgeClass = 'bg-yellow-100 text-yellow-700';
                                            }
                                        @endphp

                                        <tr class="hover:bg-gray-50 {{ $attendance ? 'bg-yellow-50' : '' }}">
                                            <td class="px-4 py-2">{{ $loop->iteration }}</td>

                                            <td class="px-4 py-2">
                                                {{ $user->employee_code ?? '-' }}
                                            </td>

                                            <td class="px-4 py-2 font-medium text-gray-800">
                                                {{ $user->name }}
                                            </td>

                                            <td class="px-4 py-2">
                                                {{ optional($user->line)->name ?? '-' }}
                                            </td>

                                            <td class="px-4 py-2">
                                                {{ $primaryPosition->name ?? '-' }}
                                            </td>

                                            <td class="px-4 py-2">
                                                {{ $attendance?->shift_code ?? '-' }}
                                            </td>

                                            <td class="px-4 py-2">
                                                {{ $attendance?->checkin_at ? $attendance->checkin_at->format('H:i:s') : '-' }}
                                            </td>

                                            <td class="px-4 py-2">
                                                {{ $attendance?->checkout_at ? $attendance->checkout_at->format('H:i:s') : '-' }}
                                            </td>

                                            <td class="px-4 py-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                                            {{ $statusText }}
                                                        </span>

                                                        <form action="{{ route('admin.attendance-status.update') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                                                            <input type="hidden" name="work_date" value="{{ $selectedDate }}">

                                                            <select name="status_code"
                                                                onchange="this.form.submit()"
                                                                class="border rounded px-2 py-1 text-xs"
                                                                {{ $attendance ? 'disabled' : '' }}>
                                                                <option value="">-</option>
                                                                <option value="ct" {{ optional($manualStatus)->status_code === 'ct' ? 'selected' : '' }}>CT</option>
                                                                <option value="cb" {{ optional($manualStatus)->status_code === 'cb' ? 'selected' : '' }}>CB</option>
                                                                <option value="sd" {{ optional($manualStatus)->status_code === 'sd' ? 'selected' : '' }}>SD</option>
                                                                <option value="ijin" {{ optional($manualStatus)->status_code === 'ijin' ? 'selected' : '' }}>Ijin</option>
                                                                <option value="alpha" {{ optional($manualStatus)->status_code === 'alpha' ? 'selected' : '' }}>Alpha</option>
                                                                <option value="ijin_dispen" {{ optional($manualStatus)->status_code === 'ijin_dispen' ? 'selected' : '' }}>Dispen</option>
                                                            </select>
                                                        </form>

                                                        <td class="px-4 py-2 max-w-[220px]">
                                                        <div class="flex items-center gap-2">
                                                            <div class="text-xs text-gray-600 truncate flex-1" title="{{ $attendance?->note }}">
                                                                {{ $attendance?->note ?: '-' }}
                                                            </div>

                                                            @if($attendance)
                                                                <a href="{{ route('admin.attendance.note.form', $attendance->id) }}"
                                                                class="inline-flex items-center px-2 py-1 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600 transition whitespace-nowrap">
                                                                    Edit
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </td>

                                                <td class="px-4 py-2 space-y-2">

                                                {{-- ASSIGN FORM --}}
                                                <form action="{{ route('admin.attendance.assign-today') }}" method="POST" class="flex items-center gap-2">
                                                    @csrf
                                                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                                                    <input type="hidden" name="work_date" value="{{ $selectedDate }}">

                                                    <select name="assigned_group_id" class="border rounded px-2 py-1 text-xs">
                                                        <option value="">Group</option>
                                                        @foreach ($groups as $group)
                                                            <option value="{{ $group->id }}"
                                                                {{ optional($assignment)->assigned_group_id == $group->id ? 'selected' : '' }}>
                                                                {{ $group->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    <button type="submit" class="px-2 py-1 bg-blue-600 text-white rounded text-xs">
                                                        Assign
                                                    </button>
                                                </form>

                                                {{-- ASSIGN INFO --}}
                                                @if ($assignment)
                                                    <div class="text-xs text-blue-600">
                                                        → {{ $assignment->assignedGroup->name }}
                                                    </div>

                                                    {{-- RESET --}}
                                                    <form action="{{ route('admin.attendance.remove-assignment') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                                                        <input type="hidden" name="work_date" value="{{ $selectedDate }}">

                                                        <button type="submit" class="text-xs text-red-600">
                                                            Reset
                                                        </button>
                                                    </form>
                                                @endif

                                                {{-- EXISTING ACTION --}}
                                                @if ($attendance)
                                                    <a href="{{ route('admin.attendance.note.form', $attendance->id) }}"
                                                    class="text-gray-600 hover:underline text-xs">
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('admin.attendance.destroy', $attendance->id) }}"
                                                        method="POST"
                                                        class="inline"
                                                        onsubmit="return confirm('Yakin hapus data absensi ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="date" value="{{ $selectedDate }}">
                                                        <button type="submit" class="text-red-600 hover:underline text-xs">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @endif

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 py-8">
                        Belum ada data user aktif.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>