# TP02-PHP-AMZIL-FATIMAZAHRA

TP 02 PHP — Programmation Web 2 — 2026/2027

## Informations

- Nom : Amzil
- Prénom : Fatima Zahra
- Groupe : G3

## Liste des exercices

1. Balises HTML/PHP et echo
2. Variables, casse et concaténation
3. Constantes et calculs TVA
4. Types de données et conversions
5. Conditions et mentions
6. Structure switch et date()
7. Boucles for et pyramide
8. while, do-while, break et continue
9. Tableaux associatifs et foreach
10. Formulaires GET et POST

## Exercice 2

Les variables $note et $Note sont différentes, car PHP distingue les majuscules des minuscules dans les noms de variables.

Les noms valides sont : $a, $_a, $a_a, $AAA et $a1.

Les noms $a! et $1a sont invalides. Le nom $a! contient le caractère !, qui n'est pas autorisé dans un nom de variable. Le nom $1a commence par un chiffre, alors qu'un nom de variable doit commencer par une lettre ou un tiret du bas.

## Exercice 4

Avec echo, la valeur false ne montre rien à l'écran, car elle représente une valeur vide ou absente.

Avec var_dump(), la valeur est affichée comme bool(false). var_dump() indique aussi le type de la donnée, ce qui est plus précis pour les tests.

## Exercice 5

| Moyenne | Message |
|---|---|
| -1 | Note invalide |
| 9 | Non validé |
| 10 | Passable |
| 12 | Assez bien |
| 14 | Bien |
| 16 | Très bien |
| 21 | Note invalide |

## Exercice 10

Avec la méthode GET, les valeurs saisies apparaissent dans l'adresse du navigateur après le symbole ?. Chaque valeur est reliée à son nom, par exemple nom=Amzil&prenom=Fatima&groupe=G3.

Avec la méthode POST, les valeurs ne sont pas visibles dans l'adresse du navigateur. Elles sont envoyées dans le corps de la requête.

Les deux traitements utilisent isset() pour vérifier les champs. Ils utilisent trim() pour reconnaître les valeurs composées uniquement d'espaces. Ils utilisent htmlspecialchars() avant d'afficher les données saisies.

