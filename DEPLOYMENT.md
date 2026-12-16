# ELEVATE By IBN - Guide de déploiement sur Namecheap (cPanel)

## Prérequis

- Hébergement mutualisé Namecheap avec cPanel
- PHP 8.1+ (recommandé 8.2+)
- MySQL 5.7+ / MariaDB 10.3+
- Extensions PHP : PDO, pdo_mysql, mbstring, json, session, filter
- mod_rewrite activé (Apache)

## Séparation des domaines (important)

État observé avant correction :
- `ibngroup.cm` et `www.ibngroup.cm` pointent vers `66.29.146.46` et affichent actuellement ELEVATE.
- `elearning.ibngroup.cm` n’existe pas encore dans le DNS.

Cela signifie que la plateforme a été envoyée dans la racine du site entreprise. La correction se fait dans cPanel/DNS, pas dans le code PHP :

1. Restaurer les fichiers du site entreprise dans `/public_html` (cPanel > Backups ou dépôt du site entreprise).
2. Supprimer de `/public_html` les fichiers ELEVATE qui ont remplacé le site entreprise.
3. cPanel > Subdomains : créer `elearning` avec comme Document Root `/public_html/elearning`.
4. Uploader toute la plateforme ELEVATE dans `/public_html/elearning` (et non dans `/public_html`).
5. Vérifier que le DNS contient bien l’entrée `elearning` (générée automatiquement par cPanel) : `nslookup elearning.ibngroup.cm`.
6. Tester : `https://ibngroup.cm` affiche le site entreprise, `https://elearning.ibngroup.cm` affiche ELEVATE.

Ne jamais faire pointer le domaine racine et le sous-domaine vers le même dossier.

Pour Vercel plus tard :
- N’ajouter que `elearning.ibngroup.cm` au projet Vercel.
- Laisser `ibngroup.cm` et `www.ibngroup.cm` chez l’hébergeur du site entreprise.
- DNS du sous-domaine : CNAME `elearning` -> `cname.vercel-dns.com`.
- L’application PHP actuelle ne peut pas être exécutée telle quelle sur Vercel ; utiliser la version Next.js archivée ou conserver l’hébergement PHP.

## 1. Configuration de la base de données

### Via cPanel > MySQL Databases
1. Créer une base de données : `elevate_db`
2. Créer un utilisateur : `elevate_user` avec mot de passe fort
3. Associer l'utilisateur à la base avec tous les privilèges

### Importer le schéma
Via cPanel > phpMyAdmin :
1. Sélectionner la base `elevate_db`
2. Onglet "Importer"
3. Importer `database/schema.sql`
4. (Optionnel) Importer `database/migration_2026_contact.sql` si la table existe déjà

## 2. Configuration PHP

### Variables d'environnement (cPanel > MultiPHP INI Editor ou .user.ini)
Créer un fichier `.user.ini` à la racine du projet :
```ini
; Configuration ELEVATE By IBN
display_errors = Off
log_errors = On
error_log = /home/votre_compte/logs/php_errors.log

; Base de données
ELEVATE_DB_HOST = "localhost"
ELEVATE_DB_PORT = "3306"
ELEVATE_DB_NAME = "elevate_db"
ELEVATE_DB_USER = "elevate_user"
ELEVATE_DB_PASS = "votre_mot_de_passe_fort"

; Application
APP_URL = "https://votre-domaine.com"
ELEVATE_ADMIN_USER = "admin"
ELEVATE_ADMIN_PASSWORD = "votre_mot_de_passe_admin_tres_fort"

; Chatbot EVA / LLM (optionnel, défaut : local)
ELEVATE_LLM_PROVIDER = "local"
ELEVATE_CHAT_MAX_MESSAGES = "20"
OPENAI_API_KEY = ""
OPENAI_API_BASE = "https://api.openai.com/v1"
OPENAI_MODEL = "gpt-4o-mini"
OPENAI_MAX_TOKENS = "1000"
OPENAI_TEMPERATURE = "0.7"
ANTHROPIC_API_KEY = ""
ANTHROPIC_API_BASE = "https://api.anthropic.com/v1"
ANTHROPIC_MODEL = "claude-3-haiku-20240307"
ANTHROPIC_MAX_TOKENS = "1000"
ANTHROPIC_TEMPERATURE = "0.7"
LOCAL_LLM_API_BASE = "http://localhost:11434/v1"
LOCAL_LLM_MODEL = "llama3.2"
LOCAL_LLM_MAX_TOKENS = "1000"
LOCAL_LLM_TEMPERATURE = "0.7"
```

**Important** : Ne jamais commiter ce fichier. Il est ignoré via `.gitignore`.
Un modèle sans secret est fourni dans `.env.example` : copiez-le et renseignez uniquement vos valeurs locales.

### Alternative : Modifier config/database.php directement
Si vous ne pouvez pas utiliser les variables d'environnement, modifiez `config/database.php` :
```php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'elevate_db');
define('DB_USER', 'elevate_user');
define('DB_PASS', 'votre_mot_de_passe_fort');
```

Et `config/app.php` pour l'admin :
```php
'admin_user' => 'admin',
'admin_password' => 'votre_mot_de_passe_admin_tres_fort',
```

## 3. Déploiement des fichiers

### Via cPanel > File Manager ou FTP/SFTP
1. Uploader tout le projet dans `public_html/` (ou le sous-dossier de votre domaine)
2. Structure attendue :
```
public_html/
├── index.php
├── router.php
├── .htaccess
├── config/
│   ├── app.php
│   └── database.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   ├── data.php
│   └── chatbot.php
├── pages/
│   ├── accueil.php
│   ├── catalogue.php
│   ├── parcours.php
│   ├── formateurs.php
│   ├── certifications.php
│   ├── evaluation.php
│   ├── contact.php
│   ├── formation.php
│   ├── ibn-group.php
│   └── 404.php
├── admin/
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   ├── demandes.php
│   ├── formations.php
│   ├── auth.php
│   ├── _header.php
│   └── _footer.php
├── api/
│   ├── chatbot.php
│   └── contact.php
├── languages/
│   ├── fr.php
│   └── en.php
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/
└── database/
    ├── schema.sql
    └── migration_2026_contact.sql
```

### Dossiers à protéger
Le `.htaccess` bloque déjà l'accès à :
- `config/`, `database/`, `includes/`, `pages/`, `api/`, `archive-nextjs/`
- Fichiers sensibles : `.git`, `.env`, `composer.json`, `AGENTS.md`
- Fichiers `.sql`, `.md`, `.log`, `.env`

## 4. Configuration du domaine

### Document Root
- Pointez le Document Root vers `public_html/` (standard cPanel)
- Ou vers le sous-dossier si vous utilisez un addon domain

### SSL/HTTPS
1. cPanel > SSL/TLS > Installer un certificat Let's Encrypt (AutoSSL)
2. Forcer HTTPS : cPanel > Domains > Force HTTPS Redirect = ON

## 5. Test post-déploiement

### URLs à vérifier
- `https://votre-domaine/` → Page d'accueil
- `https://votre-domaine/accueil` → Page d'accueil
- `https://votre-domaine/catalogue` → Catalogue (défaut SAP)
- `https://votre-domaine/sap/catalogue` → Catalogue SAP
- `https://votre-domaine/odoo/catalogue` → Catalogue Odoo
- `https://votre-domaine/parcours` → Parcours
- `https://votre-domaine/sap/parcours` → Parcours SAP
- `https://votre-domaine/odoo/parcours` → Parcours Odoo
- `https://votre-domaine/formateurs` → Formateurs
- `https://votre-domaine/certifications` → Certifications
- `https://votre-domaine/evaluation` → Examens blancs
- `https://votre-domaine/contact` → Formulaire de contact
- `https://votre-domaine/ibn-group` → Page IBN Group
- `https://votre-domaine/admin` → Interface admin (redirige vers login)

### Fonctionnalités à tester
1. **Navigation** : Menus, dropdowns, liens actifs, menu mobile
2. **Langues** : Basculement FR/EN sur toutes les pages
3. **Catalogue** : Filtres (famille, niveau, lab, formateur), recherche, tri
4. **Formulaire contact** : Enregistrement en BDD, email de confirmation
5. **Admin** : Connexion, liste demandes, mise à jour statut, assignation formateur
6. **Chatbot EVA** : Ouverture, questions, suggestions, changement langue
7. **Examens blancs** : Lancement, réponses, score, explications
8. **Responsive** : Desktop, tablette, mobile
9. **Images** : Logos (IBN, SAP, Odoo), images cours, placeholders

## 6. Maintenance

### Logs
- Erreurs PHP : `/home/votre_compte/logs/php_errors.log`
- Accès Apache : cPanel > Metrics > Raw Access Logs

### Sauvegardes
- Base de données : cPanel > Backup > Download MySQL Database Backup
- Fichiers : cPanel > Backup > Home Directory Backup

### Mises à jour
1. Backup avant toute mise à jour
2. Déployer les fichiers modifiés
3. Vérifier les migrations BDD si nécessaire
4. Tester les fonctionnalités critiques

## 7. Sécurité

### Fichier .htaccess (déjà inclus)
- Bloque l'accès aux dossiers sensibles
- Headers de sécurité (X-Content-Type-Options, X-Frame-Options, Referrer-Policy)
- Bloque les fichiers `.sql`, `.md`, `.log`, `.env`

### Recommandations supplémentaires
- Changer le mot de passe admin par défaut
- Utiliser des mots de passe forts pour la BDD
- Surveiller les logs d'erreurs
- Maintenir PHP et MySQL à jour via cPanel

## 8. Dépannage courant

### Erreur 500 / Page blanche
1. Vérifier `php_errors.log`
2. Vérifier les permissions (dossiers 755, fichiers 644)
3. Vérifier la version PHP (8.1+ requis)

### Base de données inaccessible
1. Vérifier les identifiants dans `.user.ini` ou `config/database.php`
2. Vérifier que l'utilisateur a les privilèges sur la base
3. Tester la connexion via phpMyAdmin

### Réécriture d'URL ne fonctionne pas
1. Vérifier que `mod_rewrite` est activé (standard sur Namecheap)
2. Vérifier que `.htaccess` est présent à la racine
3. Vérifier `AllowOverride All` dans la config Apache (géré par cPanel)

### Images ne s'affichent pas
1. Vérifier les chemins (doivent commencer par `/assets/images/...`)
2. Vérifier que les fichiers existent sur le serveur
3. Vérifier les permissions (644)

### Langue ne change pas
1. Ouvrir `/?lang=en` : la page doit afficher `<html lang="en">`
2. Vérifier que le cookie `elevate_lang` est bien posé (HttpOnly, SameSite=Lax)
3. Vérifier que le cache de l’hébergeur ne sert pas une page FR pour `/?lang=en`
4. Vérifier que les sessions fonctionnent (cookies activés)
5. Vérifier `session.cookie_domain` si sous-domaine

## 9. Commandes utiles (si accès SSH)

```bash
# Test syntaxe PHP
php -l index.php
php -l router.php
php -l pages/accueil.php
# ... autres fichiers

# Vérifier la config PHP
php -i | grep -E "(pdo_mysql|mbstring|json)"

# Tests de non-régression
php tests/current_lang_test.php
php tests/homepage_contrast_test.php

# Vider le cache OPcache si nécessaire
# (généralement auto sur mutualisé)
```

## 10. Avant publication

1. Exécuter les tests : `php tests/current_lang_test.php && php tests/homepage_contrast_test.php`
2. Vérifier la syntaxe de tous les fichiers PHP modifiés
3. Envoyer aussi `assets/images/hero-africain.svg` et `assets/css/style.css` (correctif de contraste IBN)
4. Vider le cache de page / OPcache de l’hébergeur après l’upload
5. Tester `https://votre-domaine/?lang=en`, puis naviguer sans `?lang` : la langue doit rester en anglais
6. Vérifier que le texte de la section IBN Group est lisible

## 11. Support

- Documentation technique : `README.md`
- Contact IBN Group : info@ibngroup.cm / +237 690128588
- Repository : (votre repo Git)

---

**Version** : 1.2
**Date** : 2026
**Plateforme** : ELEVATE By IBN - PHP/MySQL natif