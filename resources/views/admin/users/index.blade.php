<x-app-layout>
    <x-slot name="title">Users</x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-100">

                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Data User</h1>
                        <p class="text-gray-500 text-sm mt-1">Kelola user, role, employee code, dan data produksi.</p>
                    </div>
                    <a href="{{ route('admin.users.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        + Tambah User
                    </a>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600">
                                <th class="px-4 py-3 text-left">No</th>
                                <th class="px-4 py-3 text-left">Employee Code</th>
                                <th class="px-4 py-3 text-left">Nama</th>
                                <th class="px-4 py-3 text-left">Role</th>
                                <th class="px-4 py-3 text-left">Category</th>
                                <th class="px-4 py-3 text-left">Line</th>
                                <th class="px-4 py-3 text-left">Group</th>
                                <th class="px-4 py-3 text-left">Primary Position</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($users as $index => $user)
                                @php
                                    $primaryPosition = $user->positions->firstWhere('pivot.is_primary', true);
                                @endphp

                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">{{ $index + 1 }}</td>

                                    <td class="px-4 py-3 font-medium text-gray-700">
                                        {{ $user->employee_code ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-800">{{ $user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $user->email ?? '-' }}</div>
                                    </td>

                                    <td class="px-4 py-3">
                                        @if($user->role === 'admin')
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                                Admin
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                                User
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 uppercase">
                                        {{ $user->category ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $user->line->name ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $user->group->name ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $primaryPosition->name ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        @if($user->is_active)
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Active
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Non Active
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 space-x-3 whitespace-nowrap">
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="text-blue-600 hover:underline">QR</a>
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:underline"
                                                onclick="return confirm('Yakin hapus user ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data user.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>