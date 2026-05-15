<?php

namespace App\Contracts;

interface EstimadorPesoClienteInterface
{
    public function estimarPeso(array $datos): array;
}

namespace App\Services;

use App\Contracts\EstimadorPesoClienteInterface;
use App\Models\Animal;
use App\Models\RegistroPeso;
use InvalidArgumentException;
use RuntimeException;

class EstimadorPesoService
{
    public function __construct(
        private EstimadorPesoClienteInterface $clienteML
    ) {}

    public function estimar(
        int $animalId,
        array $urlsFotos
    ): RegistroPeso {

        if (empty($urlsFotos)) {
            throw new InvalidArgumentException(
                'Se requiere al menos una fotografía.'
            );
        }

        if (count($urlsFotos) > 5) {
            throw new InvalidArgumentException(
                'Máximo 5 fotografías por sesión.'
            );
        }

        $animal = Animal::findOrFail($animalId);

        $datos = $this->clienteML->estimarPeso([
            'image_urls' => $urlsFotos,
            'breed' => $animal->raza->nombre,
            'age_months' => $animal->calcularEdadEnMeses(),
        ]);

        if (empty($datos)) {
            throw new RuntimeException(
                'El servicio ML no respondió correctamente.'
            );
        }

        return RegistroPeso::create([
            'animal_id'             => $animalId,
            'peso_kg'               => $datos['estimated_weight_kg'],
            'confianza_porcentaje'  => $datos['confidence'] * 100,
            'metodo_estimacion'     => 'yolov8',
            'fecha'                 => now(),
        ]);
    }
}