@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold mb-4">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 shadow rounded">
            <h2 class="text-lg font-semibold">Total Lagu</h2>
            <p class="text-4xl font-bold">{{ $totalSongs }}</p>
        </div>

        <div class="bg-white p-4 shadow rounded">
            <h2 class="text-lg font-semibold">Tambah Lagu</h2>
            <a href="{{ route('songs.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mt-2 inline-block">
                + Tambah Lagu
            </a>
        </div>
    </div>
</div>
@endsection
