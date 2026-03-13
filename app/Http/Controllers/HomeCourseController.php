<?php

namespace App\Http\Controllers;

use App\Models\Course;

class HomeCourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->paginate(9);

        return view('homeCourse.index', compact('courses'));
    }
}
