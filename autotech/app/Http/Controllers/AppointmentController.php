<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentItem;
use App\Models\Owner;
use App\Models\Vehicle;
use App\Models\ItemCatalogo;
use App\Http\Requests\AppointmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::with(['owner', 'vehicle', 'items.itemCatalogo'])
            ->when($request->busca, function ($query, $busca) {
                $query->whereHas('owner', function ($q) use ($busca) {
                    $q->where('name', 'ilike', "%{$busca}%");
                })->orWhereHas('vehicle', function ($q) use ($busca) {
                    $q->where('plate', 'ilike', "%{$busca}%");
                });
            })
            ->orderByDesc('data_agendamento')
            ->paginate(10)
            ->withQueryString();

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $owners = Owner::orderBy('name')->get();
        $vehicles = Vehicle::with('owner')->get();
        $items = ItemCatalogo::where('status', true)->orderBy('nome')->get();

        return view('appointments.create', compact('owners', 'vehicles', 'items'));
    }

    public function store(AppointmentRequest $request)
    {
        $dados = $request->validated();

        

        if ($this->horarioOcupado($dados)) {
            return back()->withInput()->withErrors([
                'hora_inicio' => 'Este box já possui um agendamento nesse horário.'
            ]);
        }

        DB::transaction(function () use ($dados) {
            $appointment = Appointment::create([
                'owner_id' => $dados['owner_id'],
                'vehicle_id' => $dados['vehicle_id'],
                'data_agendamento' => $dados['data_agendamento'],
                'hora_inicio' => $dados['hora_inicio'],
                'hora_fim' => $dados['hora_fim'],
                'box' => $dados['box'],
                'previsao_entrega' => $dados['previsao_entrega'] ?? null,
                'status' => $dados['status'],
                'observacoes' => $dados['observacoes'] ?? null,
                'valor_total' => 0,
            ]);

            $this->salvarItens($appointment, $dados['itens']);
        });

        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento cadastrado com sucesso!');
    }

    public function show(Appointment $appointment)
    {
        return redirect()->route('appointments.edit', $appointment);
    }

    public function edit(Appointment $appointment)
    {
        $appointment->load('items');

        $owners = Owner::orderBy('name')->get();
        $vehicles = Vehicle::with('owner')->get();
        $items = ItemCatalogo::where('status', true)->orderBy('nome')->get();

        return view('appointments.edit', compact(
            'appointment', 'owners', 'vehicles', 'items'
        ));
    }

    public function update(AppointmentRequest $request, Appointment $appointment)
    {
        $dados = $request->validated();

        if ($this->horarioOcupado($dados, $appointment->id)) {
            return back()->withInput()->withErrors([
                'hora_inicio' => 'Este box já possui um agendamento nesse horário.'
            ]);
        }

        DB::transaction(function () use ($dados, $appointment) {
            $appointment->update([
                'owner_id' => $dados['owner_id'],
                'vehicle_id' => $dados['vehicle_id'],
                'data_agendamento' => $dados['data_agendamento'],
                'hora_inicio' => $dados['hora_inicio'],
                'hora_fim' => $dados['hora_fim'],
                'box' => $dados['box'],
                'previsao_entrega' => $dados['previsao_entrega'] ?? null,
                'status' => $dados['status'],
                'observacoes' => $dados['observacoes'] ?? null,
            ]);

            $appointment->items()->delete();

            $this->salvarItens($appointment, $dados['itens']);
        });

        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento atualizado com sucesso!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento excluído com sucesso!');
    }

    private function salvarItens(Appointment $appointment, array $itens): void
    {
        $total = 0;

        foreach ($itens as $item) {
            $produto = ItemCatalogo::findOrFail($item['item_catalogo_id']);

            $quantidade = $item['quantidade'];
            $preco = $produto->preco;
            $subtotal = $preco * $quantidade;

            AppointmentItem::create([
                'appointment_id' => $appointment->id,
                'item_catalogo_id' => $produto->id,
                'quantidade' => $quantidade,
                'preco_unitario' => $preco,
                'subtotal' => $subtotal,
            ]);

            $total += $subtotal;
        }

        $appointment->update(['valor_total' => $total]);
    }

    private function horarioOcupado(array $dados, ?int $ignorarId = null): bool
    {
        return Appointment::where('data_agendamento', $dados['data_agendamento'])
            ->where('box', $dados['box'])
            ->whereNotIn('status', ['cancelado'])
            ->where('hora_inicio', '<', $dados['hora_fim'])
            ->where('hora_fim', '>', $dados['hora_inicio'])
            ->when($ignorarId, function ($query) use ($ignorarId) {
                $query->where('id', '!=', $ignorarId);
            })
            ->exists();
    }
}
