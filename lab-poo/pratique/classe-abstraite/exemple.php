<?php

declare(strict_types=1);

abstract class ElementCatalogue
{
    public function __construct(protected readonly string $nom)
    {
    }

    abstract public function resume(): string;
}

final class CategorieCatalogue extends ElementCatalogue
{
    public function __construct(string $nom, private readonly string $description)
    {
        parent::__construct($nom);
    }

    public function resume(): string
    {
        return "Catégorie : {$this->nom} — {$this->description}";
    }
}

$categorie = new CategorieCatalogue('Matériel', 'Équipements disponibles');

echo $categorie->resume() . PHP_EOL;
