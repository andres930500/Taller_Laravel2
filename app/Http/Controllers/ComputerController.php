<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use App\Http\Requests\ComputerRequest;
use Illuminate\Http\Response;

class ComputerController extends Controller
{
    // GET /api/computers
    public function index()
    {
        $computers = Computer::with('category')->paginate(10);

        return response()->json([
            'data' => $computers,
        ], Response::HTTP_OK);
    }

    // POST /api/computers
    public function store(ComputerRequest $request)
    {
        $computer = Computer::create($request->validated());

        $computer->load('category');

        return response()->json([
            'data' => $computer
        ], Response::HTTP_CREATED);
    }

    // GET /api/computers/{id}
    public function show(Computer $computer)
    {
        // Cargamos la categoria de una vez para que aparezca en el JSON del show.
        $computer->loadMissing('category');

        return response()->json([
            'success' => true,
            'data' => $computer,
            'message' => 'Computer fetched successfully with category relation.',
        ], Response::HTTP_OK);
    }

    // PUT/PATCH /api/computers/{id}
    public function update(ComputerRequest $request, Computer $computer)
    {
        $computer->update($request->validated());

        $computer->load('category');

        return response()->json([
            'data' => $computer
        ], Response::HTTP_OK);
    }

    // DELETE /api/computers/{id}
    public function destroy(Computer $computer)
    {
        $computer->delete();

        return response()->json([
            'message' => 'Computador eliminado correctamente'
        ], Response::HTTP_OK);
    }
}