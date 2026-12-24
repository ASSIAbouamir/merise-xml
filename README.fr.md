<div align="center">
  <h1>🎓 ESTS - Gestion des Inscriptions LP</h1>
  <p><strong>Plateforme complète de gestion des candidatures pour les Licences Professionnelles, alliant conception structurée et design moderne.</strong></p>

  [![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)]()
  [![XML](https://img.shields.io/badge/XML-FF6600?style=for-the-badge&logo=xml&logoColor=white)]()
  [![XSLT](https://img.shields.io/badge/XSLT-005A9C?style=for-the-badge&logo=w3c&logoColor=white)]()
  [![Python](https://img.shields.io/badge/Python-3776AB?style=for-the-badge&logo=python&logoColor=white)]()
  [![Merise](https://img.shields.io/badge/Merise-Modélisation-4CAF50?style=for-the-badge)]()
</div>

<br />

[English version](README.md)

![Liste des candidats](docs/screenshot.png)

**Autrices :** Assia Bouamir et Hakima Elakil. **Encadrants :** Mme Arhid et M. Chekry.

## 🌟 À Propos du Projet

Cette application web a été développée pour l'**École Supérieure de Technologie de Safi (ESTS)**. Elle offre une solution robuste et élégante pour la gestion des pré-inscriptions et l'évaluation des candidatures aux **Licences Professionnelles**. 

L'originalité de ce projet réside dans son architecture hybride :
- Une modélisation conceptuelle rigoureuse basée sur la méthode **MERISE**.
- Une persistance et manipulation des données entièrement natives en **XML (XSD, XSLT, XQuery)**.
- Une interface utilisateur **PHP** dynamique sublimée par un design **Glassmorphism** résolument premium.

---

## ✨ Fonctionnalités Principales

- 👨‍🎓 **Gestion des Candidats (CRUD)** : Inscription, modification et suppression des profils de candidats.
- ⚙️ **Paramétrage Dynamique** : Les coordinateurs peuvent ajuster les coefficients et les quotas (BAC vs BAC+2) pour le calcul automatisé des scores.
- 🔍 **Extraction Avancée (XQuery)** : Filtrage intelligent des diplômes et sélection automatique des candidatures éligibles selon les critères de chaque LP.
- 🎨 **Interface Premium** : Design responsive "Glassmorphism" avec micro-animations, palettes de couleurs harmonieuses et retours visuels instantanés.
- 📊 **Reporting XSLT** : Tableaux de bord de candidatures et de statistiques générés à la volée par transformation XSL par le navigateur.
- 🚀 **Lancement simple** : script Python qui démarre un serveur PHP local.

---

## 🛠️ Stack Technique & Architecture

L'application repose sur un écosystème technique riche, chaque technologie ayant un rôle précis :

| Technologie | Rôle dans le projet |
| :--- | :--- |
| **MERISE** | Modélisation Conceptuelle (MCD) et Logique (MLD) des données garantissant la cohérence. |
| **XSD** | Définition stricte et validation du schéma de la base de données principale (`pxml.xml`). |
| **XML / XSLT** | Stockage des données structurées et transformation dynamique pour l'affichage web direct. |
| **XQuery** | Requêtage complexe pour l'extraction de données croisées (Candidats ↔ Diplômes). |
| **PHP** | Logique métier, traitement des formulaires et manipulation du DOM XML (CRUD). |
| **CSS3** | Interface utilisateur moderne avec des effets de transparence et de flou (Glassmorphism). |
| **Python** | Automatisation et simplification du lancement du serveur de développement (`run_server.py`). |

---

## 📂 Organisation du Code

```text
📦 merise-xml
 ┣ 📂 docs/                # Rapport de projet (MCD/MLD) et supports de présentation
 ┣ 📂 files/               # Base de données et transformations XML
 ┃ ┣ 📜 xsdd.xsd           # Schéma de validation XML (issu du MCD Merise)
 ┃ ┣ 📜 pxml.xml           # Base de données principale (Candidatures, Départements, etc.)
 ┃ ┣ 📜 candidats.xml      # Exemple de fichier de candidats (non utilisé par l'application)
 ┃ ┣ 📜 *.xsl / *.xq       # Scripts XSLT et XQuery pour l'affichage et l'extraction
 ┣ 📜 index.php            # Dashboard principal (Liste des candidats)
 ┣ 📜 add_modal.php        # Interface d'ajout de candidat avec placeholders adaptatifs
 ┣ 📜 edit_delete_modal.php# Interface d'édition et de suppression
 ┣ 📜 parametrage.php      # Panneau de configuration des algorithmes d'admissions
 ┣ 📜 style.css            # Feuille de styles globale de l'application (Glassmorphism)
 ┗ 📜 run_server.py        # Lanceur de serveur local automatisé "Zéro Configuration"
```

---

## 🚀 Démarrage Rapide

Nous avons simplifié au maximum le lancement du projet. Aucun serveur lourd (comme XAMPP ou WAMP) n'est requis.

1. **Prérequis** : Python 3, et PHP 8 avec son extension XML. Sous Windows, le script télécharge PHP s'il est absent.
2. **Lancement** : ouvrez un terminal à la racine du projet.
   ```bash
   python run_server.py
   ```
3. Le navigateur s'ouvre sur `http://127.0.0.1:8000`.

> **Note** : Vous pouvez bien entendu également héberger le projet sur un serveur Apache/Nginx classique avec PHP 8+.

---

## 🛡️ Validation et Intégrité

Chaque ajout, modification ou suppression est validé par `xsdd.xsd` avant l'enregistrement. Pour vérifier :

```bash
php validate_schema.php
php test_crud.php
```

---

## ⚠️ Limites

Projet d'études prévu pour un usage local : pas de connexion, mots de passe en clair dans le XML, et fichiers XML lisibles par toute personne qui accède au serveur. Toutes les personnes des données d'exemple sont fictives.
