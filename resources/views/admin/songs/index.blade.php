@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Daftar Lagu</h1>

    <a href="{{ route('songs.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded mb-4 inline-block">+ Tambah Lagu</a>

    <table class="w-full border-collapse bg-white shadow rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">#</th>
                <th class="border p-2 text-left">Judul</th>
                <th class="border p-2 text-left">Artis</th>
                <th class="border p-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($songs as $song)
            <tr>
                <td class="border p-2 text-center">{{ $loop->iteration }}</td>
                <td class="border p-2">{{ $song->title }}</td>
                <td class="border p-2">{{ $song->artist }}</td>
                <td class="border p-2 text-center">
                    <a href="{{ route('songs.edit', $song->id) }}" class="text-blue-600">Edit</a> |
                    <form action="{{ route('songs.destroy', $song->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
