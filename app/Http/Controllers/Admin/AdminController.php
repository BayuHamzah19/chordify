<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Song;

class AdminController extends Controller
{
    public function index()
    {
        $totalSongs = Song::count();
        return view('admin.dashboard', compact('totalSongs'));
    }
}
