<?php
namespace App\Contracts;

interface ReporteGeneratorInterface
{
    public function generar(int $ranchoId): array;
}

namespace App\Services;

use InvalidArgumentException;

class ReporteService
{
    public function __construct(
        private array $generadores
    ) {}

    public function generar(string $tipo, int $ranchoId): array
    {
        if (!isset($this->generadores[$tipo])) {
            throw new InvalidArgumentException(
                "Tipo de reporte desconocido: {$tipo}"
            );
        }

        return $this->generadores[$tipo]->generar($ranchoId);
    }
}

namespace App\Services\Reportes;

use App\Contracts\ReporteGeneratorInterface;
use App\Models\Animal;

class ReporteProgresoPeso implements ReporteGeneratorInterface
{
    public function generar(int $ranchoId): array
    {
        $animales = Animal::where('rancho_id', $ranchoId)
            ->with('registrosPeso')
            ->get();

        return $animales->map(fn($a) => [
            'animal' => $a->nombre,
            'arete'  => $a->numero_arete,
            'gdp_kg' => $a->calcularGananciaDiariaPromedio(),
        ])->toArray();
    }
}

class ReporteCondicionCorporal implements ReporteGeneratorInterface
{
    public function generar(int $ranchoId): array
    {
        $animales = Animal::where('rancho_id', $ranchoId)->get();

        return $animales->map(fn($a) => [
            'animal' => $a->nombre,
            'icc'    => $a->calcularIndiceCondicionCorporal(),
        ])->toArray();
    }
}

class ReporteInventario implements ReporteGeneratorInterface
{
    public function generar(int $ranchoId): array
    {
        return Animal::where('rancho_id', $ranchoId)
            ->select('nombre', 'numero_arete', 'raza_id', 'sexo')
            ->get()
            ->toArray();
    }
}