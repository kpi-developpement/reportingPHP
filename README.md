# Reporting — espace utilisateur (PHP natif)

Espace utilisateur **en lecture seule** (connexion, accueil, dashboards Kyntus / Tisseo), même design
que l'application interne. **PHP 7.0+ sans framework ni librairie**, **une seule table MySQL**.

```
 Serveur interne (10.10.10.25)                          IONOS
 ┌──────────────────────────────┐   HTTPS (sortant)   ┌──────────────────────────────┐
 │ Application complète (admin)  │ ──────────────────► │ Ce site (PHP natif)           │
 │ après chaque modification     │  POST /sync.php     │ table unique reporting_data   │
 │ + toutes les 15 min           │  signé HMAC-SHA256  │                               │
 └──────────────────────────────┘                     └──────────────────────────────┘
```

IONOS n'accède jamais au réseau de l'entreprise : c'est le serveur interne qui envoie.

## Fichiers

| Chemin | Rôle |
|---|---|
| `index.php`, `login.php`, `logout.php`, `accueil.php`, `dashboard.php` | Pages |
| `sync.php` | Réception des données (POST signé) |
| `up.php` | Vérification de l'installation |
| `assets/` | CSS et JS compilés (design utilisateur) |
| `app/config.sample.php` | Modèle de configuration → copier en `app/config.php` |
| `app/lib/` | Base de données, connexion, calculs, moteur de vues |
| `app/views/` | Templates HTML (générés depuis les vues Blade par `tools/blade2php.py`) |
| `database/schema.sql` | La table `reporting_data` (phpMyAdmin → Importer) |

`app/`, `database/` et `tools/` sont protégés par `.htaccess` (jamais servis).

## Installation (résumé — guide complet : `guide.pdf`)

1. phpMyAdmin → importer `database/schema.sql`.
2. Envoyer tous les fichiers (avec les `.htaccess`) par SFTP.
3. Copier `app/config.sample.php` en `app/config.php` : accès MySQL + `sync_secret`
   (`php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`).
4. Activer SSL, PHP 7.0 ou plus ; ouvrir `https://…/up.php`.
5. Serveur interne : `IONOS_SYNC_URL=https://…` et `IONOS_SYNC_SECRET=<même secret>`, puis
   `php artisan ionos:sync`.

## Contrat de synchronisation

`POST sync.php`, corps `{"rows": [...]}`, en-têtes `X-Sync-Timestamp` (Unix) et
`X-Sync-Signature = hash_hmac('sha256', "{timestamp}.{corps}", sync_secret)` ; refusé si plus vieux
que 5 minutes. La table est **remplacée** en une transaction ; un envoi sans compte est refusé.

| kind | colonnes |
|---|---|
| `compte` | email, nom, mot_de_passe (bcrypt), role, actif, acces_kyntus, acces_tesseo |
| `import` | societe, type, date_import |
| `mois` | societe, type, annee, mois, net, brut |
| `qualite` | societe, type, net, materiel, cq, mt_facture, date_import |
| `suivi` | societe, type, annee, mois, mt_attachement, montant_facture, delta_vf, delta_lie, delta_wsf, mt_valide_vf, etat |

Réponse : `{"ok":true,"compte":N,"import":N,"mois":N,"qualite":N,"suivi":N}`.

## Mettre à jour le design

Les vues viennent de l'espace utilisateur Laravel. Après une modification là-bas :
`npm run build`, copier le CSS / JS compilés dans `assets/utilisateur.css` / `.js`, puis
`python3 tools/blade2php.py <views>/utilisateur app/views/utilisateur` et corriger les lignes
signalées (syntaxe PHP > 7.0).

## Développement local

```bash
cp app/config.sample.php app/config.php   # puis remplir
php -S 127.0.0.1:8000
```
