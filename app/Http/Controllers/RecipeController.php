<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;

class RecipeController extends Controller
{
    public function index()
    {
        return response()->json(Recipe::all());
    }

    public function store(Request $request)
    {
        $recipe = Recipe::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'ingredients' => $request->ingredients,
            'steps' => $request->steps
        ]);

        return response()->json([
            'message' => 'Resep berhasil ditambahkan',
            'data' => $recipe
        ]);
    }

    public function show($id)
    {
        return response()->json(Recipe::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $recipe = Recipe::findOrFail($id);
        $recipe->update($request->all());

        return response()->json([
            'message' => 'Resep berhasil diupdate',
            'data' => $recipe
        ]);
    }

    public function destroy($id)
    {
        Recipe::destroy($id);

        return response()->json([
            'message' => 'Resep berhasil dihapus'
        ]);
    }

    public function search(Request $request)
    {
        $data = Recipe::where('title', 'like', '%'.$request->q.'%')->get();

        return response()->json($data);
    }
}