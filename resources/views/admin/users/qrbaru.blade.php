<style>
@media print {
    body * {
        visibility: hidden;
    }

    #print-area, #print-area * {
        visibility: visible;
    }

    #print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        display: flex;
        justify-content: center;
    }
}
</style>

<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-8 border border-gray-100 text-center">
                <h1 class="text-2xl font-bold text-gray-800 mb-2">QR Code</h1>
                <p class="text-gray-500 mb-6">Gunakan QR ini untuk proses absensi.</p>

                <div id="print-area" class="flex justify-center">
                    <div id="qr-card" class="border rounded-xl p-6 shadow-sm text-center w-[300px] bg-white">
                        <h2 class="font-bold text-lg mb-2">Kartu Absensi</h2>

                        <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                        <p class="text-sm text-gray-500 mb-4">{{ ucfirst($user->role) }}</p>

                        <div class="flex justify-center mb-4">
                            {!! QrCode::size(200)->generate($user->qr_token) !!}
                        </div>

                        <p class="text-xs text-gray-400 break-all">
                            {{ $user->qr_token }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-center gap-3 mt-6">
                    <a href="{{ route('admin.users.index') }}"
                       class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-50">
                        Kembali
                    </a>

                    <button onclick="window.print()"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Print QR
                    </button>

                    <button onclick="downloadPNG()"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Download PNG
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- html2canvas --}}
<script src="{{ asset('js/html2canvas.min.js') }}"></script>

    <script>
        function downloadPNG() {
            const element = document.getElementById('qr-card');

            html2canvas(element, {
                scale: 3,
                useCORS: true,
                backgroundColor: '#ffffff'
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'qr-{{ $user->employee_code ?? $user->id }}.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            });
        }
    </script>
</x-app-layout>

//lama 
<style>
@media print {
    body * {
        visibility: hidden;
    }

    #print-area, #print-area * {
        visibility: visible;
    }

    #print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
</style>

<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-8 border border-gray-100 text-center">
                <h1 class="text-2xl font-bold text-gray-800 mb-2">QR Code</h1>
                <p class="text-gray-500 mb-6">Gunakan QR ini untuk proses absensi.</p>

                <div id="print-area" class="flex justify-center">
                    <div class="border rounded-xl p-6 shadow-sm text-center w-[300px] bg-white">
                        <h2 class="font-bold text-lg mb-2">Kartu Absensi</h2>

                        <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                        <p class="text-sm text-gray-500 mb-4">{{ ucfirst($user->role) }}</p>

                        <div class="flex justify-center mb-4">
                            {!! QrCode::size(200)->generate($user->qr_token) !!}
                        </div>

                        <p class="text-xs text-gray-400 break-all">
                            {{ $user->qr_token }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-center gap-3">
                    <a href="{{ route('admin.users.index') }}"
                       class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-50">
                        Kembali
                    </a>
                    <button onclick="window.print()"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Print QR
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>