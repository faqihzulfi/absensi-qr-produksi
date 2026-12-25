<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-100">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Catatan Absensi</h1>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-6 space-y-2 text-sm text-gray-700">
                    <p><strong>Nama:</strong> {{ $attendance->user->name ?? '-' }}</p>
                    <p><strong>Tanggal:</strong> {{ $attendance->work_date ? $attendance->work_date->format('Y-m-d') : '-' }}</p>
                    <p><strong>Shift:</strong> {{ $attendance->shift_code ?? '-' }}</p>
                    <p><strong>Check In:</strong> {{ $attendance->checkin_at ? $attendance->checkin_at->format('H:i:s') : '-' }}</p>
                    <p><strong>Check Out:</strong> {{ $attendance->checkout_at ? $attendance->checkout_at->format('H:i:s') : '-' }}</p>
                </div>

                <form action="{{ route('admin.attendance.note.update', $attendance->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Catatan</label>
                        <textarea name="note" rows="4"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
                                  placeholder="Contoh: izin setengah hari, pulang lebih awal, catatan admin">{{ old('note', $attendance->note) }}</textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Simpan
                        </button>
                        <a href="{{ route('admin.attendance.index', ['date' => $attendance->work_date ? $attendance->work_date->format('Y-m-d') : null]) }}"
                           class="px-5 py-2.5 border rounded-lg text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>