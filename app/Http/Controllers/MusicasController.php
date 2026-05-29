<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\musicas;

class MusicasController extends Controller
{
    public function getMusicas()
    {
        $musicas = musicas::all();
        return response()->json($musicas);
    }

    public function getMusica($id)
    {
        $musica = musicas::find($id);
        if ($musica) {
            return response()->json($musica);
        } else {
            return response()->json(['message' => 'Música no encontrada'], 404);
        }
    }

    public function createMusica(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|min:3',
            'duracion' => 'nullable|numeric|min:1.00|max:9.99',
            'genero' => 'nullable|string|max:100|min:3',
            'artista' => 'required|string|max:100|min:3'
        ]);
        $musica = musicas::create($validated);
        return response()->json([$musica, 'message'=> 'Música creada correctamente', 201]);
    }

    public function updateMusica(Request $request, $id)
    {
        $musica = musicas::find($id);
        if (!$musica) {
            return response()->json(['message' => 'Música no encontrada'], 404);
        }
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|min:3',
            'duracion' => 'nullable|numeric|min:1.00|max:9.99',
            'genero' => 'nullable|string|max:100|min:3',
            'artista' => 'required|string|max:100|min:3'
        ]);
        $musica->update($validated);
        return response()->json([$musica, 'message' => 'Música actualizada correctamente']);
    }

    public function deleteMusica($id)
    {
        $musica = musicas::find($id);
        if ($musica) {
            $musica->delete();
            return response()->json(['message' => 'Música eliminada']);
        } else {
            return response()->json(['message' => 'Música no encontrada'], 404);
        }
    }
}
