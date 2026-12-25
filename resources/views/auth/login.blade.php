<x-guest-layout>
        <div class="w-full max-w-md bg-white p-12 rounded-4xl shadow border">

            <div class="text-center mb-6">
                <img src="{{ asset('images/logo.svg') }}" class="h-12 mx-auto mb-4">
                <h1 class="text-2xl font-bold text-gray-800">Sistem Absensi</h1>
                <p class="text-sm text-gray-500">Silakan login untuk melanjutkan</p>
            </div>

            <!-- Validation Errors -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="text-sm text-gray-600">Email</label>
                    <input type="email" name="email" required autofocus
                        class="w-full mt-1 px-4 py-2 border rounded-lg">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Password</label>
                    <input type="password" name="password" required
                        class="w-full mt-1 px-4 py-2 border rounded-lg">
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2.5 rounded-lg hover:bg-blue-700">
                    Login
                </button>
            </form>

        </div>
</x-guest-layout>