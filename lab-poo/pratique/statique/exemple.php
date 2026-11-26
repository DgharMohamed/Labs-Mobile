<?php

declare(strict_types=1);

final class CompteurCategories
{
    private static int $nombreCreees = 0;

    public function __construct(private readonly string $nom)
    {
        self::$nombreCreees++;
    }

    public static function nombreCreees(): int
    {
        return self::$nombreCreees;
    }

    public function nom(): string
    {
        return $this->nom;
    }
}

new CompteurCategories('Matériel');
new CompteurCategories('Services');

echo 'Catégories créées dans ce processus : ' . CompteurCategories::nombreCreees() . PHP_EOL;
