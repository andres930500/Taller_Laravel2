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
        return Computer::paginate(10);
    }

    // POST /api/computers
    public function store(ComputerRequest $request)
    {
        $computer = Computer::create($request->all());

        return response()->json([
            'data' => $computer
        ], Response::HTTP_CREATED);
    }

    // GET /api/computers/{id}
    public function show(Computer $computer)
    {
        return response()->json([
            'data' => $computer
        ], Response::HTTP_OK);
    }

    // PUT/PATCH /api/computers/{id}
    public function update(ComputerRequest $request, Computer $computer)
    {
        $computer->update($request->all());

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