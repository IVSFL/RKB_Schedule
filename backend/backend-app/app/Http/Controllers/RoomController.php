<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function showAllRoom() {
      $room = Room::all();

      return response()->json(['room' => $room], 200);
    }

    public function showOneRoom($id) {
      $room = Room::find($id);

      if(!$room) {
        return response()->json(['message' => 'room not found'], 404);
      }

      return response()->json(['room' => $room], 200);
    }

    public function createRoom(Request $request) {
      $data = $request->validate([
        'department_id' => 'required|integer|exists:departments,id',
        'number' => 'required|integer',
      ]);

      $room = Room::create([
        'department_id' => $data['department_id'],
        'number' => $data['number'],
      ]);

      return response()->json(['create room' => $room], 201);
    }

    public function updateRoom(Request $request, $id) {
      $room = Room::find($id);

      if(!$room) {
        return response()->json(['message' => 'room not found'], 404);
      }

      $request->validate([
        'department_id' => 'sometimes|integer|exists:departments,id',
        'number' => 'sometimes|integer',
      ]);

      $room->update($request->all());

      return response()->json(['data' => $room], 201);
    }

    public function deleteRoom($id) {
      $room = Room::find($id);

      if(!$room) {
        return response()->json(['message' => 'room not found'], 404);
      }

      $room->delete();

      return response()->json(['message' => 'room delete']);
    }
}
