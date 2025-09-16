<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('user')->get();
        if ($teachers->isEmpty()) {
            return response()->json([
               'status' => 'success',
                'code' => 200,
                'data' => []
            ]);
        }
        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => $teachers
        ]);
    }

    public function activeTeachers()
    {
        $teachers = Teacher::where('status', 'aktif')->get();
        if ($teachers->isEmpty()) {
            return response()->json([
               'status' => 'success',
                'code' => 200,
                'data' => []
            ]);
        }
        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => $teachers
        ]);
    }

    public function getById($id)
    {
        $teacher = Teacher::with('user')->find($id);
        if (!$teacher) {
            return response()->json([
                'status' => 'success',
                'code' => 200,
                'data' => []
            ]);
        }

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => $teacher
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'nip' => 'required|unique:teachers',
            'nama_lengkap' => 'required',
            'mata_pelajaran' => 'required',
            'nomor_telepon' => 'nullable',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        // buat akun user dengan role teacher
        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => 'teacher'
        ]);

        // buat data teacher
        $teacher = Teacher::create([
            'user_id' => $user->id,
            'nip' => $request->nip,
            'nama_lengkap' => $request->nama_lengkap,
            'mata_pelajaran' => $request->mata_pelajaran,
            'nomor_telepon' => $request->nomor_telepon,
            'status' => $request->status,
        ]);

        return response()->json([
            'status' => 'success',
            'code' => 201,
            'data' => $teacher
        ]);
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $request->validate([
            'nip' => 'sometimes|required|unique:teachers,nip,' . $teacher->id,
            'nama_lengkap' => 'sometimes|required',
            'mata_pelajaran' => 'sometimes|required',
            'nomor_telepon' => 'nullable',
            'status' => 'sometimes|required|in:aktif,nonaktif'
        ]);

        $teacher->update($request->only([
            'nip',
            'nama_lengkap',
            'mata_pelajaran',
            'nomor_telepon',
            'status'
        ]));

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => $teacher
        ]);
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);

        // hapus user juga
        $teacher->user()->delete();
        $teacher->delete();

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'data' => []
        ]);
    }
}
