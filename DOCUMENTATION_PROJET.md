# Documentation Projet CampusShop

## 📋 Vue d'ensemble

CampusShop est une plateforme de marketplace étudiante permettant aux étudiants d'un même établissement de publier, acheter, échanger ou donner des articles. Le système est organisé par école avec un système de modération intégré.

## 🎨 Architecture Frontend

### Technologies utilisées
- **Vue.js 3** avec Composition API
- **Inertia.js** pour la communication Laravel-Vue
- **Tailwind CSS** pour le styling
- **Lucide Vue Next** pour les icônes

### Structure des dossiers Frontend

```
resources/
├── js/
│   ├── Components/          # Composants réutilisables
│   │   ├── ApplicationLogo.vue
│   │   ├── Checkbox.vue
│   │   ├── DangerButton.vue
│   │   ├── Dropdown.vue
│   │   ├── InputError.vue
│   │   ├── InputLabel.vue
│   │   ├── Modal.vue
│   │   ├── PrimaryButton.vue
│   │   ├── SecondaryButton.vue
│   │   ├── TextArea.vue
│   │   └── TextInput.vue
│   │
│   ├── Layouts/             # Layouts de l'application
│   │   ├── AuthenticatedLayout.vue    # Layout pour membres connectés
│   │   └── ModeratorLayout.vue        # Layout pour modérateurs
│   │
│   ├── Pages/               # Pages de l'application
│   │   ├── Auth/            # Pages d'authentification
│   │   ├── Listings/        # Pages des annonces
│   │   ├── Messages/        # Pages de messagerie
│   │   ├── Moderation/      # Pages de modération
│   │   └── Profile/         # Pages de profil
│   │
│   ├── app.js               # Point d'entrée JavaScript
│   └── bootstrap.js         # Configuration Axios
│
└── css/
    └── app.css              # Styles globaux et Tailwind
```

## 📁 Détail des fichiers Frontend principaux

### 1. Layouts

#### `resources/js/Layouts/AuthenticatedLayout.vue`
**Rôle** : Layout principal pour les membres (étudiants) connectés
**Localisation** : `resources/js/Layouts/AuthenticatedLayout.vue`

**Contenu** :
- Navigation principale avec liens vers :
  - Fil d'actualité (annonces)
  - Mes annonces
  - Favoris
  - Messages
  - Profil
  - Modération (si modérateur)
- Menu utilisateur avec déconnexion
- Slot pour le contenu de la page

**Design** :
- Couleur principale : Indigo (#4F46E5)
- Bordures arrondies (rounded-2xl, rounded-3xl)
- Ombres subtiles avec effet indigo

#### `resources/js/Layouts/ModeratorLayout.vue`
**Rôle** : Layout spécifique pour les modérateurs
**Localisation** : `resources/js/Layouts/ModeratorLayout.vue`

**Contenu** :
- Sidebar avec navigation modération :
  - Tableau de bord
  - Annonces
  - Membres
  - Signalements
  - Paramètres
- Header avec titre et date
- Footer avec profil et déconnexion

**Design** :
- Même palette de couleurs indigo
- Sidebar fixe à gauche
- Zone de contenu scrollable

### 2. Pages des Annonces (Listings)

#### `resources/js/Pages/Listings/Index.vue`
**Rôle** : Page principale du fil d'actualité
**Localisation** : `resources/js/Pages/Listings/Index.vue`

**Fonctionnalités** :
- Recherche en temps réel avec debounce
- Filtres par type (vente, don, échange)
- Filtres par filière
- Grille responsive d'annonces
- Système de favoris
- Pagination personnalisée

**Filtrage par école** :
- Les annonces sont automatiquement filtrées par école
- Un étudiant ne voit que les annonces de son établissement

**Composants clés** :
```vue
// Recherche avec icône
<Search class="absolute left-5 top-1/2" />
<input v-model="search" placeholder="Recherche un produit..." />

// Filtres
<select v-model="type">
  <option value="vente">💰 Vente</option>
  <option value="don">🎁 Don</option>
  <option value="echange">🔄 Troc</option>
</select>

// Carte d'annonce
<div class="group bg-white rounded-2xl border-2 border-indigo-600">
  <img :src="listing.photos[0].path" />
  <h3>{{ listing.title }}</h3>
  <span>{{ formatPrice(listing) }}</span>
</div>
```

#### `resources/js/Pages/Listings/Create.vue`
**Rôle** : Formulaire de création d'annonce
**Localisation** : `resources/js/Pages/Listings/Create.vue`

**Champs du formulaire** :
- Titre (min 10 caractères)
- Description (min 20 caractères)
- Type (vente/don/échange)
- Prix (si vente)
- Photos (1 à 3 images, max 1MB chacune)

**Validation** :
- Détection de doublons (similarité > 80%)
- Vérification des formats d'images
- Statut initial : "EN_ATTENTE" (modération)

#### `resources/js/Pages/Listings/Show.vue`
**Rôle** : Page de détail d'une annonce
**Localisation** : `resources/js/Pages/Listings/Show.vue`

**Affichage** :
- Galerie de photos
- Informations complètes
- Profil du vendeur
- Bouton de contact (messagerie)
- Bouton favori
- Bouton signalement

#### `resources/js/Pages/Listings/MyListings.vue`
**Rôle** : Gestion des annonces de l'utilisateur
**Localisation** : `resources/js/Pages/Listings/MyListings.vue`

**Fonctionnalités** :
- Liste de toutes les annonces de l'utilisateur
- Statuts : EN_ATTENTE, PUBLIE, REJETE, RESERVE, VENDU
- Actions : Modifier, Changer statut, Supprimer

### 3. Pages de Modération

#### `resources/js/Pages/Moderation/Dashboard.vue`
**Rôle** : Tableau de bord du modérateur
**Localisation** : `resources/js/Pages/Moderation/Dashboard.vue`

**Statistiques affichées** :
- Nombre total d'utilisateurs
- Utilisateurs actifs
- Annonces publiées
- Annonces en attente
- Signalements ouverts
- Utilisateurs suspendus

**Widgets** :
- Liste des annonces en attente de modération
- Activités récentes de modération

#### `resources/js/Pages/Moderation/Listings.vue`
**Rôle** : Gestion des annonces par le modérateur
**Localisation** : `resources/js/Pages/Moderation/Listings.vue`

**Actions disponibles** :
- Approuver une annonce (statut → PUBLIE)
- Rejeter une annonce (avec raison)
- Suspendre une annonce (statut → ARCHIVE)
- Supprimer définitivement

**Filtrage** :
- Seules les annonces de l'école du modérateur sont visibles

#### `resources/js/Pages/Moderation/Users.vue`
**Rôle** : Gestion des membres
**Localisation** : `resources/js/Pages/Moderation/Users.vue`

**Fonctionnalités** :
- Liste de tous les membres de l'école
- Recherche par pseudo, email, filière
- Bouton "Nouveau Membre" pour pré-enregistrement
- Actions : Suspendre / Réactiver un utilisateur

**Modal d'ajout de membre** :
```vue
<Modal :show="showAddModal">
  <form @submit.prevent="submit">
    <TextInput v-model="form.email" label="Email Institutionnel" />
    <TextInput v-model="form.matricule" label="N° Matricule" />
    <TextInput v-model="form.filiere" label="Filière" />
    <TextInput v-model="form.lpi" label="LPI" />
  </form>
</Modal>
```

**Processus d'inscription** :
1. Modérateur pré-enregistre : email, matricule, filière, LPI
2. Étudiant reçoit lien d'activation
3. Étudiant choisit pseudo et mot de passe
4. Compte activé automatiquement

#### `resources/js/Pages/Moderation/Students.vue`
**Rôle** : Référentiel des étudiants (ancienne page, maintenant intégrée dans Users)
**Localisation** : `resources/js/Pages/Moderation/Students.vue`

**Note** : Cette page n'est plus accessible via le menu mais le code reste pour compatibilité.

#### `resources/js/Pages/Moderation/Reports.vue`
**Rôle** : Gestion des signalements
**Localisation** : `resources/js/Pages/Moderation/Reports.vue`

**Fonctionnalités** :
- Liste des signalements ouverts
- Détails du signalement
- Actions : Résoudre, Supprimer
- Notes du modérateur

### 4. Pages de Messagerie

#### `resources/js/Pages/Messages/Index.vue`
**Rôle** : Liste des conversations
**Localisation** : `resources/js/Pages/Messages/Index.vue`

**Affichage** :
- Liste des conversations actives
- Aperçu du dernier message
- Badge de messages non lus
- Tri par date

#### `resources/js/Pages/Messages/Show.vue`
**Rôle** : Vue détaillée d'une conversation
**Localisation** : `resources/js/Pages/Messages/Show.vue`

**Fonctionnalités** :
- Historique complet des messages
- Formulaire d'envoi de message
- Informations sur l'annonce liée
- Profil de l'interlocuteur

### 5. Pages d'Authentification

#### `resources/js/Pages/Auth/Login.vue`
**Rôle** : Page de connexion
**Localisation** : `resources/js/Pages/Auth/Login.vue`

**Champs** :
- Email
- Mot de passe
- Se souvenir de moi

#### `resources/js/Pages/Auth/Register.vue`
**Rôle** : Inscription d'un étudiant pré-enregistré
**Localisation** : `resources/js/Pages/Auth/Register.vue`

**Champs** :
- Pseudo (choisi par l'étudiant)
- Mot de passe
- Confirmation mot de passe
- Email et matricule (pré-remplis depuis le lien)

#### `resources/js/Pages/Auth/AccessRequest.vue`
**Rôle** : Demande d'accès pour nouveaux utilisateurs
**Localisation** : `resources/js/Pages/Auth/AccessRequest.vue`

**Processus** :
- Étudiant entre son email et matricule
- Vérification dans la base des étudiants pré-enregistrés
- Envoi d'un lien d'activation signé

#### `resources/js/Pages/Auth/RegisterModerator.vue`
**Rôle** : Inscription d'un modérateur
**Localisation** : `resources/js/Pages/Auth/RegisterModerator.vue`

**Champs spécifiques** :
- Prénom
- Nom
- Pseudo
- Email
- École
- Mot de passe

## 🎨 Guide de Style et Design

### Palette de couleurs

**Couleur principale : Indigo**
```css
/* Couleurs utilisées */
indigo-50:  #EEF2FF  /* Backgrounds légers */
indigo-100: #E0E7FF  /* Borders légers */
indigo-600: #4F46E5  /* Couleur principale */
indigo-700: #4338CA  /* Hover states */

/* Couleurs secondaires */
slate-50:   #F8FAFC  /* Background général */
slate-100:  #F1F5F9  /* Borders */
slate-400:  #94A3B8  /* Texte secondaire */
slate-500:  #64748B  /* Texte tertiaire */

/* Couleurs d'état */
green-50:   #F0FDF4  /* Success background */
green-600:  #16A34A  /* Success */
amber-50:   #FFFBEB  /* Warning background */
amber-600:  #D97706  /* Warning */
red-50:     #FEF2F2  /* Error background */
red-600:    #DC2626  /* Error */
```

### Classes Tailwind communes

**Bordures et arrondis** :
```css
border-2 border-indigo-600    /* Bordure principale */
rounded-2xl                    /* Arrondi moyen (16px) */
rounded-3xl                    /* Arrondi large (24px) */
rounded-full                   /* Arrondi complet */
```

**Ombres** :
```css
shadow-[0_0_20px_rgba(76,29,149,0.1)]  /* Ombre indigo légère */
shadow-xl shadow-indigo-600/20          /* Ombre indigo forte */
```

**Typographie** :
```css
font-['Outfit',_sans-serif]   /* Police principale */
font-black                     /* Poids 900 */
font-bold                      /* Poids 700 */
uppercase                      /* Majuscules */
tracking-tighter              /* Espacement serré */
tracking-widest               /* Espacement large */
```

**Transitions** :
```css
transition-all duration-300    /* Transition standard */
hover:scale-105               /* Zoom au survol */
active:scale-95               /* Réduction au clic */
```

### Composants réutilisables

#### Bouton principal
```vue
<button class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white 
               rounded-2xl font-black text-xs uppercase tracking-widest 
               transition-all active:scale-95 shadow-xl shadow-indigo-600/20">
  Texte du bouton
</button>
```

#### Champ de recherche
```vue
<div class="relative group">
  <Search class="absolute left-5 top-1/2 -translate-y-1/2 h-5 w-5 
                 text-slate-400 group-focus-within:text-indigo-500" />
  <input class="w-full pl-14 pr-4 py-4 bg-white border-2 border-slate-200 
                rounded-2xl focus:ring-0 focus:border-indigo-600 
                font-bold text-black" />
</div>
```

#### Badge de statut
```vue
<span class="px-4 py-1.5 rounded-full text-[10px] font-black 
             uppercase tracking-widest border-2 
             bg-indigo-50 text-indigo-600 border-indigo-100">
  Statut
</span>
```

#### Carte d'annonce
```vue
<div class="bg-white rounded-2xl border-2 border-indigo-600 
            shadow-[0_0_10px_rgba(76,29,149,0.1)] 
            hover:shadow-[0_0_15px_rgba(76,29,149,0.2)] 
            transition-all hover:-translate-y-1">
  <!-- Contenu -->
</div>
```

## 🔧 Architecture Backend (Contrôleurs)

### Contrôleurs principaux

#### `app/Http/Controllers/ListingController.php`
**Méthodes** :
- `index()` : Liste des annonces avec filtrage par école
- `create()` : Formulaire de création
- `store()` : Enregistrement avec détection de doublons
- `show()` : Détail d'une annonce
- `edit()` : Formulaire d'édition
- `update()` : Mise à jour
- `destroy()` : Suppression
- `myListings()` : Annonces de l'utilisateur
- `updateStatus()` : Changement de statut

**Filtrage par école (IMPORTANT)** :
```php
// Dans index()
if (auth()->check()) {
    $userSchool = auth()->user()->school;
    
    if (empty($userSchool)) {
        $query->whereRaw('1 = 0'); // Aucun résultat
    } else {
        $query->whereHas('user', function($q) use ($userSchool) {
            $q->where('school', $userSchool);
        });
    }
}
```

#### `app/Http/Controllers/ModerationController.php`
**Méthodes** :
- `dashboard()` : Statistiques de modération
- `listingsPage()` : Liste des annonces à modérer
- `usersPage()` : Liste des membres
- `studentsPage()` : Référentiel étudiants
- `storeStudent()` : Pré-enregistrement d'un membre
- `reportsPage()` : Liste des signalements
- `approveListing()` : Approuver une annonce
- `rejectListing()` : Rejeter une annonce
- `suspendUser()` : Suspendre un utilisateur
- `activateUser()` : Réactiver un utilisateur

**Filtrage par école du modérateur** :
```php
$school = auth()->user()->school;

$users = User::where('role', 'membre')
    ->where('school', $school)
    ->get();
```

#### `app/Http/Controllers/Auth/RegisteredUserController.php`
**Méthodes** :
- `create()` : Formulaire d'inscription étudiant
- `store()` : Enregistrement étudiant
- `createModerator()` : Formulaire modérateur
- `storeModerator()` : Enregistrement modérateur

**Gestion des noms null** :
```php
$firstName = $student->first_name ?? $request->pseudo;
$lastName = $student->last_name ?? '';
$fullName = trim($firstName . ' ' . $lastName);
```

## 📊 Modèles de données

### Modèle User
**Fichier** : `app/Models/User.php`

**Champs principaux** :
- `name` : Nom complet
- `matricule` : Numéro étudiant (unique)
- `first_name` : Prénom (nullable)
- `last_name` : Nom (nullable)
- `pseudo` : Pseudo (unique)
- `email` : Email (unique)
- `school` : École
- `filiere` : Filière
- `lpi` : Lieu de Provenance Institutionnel
- `role` : Enum (membre, moderateur)
- `is_active` : Boolean
- `banned_until` : Date de fin de suspension

**Relations** :
```php
public function student()      // BelongsTo Student
public function listings()     // HasMany Listing
public function favorites()    // BelongsToMany Listing
public function buyConversations()   // HasMany Conversation
public function sellConversations()  // HasMany Conversation
```

### Modèle Student
**Fichier** : `app/Models/Student.php`

**Champs** :
- `matricule` : Numéro étudiant (unique)
- `first_name` : Prénom (nullable)
- `last_name` : Nom (nullable)
- `email` : Email institutionnel (unique)
- `filiere` : Filière
- `school` : École
- `lpi` : LPI (nullable)

**Note** : Table référentielle sans timestamps

### Modèle Listing
**Fichier** : `app/Models/Listing.php`

**Champs** :
- `user_id` : Propriétaire
- `title` : Titre (min 10, max 120 caractères)
- `description` : Description
- `price` : Prix (nullable)
- `type` : Enum (vente, don, echange)
- `status` : Enum (en_attente, publie, rejete, reserve, vendu, archive)
- `views_count` : Nombre de vues

**Relations** :
```php
public function user()         // BelongsTo User
public function photos()       // HasMany ListingPhoto
public function conversations() // HasMany Conversation
public function favoritedBy()  // BelongsToMany User
public function reports()      // HasMany Report
```

**Scopes** :
```php
public function scopeSearch($query, string $term)
// Recherche full-text PostgreSQL

public function scopeSimilarTo($query, string $title)
// Recherche de similarité (pg_trgm)
```

## 🗄️ Base de données

### Migrations importantes

#### `2026_04_21_095152_add_school_to_students_table.php`
Ajoute le champ `school` à la table students

#### `2026_04_21_102148_add_lpi_to_students_table.php`
Ajoute le champ `lpi` à la table students

#### `2026_04_21_102232_add_lpi_to_users_table.php`
Ajoute le champ `lpi` à la table users

#### `2026_04_21_103832_make_names_nullable_in_users_table.php`
Rend les champs `first_name` et `last_name` nullable dans users

#### `2026_04_19_191335_create_campus_shop_core_tables.php`
Crée les tables principales :
- `listings` : Annonces
- `listing_photos` : Photos des annonces
- `favorites` : Table pivot favoris
- `conversations` : Conversations
- `messages` : Messages
- `reports` : Signalements
- `moderation_logs` : Logs de modération

**Extensions PostgreSQL activées** :
- `pg_trgm` : Recherche de similarité
- `unaccent` : Recherche sans accents

## 🔐 Système de sécurité

### Middleware

#### `CheckModerator`
**Fichier** : `app/Http/Middleware/CheckModerator.php`
**Rôle** : Vérifie que l'utilisateur est modérateur
**Routes protégées** : Toutes les routes `/moderation/*`

#### `CheckActive`
**Fichier** : `app/Http/Middleware/CheckActive.php`
**Rôle** : Vérifie que l'utilisateur est actif et non banni

#### `CheckPreferencesSet`
**Fichier** : `app/Http/Middleware/CheckPreferencesSet.php`
**Rôle** : Vérifie que l'utilisateur a configuré ses préférences

### Enums

#### `UserRole`
**Fichier** : `app/Enums/UserRole.php`
```php
enum UserRole: string {
    case MEMBRE = 'membre';
    case MODERATEUR = 'moderateur';
}
```

#### `ListingStatus`
**Fichier** : `app/Enums/ListingStatus.php`
```php
enum ListingStatus: string {
    case EN_ATTENTE = 'en_attente';
    case PUBLIE = 'publie';
    case REJETE = 'rejete';
    case RESERVE = 'reserve';
    case VENDU = 'vendu';
    case ARCHIVE = 'archive';
}
```

#### `ListingType`
**Fichier** : `app/Enums/ListingType.php`
```php
enum ListingType: string {
    case VENTE = 'vente';
    case DON = 'don';
    case ECHANGE = 'echange';
}
```

## 🚀 Commandes Artisan personnalisées

### `users:assign-school`
**Fichier** : `app/Console/Commands/AssignDefaultSchool.php`
**Usage** : `php artisan users:assign-school [school]`
**Rôle** : Assigne une école aux utilisateurs qui n'en ont pas

**Exemple** :
```bash
php artisan users:assign-school IAI
# Assigne l'école "IAI" à tous les utilisateurs sans école
```

### `students:import`
**Fichier** : `app/Console/Commands/ImportStudents.php`
**Usage** : `php artisan students:import`
**Rôle** : Importe des étudiants depuis un fichier CSV

### `listings:archive-old`
**Fichier** : `app/Console/Commands/ArchiveOldListings.php`
**Usage** : `php artisan listings:archive-old`
**Rôle** : Archive les annonces anciennes

## 📝 Routes principales

### Routes publiques
```php
GET  /                          # Page d'accueil
GET  /listings                  # Fil d'actualité (filtré par école)
GET  /listings/{listing}        # Détail d'une annonce
```

### Routes authentifiées
```php
GET  /dashboard                 # Tableau de bord
GET  /listings/create           # Créer une annonce
POST /listings                  # Enregistrer une annonce
GET  /my-listings               # Mes annonces
GET  /favorites                 # Mes favoris
GET  /messages                  # Messagerie
```

### Routes modération
```php
GET  /moderation                # Dashboard modération
GET  /moderation/listings       # Gestion annonces
GET  /moderation/users          # Gestion membres
POST /moderation/students       # Ajouter un membre
GET  /moderation/reports        # Signalements
POST /moderation/listings/{id}/approve  # Approuver
POST /moderation/listings/{id}/reject   # Rejeter
POST /moderation/users/{id}/suspend     # Suspendre
```

## 🎯 Flux utilisateur

### Flux d'inscription étudiant

1. **Pré-enregistrement par modérateur**
   - Modérateur va dans "Membres" → "Nouveau Membre"
   - Remplit : email, matricule, filière, LPI
   - Données enregistrées dans table `students`

2. **Demande d'accès**
   - Étudiant va sur `/access-request`
   - Entre son email et matricule
   - Système vérifie dans table `students`
   - Envoi d'un lien signé par email

3. **Création de compte**
   - Étudiant clique sur le lien
   - Choisit son pseudo et mot de passe
   - Compte créé dans table `users`
   - Email marqué comme vérifié automatiquement
   - Redirection vers `/listings`

### Flux de publication d'annonce

1. **Création**
   - Étudiant clique "Créer une annonce"
   - Remplit le formulaire
   - Upload 1 à 3 photos
   - Statut initial : `EN_ATTENTE`

2. **Modération**
   - Modérateur voit l'annonce dans "Annonces"
   - Options :
     - Approuver → Statut `PUBLIE`
     - Rejeter → Statut `REJETE` + notification
     - Suspendre → Statut `ARCHIVE`

3. **Publication**
   - Annonce visible dans le fil d'actualité
   - Uniquement pour les étudiants de la même école
   - Étudiant peut changer statut : `RESERVE` ou `VENDU`

### Flux de messagerie

1. **Initiation**
   - Acheteur clique "Contacter" sur une annonce
   - Création d'une conversation
   - Lien avec l'annonce

2. **Échange**
   - Messages en temps réel
   - Notifications de nouveaux messages
   - Historique complet

## 🔍 Fonctionnalités de recherche

### Recherche full-text (PostgreSQL)
**Fichier** : `app/Models/Listing.php`

```php
public function scopeSearch($query, string $term)
{
    return $query->whereRaw("search_vector @@ plainto_tsquery('french', ?)", [$term])
                 ->orderByRaw("ts_rank(search_vector, plainto_tsquery('french', ?)) DESC", [$term]);
}
```

**Utilisation** :
```php
Listing::search('ordinateur')->get();
```

### Détection de doublons
**Fichier** : `app/Http/Controllers/ListingController.php`

```php
$duplicate = DB::table('listings')
    ->where('user_id', auth()->id())
    ->whereRaw("similarity(title, ?) > 0.8", [$validated['title']])
    ->first();
```

**Extension requise** : `pg_trgm`

## 📱 Responsive Design

### Breakpoints Tailwind
```css
sm:   640px   /* Tablettes */
md:   768px   /* Tablettes large */
lg:   1024px  /* Desktop */
xl:   1280px  /* Desktop large */
2xl:  1536px  /* Desktop XL */
```

### Grille d'annonces responsive
```vue
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
  <!-- 2 colonnes mobile, 3 tablette, 4 desktop, 5 XL -->
</div>
```

## 🛠️ Configuration et déploiement

### Prérequis
- PHP 8.2+
- PostgreSQL 14+
- Node.js 18+
- Composer
- NPM ou Yarn

### Installation

1. **Cloner le projet**
```bash
git clone [url-du-projet]
cd campusShop
```

2. **Installer les dépendances**
```bash
composer install
npm install
```

3. **Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Base de données**
```bash
# Créer la base PostgreSQL
createdb campusshop

# Configurer .env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=campusshop
DB_USERNAME=postgres
DB_PASSWORD=votre_mot_de_passe

# Migrer
php artisan migrate
```

5. **Compiler les assets**
```bash
# Développement
npm run dev

# Production
npm run build
```

6. **Lancer le serveur**
```bash
php artisan serve
```

### Configuration du stockage
```bash
php artisan storage:link
```

Crée un lien symbolique de `storage/app/public` vers `public/storage`

### Extensions PostgreSQL requises
```sql
CREATE EXTENSION IF NOT EXISTS pg_trgm;
CREATE EXTENSION IF NOT EXISTS unaccent;
```

## 📊 Structure de la base de données

### Tables principales

**users**
- Utilisateurs (étudiants et modérateurs)
- Clé étrangère : `matricule` → `students.matricule`

**students**
- Référentiel des étudiants pré-enregistrés
- Pas de timestamps

**listings**
- Annonces publiées
- Clé étrangère : `user_id` → `users.id`
- Index full-text : `search_vector`

**listing_photos**
- Photos des annonces
- Clé étrangère : `listing_id` → `listings.id`

**favorites**
- Table pivot user ↔ listing
- Clés étrangères : `user_id`, `listing_id`

**conversations**
- Conversations entre acheteur et vendeur
- Clés étrangères : `buyer_id`, `seller_id`, `listing_id`

**messages**
- Messages d'une conversation
- Clés étrangères : `conversation_id`, `sender_id`

**reports**
- Signalements d'annonces
- Clés étrangères : `listing_id`, `reporter_id`, `moderator_id`

**moderation_logs**
- Historique des actions de modération
- Clés étrangères : `moderator_id`, `target_id` (polymorphique)

## 🎨 Personnalisation du design

### Modifier la couleur principale

**Fichier** : `tailwind.config.js`
```js
module.exports = {
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#EEF2FF',
          100: '#E0E7FF',
          // ... autres nuances
          600: '#4F46E5',  // Couleur principale
          700: '#4338CA',
        }
      }
    }
  }
}
```

Puis remplacer `indigo-600` par `primary-600` dans les composants.

### Modifier la police

**Fichier** : `resources/css/app.css`
```css
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap');

body {
    font-family: 'Outfit', sans-serif;
}
```

### Ajouter un logo personnalisé

**Fichier** : `resources/js/Components/ApplicationLogo.vue`
```vue
<template>
  <img src="/images/logo.png" alt="Logo" />
</template>
```

## 🐛 Débogage

### Logs Laravel
```bash
tail -f storage/logs/laravel.log
```

### Vider le cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

### Recompiler les assets
```bash
npm run build
```

### Vérifier les routes
```bash
php artisan route:list
```

### Vérifier les migrations
```bash
php artisan migrate:status
```

## 📚 Ressources et documentation

### Technologies utilisées
- [Laravel 11](https://laravel.com/docs/11.x)
- [Vue.js 3](https://vuejs.org/)
- [Inertia.js](https://inertiajs.com/)
- [Tailwind CSS](https://tailwindcss.com/)
- [Lucide Icons](https://lucide.dev/)
- [PostgreSQL](https://www.postgresql.org/)

### Extensions PostgreSQL
- [pg_trgm](https://www.postgresql.org/docs/current/pgtrgm.html) : Recherche de similarité
- [Full-Text Search](https://www.postgresql.org/docs/current/textsearch.html) : Recherche full-text

## 🔒 Sécurité et bonnes pratiques

### Validation des données
Toutes les entrées utilisateur sont validées côté serveur :
```php
$request->validate([
    'title' => 'required|string|min:10|max:120',
    'description' => 'required|string|min:20',
    'price' => 'nullable|numeric|min:0',
]);
```

### Protection CSRF
Tous les formulaires incluent automatiquement le token CSRF via Inertia.

### Protection XSS
Vue.js échappe automatiquement les données affichées.
Pour du HTML brut (à éviter) : `v-html`

### Upload de fichiers
- Validation du type MIME
- Limitation de taille (1MB par image)
- Stockage sécurisé dans `storage/app/public`

### Authentification
- Hachage des mots de passe avec bcrypt
- Sessions sécurisées
- Protection contre les attaques par force brute

### Autorisation
- Middleware pour vérifier les rôles
- Policies pour les actions sur les ressources
- Vérification de l'école pour l'isolation des données

## 📈 Optimisations

### Eager Loading
```php
Listing::with(['user', 'photos'])->get();
// Évite le problème N+1
```

### Pagination
```php
Listing::paginate(12);
// Limite les résultats par page
```

### Index de base de données
- Index sur `school` dans `users` et `listings`
- Index full-text sur `title` et `description`
- Index de similarité avec `pg_trgm`

### Cache
```php
Cache::remember('stats', 3600, function () {
    return User::count();
});
```

## 🎯 Fonctionnalités futures possibles

### À court terme
- [ ] Notifications en temps réel (WebSockets)
- [ ] Système de notation des vendeurs
- [ ] Historique des transactions
- [ ] Export des données en CSV

### À moyen terme
- [ ] Application mobile (React Native)
- [ ] Système de paiement intégré
- [ ] Chat en temps réel
- [ ] Géolocalisation des annonces

### À long terme
- [ ] Intelligence artificielle pour détecter les fraudes
- [ ] Recommandations personnalisées
- [ ] Marketplace multi-écoles
- [ ] API publique

## 📞 Support et contribution

### Signaler un bug
Créer une issue sur le dépôt Git avec :
- Description du problème
- Étapes pour reproduire
- Captures d'écran si applicable
- Version de PHP, PostgreSQL, Node.js

### Contribuer
1. Fork le projet
2. Créer une branche (`git checkout -b feature/AmazingFeature`)
3. Commit les changements (`git commit -m 'Add AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

---

**Version** : 1.0.0  
**Dernière mise à jour** : Avril 2026  
**Auteur** : Équipe CampusShop
