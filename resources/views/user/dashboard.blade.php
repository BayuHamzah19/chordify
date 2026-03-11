@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-4xl font-bold text-center mb-8">🎵 Chordify - Kumpulan Chord Lagu</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($songs as $song)
        <div class="bg-white shadow-md rounded-lg p-4 hover:shadow-lg transition">
            <h2 class="text-xl font-semibold">{{ $song->title }}</h2>
            <p class="text-gray-600 mb-3">{{ $song->artist }}</p>
            <a href="{{ route('song.show', $song->id) }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
               Lihat Chord
            </a>
        </div>
        @empty
        <p class="text-center col-span-3 text-gray-500">Belum ada lagu yang tersedia.</p>
        @endforelse
    </div>
</div>
@endsection
