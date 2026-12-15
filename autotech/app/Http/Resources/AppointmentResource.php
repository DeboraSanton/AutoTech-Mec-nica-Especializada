<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'owner_id' => $this->owner_id,
            'vehicle_id' => $this->vehicle_id,
            'data_agendamento' => $this->data_agendamento,
            'hora_inicio' => $this->hora_inicio,
            'hora_fim' => $this->hora_fim,
            'box' => $this->box,
            'previsao_entrega' => $this->previsao_entrega,
            'valor_total' => $this->valor_total,
            'status' => $this->status,
            'observacoes' => $this->observacoes,

            'owner' => new OwnerResource($this->whenLoaded('owner')),
            'vehicle' => new VehicleResource($this->whenLoaded('vehicle')),

            'items' => $this->whenLoaded('items', function () {
                return $this->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'item_catalogo_id' => $item->item_catalogo_id,
                        'quantidade' => $item->quantidade,
                        'preco_unitario' => $item->preco_unitario,
                        'subtotal' => $item->subtotal,
                        'item_catalogo' => new ItemCatalogoResource(
                            $item->itemCatalogo
                        ),
                    ];
                });
            }),
        ];
    }
}