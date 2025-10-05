<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    public function showAllOffice() {
      $office = Office::all();

      return response()->json(['office' => $office], 200);
    }

    public function showOneOffice($id) {
      $office = Office::findOrFail($id);

      return response()->json(['office' => $office], 200);
    }

    public function createOffice(Request $request) {
      $data = $request->validate([
        'department_id' => 'required|integer|exists:departments,id',
        'number' => 'required|integer',
      ]);

      $office = Office::create([
        'department_id' => $data['department_id'],
        'number' => $data['number'],
      ]);

      return response()->json(['create office' => $office], 201);
    }

    public function updateOffice(Request $request, $id) {
      $office = Office::findOrFail($id);

      $request->validate([
        'department_id' => 'sometimes|integer|exists:departments,id',
        'number' => 'sometimes|integer',
      ]);

      $office->update($request->all());

      return response()->json(['data' => $office], 201);
    }

    public function deleteOffice($id) {
      $office = Office::findOrFail($id);

      $office->delete();

      return response()->json(['message' => 'office delete']);
    }
}
