<?php

namespace App\Http\Resources;

use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Equipo
 */
class EquipoResource extends JsonResource
{
    /**
     * Return the collection as a plain JSON array (no "data" wrapper).
     *
     * @var string|null
     */
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @return array{id: int, codigo: string, tipo: string, cliente: string, estado: string, fecha_entrega: string|null}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'codigo' => $this->codigo,
            'tipo' => $this->tipo,
            'cliente' => $this->cliente,
            'estado' => $this->estado,
            'fecha_entrega' => $this->fecha_entrega?->format('Y-m-d'),
        ];
    }
}
