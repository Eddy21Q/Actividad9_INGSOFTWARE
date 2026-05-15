<?php
namespace App\Domain;

interface AnimalPesableInterface
{
    public function agregarRegistroPeso(RegistroPeso $registro): void;

    public function calcularGananciaDiariaPromedio(): ?float;

    public function calcularIndiceCondicionCorporal(): float;
}

class Animal implements AnimalPesableInterface
{
    public function agregarRegistroPeso(RegistroPeso $registro): void
    {
        // lógica de registro
    }

    public function calcularGananciaDiariaPromedio(): ?float
    {
        return 2.5;
    }

    public function calcularIndiceCondicionCorporal(): float
    {
        return 5.0;
    }
}

class AnimalSinPeso
{
    // Clase independiente
    // No hereda de Animal
}