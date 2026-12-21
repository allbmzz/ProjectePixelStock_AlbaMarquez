<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();

        return view('productes.index', compact('productes'));
    }

    public function perPlataforma($plataforma)
    {
        $productes = Producte::where('plataforma', $plataforma)
            ->orderBy('nom')
            ->get();

        return view('productes.index', compact('productes'));
    }

    public function perCategoria($categoria){

        $categories = Categoria::where('categoria_id', $categoria->id)
            ->orderBy('nom')
            ->get();
        return view('productes.index', compact('categories'));

    }
}
