<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        if ($students->isEmpty()) {
            return response()->json([
               'status' => 'success',
               'code' => 200,
               'data' => []
            ]);
        }
        return response()->json([
            'status' => "success",
            'code' => 200,
            'data' => $students
        ]);
    }

    public function activeStudents()
    {
        $students = Student::where('status', 'aktif')->get();
        if ($students->isEmpty()) {
            return response()->json([
               'status' => 'success',
               'code' => 200,
               'data' => []
            ]);
        }
        return response()->json([
            'status' => "success",
            'code' => 200,
            'data' => $students
        ]);
    }

    public function getById($id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json([
                'status' => 'success',
                'code' => 200,
                'data' => []
            ]);
        }

        return response()->json([
            'status' => "success",
            'code' => 200,
            'data' => $student
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:students',
            'nama_lengkap' => 'required',
            'tanggal_lahir' => 'required|date',
            'kelas' => 'required',
            'alamat' => 'required',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $student = Student::create($request->all());

        return response()->json([
            'status' => "success",
            'code' => 201,
            'data' => $student
        ]);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'nama_lengkap' => 'required',
            'tanggal_lahir' => 'required|date',
            'kelas' => 'required',
            'alamat' => 'required',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $student->update($request->all());

        return response()->json([
            'status' => "success",
            'code' => 200,
            'data' => $student
        ]);
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return response()->json([
            'status' => "success",
            'code' => 200,
            'data' => []
        ]);
    }
}
