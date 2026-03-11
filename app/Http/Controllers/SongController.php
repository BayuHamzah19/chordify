<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Song;
use App\Models\Chord;

class SongController extends Controller
{
    public function index()
    {
        $songs = Song::latest()->get();
        return view('user.dashboard', compact('songs'));
    }

    public function show($id)
    {
        $song = Song::findOrFail($id);
        $chords = Chord::where('song_id', $id)->get()->groupBy('instrument');
        return view('user.song-detail', compact('song', 'chords'));
    }
}
