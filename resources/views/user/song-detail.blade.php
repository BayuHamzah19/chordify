@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-3xl font-bold mb-2">{{ $song->title }}</h1>
        <p class="text-gray-600 mb-6">{{ $song->artist }}</p>

        <div class="mb-4">
            <h2 class="text-2xl font-semibold mb-2">Lirik Lagu:</h2>
            <pre class="bg-gray-100 p-4 rounded text-gray-800 whitespace-pre-wrap">{{ $song->lyrics }}</pre>
        </div>

        <div>
            <h2 class="text-2xl font-semibold mb-3">Chord:</h2>
            @forelse($chords as $instrument => $list)
            <div class="mb-4 border rounded p-4 bg-gray-50">
                <h3 class="text-lg font-semibold mb-2 capitalize">{{ $instrument }}</h3>
                <ul class="space-y-2">
                    @foreach($list as $chord)
                        <li class="font-mono text-gray-800">{{ $chord->notation }}</li>
                    @endforeach
                </ul>
            </div>
            @empty
            <p class="text-gray-500">Belum ada chord untuk lagu ini.</p>
            @endforelse
        </div>

        <a href="{{ url('/') }}" class="inline-block mt-6 bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            ← Kembali ke Daftar Lagu
        </a>
    </div>
</div>
@endsection
