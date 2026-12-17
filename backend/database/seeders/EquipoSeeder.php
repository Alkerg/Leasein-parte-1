<?php

namespace Database\Seeders;

use App\Models\Equipo;
use Illuminate\Database\Seeder;

class EquipoSeeder extends Seeder
{
    /**
     * Seed the equipos table with a fixed, idempotent data set.
     */
    public function run(): void
    {
        /** @var list<array{0: string, 1: string, 2: string, 3: string, 4: string|null}> $equipos */
        $equipos = [
            ['EQ001', 'Laptop', 'Banco Andino S.A.', 'Alquilado', '2026-03-15'],
            ['EQ002', 'Laptop', 'Banco Andino S.A.', 'Alquilado', '2026-03-15'],
            ['EQ003', 'Monitor', 'Clínica San Gabriel', 'Disponible', null],
            ['EQ004', 'Desktop', 'Grupo Retail Norte', 'En mantenimiento', '2026-01-20'],
            ['EQ005', 'Tablet', 'Colegio Los Pinos', 'Alquilado', '2026-08-01'],
            ['EQ010', 'Impresora', 'Constructora Lima Sur', 'Devuelto', '2025-11-30'],
            ['EQ011', 'Laptop', 'Agencia Creativa Mosaico', 'Alquilado', '2026-06-10'],
            ['EQ012', 'Proyector', 'Universidad del Pacífico Sur', 'Disponible', null],
            ['EQ-A12', 'Laptop', 'Startup Kallpa Tech', 'Alquilado', '2026-09-05'],
            ['EQ-A13', 'Laptop', 'Startup Kallpa Tech', 'Alquilado', '2026-09-05'],
            ['EQ-B07', 'Monitor', 'Grupo Retail Norte', 'Alquilado', '2026-04-22'],
            ['EQ-B08', 'Monitor', 'Grupo Retail Norte', 'Devuelto', '2026-02-14'],
            ['EQ-C01', 'Desktop', 'Estudio Contable Ríos', 'Disponible', null],
            ['LAP-0001', 'Laptop', 'Minera Altiplano', 'Alquilado', '2026-05-18'],
            ['LAP-0002', 'Laptop', 'Minera Altiplano', 'Alquilado', '2026-05-18'],
            ['LAP-0003', 'Laptop', 'Clínica San Gabriel', 'En mantenimiento', '2026-07-02'],
            ['LAP-0104', 'Laptop', 'Logística Express Perú', 'Alquilado', '2026-10-11'],
            ['MON-2024-01', 'Monitor', 'Banco Andino S.A.', 'Alquilado', '2026-03-15'],
            ['MON-2024-02', 'Monitor', 'Banco Andino S.A.', 'Disponible', null],
            ['MON-2025-07', 'Monitor', 'Colegio Los Pinos', 'Alquilado', '2026-08-01'],
            ['IMP-300', 'Impresora', 'Notaría Delgado', 'Alquilado', '2026-02-28'],
            ['IMP-301', 'Impresora', 'Constructora Lima Sur', 'Devuelto', '2025-12-19'],
            ['TAB-9001', 'Tablet', 'Restaurante Sabores del Inca', 'Alquilado', '2026-11-03'],
            ['TAB-9002', 'Tablet', 'Restaurante Sabores del Inca', 'Alquilado', '2026-11-03'],
            ['PRY-05', 'Proyector', 'Universidad del Pacífico Sur', 'Alquilado', '2026-04-01'],
            ['DSK-777', 'Desktop', 'Logística Express Perú', 'En mantenimiento', '2026-10-11'],
            ['DSK-778', 'Desktop', 'Logística Express Perú', 'Alquilado', '2026-10-11'],
            ['SRV-01', 'Servidor', 'Minera Altiplano', 'Alquilado', '2026-05-18'],
            ['SRV-02', 'Servidor', 'Agencia Creativa Mosaico', 'Disponible', null],
            ['NB-EQ-15', 'Laptop', 'Estudio Contable Ríos', 'Alquilado', '2026-12-01'],
        ];

        foreach ($equipos as [$codigo, $tipo, $cliente, $estado, $fechaEntrega]) {
            Equipo::updateOrCreate(
                ['codigo' => $codigo],
                [
                    'tipo' => $tipo,
                    'cliente' => $cliente,
                    'estado' => $estado,
                    'fecha_entrega' => $fechaEntrega,
                ],
            );
        }
    }
}
