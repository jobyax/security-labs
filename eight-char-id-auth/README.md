# eight-char-id-auth

Lab de sécurité : une application d'authentification dont le seul secret est l'identifiant. Il fait 8 caractères (4 lettres majuscules puis 4 chiffres, ex. `ABCD1234`), soit environ 4,5 milliards de combinaisons.

> Environnement volontairement vulnérable, à lancer en local uniquement.

## Démarrage rapide

```bash
cd vulnerable-app
docker build -t eight-char-id-auth .
docker run --rm -p 8080:80 eight-char-id-auth
```

Ouvrir <http://localhost:8080> et se connecter avec `KXMP4821`.

## Utilisation

| Page           | Rôle                                                                        |
| -------------- | --------------------------------------------------------------------------- |
| `/`            | Formulaire de connexion ; en POST, valide le format puis l'existence        |
| `/account.php` | Profil de l'utilisateur connecté, accessible en GET seulement (`405` sinon) |
| `/logout.php`  | Détruit la session et redirige vers la connexion                            |

Exemple en ligne de commande (session conservée dans un fichier de cookies) :

```bash
curl -i -c cookies.txt -d 'identifiant=KXMP4821' http://localhost:8080/index.php
curl -b cookies.txt http://localhost:8080/account.php
```

## Comptes de démo

| Identifiant | Nom               | Rôle       |
| ----------- | ----------------- | ---------- |
| `KXMP4821`  | Trésor Kabongo    | client     |
| `ZVTR9027`  | Grâce Ilunga      | client     |
| `QHBD3165`  | Christian Mukendi | conseiller |

Les comptes sont dans `vulnerable-app/data/users.json`. Pour ajouter un utilisateur, ajoutez une entrée dans ce fichier : la clé est l'identifiant.

## Fonctionnement

1. `index.php` valide le format par expression régulière (`/^[A-Z]{4}[0-9]{4}$/`), puis cherche l'identifiant dans `data/users.json`.
2. S'il existe, `index.php` stocke l'identifiant et le profil en session, puis redirige vers `account.php`.
3. `account.php` exige une session valide et refuse toute méthode autre que `GET`.
4. `logout.php` détruit la session et redirige vers `index.php`.

`data/` est hors du docroot Apache : `users.json` n'est pas servi, seul PHP peut le lire.

## La faille

- L'identifiant est le seul secret : pas de mot de passe.
- Aucune limitation des tentatives de connexion.
- Le message d'erreur diffère selon que le format est invalide ou l'identifiant inconnu, ce qui révèle si un identifiant existe.

Le script d'exploitation n'existe pas encore : `poc/` est vide.

## Structure

```text
eight-char-id-auth/
├── poc/                   # (à venir) script d'exploitation
└── vulnerable-app/        # application PHP vulnérable
    ├── Dockerfile         # php:8.4-apache, docroot sur public/
    ├── data/users.json    # utilisateurs (hors docroot)
    └── public/
        ├── index.php      # formulaire et traitement de connexion
        ├── account.php    # page du compte (GET uniquement)
        └── logout.php     # destruction de la session
```
