# MLD — Touche pas au klaxon

Modèle logique des données, obtenu par application des règles de passage
du MCD (voir `mcd.png`) au modèle relationnel.

## Notation

- Clé primaire : **soulignée**
- Clé étrangère : précédée de `#`

## Relations

```
AGENCE (id_agence, nom)
    id_agence : clé primaire
    nom       : UNIQUE

UTILISATEUR (id_utilisateur, nom, prenom, telephone, email, mot_de_passe, role)
    id_utilisateur : clé primaire
    email          : UNIQUE
    role           : 'utilisateur' ou 'admin'

TRAJET (id_trajet, gdh_depart, gdh_arrivee, places_total, places_disponibles,
        #id_agence_depart, #id_agence_arrivee, #id_utilisateur)
    id_trajet         : clé primaire
    id_agence_depart  : clé étrangère vers AGENCE(id_agence)
    id_agence_arrivee : clé étrangère vers AGENCE(id_agence)
    id_utilisateur    : clé étrangère vers UTILISATEUR(id_utilisateur)
```

## Règles de passage appliquées

Les trois associations du MCD portent une cardinalité **(1,1)** du côté de
TRAJET. La règle est alors la même pour les trois : l'association ne devient
pas une table, elle devient une **clé étrangère** dans la relation du côté
(1,1), c'est-à-dire dans TRAJET.

| Association | Cardinalités | Traduction |
|---|---|---|
| PART DE | TRAJET (1,1) — AGENCE (0,n) | `#id_agence_depart` dans TRAJET |
| ARRIVE À | TRAJET (1,1) — AGENCE (0,n) | `#id_agence_arrivee` dans TRAJET |
| PROPOSE | UTILISATEUR (0,n) — TRAJET (1,1) | `#id_utilisateur` dans TRAJET |

Aucune association n'étant de type (0,n) — (0,n), le modèle ne comporte
**aucune table de jonction**.

La même entité AGENCE est référencée deux fois par TRAJET, une fois pour le
départ et une fois pour l'arrivée. Les deux clés étrangères pointent donc vers
la même table, ce qui est correct : ce sont deux rôles distincts de la même
entité.

## Contraintes d'intégrité

Au-delà des clés, quatre contraintes `CHECK` traduisent en base les règles de
cohérence du cahier des charges :

| Contrainte | Règle |
|---|---|
| `ck_agences_differentes` | l'agence de départ et celle d'arrivée diffèrent |
| `ck_arrivee_apres_depart` | on ne peut pas arriver avant d'être parti |
| `ck_places_total_positif` | un trajet propose au moins une place |
| `ck_places_disponibles` | les places libres sont comprises entre 0 et le total |

Ces contraintes font volontairement doublon avec la validation PHP. Si une
autre application venait un jour écrire dans cette base, les règles
tiendraient quand même.

`id_utilisateur` est déclarée `ON DELETE CASCADE` : si un employé quitte
l'entreprise et disparaît de l'import RH, ses trajets disparaissent avec lui
plutôt que de rester sans personne à contacter.
