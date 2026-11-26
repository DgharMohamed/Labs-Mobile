<?php

declare(strict_types=1);

interface Presentable
{
    public function presenter(): string;
}

final class CategoriePresentable implements Presentable
{
    public function __construct(
        private readonly string $nom,
        private readonly string $description,
    ) {
    }

    public function presenter(): string
    {
        return "{$this->nom} : {$this->description}";
    }
}

$categorie = new CategoriePresentable('Matériel', 'Équipements disponibles');

echo $categorie->presenter() . PHP_EOL;
