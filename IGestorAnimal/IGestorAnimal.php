<?php
namespace App\Contracts;

use App\Domain\Animal;
use App\Domain\RegistroPeso;

interface AnimalReaderInterface
{
    public function buscarPorArete(string $arete): ?Animal;

    public function listarPorRancho(int $ranchoId): array;

    public function obtenerHistorialPeso(int $animalId): array;

    public function calcularEstadisticasRancho(int $ranchoId): array;
}

interface AnimalWriterInterface
{
    public function crear(array $datos): Animal;

    public function actualizar(int $id, array $datos): Animal;

    public function eliminar(int $id): void;
}

interface AnimalPesoInterface
{
    public function agregarRegistroPeso(
        int $animalId,
        RegistroPeso $registro
    ): void;

    public function asignarFotografia(
        int $registroId,
        string $urlFoto
    ): void;
}

class ReportadorSoloLectura implements AnimalReaderInterface
{
    public function buscarPorArete(string $arete): ?Animal
    {
        return null;
    }

    public function listarPorRancho(int $ranchoId): array
    {
        return [];
    }

    public function obtenerHistorialPeso(int $animalId): array
    {
        return [];
    }

    public function calcularEstadisticasRancho(int $ranchoId): array
    {
        return [];
    }
}