<?php

namespace App\Http\Controllers;

use App\Models\ItemCatalogo;
use Illuminate\Http\Request;

class ItemCatalogoController extends Controller
{
    public function index(Request $request)
    {
        $consulta = ItemCatalogo::query();

        if ($request->tipo) {
            $consulta->where('tipo', $request->tipo);
        }

        if ($request->categoria) {
            $consulta->where('categoria', $request->categoria);
        }

        if ($request->ordem == 'maior') {
            $consulta->orderBy('preco', 'desc');
        } else {
            $consulta->orderBy('preco', 'asc');
        }

        $itens = $consulta->get();

        $categorias = ItemCatalogo::select('categoria')
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria');

        return view('catalogo.index', compact('itens', 'categorias'));
    }

    public function create()
    {
        return view('catalogo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'tipo' => 'required|in:produto,servico',
            'categoria' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0.01',
            'duracao_minutos' => 'nullable|integer|min:1',
            'estoque' => 'nullable|integer|min:0'
        ]);

        if ($request->tipo == 'produto' &&
            ($request->estoque === null || $request->estoque === '')) {
            return back()->withErrors([
                'estoque' => 'Informe a quantidade em estoque.'
            ])->withInput();
        }

        if ($request->tipo == 'servico' &&
            ($request->duracao_minutos === null || $request->duracao_minutos === '')) {
            return back()->withErrors([
                'duracao_minutos' => 'Informe a duração do serviço.'
            ])->withInput();
        }

        ItemCatalogo::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'tipo' => $request->tipo,
            'categoria' => $request->categoria,
            'preco' => $request->preco,
            'duracao_minutos' => $request->duracao_minutos,
            'estoque' => $request->estoque
        ]);

        return redirect()->route('catalogo.index');
    }

    public function show(ItemCatalogo $itemCatalogo)
    {
        //
    }

    public function edit(ItemCatalogo $itemCatalogo)
    {
        return view('catalogo.edit', compact('itemCatalogo'));
    }

    public function update(Request $request, ItemCatalogo $itemCatalogo)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'tipo' => 'required|in:produto,servico',
            'categoria' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0.01',
            'duracao_minutos' => 'nullable|integer|min:1',
            'estoque' => 'nullable|integer|min:0'
        ]);

        if ($request->tipo == 'produto' &&
            ($request->estoque === null || $request->estoque === '')) {
            return back()->withErrors([
                'estoque' => 'Informe a quantidade em estoque.'
            ])->withInput();
        }

        if ($request->tipo == 'servico' &&
            ($request->duracao_minutos === null || $request->duracao_minutos === '')) {
            return back()->withErrors([
                'duracao_minutos' => 'Informe a duração do serviço.'
            ])->withInput();
        }

        $itemCatalogo->update([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'tipo' => $request->tipo,
            'categoria' => $request->categoria,
            'preco' => $request->preco,
            'duracao_minutos' => $request->duracao_minutos,
            'estoque' => $request->estoque
        ]);

        return redirect()->route('catalogo.index');
    }

    public function destroy(ItemCatalogo $itemCatalogo)
    {
        $itemCatalogo->delete();

        return redirect()->route('catalogo.index');
    }
}
