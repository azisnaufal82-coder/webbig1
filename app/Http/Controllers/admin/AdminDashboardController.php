<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Feedback;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $quizCount = class_exists(Quiz::class) ? Quiz::count() : null;
        $feedbackCount = class_exists(Feedback::class) ? Feedback::count() : null;

        return view('admin.layouts.dashboard', compact('quizCount', 'feedbackCount'));
    }
}
