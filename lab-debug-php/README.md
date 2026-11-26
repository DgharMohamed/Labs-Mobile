# lab-debug-php — Débogage en PHP

Apprendre à trouver et corriger rapidement les erreurs en PHP avec des outils simples et Xdebug.

## 1. Besoin du projet technique

- **Problème concret rencontré :** Chercher une erreur à la main prend trop de temps, surtout quand la page reste blanche ou que l'erreur est cachée.
- **Pourquoi ce lab est nécessaire :** Savoir repérer immédiatement le fichier et la ligne exacte qui posent problème.
- **Ce que cela apporte au projet technique :** Moins de temps perdu à chercher, compréhension claire des bugs et un code fiable avant d'aborder Laravel.

## 2. Notions et techniques à apprendre

- **Afficher les erreurs (`display_errors`) :** Forcer PHP à montrer le message d'erreur au lieu d'afficher une page blanche (`ini_set('display_errors', '1');`).
- **Inspecter une variable (`var_dump`) :** Voir le vrai contenu et le type d'une variable (`var_dump($utilisateur);`).
- **Suivre le chemin du bug (`Stack Trace`) :** Afficher la liste des fonctions appelées pour trouver la ligne exacte qui coince (`debug_print_backtrace();`).
- **Déboguer pas à pas (`Xdebug`) :** Mettre le script en pause sur une ligne pour regarder les variables sans modifier le code (`xdebug.mode=debug`).

## 3. Réalisation attendue

Prompt à soumettre à l'IA pour générer les exemples pratiques du lab :

```text
Agis comme un formateur PHP.
Dans le dossier "lab-debug-php/pratique/", crée des exemples très simples, courts et exécutables en PHP 8.3 CLI :

1. Afficher les erreurs (dossier pratique/01-configuration-erreurs/) :
   - Montrer la différence entre une page muette et un message d'erreur clair avec display_errors et error_reporting(E_ALL).

2. Inspecter les variables (dossier pratique/02-inspection-variables/) :
   - Comparer echo et var_dump() sur un booléen false, un tableau et une valeur null.

3. Trouver la ligne exacte (dossier pratique/03-stack-trace/) :
   - Deux petites fonctions qui s'appellent, avec debug_print_backtrace() pour remonter à la ligne de départ.

4. Déboguer avec Xdebug (dossier pratique/04-xdebug/) :
   - Un script simple à exécuter avec php -dxdebug.mode=debug pour tester les points d'arrêt dans l'éditeur.

Contraintes :
- Code minimaliste et facile à lire en un coup d'œil.
- declare(strict_types=1); sur chaque fichier.
- Fournir les commandes PowerShell directes pour tester chaque fichier.
- Inclure un Hello World exécutable pour le démarrage rapide.
```
