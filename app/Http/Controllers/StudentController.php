<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;
class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $students = Student::all();

        if ($students->isEmpty()) {
            return response()->json(['message' => 'No se encontraron estudiantes'], 404);
        }

        return response()->json($students, 200);
        //return 'Obteniendo una lista de estudiantes';
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validar la información
        // $request->validate([
        //     'name' => 'required|string|max:255',
        //     'email' => 'required|string|email|max:255|unique:students',
        //     'age' => 'required|integer|min:0',
        // ]);
        $status = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:student',
            'phone' => 'required|integer|min:0',
            'language' => 'required|string|max:255',
        ]);

        if ($status->fails()) {
            $data=[
                'message' => 'Error de validación',
                'errors' => $status->errors(),
                'status' => '400'
            ];
            return response()->json($data, 422);
        }

        $student = Student::create($request->all());

        if (!$student) {
            $data = [
                'message' => 'Error al crear el estudiante',
                'status' => '500'
            ];
            return response()->json($data, 500);
        }

        return response()->json($student, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse{
        //
        $student = Student::find($id);

        if (!$student) {
            $data= [
                'message' => 'Estudiante no encontrado',
                'status' => '404'
            ];
            return response()->json($data, 404);
        }


        return response()->json($student, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id):JsonResponse{
        //
        $student = Student::find($id);
        if (!$student) {
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => '404'
            ];
            return response()->json($data, 404);
        }

        $validate=Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:students,email,',
            'phone' => 'required|integer|min:0',
            'language' => 'required|string|max:255',
        ]);

        if ($validate->fails()) {
            $data = [
                'message' => 'Error de validación',
                'errors' => $validate->errors(),
                'status' => '400'
            ];
            return response()->json($data, 422);
        }

        $student->update($request->all());

        $data = [
            'message' => 'Estudiante actualizado con éxito',
            'student' => $student,
            'status' => '200'
        ];

        return response()->json($data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse {
        $student = Student::find($id);
        if (!$student) {
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => '404'
            ];
            return response()->json($data, 404);
        }

        $student->delete();

        return response()->json(['message' => 'Estudiante eliminado con éxito', 'status' => '200'], 200);
    }
}
