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
- Les dépôts par carte ou Mobile Money peuvent être testés avec KKiaPay Sandbox. Les retraits réels et notifications SMS/e-mail ne sont pas encore branchés.

## Simuler un dépôt avec KKiaPay Sandbox

1. Crée un compte marchand KKiaPay et récupère les trois clés **Sandbox** dans le tableau de bord développeur.
2. Place-les uniquement dans ton fichier local `.env` (ne les publie jamais sur GitHub) :

```dotenv
KKIAPAY_PUBLIC_KEY=ta_cle_publique_de_test
KKIAPAY_PRIVATE_KEY=ta_cle_privee_de_test
KKIAPAY_SECRET=ton_secret_de_test
KKIAPAY_SANDBOX=true
```

3. Dans le terminal ouvert à la racine du projet, exécute `php artisan config:clear`, puis `php artisan serve`.
4. Connecte-toi avec un compte B Money actif, choisis un montant et lance le dépôt Sandbox. Utilise les moyens de paiement fictifs fournis par le guide officiel KKiaPay.

Le portefeuille n'est crédité qu'après vérification serveur du statut, de la référence partenaire et du montant auprès de KKiaPay. Le mode Sandbox simule des paiements et ne doit pas être basculé en mode live sans configuration et vérifications supplémentaires.

## Installer B Money sur un téléphone

B Money est une application web progressive installable depuis le navigateur. Sur Android, ouvre le site en HTTPS dans Chrome puis choisis **Installer l'application** ou **Ajouter à l'écran d'accueil**. Sur iPhone, ouvre le site en HTTPS dans Safari, touche **Partager**, puis **Sur l'écran d'accueil**. L'adresse locale `bmoney.localhost` ne fonctionne que sur l'ordinateur qui exécute Laravel ; pour l'installation depuis un téléphone, publie l'application sur un domaine HTTPS accessible au téléphone. Les pages de compte et les transactions ne sont jamais mises en cache hors ligne.

## Créer un administrateur

Inscris d'abord le compte normalement, puis remplace l'adresse ci-dessous par son adresse e-mail dans Tinker :

```powershell
php artisan tinker --execute="App\Models\User::where('email', 'admin@example.com')->update(['role' => 'admin', 'account_status' => 'active']);"
```

Connecte-toi avec ce compte puis ouvre `/administration` pour valider les autres comptes.


