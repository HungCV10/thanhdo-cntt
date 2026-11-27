<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;

class LecturerController extends Controller
{
    public function index()
    {
        $lecturers = Lecturer::active()->paginate(12);
        return view('pages.lecturers.index', compact('lecturers'));
    }

    public function show(string $slug)
    {
        $lecturer = Lecturer::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $projects = $lecturer->projects()->where('is_public', true)->latest()->take(4)->get();
        return view('pages.lecturers.show', compact('lecturer', 'projects'));
    }
}
