# lab-poo — Approfondir la POO en php

Approfondir la programmation orientée objet en PHP avec six notions et des exemples exécutables inspirés du modèle `Category` du projet Laravel.

## 1. Besoin du projet technique

- **Objectif établi :** apprendre des notions de POO en PHP qui ne sont pas encore étudiées dans les tutoriels.
- **Problème concret rencontré dans le projet :** à compléter par l'étudiant. Le brief décrit les objectifs du lab, pas une difficulté vécue.
- **Solution proposée par l'étudiant :** à compléter. Aucune solution au projet n'a été fournie.
- **Apport visé :** comprendre comment structurer et faire évoluer des classes PHP. Les exemples autour des catégories sont des démonstrations autonomes, pas des changements intégrés au projet Laravel.

## 2. Notions et techniques à apprendre

- **Classe abstraite :** fournir une base commune et imposer une méthode aux classes filles (une catégorie et une offre définissent chacune leur résumé).
- **Interface :** fixer les méthodes qu'une classe doit fournir (tout élément affichable expose `presenter()`).
- **Héritage :** reprendre ou spécialiser le comportement d'une classe parent (une catégorie spécialisée reprend le nom commun).
- **Polymorphisme :** appeler la même méthode sur des objets différents et obtenir leur présentation propre.
- **Encapsulation :** garder les données internes privées et les modifier par des méthodes contrôlées.
- **Membres statiques :** partager une propriété ou une méthode entre tous les objets d'une classe (compter les objets créés).

## 3. Réalisation attendue

Prompt à soumettre à l'IA pour générer ou adapter les exemples pratiques du lab :

```text
Agis comme un formateur PHP. Prépare un lab en français sur la programmation orientée objet, compatible avec PHP 8.3 ou une version supérieure, en tenant compte du projet Laravel dont composer.json déclare PHP ^8.3 et Laravel ^13.17.

Le seul modèle métier identifié dans le projet est App\Models\Category, avec les champs nom_categorie et description, une clé id_categorie et une relation vers des offres. Ne présente pas les exercices autonomes comme des fonctionnalités déjà intégrées. Si tu relies un exemple à une offre ou à une autre classe non confirmée dans le projet, indique clairement que c'est une simulation pédagogique.

Crée un exemple PHP exécutable et un tutoriel pas à pas pour chacune des notions suivantes : classe abstraite, interface, héritage, polymorphisme, encapsulation, méthodes et propriétés statiques. Utilise un fil conducteur lié aux catégories du projet, sans inventer de problème vécu ni de solution choisie par l'étudiant.

Pour chaque tutoriel, indique l'objectif, les fichiers concernés, la commande PowerShell à exécuter depuis le dossier pratique, le résultat observable, l'explication des blocs dans leur ordre d'exécution, le lien et les limites par rapport au projet Laravel, ainsi qu'un exercice complémentaire. Ajoute un Quick Start et un Hello World exécutable. N'ajoute aucune dépendance.

Dans le README, conserve les trois sections :
1. Besoin du projet technique : distinguer les informations fournies des champs à compléter.
2. Notions et techniques à apprendre : définir simplement chaque notion avec un mini-exemple.
3. Réalisation attendue : conserver ce prompt comme demande destinée à l'IA.
```
