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
    line-height: 1.4;
  }
  h1 { color: #0F172A; font-size: 1.7em; font-weight: 750; border-bottom: 4px solid #14B8A6; padding-bottom: 0.2em; }
  h2 { color: #1E293B; font-size: 1.15em; font-weight: 650; }
  strong { color: #0F766E; }
  li { margin: 0.3em 0; }
  section.title { background: #F5F7FA; color: #1F2937; text-align: center; justify-content: center; padding: 48px 72px; }
  section.title h1 { color: #173B5E; font-size: 2.6em; border: 0; margin-bottom: 0.25em; }
  section.title h2 { color: #475569; font-size: 1.45em; margin-bottom: 1.2em; }
  section.title p { font-size: 1.15em; line-height: 1.65; }
  section.title strong { color: #087C79; }
  section.title .logo-ofppt { position: absolute; top: 28px; left: 36px; width: 110px; height: 110px; object-fit: contain; }
  section.title .logo-solicode { position: absolute; top: 48px; right: 36px; width: 240px; height: 66px; object-fit: contain; background: #fff; padding: 6px; border-radius: 5px; }
  section.problem h1 { color: #B45309; border-color: #F59E0B; }
  section.solution h1 { color: #0F766E; border-color: #14B8A6; }

  /* Blocs de code haute lisibilité */
  pre {
    font-family: Consolas, "Cascadia Code", "Fira Code", monospace;
    font-size: 23px;
    line-height: 1.45;
    background: #0B132B !important;
    color: #F8FAFC !important;
    border: 1.5px solid #1E293B;
    border-radius: 12px;
    padding: 20px 24px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }
  code {
    font-family: Consolas, "Cascadia Code", "Fira Code", monospace;
    font-size: 0.92em;
  }

  /* Coloration syntaxique contrastée */
  .hljs { color: #F8FAFC !important; background: transparent !important; }
  .hljs-string { color: #38BDF8 !important; }
  .hljs-keyword { color: #FB7185 !important; font-weight: 700; }
  .hljs-meta { color: #C084FC !important; font-weight: 600; }
  .hljs-number { color: #FBBF24 !important; }
  .hljs-built_in { color: #34D399 !important; font-weight: 600; }
  .hljs-literal { color: #60A5FA !important; }
  .hljs-title { color: #FDE047 !important; }
  .hljs-comment { color: #94A3B8 !important; font-style: italic; }
  .hljs-variable { color: #E2E8F0 !important; }
---

<!-- _class: title -->

<img class="logo-ofppt" src="../assets/OFPPT.jpg" alt="Logo OFPPT">
<img class="logo-solicode" src="../assets/Solicode.png" alt="Logo SoliCode">

# lab-debug-php

## Débogage en PHP : trouver et corriger les erreurs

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

- **PHP 8.3+ :** Exécution directe en ligne de commande (CLI).
- **Outils natifs :** `display_errors`, `var_dump()` et trace d'appels.
- **Xdebug :** Débogage pas à pas dans l'éditeur.
- **But :** Savoir directement où et pourquoi un script plante.

---

<!-- _class: light -->

## Définitions

- **Bug :** Erreur qui bloque le script ou produit un mauvais résultat.
- **display_errors :** Active l'affichage des erreurs à l'écran.
- **var_dump :** Montre le vrai contenu et le type d'une variable.
- **Stack Trace :** Liste le chemin des appels menant à l'erreur.
- **Xdebug :** Met le code en pause pour l'inspecter sans le modifier.

---

<!-- _class: problem -->

## Problème

- **Recherche lente :** Chercher une erreur à la main prend trop de temps.
- **Ligne invisible :** Difficile de savoir quelle fonction ou quelle ligne a échoué.
- **Page blanche :** PHP s'arrête parfois sans afficher le moindre message.

---

<!-- _class: solution -->

## Solution

- **1. Rendre visible :** Afficher l'erreur avec `display_errors`.
- **2. Vérifier les données :** Inspecter l'état réel avec `var_dump()`.
- **3. Remonter le chemin :** Lire la ligne exacte avec la stack trace.
- **4. Pas à pas :** Poser un point d'arrêt avec Xdebug.

---

## Quick Start · Commandes PowerShell

Depuis la racine du dépôt :

```powershell
# 1. Aller dans le dossier du lab
Set-Location .\lab-debug-php\pratique

# 2. Lancer le Hello World
php .\demarrage\hello.php
```

---

## Hello World · Script de démarrage

Fichier `demarrage/hello.php` :

```php
<?php
declare(strict_types=1);

echo "Hello World - lab-debug-php fonctionnel !" . PHP_EOL;
```

Résultat attendu :
```text
Hello World - lab-debug-php fonctionnel !
```

---

## 1. Afficher les erreurs cachées

```php
<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

$user = ['nom' => 'Alice'];

// Affiche l'alerte et la ligne exacte (ligne 8)
echo $user['email'];
```

- Fini la page blanche : PHP indique la ligne et la clé manquante.

---

## 2. Inspecter les variables

```php
<?php
$statut = false;

// echo $statut;      // echo n'affiche rien du tout !
var_dump($statut);    // Affiche : bool(false)
```

- `var_dump()` révèle la vraie valeur et le vrai type de la donnée.

---

## 3. Trouver la ligne exacte (Trace)

```php
<?php
function calculer(): void {
    debug_print_backtrace(); // Affiche la pile d'appels
}

function demarrer(): void {
    calculer();
}

demarrer();
```

- Affiche directement quel fichier et quelle ligne ont déclenché l'appel.

---

## 4. Xdebug · Déboguer pas à pas

```ini
; php.ini
xdebug.mode = debug
xdebug.start_with_request = yes
```

- **Point d'arrêt (Breakpoint) :** Met le script en pause sur une ligne.
- **Inspection en direct :** Voir la valeur de chaque variable dans l'IDE.
- **Code propre :** Plus besoin d'écrire puis d'effacer des `var_dump()`.

---

<!-- _class: solution -->

## Démonstration · Commandes à tester

Depuis `lab-debug-php\pratique` :

```powershell
php .\01-configuration-erreurs\exemple.php
php .\02-inspection-variables\exemple.php
php .\03-stack-trace\exemple.php
php -dxdebug.mode=debug .\04-xdebug\exemple.php
```

- 4 exemples courts et ciblés pour maîtriser le débogage PHP.
