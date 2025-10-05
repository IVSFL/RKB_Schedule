<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function showAllDepartment() {
      $departmen = Department::all();

      return response()->json(['departments' => $departmen], 200);
    }

    public function showOneDepartment($id) {
      $department = Department::findOrFail($id);

      return response()->json(['department' => $department], 200);
    }

    public function createDepartment(Request $request) {
      $data = $request->validate([
        'name' => 'required|string|unique:departments|max:255',
      ]);

      $department = Department::create([
        'name' => $data['name'],
      ]);

      return response()->json(['create department' => $department], 201);
    }

    public function updateDepartment(Request $request, $id) {
      $department = Department::findOrFail($id);

      $request->validate([
        'name' => 'required|string|unique:departments|max:255',
      ]);

      $department->update($request->all());

      return response()->json(['data' => $department], 201);
    }

    public function deleteDepartment($id) {
      $department = Department::findOrFail($id);

      $department->delete();

      return response()->json(['message' => 'department delete']);
    }
}
