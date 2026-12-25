@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="bg-white shadow-sm rounded-2xl p-6 border border-gray-100">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Attendance Records</h1>
                <p class="text-sm text-gray-500 mt-1">Riwayat data scan absensi harian.</p>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-2xl p-6 border border-gray-100">
        <form id="recordsFilterForm" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                <input
                    type="date"
                    name="start_date"
                    value="{{ $startDate }}"
                    class="w-full border border-gray-300 rounded-xl px-3 py-2.5"
                    onchange="document.getElementById('recordsFilterForm').submit()"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                <input
                    type="date"
                    name="end_date"
                    value="{{ $endDate }}"
                    class="w-full border border-gray-300 rounded-xl px-3 py-2.5"
                    onchange="document.getElementById('recordsFilterForm').submit()"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Group</label>
                <select
                    name="group_id"
                    class="w-full border border-gray-300 rounded-xl px-3 py-2.5"
                    onchange="document.getElementById('recordsFilterForm').submit()"
                >
                    <option value="">All Groups</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" {{ (string) $groupId === (string) $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input
                    id="recordsSearchInput"
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama / employee code"
                    class="w-full border border-gray-300 rounded-xl px-3 py-2.5"
                    autocomplete="off"
                >
            </div>
        </form>
    </div>

    <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-600">
                        <th class="px-5 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-5 py-3 text-left font-semibold">Nama</th>
                        <th class="px-5 py-3 text-left font-semibold">Employee Code</th>
                        <th class="px-5 py-3 text-left font-semibold">Group</th>
                        <th class="px-5 py-3 text-left font-semibold">Shift</th>
                        <th class="px-5 py-3 text-left font-semibold">Check In</th>
                        <th class="px-5 py-3 text-left font-semibold">Check Out</th>
                        <th class="px-5 py-3 text-left font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($attendances as $attendance)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                {{ \Carbon\Carbon::parse($attendance->work_date)->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-900">
                                {{ $attendance->user->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $attendance->user->employee_code ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $attendance->user->group->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">
                                    {{ $attendance->shift_code ?? '-' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 font-mono text-gray-700">
                                {{ $attendance->checkin_at ? \Carbon\Carbon::parse($attendance->checkin_at)->format('H:i:s') : '-' }}
                            </td>

                            <td class="px-5 py-4 font-mono text-gray-700">
                                {{ $attendance->checkout_at ? \Carbon\Carbon::parse($attendance->checkout_at)->format('H:i:s') : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($attendance->checkout_at)
                                    <span class="px-2.5 py-1 rounded-lg bg-green-50 text-green-700 text-xs font-semibold">
                                        Selesai
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg bg-yellow-50 text-yellow-700 text-xs font-semibold">
                                        Aktif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data records.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-gray-100">
            {{ $attendances->links() }}
        </div>
    </div>
</div>
                <script>
                    (function () {
                        const form = document.getElementById('recordsFilterForm');
                        const searchInput = document.getElementById('recordsSearchInput');

                        if (!form || !searchInput) return;

                        let timeout = null;

                        searchInput.addEventListener('input', function () {
                            clearTimeout(timeout);
                            timeout = setTimeout(() => {
                                form.submit();
                            }, 500);
                        });
                    })();
                </script>
@endsection