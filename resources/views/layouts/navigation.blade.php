<nav x-data="{ open: false }" class="bg-gradient-to-r from-blue-700 to-blue-800 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">

            <!-- الشعار -->
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 hover:opacity-90 transition">
                    <i class="fa-solid fa-car text-2xl"></i>
                    <span class="text-lg font-semibold tracking-wide">إصلاحات المركبات</span>
                </a>
            </div>

            <!-- الروابط (الشاشات الكبيرة) -->
            <div class="hidden md:flex items-center gap-6">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:text-yellow-200">
                    لوحة التحكم
                </x-nav-link>
                <x-nav-link :href="route('invoices.index')" :active="request()->routeIs('invoices.*')" class="text-white hover:text-yellow-200">
                    الفواتير
                </x-nav-link>
                <x-nav-link :href="route('cars.index')" :active="request()->routeIs('cars.*')" class="text-white hover:text-yellow-200">
                    السيارات
                </x-nav-link>
                <x-nav-link :href="route('parts.index')" :active="request()->routeIs('parts.*')" class="text-white hover:text-yellow-200">
                    القطع
                </x-nav-link>

                @if (auth()->check() && auth()->user()->role === 'admin')
                    <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="text-white hover:text-yellow-200">
                        إدارة المستخدمين
                    </x-nav-link>
                @endif
            </div>

            <!-- القائمة اليمنى (المستخدم) -->
            <div class="hidden md:flex items-center gap-4">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 text-white hover:text-yellow-200 focus:outline-none transition">
                            <span class="font-medium text-lg">{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-md"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            <i class="fa-regular fa-user ml-2 text-gray-500"></i> الملف الشخصي
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="fa-solid fa-right-from-bracket ml-2 text-gray-500"></i> تسجيل الخروج
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- زر القائمة (للهاتف) -->
            <div class="md:hidden flex items-center">
                <button @click="open = ! open" class="text-white focus:outline-none">
                    <i :class="open ? 'fa-solid fa-xmark text-3xl' : 'fa-solid fa-bars text-3xl'"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- قائمة الجوال -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden bg-blue-800 border-t border-blue-600">
        <div class="px-4 py-3 space-y-3 text-sm">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">لوحة التحكم</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('invoices.index')" :active="request()->routeIs('invoices.*')">الفواتير</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('cars.index')" :active="request()->routeIs('cars.*')">السيارات</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('parts.index')" :active="request()->routeIs('parts.*')">القطع</x-responsive-nav-link>

            @if (auth()->check() && auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">إدارة المستخدمين</x-responsive-nav-link>
            @endif

            <div class="border-t border-blue-600 pt-2">
                <x-responsive-nav-link :href="route('profile.edit')">الملف الشخصي</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        تسجيل الخروج
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
