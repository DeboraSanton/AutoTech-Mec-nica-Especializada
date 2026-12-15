<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OwnerWebController extends Controller
{
    // Listar proprietários e permitir busca
    public function index(Request $request)
    {
        $owners = Owner::with('vehicles')
            ->when($request->filled('busca'), function ($query) use ($request) {
                $busca = $request->busca;

                $query->where('name', 'like', "%{$busca}%")
                    ->orWhere('cpf', 'like', "%{$busca}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('owners.index', compact('owners'));
    }

    // Mostrar formulário de cadastro
    public function create()
    {
        return view('owners.create');
    }

    // Salvar novo proprietário
    public function store(Request $request)
    {
        $dados = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|string|max:14|unique:owners,cpf',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        Owner::create($dados);

        return redirect()->route('owners.index')
            ->with('success', 'Proprietário cadastrado com sucesso!');
    }

    // Mostrar detalhes do proprietário
    public function show(Owner $owner)
    {
        $owner->load('vehicles');

        return view('owners.show', compact('owner'));
    }

    // Mostrar formulário de edição
    public function edit(Owner $owner)
    {
        return view('owners.edit', compact('owner'));
    }

    // Atualizar proprietário
    public function update(Request $request, Owner $owner)
    {
        $dados = $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => [
                'required',
                'string',
                'max:14',
                Rule::unique('owners', 'cpf')->ignore($owner->id),
            ],
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $owner->update($dados);

        return redirect()->route('owners.index')
            ->with('success', 'Proprietário atualizado com sucesso!');
    }

    // Excluir proprietário
    public function destroy(Owner $owner)
    {
        if ($owner->vehicles()->exists()) {
            return redirect()->route('owners.index')
                ->with('error', 'Não é possível excluir um proprietário que possui veículos cadastrados.');
        }

        $owner->delete();

        return redirect()->route('owners.index')
            ->with('success', 'Proprietário excluído com sucesso!');
    }
}
