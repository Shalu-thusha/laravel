<?php

namespace App\Http\Controllers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'studentCount' => Student::count(),
            'teacherCount' => Teacher::count(),
            'courseCount' => Course::count(),
            'paymentTotal' => Payment::sum('amount'),
            'recentPayments' => Payment::latest()->take(5)->get(),
        ]);
    }
}
