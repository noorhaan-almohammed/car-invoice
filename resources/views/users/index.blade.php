@extends('layouts.app')

@section('title', 'إدارة المستخدمين')

@section('content')
    <div class="p-6 space-y-8">

        <!-- العنوان العلوي -->
        <div class="flex flex-col sm:flex-row justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">إدارة المستخدمين</h1>
                <p class="text-gray-500 mt-1">عرض، إضافة وتعديل حسابات المحاسبين</p>
            </div>

            <a href="{{ route('users.create') }}"
                class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-md shadow hover:opacity-90 transition">
                <i class="fa-solid fa-plus ml-2"></i> إضافة مستخدم جديد
            </a>
        </div>

        <!-- تنبيه النجاح -->
        @if (session('success'))
            <div id="successMessage" class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-md">
                <i class="fa-solid fa-circle-check ml-2"></i> {{ session('success') }}
            </div>
        @endif
        <!-- حقل البحث -->
        <div class="mb-4">
            <input type="text" id="searchInput" placeholder="ابحث بالاسم..."
                class="w-full sm:w-1/3 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>
        <!-- قائمة المستخدمين -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6 flex items-center">
                <i class="fa-solid fa-users text-blue-600 ml-2"></i>
                قائمة المستخدمين ({{ $users->count() }})
            </h2>

            @if ($users->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-right">الاسم</th>
                                <th class="px-4 py-3 text-right">البريد الإلكتروني</th>
                                <th class="px-4 py-3 text-right">الدور</th>
                                <th class="px-4 py-3 text-center">الحالة</th>
                                <th class="px-4 py-3 text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr class="border-t hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $user->name }}</td>
                                    <td class="px-4 py-3">{{ $user->email }}</td>
                                    <td class="px-4 py-3 capitalize">{{ $user->role }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <button data-id="{{ $user->id }}"
                                            class="toggle-status px-3 py-1 rounded-md text-white transition
                                              {{ $user->inable ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700' }}">
                                            {{ $user->inable ? 'نشط' : 'موقف' }}
                                        </button>
                                    </td>

                                    <td class="px-4 py-3 text-center flex justify-center gap-2 flex-wrap">
                                        <a href="{{ route('users.edit', $user) }}"
                                            class="px-3 py-2 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-md hover:bg-yellow-100 flex items-center gap-1 transition">
                                            <i class="fa-solid fa-pen-to-square"></i> تعديل
                                        </a>
                                        {{-- <form action="{{ route('users.destroy', $user) }}" method="POST"
                                        onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-2 bg-red-50 text-red-700 border border-red-200 rounded-md hover:bg-red-100 flex items-center gap-1 transition">
                                            <i class="fa-solid fa-trash"></i> حذف
                                        </button>
                                    </form> --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-10 text-gray-500">
                    <i class="fa-solid fa-circle-exclamation text-3xl mb-3"></i>
                    <p>لا يوجد مستخدمون حاليًا.</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.querySelectorAll('.toggle-status').forEach(button => {
            button.addEventListener('click', function() {
                const userId = this.dataset.id;
                const btn = this;

                fetch(`{{ url('admin/users') }}/${userId}/toggle-status`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // تحديث النص واللون
                            if (data.inable) {
                                btn.textContent = 'نشط';
                                btn.classList.remove('bg-red-600', 'hover:bg-red-700');
                                btn.classList.add('bg-green-600', 'hover:bg-green-700');
                            } else {
                                btn.textContent = 'موقف';
                                btn.classList.remove('bg-green-600', 'hover:bg-green-700');
                                btn.classList.add('bg-red-600', 'hover:bg-red-700');
                            }
                        }
                    })
                    .catch(err => console.error(err));
            });
        });
    </script>
    <script>
        const searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const name = row.querySelector('td:first-child').textContent.toLowerCase();
                row.style.display = name.includes(filter) ? '' : 'none';
            });
        });
    </script>

@endsection
