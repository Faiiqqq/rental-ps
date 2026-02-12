@extends('layout.main')

@section('page-title', 'DASHBOARD')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <p class="text-sm text-gray-500">User</p>
        <h2 class="text-3xl font-bold text-blue-600 mt-2">
            {{ $totalUser }}
        </h2>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <p class="text-sm text-gray-500">Tersedia</p>
        <h2 class="text-3xl font-bold text-green-600 mt-2">
            {{ $tersedia }}
        </h2>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <p class="text-sm text-gray-500">Dipakai</p>
        <h2 class="text-3xl font-bold text-purple-600 mt-2">
            {{ $dipakai }}
        </h2>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <p class="text-sm text-gray-500">Playstation</p>
        <h2 class="text-3xl font-bold text-red-600 mt-2">
            {{ $totalPs }}
        </h2>
    </div>
</div>
{{-- ------ --}}


@endsection
