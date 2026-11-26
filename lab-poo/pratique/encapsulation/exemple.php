<?php

declare(strict_types=1);

final class Categorie
{
    private string $nom;
    private string $description;

    public function __construct(string $nom, string $description)
    {
        $this->renommer($nom);
        $this->modifierDescription($description);
    }

    public function nom(): string
    {
        return $this->nom;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function renommer(string $nom): void
    {
        if (trim($nom) === '') {
            throw new InvalidArgumentException('Le nom de catégorie ne peut pas être vide.');
        }

        $this->nom = $nom;
    }

    public function modifierDescription(string $description): void
    {
        if (trim($description) === '') {
            throw new InvalidArgumentException('La description ne peut pas être vide.');
        }

        $this->description = $description;
    }
}

$categorie = new Categorie('Matériel', 'Équipements disponibles');
$categorie->renommer('Informatique');

echo $categorie->nom() . ' : ' . $categorie->description() . PHP_EOL;
