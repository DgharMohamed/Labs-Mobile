# Tutoriel : propriétés et méthodes statiques

## Objectif

Observer une donnée partagée par tous les objets d'une classe et appeler une méthode sans créer une instance.

## Fichiers et exécution

- Exemple : [`exemple.php`](exemple.php)
- Depuis `lab-poo\pratique`, exécuter :

```powershell
php .\statique\exemple.php
```

Résultat attendu :

```text
Catégories créées dans ce processus : 2
```

## Lire l'exemple dans l'ordre

1. `private static int $nombreCreees` appartient à la classe et non à une instance particulière.
2. Chaque constructeur incrémente cette propriété avec `self::$nombreCreees`.
3. `public static function nombreCreees()` lit le total partagé. Le mot-clé `static` permet de l'appeler via `CompteurCategories::nombreCreees()`.
4. La méthode `nom()` est, au contraire, une méthode d'instance : elle renvoie le nom propre à un objet.
5. Le script crée deux objets puis lit le compteur au niveau de la classe. Les deux créations sont comptées dans ce processus PHP.

## Lien avec le projet et limites

Le compteur illustre le lien entre un membre statique et la classe. Il est réinitialisé à chaque nouvelle exécution et ne donne pas les vrais identifiants de `categories`. Dans le projet, la base de données et Eloquent gèrent la persistance et les identifiants.

## Pour aller plus loin

Ajoute une constante publique décrivant le type de catalogue, puis affiche-la avec `CompteurCategories::NOM_DE_CONSTANTE`.
