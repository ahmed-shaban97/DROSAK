<?php

namespace App\Http\Controllers\Assistant;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Attendance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentReportsController extends Controller
{
    /**
     * عرض تقرير حضور طالب معين
     * (يظهر فقط الحضور في الجروبات اللي تخص المدرس بتاع الـ assistant)
     */
    public function attendance(Student $student)
    {
        $assistant = Auth::user()->assistant;

        // حماية: التأكد إن الـ assistant مرتبط بمدرس
        if (!$assistant || !$assistant->teacher_id) {
            abort(403, 'You are not associated with any teacher.');
        }

        $attendances = Attendance::with('group')
            ->where('student_id', $student->id)
            ->whereHas('group', function ($q) use ($assistant) {
                $q->where('teacher_id', $assistant->teacher_id);
            })
            ->orderBy('date', 'desc')
            ->get();

        return view('assistant.students.attendance', compact('student', 'attendances'));
    }


    public function grades(Student $student)
    {
        $assistant = Auth::user()->assistant;

        if (!$assistant || !$assistant->teacher_id) {
            abort(403, 'You are not associated with any teacher.');
        }

        $grades = Grade::with(['content', 'group'])
            ->where('student_id', $student->id)
            ->whereHas('group', function ($q) use ($assistant) {
                $q->where('teacher_id', $assistant->teacher_id);
            })
            ->orderByDesc('created_at') 
            ->get();

        return view('assistant.students.grades', compact('student', 'grades'));
    }
}
