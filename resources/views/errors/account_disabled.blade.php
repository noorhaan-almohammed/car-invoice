@extends('layouts.app')

@section('title', 'الحساب موقوف')

@section('content')
<div class="min-h-[70vh] flex flex-col items-center justify-center text-center space-y-6">
    <i class="fa-solid fa-ban text-5xl text-red-500"></i>
    <h1 class="text-3xl font-bold text-gray-800">تم إيقاف حسابك مؤقتًا</h1>
    <p class="text-gray-600">يرجى التواصل مع المسؤول لتفعيل حسابك من جديد.</p>

    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
       class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
       تسجيل الخروج
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>
</div>
@endsection
