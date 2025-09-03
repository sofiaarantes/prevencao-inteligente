<?php

namespace App\Http\Controllers;

use App\Models\Conteudo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApiController extends Controller
{
    
    public function index(Request $request)
    {
        $categoria = $request->input('categoria');
        $conteudos = $categoria
            ? Conteudo::where('categoria', $categoria)->get()
            : Conteudo::all();
    
        return response()->json($conteudos);
    } 
}
