<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarEquiposRequest;
use App\Http\Resources\EquipoResource;
use App\Models\Equipo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class EquipoController extends Controller
{
    /**
     * List every equipo ordered by code.
     */
    public function index(): AnonymousResourceCollection
    {
        return EquipoResource::collection(Equipo::query()->orderBy('codigo')->get());
    }

    /**
     * Split the given codes into the ones that exist in the database and the ones that do not.
     * The comparison is exact on the trimmed code and case-insensitive.
     */
    public function validar(ValidarEquiposRequest $request): JsonResponse
    {
        $codigos = $request->codigosNormalizados();

        $existentes = $codigos === []
            ? []
            : Equipo::query()
                ->whereIn(DB::raw('UPPER(codigo)'), array_map(mb_strtoupper(...), $codigos))
                ->pluck('codigo')
                ->map(fn (string $codigo): string => mb_strtoupper($codigo))
                ->flip()
                ->all();

        [$encontrados, $noEncontrados] = collect($codigos)
            ->partition(fn (string $codigo): bool => isset($existentes[mb_strtoupper($codigo)]));

        return response()->json([
            'encontrados' => $encontrados->values(),
            'no_encontrados' => $noEncontrados->values(),
        ]);
    }
}
