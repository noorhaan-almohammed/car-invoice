<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Car Invoice') }}</title>

    <!-- خطوط -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <!-- ملفات Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen">
        @include('layouts.navigation')

        <!-- المحتوى -->
        <main class="p-6">
            @yield('content')
        </main>
    </div>
</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('plate_number');
        const suggestionsBox = document.getElementById('plateSuggestions');
        const hiddenCarId = document.getElementById('car_id');

        let timeout = null;

        input.addEventListener('input', function() {
            const query = this.value.trim();
            clearTimeout(timeout);
            hiddenCarId.value = ''; // نفرغ car_id عند تغيير النص

            if (query.length < 1) {
                suggestionsBox.innerHTML = '';
                suggestionsBox.classList.add('hidden');
                return;
            }

            timeout = setTimeout(() => {
                fetch(`/cars/search?query=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        suggestionsBox.innerHTML = '';

                        if (data.length === 0) {
                            suggestionsBox.classList.add('hidden');
                            return;
                        }

                        data.forEach(car => {
                            const li = document.createElement('li');
                            li.textContent = `${car.plate_number} (${car.type})`;
                            li.className =
                                'px-3 py-2 hover:bg-blue-100 cursor-pointer';
                            li.addEventListener('click', () => {
                                input.value = car.plate_number;
                                hiddenCarId.value = car.id;
                                suggestionsBox.classList.add('hidden');
                            });
                            suggestionsBox.appendChild(li);
                        });

                        suggestionsBox.classList.remove('hidden');
                    });
            }, 300); // تأخير بسيط لتحسين الأداء
        });

        // إخفاء القائمة عند النقر خارجها
        document.addEventListener('click', function(e) {
            if (!suggestionsBox.contains(e.target) && e.target !== input) {
                suggestionsBox.classList.add('hidden');
            }
        });
    });
</script>
  <script>
                setTimeout(() => {
                    const msg = document.getElementById('successMessage');
                    if (msg) {
                        msg.style.transition = 'opacity 0.5s ease';
                        msg.style.opacity = '0';
                        setTimeout(() => msg.remove(), 500);
                    }
                }, 4000);
            </script>
</html>
