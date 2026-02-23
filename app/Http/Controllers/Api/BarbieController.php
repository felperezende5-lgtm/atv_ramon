<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barbie;
use Illuminate\Http\Request;

class BarbieController extends Controller
{
    // Listar todos os itens (GET /api/barbies)
    public function index()
    {
        return response()->json(Barbie::all(), 200);
    }

    // Criar um novo item (POST /api/barbies)
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'profession' => 'nullable|string|max:255',
            'release_year' => 'nullable|integer',
            'collection' => 'nullable|string|max:255',
        ]);

        $barbie = Barbie::create($validatedData);
        return response()->json($barbie, 201);
    }

    // Visualizar um item específico (GET /api/barbies/{id})
    public function show($id)
    {
        $barbie = Barbie::find($id);
        
        if (!$barbie) {
            return response()->json(['message' => 'Barbie não encontrada'], 404);
        }

        return response()->json($barbie, 200);
    }

    // Editar um item (PUT/PATCH /api/barbies/{id})
    public function update(Request $request, $id)
    {
        $barbie = Barbie::find($id);

        if (!$barbie) {
            return response()->json(['message' => 'Barbie não encontrada'], 404);
        }

        $barbie->update($request->all());
        return response()->json($barbie, 200);
    }

    // Excluir um item (DELETE /api/barbies/{id})
    public function destroy($id)
    {
        $barbie = Barbie::find($id);

        if (!$barbie) {
            return response()->json(['message' => 'Barbie não encontrada'], 404);
        }

        $barbie->delete();
        return response()->json(['message' => 'Barbie excluída com sucesso'], 200);
    }
}
