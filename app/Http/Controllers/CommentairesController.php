<?php

namespace App\Http\Controllers;
use App\Models\Commentaire;
use Illuminate\Http\Request;

class CommentairesController extends Controller
{
    //
    public function index()
    {
        $commentaires = commentaire::all();
        return view('commentaires.index', compact('commentaires'));
    }
     public function create()
    {
        //
        return view ('commentaires.create');

    }
    public function store(Request $request)
    {
        //
         $validated = $request->validate([
            'Name' => 'required|string|max:50',
            'Firstname' => 'required|string|max:50',
            'comment' => 'required|string|max:500',
        ]);
        Commentaire::create($validated);
        return redirect()->route("produits.index")->with('Merci pour votre Commentaire !');
         
    }
}
