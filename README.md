# B Money — prototype Laravel

## Installation locale (Windows / XAMPP)

1. Démarrer MySQL dans XAMPP.
2. Dans phpMyAdmin, créer la base `b_money` (collation `utf8mb4_unicode_ci`).
3. Dans PowerShell, depuis ce dossier :

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

4. Ouvrir `http://127.0.0.1:8000`, créer un compte, puis le valider depuis l’administration.

Pour donner le rôle administrateur à un compte existant, utiliser Tinker en remplaçant l’adresse :

```powershell
php artisan tinker --execute="App\Models\User::where('email', 'admin@example.com')->update(['role' => 'admin', 'account_status' => 'active']);"
```

Seuls les comptes de rôle `admin` ouvrent `/administration`. Les nouveaux comptes commencent en `pending_review`; un administrateur doit les activer avant les opérations financières.

## État fonctionnel

- Accueil public en français.
- Inscription et connexion avec sessions régénérées, hachage des mots de passe, validation forte et limitation des tentatives.
- Identifiant B Money généré à l'inscription, compte et portefeuille associés.
- Espace client affichant le solde et l'historique issu de la base.
- QR code SVG privé (lecture du numéro B Money uniquement) et lien de téléchargement.
- Transferts internes entre comptes B Money actifs : vérification du bénéficiaire et du solde, verrouillage des portefeuilles, mise à jour atomique, référence unique et message visible dans l'historique des deux comptes.
- Administration protégée par rôle, avec activation/suspension des comptes et journalisation des changements de statut.
- Les dépôts et retraits par carte ou réseau externe nécessitent encore la configuration d'un prestataire de paiement. Aucun paiement externe ni notification SMS/e-mail n'est simulé.

## Créer un administrateur

Inscris d'abord le compte normalement, puis remplace l'adresse ci-dessous par son adresse e-mail dans Tinker :

```powershell
php artisan tinker --execute="App\Models\User::where('email', 'admin@example.com')->update(['role' => 'admin', 'account_status' => 'active']);"
```

Connecte-toi avec ce compte puis ouvre `/administration` pour valider les autres comptes.


