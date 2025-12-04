# Projet nuit de l'info

Ce dépôt contient le projet sur lequel nous allons travailler durant la nuit de l'info.
Vous trouverez ci-joint toutes les informations nécessaires à la bonne utilisation du projet.

## Table des matières

- [Structure du projet](#struture-projet)
- [Structure minimale d'une page](#struture-page-php-minimale)

## Struture projet

```
projet/
├── javascript/         ---> dossier contenant les scripts
│   ├── layout.js
│   └── ...
├── models/
│   ├── Database.php
│   └── ...
├── php/                ---> dossier contenant les pages php
│   ├── layout.php
│   └── ...
├── stylesheets/        ---> dossier contenant les feuilles de style
│   ├── assets/
│   │   ├── icons/
│   │   └── images/
│   ├── sql
│   └── ...
├── index.php
├── README.md
└── ...
```

## Struture page php minimale

```
page
├── <?php?>
├── <html>
│   ├── <head>
│   └── <body>
│       ├── <header>
│       ├── <main>
│       │   └── <section>
│       └── <footer>
└── ...
```
