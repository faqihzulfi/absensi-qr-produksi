<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner Attendance</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 560px;
            margin: 40px auto;
            background: #fff;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        h1 {
            margin-top: 0;
            font-size: 24px;
            text-align: center;
        }

        .desc {
            text-align: center;
            color: #666;
            margin-bottom: 24px;
        }

        label.title {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input[type="text"] {
            width: 100%;
            box-sizing: border-box;
            padding: 14px;
            margin-bottom: 16px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .check-group {
            display: none;
        }

        .check-group h3 {
            margin: 0 0 12px;
            font-size: 16px;
        }

        .check-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .check-item input {
            width: 18px;
            height: 18px;
        }

        button {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: #111827;
            color: white;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .result {
            margin-top: 20px;
            padding: 14px;
            border-radius: 10px;
            display: none;
            font-size: 15px;
            line-height: 1.6;
        }

        .result.success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #10b981;
        }

        .result.error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }

        .small {
            font-size: 12px;
            color: #777;
            margin-top: -6px;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Scanner Attendance</h1>
        <p class="desc"> </p>

        <form id="scanForm">
            @csrf

            <label class="title" for="qr_token">QR Token</label>
            <input type="text" id="qr_token" name="qr_token" placeholder="Scan QR di sini" required autofocus autocomplete="off">

            <div class="check-group">
                <h3>Wrist Strap</h3>
                <label class="check-item">
                    <input type="checkbox" name="wrist_ab_checked" value="1">
                    <span>A-B</span>
                </label>
                <label class="check-item">
                    <input type="checkbox" name="wrist_bc_checked" value="1">
                    <span>B-C</span>
                </label>
            </div>

            <div class="check-group">
                <h3>ESC Shoes</h3>
                <label class="check-item">
                    <input type="checkbox" name="shoes_right_checked" value="1">
                    <span>Right</span>
                </label>
                <label class="check-item">
                    <input type="checkbox" name="shoes_left_checked" value="1">
                    <span>Left</span>
                </label>
            </div>

            <div class="check-group">
                <h3>Cap / Topi</h3>
                <label class="check-item">
                    <input type="checkbox" name="cap_checked" value="1">
                    <span>OK</span>
                </label>
            </div>

            <div class="small">
                Centang ketika item sudah diperiksa.
            </div>

            <button type="submit">Submit Scan</button>
        </form>

        <div id="result" class="result"></div>
    </div>

    <script>
        const qrInput = document.getElementById('qr_token');
        const form = document.getElementById('scanForm');
        const resultBox = document.getElementById('result');
        let isSubmitting = false;

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            if (isSubmitting) return;
            isSubmitting = true;

            resultBox.style.display = 'none';
            resultBox.className = 'result';

            const formData = new FormData(form);

            resultBox.classList.add('success');
            resultBox.innerHTML = `<strong>Scanning...</strong>`;
            resultBox.style.display = 'block';

            try {
                const response = await fetch("{{ route('scan.store') }}", {
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin',
                    body: formData
                });

                if (response.status === 419) {
                    resultBox.className = 'result error';
                    resultBox.innerHTML = `<strong>Session expired, reload...</strong>`;
                    resultBox.style.display = 'block';

                    setTimeout(() => window.location.reload(), 2000);
                    return;
                }

                const data = await response.json();

                if (response.ok) {
                    resultBox.className = 'result success';
                    resultBox.innerHTML = `
                        <strong>${data.message}</strong><br>
                        Nama: ${data.name ?? '-'}<br>
                        Shift: ${data.shift ?? '-'}<br>
                        Work Date: ${data.work_date ?? '-'}<br>
                        Time: ${data.time ?? '-'}<br>
                        Type: ${data.type ?? '-'}
                    `;
                } else {
                    resultBox.className = 'result error';
                    resultBox.innerHTML = `<strong>${data.message ?? 'Terjadi kesalahan'}</strong>`;
                }

                resultBox.style.display = 'block';
                form.reset();
                qrInput.focus();

                setTimeout(() => {
                    resultBox.style.display = 'none';
                }, 3000);

            } catch (error) {
                resultBox.className = 'result error';
                resultBox.innerHTML = `<strong>Gagal terhubung ke server</strong>`;
                resultBox.style.display = 'block';
                qrInput.focus();
            } finally {
                setTimeout(() => {
                    isSubmitting = false;
                }, 1000);
            }
        });

        let scanTimeout;

        qrInput.addEventListener('input', function () {
            clearTimeout(scanTimeout);

            // 🔥 AUTO CHECK semua checklist
            document.querySelectorAll('input[type="checkbox"]').forEach(cb => {
                cb.checked = true;
            });

            scanTimeout = setTimeout(() => {
                qrInput.value = qrInput.value.trim();

                if (qrInput.value.length > 5 && !isSubmitting) {
                    form.requestSubmit();
                }
            }, 200);
        });

        window.addEventListener('load', () => {
            qrInput.focus();
        });

        function enterFullscreen() {
            const elem = document.documentElement;

            if (elem.requestFullscreen) {
                elem.requestFullscreen();
            } else if (elem.webkitRequestFullscreen) {
                elem.webkitRequestFullscreen();
            } else if (elem.msRequestFullscreen) {
                elem.msRequestFullscreen();
            }
        }

        window.addEventListener('load', () => {
            enterFullscreen();
    });
     </script>
</body>
</html>