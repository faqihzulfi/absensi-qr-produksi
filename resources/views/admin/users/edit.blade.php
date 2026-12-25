<x-app-layout>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-4 lg:px-6">
            <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-100">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit User</h1>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php
                    $selectedPositions = old(
                        'position_ids',
                        $user->positions->pluck('id')->toArray()
                    );

                    $primaryPositionId = old(
                        'primary_position_id',
                        optional($user->positions->firstWhere('pivot.is_primary', true))->id
                    );
                @endphp

                <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Employee Code</label>
                        <input type="text" name="employee_code" value="{{ old('employee_code', $user->employee_code) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring focus:ring-blue-100 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring focus:ring-blue-100 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Role</label>
                        <select name="role"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring focus:ring-blue-100 focus:border-blue-500">
                            <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring focus:ring-blue-100 focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Wajib untuk admin. Untuk user biasa bisa dikosongkan jika tidak dipakai login.</p>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Password</label>
                        <input type="password" name="password"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring focus:ring-blue-100 focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Category</label>
                        <select name="category"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring focus:ring-blue-100 focus:border-blue-500">
                            <option value="">-- Pilih Category --</option>
                            <option value="kt" {{ old('category', $user->category) === 'kt' ? 'selected' : '' }}>KT</option>
                            <option value="pkwt" {{ old('category', $user->category) === 'pkwt' ? 'selected' : '' }}>PKWT</option>
                            <option value="mg80" {{ old('category', $user->category) === 'mg80' ? 'selected' : '' }}>MG80%</option>
                            <option value="prakerin" {{ old('category', $user->category) === 'prakerin' ? 'selected' : '' }}>PRAKERIN</option>
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Gender</label>
                        <select name="gender"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring focus:ring-blue-100 focus:border-blue-500">
                            <option value="">-- Pilih Gender --</option>
                            <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>

                    <div id="production-fields" class="space-y-5">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Line</label>
                            <select name="line_id" id="line_id"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring focus:ring-blue-100 focus:border-blue-500">
                                <option value="">-- Pilih Line --</option>
                                @foreach ($lines as $line)
                                    <option value="{{ $line->id }}" {{ old('line_id') == $line->id ? 'selected' : '' }}>
                                        {{ $line->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Group</label>
                            <select name="group_id"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring focus:ring-blue-100 focus:border-blue-500">
                                <option value="">-- Pilih Group --</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}" {{ old('group_id') == $group->id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Positions</label>
                            <div class="border border-gray-300 rounded-lg p-4 max-h-64 overflow-y-auto space-y-2">
                                @foreach ($positions as $position)
                                    <div class="position-item" data-line-id="{{ $position->line_id }}">
                                        <label class="inline-flex items-center gap-2">
                                            <input type="checkbox" name="position_ids[]" value="{{ $position->id }}"
                                                {{ in_array($position->id, old('position_ids', [])) ? 'checked' : '' }}>
                                            <span>{{ $position->name }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Position otomatis difilter berdasarkan line.</p>
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Primary Position</label>
                            <select name="primary_position_id" id="primary_position_id"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring focus:ring-blue-100 focus:border-blue-500">
                                <option value="">-- Pilih Primary Position --</option>
                                @foreach ($positions as $position)
                                    <option value="{{ $position->id }}"
                                        data-line-id="{{ $position->line_id }}"
                                        {{ old('primary_position_id') == $position->id ? 'selected' : '' }}>
                                        {{ $position->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Status Active</label>
                        <select name="is_active"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring focus:ring-blue-100 focus:border-blue-500">
                            <option value="1" {{ old('is_active', $user->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', $user->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Non Active</option>
                        </select>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="px-5 py-2.5 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                            Update
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 border rounded-lg text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function filterPositionsByLine() {
            const lineId = document.getElementById('line_id')?.value;
            const positionItems = document.querySelectorAll('.position-item');
            const primaryOptions = document.querySelectorAll('#primary_position_id option[data-line-id]');

            positionItems.forEach(item => {
                if (!lineId || item.dataset.lineId === lineId) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                    const checkbox = item.querySelector('input[type="checkbox"]');
                    if (checkbox) checkbox.checked = false;
                }
            });

            primaryOptions.forEach(option => {
                if (!lineId || option.dataset.lineId === lineId) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                    option.selected = false;
                }
            });
        }

        function toggleProductionFields() {
            const role = document.querySelector('select[name="role"]').value;
            const section = document.getElementById('production-fields');

            if (role === 'admin') {
                section.style.display = 'none';

                const lineSelect = document.getElementById('line_id');
                const primarySelect = document.getElementById('primary_position_id');

                if (lineSelect) lineSelect.value = '';
                if (primarySelect) primarySelect.value = '';

                document.querySelectorAll('input[name="position_ids[]"]').forEach(cb => cb.checked = false);
                document.querySelector('select[name="group_id"]').value = '';
            } else {
                section.style.display = 'block';
                filterPositionsByLine();
            }
        }

        document.getElementById('line_id')?.addEventListener('change', filterPositionsByLine);
        document.querySelector('select[name="role"]').addEventListener('change', toggleProductionFields);

        window.addEventListener('load', () => {
            toggleProductionFields();
            filterPositionsByLine();
        });
    </script>
</x-app-layout>