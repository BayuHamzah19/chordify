<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Song;
use App\Models\Chord;

class SongAdminController extends Controller
{
    public function index()
    {
        $songs = Song::latest()->paginate(10);
        return view('admin.songs.index', compact('songs'));
    }

    public function create()
    {
        return view('admin.songs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'artist' => 'nullable|string',
            'lyrics' => 'nullable|string',
        ]);

        $song = Song::create($data);
        return redirect()->route('songs.index')->with('success', 'Lagu berhasil ditambahkan.');
    }

    public function edit(Song $song)
    {
        return view('admin.songs.edit', compact('song'));
    }

    public function update(Request $request, Song $song)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'artist' => 'nullable|string',
            'lyrics' => 'nullable|string',
        ]);

        $song->update($data);
        return redirect()->route('songs.index')->with('success', 'Lagu berhasil diperbarui.');
    }

    public function destroy(Song $song)
    {
        $song->delete();
        return redirect()->route('songs.index')->with('success', 'Lagu dihapus.');
    }
}
