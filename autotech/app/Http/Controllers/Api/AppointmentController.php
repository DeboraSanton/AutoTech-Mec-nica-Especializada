<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentItem;
use App\Models\ItemCatalogo;
use App\Http\Requests\AppointmentRequest;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    // Lista os agendamentos.
    public function index()
    {
        $appointments = Appointment::with([
            'owner',
            'vehicle',
            'items.itemCatalogo'
        ])->orderByDesc('data_agendamento')->paginate(10);

        return response()->json($appointments);
    }

    // Cadastra um agendamento.
    public function store(AppointmentRequest $request)
    {
        $dados = $request->validated();

        if ($this->horarioOcupado($dados)) {
            return response()->json([
                'message' => 'Este box já possui um agendamento nesse horário.'
            ], 422);
        }

        $appointment = DB::transaction(function () use ($dados) {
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

            return $appointment;
        });

        return response()->json(
            $appointment->load(['owner', 'vehicle', 'items.itemCatalogo']),
            201
        );
    }

    // Exibe um agendamento.
    public function show(Appointment $appointment)
    {
        return response()->json(
            $appointment->load(['owner', 'vehicle', 'items.itemCatalogo'])
        );
    }

    // Atualiza um agendamento.
    public function update(AppointmentRequest $request, Appointment $appointment)
    {
        $dados = $request->validated();

        if ($this->horarioOcupado($dados, $appointment->id)) {
            return response()->json([
                'message' => 'Este box já possui um agendamento nesse horário.'
            ], 422);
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

        return response()->json(
            $appointment->fresh()->load([
                'owner',
                'vehicle',
                'items.itemCatalogo'
            ])
        );
    }

    // Exclui um agendamento.
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return response()->json([
            'message' => 'Agendamento excluído com sucesso.'
        ]);
    }

    // Salva os produtos e serviços do agendamento.
    private function salvarItens(Appointment $appointment, array $itens)
    {
        $total = 0;

        foreach ($itens as $item) {
            $produto = ItemCatalogo::findOrFail(
                $item['item_catalogo_id']
            );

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

        $appointment->update([
            'valor_total' => $total
        ]);
    }

    // Verifica se o box já está ocupado no horário.
    private function horarioOcupado(array $dados, ?int $ignorarId = null)
    {
        return Appointment::where(
            'data_agendamento',
            $dados['data_agendamento']
        )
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