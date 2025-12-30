<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class ProduitsController extends Controller
{
    // 
    public function index()
    {
     $produits = Produit::all(); // récupérer tous les produits
        return view('produits.index', compact('produits'));
    
    }
}
