<?php

namespace App\Http\Controllers;

use App\Models\Conteudo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConteudoController extends Controller
{
    public function index(Request $request)
    { 
        $categoria = $request->input('categoria');
        $conteudos = $categoria
            ? Conteudo::where('categoria', $categoria)->get()
            : Conteudo::all();
        
        // Passa as categorias para a view
        $categorias = ['Doenças Femininas', 'Métodos Contraceptivos', 'Corpo da Mulher', 'Gravidez'];
        
        foreach ($conteudos as $conteudo) {
            $conteudo->img = asset('storage/' . $conteudo->img);
        }    
        
        return view('dashboard', compact('conteudos', 'categoria', 'categorias'));
    }    

    public function create()
    {
        // Definindo as categorias manualmente
        $categorias = ['Doenças Femininas', 'Métodos Contraceptivos', 'Corpo da Mulher', 'Gravidez'];

        return view('administrador.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categoria' => 'required|string|max:50',
            'titulo' => 'required|max:50',
            'texto' => 'required',
            'img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);        
    
        $data = $request->all();
    
        if ($request->hasFile('img')) {
            $data['img'] = $request->file('img')->store('images', 'public');
        }
    
        Conteudo::create($data);
    
        return redirect()->route('dashboard')->with('success', 'Conteúdo adicionado com sucesso!');
    } 

    public function edit($id)
    {
        $conteudo = Conteudo::findOrFail($id);
        return view('administrador.edit', compact('conteudo'));
    }

    public function update(Request $request, Conteudo $conteudo)
    {
        $request->validate([
            'titulo' => 'required|max:50',
            'texto' => 'required',
            'img' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('img')) {
            // Deleta a imagem antiga, se existir
            if ($conteudo->img) {
                Storage::disk('public')->delete($conteudo->img);
            }

            $imagePath = $request->file('img')->store('uploads', 'public');
            $conteudo->img = $imagePath;
        }

        $conteudo->update([
            'titulo' => $request->titulo,
            'texto' => $request->texto,
            'img' => $conteudo->img
        ]);

        return redirect()->route('conteudos.index')->with('success', 'Conteúdo atualizado com sucesso.');
    }

    public function destroy(Conteudo $conteudo)
    {
        if ($conteudo->img) {
            Storage::disk('public')->delete($conteudo->img);
        }

        $conteudo->delete();

        return redirect()->route('conteudos.index')->with('success', 'Conteúdo removido com sucesso.');
    }

    public function show($id)
    {
        $conteudo = Conteudo::findOrFail($id);
        return view('saiba_mais/detalhes', compact('conteudo'));
    }
    
    public function doencas()
    {
        $categoria = 'Doenças Femininas';
        $conteudos = Conteudo::where('categoria', $categoria)->get();
    
        return view('saiba_mais/categorias', compact('categoria', 'conteudos'));
    }    
    
    public function metodos()
    {
        $categoria = 'Métodos Contraceptivos';
        $conteudos = Conteudo::where('categoria', $categoria)->get();
    
        return view('saiba_mais/categorias', compact('categoria', 'conteudos'));
    }   

    public function corpodaMulher()
    {
        $categoria = 'Corpo da Mulher';
        $conteudos = Conteudo::where('categoria', $categoria)->get();
    
        return view('saiba_mais/categorias', compact('categoria', 'conteudos'));
    } 

    public function gravidez()
    {
        $categoria = 'Gravidez';
        $conteudos = Conteudo::where('categoria', $categoria)->get();
    
        return view('saiba_mais/categorias', compact('categoria', 'conteudos'));
    } 

}
