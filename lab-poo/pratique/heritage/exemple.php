<?php

declare(strict_types=1);

class Categorie
{
    public function __construct(protected readonly string $nom)
    {
    }

    public function nom(): string
    {
        return $this->nom;
    }
}

final class CategorieAvecOffres extends Categorie
{
    public function __construct(string $nom, private readonly int $nombreOffres)
    {
        parent::__construct($nom);
    }

    public function resume(): string
    {
        return "{$this->nom()} : {$this->nombreOffres} offre(s)";
    }
}

$categorie = new CategorieAvecOffres('Matériel', 3);

echo $categorie->resume() . PHP_EOL;
