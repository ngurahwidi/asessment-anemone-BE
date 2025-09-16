<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $schedule = Schedule::with(['teacher.user', 'student'])->get();
        } elseif ($user->role === 'teacher') {
            $schedule = Schedule::with(['teacher.user', 'student'])
                ->where('teacher_id', $user->teacher->id)
                ->get();
        } else {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($schedule->isEmpty()) {
            return response()->json([
                'status' => 'success',
                'code' => 200,
                'data' => [],
            ]);
        }

        $grouped = $schedule->groupBy('hari')->map(function ($daySchedules) {
            return $daySchedules->groupBy('teacher_id')->map(function ($teacherSchedules) {
                $teacher = $teacherSchedules->first()->teacher;
                return [
                    'teacher' => $teacher,
                    'schedules' => $teacherSchedules->values()
                ];
            })->values();
        });

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => $grouped
        ]);
    }

    public function history(Request $request)
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $schedule = Schedule::with(['teacher.user', 'student'])->get();
        } elseif ($user->role === 'teacher') {
            $schedule = Schedule::with(['teacher.user', 'student'])
                ->where('teacher_id', $user->teacher->id)
                ->get();
        } else {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($schedule->isEmpty()) {
            return response()->json([
                'status' => 'success',
                'code' => '200',
                'data' => [],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => $schedule
        ]);
    }

    public function getById($id)
    {
        $schedule = Schedule::with(['teacher.user', 'student'])->find($id);
        if (!$schedule) {
            return response()->json([
                'status' => 'success',
                'code' => '200',
                'data' => [],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'code'   => 200,
            'data'   => $schedule,
        ]);
    }

    public function store(Request $request)
    {
        $schedule = Schedule::create($request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'student_id'   => 'required|exists:students,id',
            'hari'    => 'required|integer|between:1,7',
            'jam_mulai'  => 'required|date_format:H:i',
            'jam_selesai'=> 'nullable|date_format:H:i',
        ]));

        return response()->json([
            'status' => 'success',
            'code' => 201,
            'data' => $schedule
        ]);
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $validated = $request->validate([
            'teacher_id' => 'sometimes|exists:teachers,id',
            'student_id' => 'sometimes|exists:students,id',
            'hari'       => 'sometimes|integer|between:1,7',
            'jam_mulai'  => 'sometimes|date_format:H:i',
            'jam_selesai'=> 'sometimes|date_format:H:i|after:jam_mulai',
        ]);

        $schedule->update($validated);

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => $schedule
        ]);
    }

    public function destroy($id)
    {

        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => []
        ]);
    }
}
