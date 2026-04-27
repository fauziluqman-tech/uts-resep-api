<?php

namespace App\Http\Controllers;

use App\Models\Favorite;

class FavoriteController extends Controller
{
    public function add($id)
    {
        $user = auth()->user();

        $exists = Favorite::where('user_id',$user->id)
            ->where('recipe_id',$id)
            ->first();

        if($exists){
            return response()->json(['message'=>'Sudah favorit']);
        }

        Favorite::create([
            'user_id'=>$user->id,
            'recipe_id'=>$id
        ]);

        return response()->json(['message'=>'Berhasil']);
    }

    public function list()
    {
        $data = Favorite::with('recipe')
            ->where('user_id', auth()->id())
            ->get();

        return response()->json($data);
    }
}