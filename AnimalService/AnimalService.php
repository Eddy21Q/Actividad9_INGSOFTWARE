<?php
// app/Services/AnimalService.php
namespace App\Services;

use App\Models\Animal;
use InvalidArgumentException;

class AnimalService
{
    // Inyección de las nuevas dependencias
    public function __construct(
        private NotificacionService $notificador,
        private PdfRegistroService $generadorPdf
    ) {}

    public function registrar(array $datos): Animal
    {
        if (empty($datos['numero_arete'])) {
            throw new InvalidArgumentException('El arete es obligatorio.');
        }

        if ($datos['peso_inicial_kg'] <= 0) {
            throw new InvalidArgumentException('El peso inicial debe ser positivo.');
        }

        $animal = Animal::create([
            'numero_arete'     => $datos['numero_arete'],
            'nombre'           => $datos['nombre'],
            'raza_id'          => $datos['raza_id'],
            'rancho_id'        => $datos['rancho_id'],
            'peso_inicial_kg'  => $datos['peso_inicial_kg'],
            'fecha_nacimiento' => $datos['fecha_nacimiento'],
        ]);

        // Delegamos las responsabilidades a los actores correspondientes
        $this->notificador->enviarConfirmacionRegistro($animal, $datos['rancho_id']);
        $rutaPdf = $this->generadorPdf->generarPdf($animal, $datos['rancho_id']);

        $animal->update(['ruta_pdf_registro' => $rutaPdf]);

        return $animal;
    }
}