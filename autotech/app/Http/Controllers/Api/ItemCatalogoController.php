<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ItemCatalogo;
use App\Http\Resources\ItemCatalogoResource;
use Illuminate\Http\Request;

class ItemCatalogoController extends Controller
{
    // Lista os produtos e serviços.
    public function index(Request $request)
    {
        $consulta = ItemCatalogo::query();

        if ($request->tipo) {
            $consulta->where('tipo', $request->tipo);
        }

        if ($request->categoria) {
            $consulta->where('categoria', $request->categoria);
        }

        $itens = $consulta->orderBy('nome')->paginate(10);

        return ItemCatalogoResource::collection($itens);
    }

    // Cadastra um produto ou serviço.
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'tipo' => 'required|in:produto,servico',
            'categoria' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0.01',
            'duracao_minutos' => 'nullable|integer|min:1',
            'estoque' => 'nullable|integer|min:0',
            'status' => 'sometimes|boolean',
        ]);

        if ($dados['tipo'] === 'produto' && !isset($dados['estoque'])) {
            return response()->json([
                'message' => 'Informe a quantidade em estoque.'
            ], 422);
        }

        if ($dados['tipo'] === 'servico' && !isset($dados['duracao_minutos'])) {
            return response()->json([
                'message' => 'Informe a duração do serviço.'
            ], 422);
        }

        $item = ItemCatalogo::create($dados);

        return (new ItemCatalogoResource($item))
            ->response()
            ->setStatusCode(201);
    }

    // Exibe um produto ou serviço.
    public function show(ItemCatalogo $itemCatalogo)
    {
        return new ItemCatalogoResource($itemCatalogo);
    }

    // Atualiza um produto ou serviço.
    public function update(Request $request, ItemCatalogo $itemCatalogo)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'tipo' => 'required|in:produto,servico',
            'categoria' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0.01',
            'duracao_minutos' => 'nullable|integer|min:1',
            'estoque' => 'nullable|integer|min:0',
            'status' => 'sometimes|boolean',
        ]);

        if ($dados['tipo'] === 'produto' && !isset($dados['estoque'])) {
            return response()->json([
                'message' => 'Informe a quantidade em estoque.'
            ], 422);
        }

        if ($dados['tipo'] === 'servico' && !isset($dados['duracao_minutos'])) {
            return response()->json([
                'message' => 'Informe a duração do serviço.'
            ], 422);
        }

        $itemCatalogo->update($dados);

        return new ItemCatalogoResource($itemCatalogo);
    }

    // Exclui um produto ou serviço.
    public function destroy(ItemCatalogo $itemCatalogo)
    {
        $itemCatalogo->delete();

        return response()->json([
            'message' => 'Item excluído com sucesso.'
        ]);
    }
}
