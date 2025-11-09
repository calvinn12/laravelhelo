<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function show($id)
    {
        // Ambil course dan semua postingan di dalamnya
        $course = Course::findOrFail($id);
        $posts = $course->posts ?? [];
        return view('course.show', compact('course', 'posts'));
    }
}
