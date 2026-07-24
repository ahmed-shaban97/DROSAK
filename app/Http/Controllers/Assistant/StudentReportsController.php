<?php

namespace App\Http\Controllers\Assistant;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Attendance;
use App\Http\Controllers\Controller;
use App\Traits\HasTeacherContext;

class StudentReportsController extends Controller
{
    use HasTeacherContext;

    public function attendance(Student $student)
    {
        $this->authorize('view', $student);

        $teacherId = $this->getTeacherId();

        $attendances = Attendance::with('group')
            ->where('student_id', $student->id)
            ->whereHas('group', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->orderBy('date', 'desc')
            ->get();

        return view('assistant.students.attendance', compact(
            'student',
            'attendances'
        ));
    }


    public function grades(Student $student)
    {
        $this->authorize('view', $student);

        $teacherId = $this->getTeacherId();

        $grades = Grade::with([
                'content',
                'group'
            ])
            ->where('student_id', $student->id)
            ->whereHas('group', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->orderByDesc('created_at')
            ->get();

        return view('assistant.students.grades', compact(
            'student',
            'grades'
        ));
    }
}
