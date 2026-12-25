<aside
    class="fixed inset-y-0 left-0 z-40 w-72 bg-white text-slate-800 border-r border-gray-200 shadow-sm flex flex-col transition-transform duration-300"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    {{-- Header / Brand --}}
    <div class="px-6 py-6 border-b border-gray-200">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.svg') }}" alt="Contoh" class="h-10 w-auto">

            <div class="leading-tight">
                <div class="text-lg font-extrabold text-slate-900 tracking-tight">
                    Contoh
                </div>
                <div class="text-xs text-blue-600 font-semibold uppercase tracking-wide">
                    PCB Assembly
                </div>
            </div>
        </div>
    </div>

    {{-- Menu --}}
    <div class="flex-1 px-5 py-5 overflow-y-auto">
        <div class="mb-6">
            <div class="text-[11px] font-semibold tracking-[0.2em] text-gray-400 uppercase mb-2">
                Main
            </div>

            <nav class="space-y-1">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('dashboard')
                        ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-500 shadow-sm'
                        : 'text-slate-600 hover:bg-gray-100 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    Dashboard
                </a>
            </nav>
        </div>

       <div>
            <div class="text-[11px] font-semibold tracking-[0.2em] text-gray-400 uppercase mb-2">
                Management
            </div>

                <a href="{{ route('admin.records') }}"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs('admin.records')
                        ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-500 shadow-sm'
                        : 'text-slate-600 hover:bg-gray-100 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 17v-6M12 17v-10M15 17v-4"/>
                        <path d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                    </svg>
                    Records
                </a>

                <a href="{{ route('admin.daily-checklist.wrist-strap.kt-pkwt') }}"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs('admin.daily-checklist.*')
                        ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-500 shadow-sm'
                        : 'text-slate-600 hover:bg-gray-100 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4M7 7h10M7 12h4M7 17h4"/>
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                    </svg>
                    Checklist
                </a>

                {{-- Scanner: buka tab baru --}}
                <a href="{{ route('scanner.page') }}"
                target="_blank"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs('scanner.*')
                        ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-500 shadow-sm'
                        : 'text-slate-600 hover:bg-gray-100 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 7V5a1 1 0 011-1h2"/>
                        <path d="M20 7V5a1 1 0 00-1-1h-2"/>
                        <path d="M4 17v2a1 1 0 001 1h2"/>
                        <path d="M20 17v2a1 1 0 01-1 1h-2"/>
                        <path d="M7 12h10"/>
                        <path d="M9 9h6"/>
                        <path d="M9 15h6"/>
                    </svg>
                    Scanner
                </a>

                {{-- TV Board: buka tab yang sama --}}
                <a href="{{ route('admin.attendance.board-tv') }}"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs('admin.attendance.board-tv')
                        ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-500 shadow-sm'
                        : 'text-slate-600 hover:bg-gray-100 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="3" width="20" height="14" rx="2"/>
                        <path d="M8 21h8M12 17v4"/>
                    </svg>
                    TV Board
                </a>

            <div class="text-[11px] font-semibold tracking-[0.2em] text-gray-400 uppercase mb-2">
                Admin
            </div>

                <a href="{{ route('admin.attendance.index') }}"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs('admin.attendance.*') && !request()->routeIs('admin.attendance.board-tv')
                        ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-500 shadow-sm'
                        : 'text-slate-600 hover:bg-gray-100 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Attendance
                </a>

                 <nav class="space-y-1">
                <a href="{{ route('admin.users.index') }}"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                {{ request()->routeIs('admin.users.*')
                        ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-500 shadow-sm'
                        : 'text-slate-600 hover:bg-gray-100 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M2 20c0-4 3.1-7 7-7s7 3 7 7"/>
                        <circle cx="17" cy="9" r="3"/>
                        <path d="M22 20c0-3-2.3-5.5-5-5.5"/>
                    </svg>
                    Users
                </a>
            </nav>
        </div>
    </div>

    {{-- Footer / User --}}
    <div class="border-t border-gray-200 p-4 bg-gray-50">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm font-bold shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="min-w-0">
                <div class="text-sm font-semibold text-slate-900 truncate">
                    {{ Auth::user()->name }}
                </div>
                <div class="text-xs text-slate-500 truncate">
                    {{ ucfirst(Auth::user()->role) }}
                </div>
            </div>
        </div>

        <div class="space-y-1">
            <a href="{{ route('profile.edit') }}"
               class="block px-3 py-2 rounded-lg text-sm text-slate-600 hover:bg-white hover:text-slate-900 transition">
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left px-3 py-2 rounded-lg text-sm text-red-600 hover:bg-red-50 transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</aside>