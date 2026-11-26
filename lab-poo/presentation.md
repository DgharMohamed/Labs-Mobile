---
marp: true
theme: default
lang: fr-FR
paginate: true
size: 16:9
style: |
  section {
    box-sizing: border-box;
    padding: 48px 64px;
    font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
    background: #F8FAFC;
    color: #0F172A;
    font-size: 26px;
    line-height: 1.32;
  }
  h1 { color: #0F172A; font-size: 1.7em; font-weight: 750; border-bottom: 4px solid #14B8A6; padding-bottom: 0.2em; }
  h2 { color: #334155; font-size: 1.12em; font-weight: 650; }
  strong { color: #0F766E; }
  li { margin: 0.18em 0; }
  section.title { background: #F5F7FA; color: #1F2937; text-align: center; justify-content: center; padding: 48px 72px; }
  section.title h1 { color: #173B5E; font-size: 2.6em; border: 0; margin-bottom: 0.25em; }
  section.title h2 { color: #475569; font-size: 1.45em; margin-bottom: 1.2em; }
  section.title p { font-size: 1.15em; line-height: 1.65; }
  section.title strong { color: #087C79; }
  section.title .logo-ofppt { position: absolute; top: 28px; left: 36px; width: 110px; height: 110px; object-fit: contain; }
  section.title .logo-solicode { position: absolute; top: 48px; right: 36px; width: 240px; height: 66px; object-fit: contain; background: #fff; padding: 6px; border-radius: 5px; }
  section.problem h1 { color: #B45309; border-color: #F59E0B; }
  section.solution h1 { color: #0F766E; border-color: #14B8A6; }
  pre { font-size: 18px; line-height: 1.25; background: #0F172A; color: #F8FAFC; border-radius: 12px; padding: 18px; }
  code { font-size: 0.82em; }
---

<!-- _class: title -->

<img class="logo-ofppt" src="../assets/OFPPT.jpg" alt="Logo OFPPT">
<img class="logo-solicode" src="../assets/Solicode.png" alt="Logo SoliCode">

# lab-poo

## Approfondir la POO en php

**Présenté par :** Dghar Mohamed  
**Encadrant :** ES-SARRAJ Fouad

---

## Plan de présentation

1. Introduction & Stack Technique
2. Définitions
3. Problème
4. Solution

---

## Introduction & Stack Technique

- **Langage :** PHP 8.3 ou supérieur (`composer.json` déclare `^8.3`).
- **Projet de référence :** Laravel 13.17 (`^13.17`), avec le modèle `App\Models\Category`.
- **Exercices :** scripts PHP autonomes, sans dépendance ni base de données.
- **But :** comprendre six outils de la POO, puis reconnaître où les appliquer dans le projet.

---

<!-- _class: light -->

## Définitions

- **Classe abstraite :** base incomplète à spécialiser.
- **Interface :** contrat de méthodes à respecter.
- **Héritage :** une classe fille reprend et étend une classe parent.
- **Polymorphisme :** même appel, résultat adapté à l'objet.
- **Encapsulation :** accès aux données contrôlé par la classe.
- **Statique :** élément partagé ou appelé au niveau de la classe.

---

<!-- _class: problem -->

## Problème

- Le brief établit un **objectif d'apprentissage** : explorer des notions de POO absentes des tutoriels étudiés.
- Il ne décrit pas de problème concret rencontré dans le projet.
- **Problème vécu : à compléter par l'étudiant.**

---

<!-- _class: solution -->

## Solution et démarche

- **Solution proposée par l'étudiant : à compléter.**
- Les exemples suivants sont des exercices indépendants inspirés du modèle `Category`.
- Ils illustrent les notions, mais ne modifient pas l'application Laravel.
- Commencer par exécuter un script simple, puis comparer les six exemples.

---

## Quick Start · Hello World

Depuis la racine du dépôt, dans PowerShell :

```powershell
php -v
Set-Location .\lab-poo\pratique
php .\demarrage\exemple.php
```

```php
<?php
declare(strict_types=1);

echo "Hello World - lab-poo" . PHP_EOL;
```

Résultat : `Hello World - lab-poo`

---

## Classe abstraite et interface

```php
abstract class ElementCatalogue
{
    abstract public function resume(): string;
}

interface Presentable
{
    public function presenter(): string;
}
```

- Une classe abstraite peut partager une base et exiger une méthode.
- Une interface déclare un contrat que chaque classe implémentante doit respecter.
- Les fichiers correspondants produisent un résumé de catégorie.

---

## Héritage

```php
class Categorie
{
    public function __construct(protected readonly string $nom) {}
}

final class CategorieAvecOffres extends Categorie
{
    public function __construct(string $nom, private readonly int $nombreOffres)
    {
        parent::__construct($nom);
    }

    public function resume(): string
    {
        return "{$this->nom} : {$this->nombreOffres} offre(s)";
    }
}
```

- La classe fille reprend le nom défini par sa classe parent.
- Elle ajoute une donnée et un comportement propres à sa spécialisation.
- L'exemple est une simulation, pas une relation de classes ajoutée au modèle Eloquent.

---

## Polymorphisme et encapsulation

```php
interface ElementCatalogue
{
    public function afficher(): string;
}
```

- Plusieurs objets implémentent `afficher()` et répondent chacun selon leur type.
- Une classe peut garder son nom et sa description privés.
- Des accesseurs et une méthode de modification contrôlent l'accès à ces données.

---

## Membres statiques

```php
final class CompteurCategories
{
    private static int $nombreCreees = 0;

    public function __construct()
    {
        self::$nombreCreees++;
    }

    public static function nombreCreees(): int
    {
        return self::$nombreCreees;
    }
}

new CompteurCategories();
echo CompteurCategories::nombreCreees();
```

- La propriété est partagée par les instances de la classe.
- La méthode se lit sans créer d'objet : `CompteurCategories::nombreCreees()`.
- Un compteur pédagogique en mémoire n'est ni un identifiant ni un compteur persistant en base.

---

<!-- _class: solution -->

## Démonstration · commandes et vérification

Depuis `lab-poo\pratique`, exécuter :

```powershell
php .\classe-abstraite\exemple.php
php .\interface\exemple.php
php .\heritage\exemple.php
php .\polymorphisme\exemple.php
php .\encapsulation\exemple.php
php .\statique\exemple.php
```

- Vérifier les sorties affichées par chaque script.
- Comparer les signatures imposées, reprises ou partagées.
- Les scripts ne créent ni table ni donnée dans le projet Laravel.
