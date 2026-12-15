<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemCatalogoRequest;
use App\Models\ItemCatalogo;
use Illuminate\Http\Request;

class ItemCatalogoController extends Controller
{
    public function index(Request $request)
    {
        $consulta = ItemCatalogo::query();

        if ($request->filled('tipo')) {
            $consulta->where('tipo', $request->tipo);
        }

        if ($request->filled('categoria')) {
            $consulta->where('categoria', $request->categoria);
        }

        if ($request->ordem == 'maior') {
            $consulta->orderBy('preco', 'desc');
        } else {
            $consulta->orderBy('preco', 'asc');
        }

        $itens = $consulta->paginate(10)->withQueryString();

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

    public function store(ItemCatalogoRequest $request)
    {
        $dados = $request->validated();

        $dados['status'] = $dados['status'] ?? true;

        if ($dados['tipo'] == 'produto') {
            $dados['duracao_minutos'] = null;
        } else {
            $dados['estoque'] = null;
        }

        ItemCatalogo::create($dados);

        return redirect()
            ->route('catalogo.index')
            ->with('success', 'Item cadastrado com sucesso.');
    }

    public function show(ItemCatalogo $itemCatalogo)
    {
        return redirect()->route('catalogo.edit', $itemCatalogo);
    }

    public function edit(ItemCatalogo $itemCatalogo)
    {
        return view('catalogo.edit', compact('itemCatalogo'));
    }

    public function update(ItemCatalogoRequest $request, ItemCatalogo $itemCatalogo)
    {
        $dados = $request->validated();

        if ($dados['tipo'] == 'produto') {
            $dados['duracao_minutos'] = null;
        } else {
            $dados['estoque'] = null;
        }

        $itemCatalogo->update($dados);

        return redirect()
            ->route('catalogo.index')
            ->with('success', 'Item atualizado com sucesso.');
    }

    public function destroy(ItemCatalogo $itemCatalogo)
    {
        $itemCatalogo->delete();

        return redirect()
            ->route('catalogo.index')
            ->with('success', 'Item excluído com sucesso.');
    }
}
