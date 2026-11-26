<?php

declare(strict_types=1);

interface ElementCatalogue
{
    public function afficher(): string;
}

final class CategorieItem implements ElementCatalogue
{
    public function __construct(private readonly string $nom)
    {
    }

    public function afficher(): string
    {
        return "Catégorie : {$this->nom}";
    }
}

final class OffreItem implements ElementCatalogue
{
    public function __construct(
        private readonly string $titre,
        private readonly string $prix,
    ) {
    }

    public function afficher(): string
    {
        return "Offre : {$this->titre} ({$this->prix})";
    }
}

function afficherElements(ElementCatalogue ...$elements): void
{
    foreach ($elements as $element) {
        echo $element->afficher() . PHP_EOL;
    }
}

afficherElements(
    new CategorieItem('Matériel'),
    new OffreItem('Clavier', '199 DH'),
);
