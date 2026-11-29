# Déploiement gratuit sur InfinityFree

Guide de mise en ligne de GIThub sur un hébergement **100 % gratuit et sans limite d'essai** :
InfinityFree (PHP 8.4, MySQL 8, 5 Go, sous-domaine gratuit, SSL automatique).

---

## 1. Ce que l'hébergement gratuit permet et ne permet pas

| Besoin du projet | Sur InfinityFree |
| --- | --- |
| PHP 8.4 (le projet exige ^8.3) | ✅ |
| MySQL 8 + phpMyAdmin | ✅ |
| `.htaccess` complet | ✅ |
| SSL (HTTPS) | ✅ automatique sur le sous-domaine |
| SSH, Composer, `php artisan` | ❌ (tout se prépare en local) |
| `php artisan storage:link` (lien symbolique) | ❌ → contourné par `.htaccess` (déjà fourni) |
| Cron / `schedule:run` | ❌ |
| `queue:work` (worker de file d'attente) | ❌ → `QUEUE_CONNECTION=sync` (déjà réglé) |
| `mail()` PHP / boîtes mail | ❌ → SMTP externe obligatoire (voir §6) |
| Fichiers PHP > 1 Mo | ❌ rejetés **silencieusement** (à vérifier après upload) |

Le projet n'utilise ni scheduler ni file d'attente en arrière-plan : ces deux limites sont donc sans impact.

---

## 2. Ce qui a été préparé en local

1. **`deploy-infinityfree/`** (~70 Mo, 8 100 fichiers) : copie prête à téléverser.
   - `vendor/` en version production (`composer install --no-dev`), sans PHPUnit, Pint, Faker…
   - autoloader **non optimisé** : l'autoloader optimisé produit
     `vendor/composer/autoload_classmap.php` (1,11 Mo), au-dessus de la limite de 1 Mo
     (12 Ko seulement sans optimisation).
   - définitions AWS réduites au service **S3** (les autres services, dont `ec2` à 1,5 Mo,
     ne sont pas nécessaires et dépassaient la limite de 1 Mo). Le client S3 reste pleinement
     fonctionnel ; pour un autre service AWS, régénérer `vendor/` avec `composer install --no-dev`.
   - `public/build/` compilé par Vite (aucun `npm` possible sur l'hébergement).
   - `public/hot` exclu (sinon Laravel pointerait vers le serveur de dev Vite).
   - `tests/`, `phpunit.xml`, `node_modules/`, `database/database.sqlite`, `bootstrap/cache/*`
     locaux exclus ; `bootstrap/cache/packages.php` régénéré pour ce `vendor`.
   - `public/videos/about.mp4` (2,2 Mo) : seule ressource de plus de 1 Mo. La limite de
     1 Mo ne concerne que les fichiers **PHP** ; si ce fichier est refusé à l'upload,
     l'héberger ailleurs ou le supprimer.
2. **`database/schema/mysql-schema.sql`** : schéma MySQL complet (22 tables) généré à partir des
   migrations, à importer dans phpMyAdmin (aucun `artisan` possible sur place).
3. **`.htaccess`** (racine) : renvoie toutes les requêtes vers `public/` et sert `/storage/...`
   depuis `storage/app/public/...` sans lien symbolique.
4. **`.env` de production** : généré avec une `APP_KEY` neuve, à compléter (§5).

---

## 3. Créer l'hébergement et la base

1. Créer un compte sur <https://infinityfree.com> (email seul, pas de carte bancaire).
2. **Create Account** → choisir un sous-domaine gratuit (ex. `github-academie.great-site.net`).
   Le compte est actif en quelques minutes.
3. Dans le panneau (VistaPanel) → **MySQL Databases** → créer une base.
   Noter les 4 valeurs affichées : **hôte** (ex. `sql309.infinityfree.com`, jamais `localhost`),
   nom de base (ex. `if0_38472201_github`), utilisateur, mot de passe.
4. Toujours dans le panneau → **phpMyAdmin** → sélectionner la base →
   onglet **Importer** → envoyer `database/schema/mysql-schema.sql` → **Exécuter**.

Le schéma ne contient que la structure (pas de données, pas de comptes) : le premier compte se
crée ensuite via le formulaire `/register`.

---

## 4. Compléter le fichier `.env`

Le fichier `.env` est déjà dans `deploy-infinityfree/`. Trois blocs à remplir :

```dotenv
APP_URL=https://github-academie.great-site.net   # ton sous-domaine réel, en https

DB_HOST=sql309.infinityfree.com                  # hôte affiché par le panneau
DB_DATABASE=if0_38472201_github
DB_USERNAME=if0_38472201
DB_PASSWORD=le-mot-de-passe-de-la-base
```

Puis l'envoi de mails (§6) et, si tu veux un stockage objet, `FILESYSTEM_UPLOADS_DRIVER=s3`
avec les variables `AWS_*` (facultatif : sans elles, les fichiers restent sur les 5 Go du compte
et les photos sont servies par la règle `.htaccess`).

`APP_DEBUG=false` et `APP_ENV=production` sont déjà réglés : ne les remets pas à `true`, une erreur
afficherait le contenu de `.env` aux visiteurs.

---

## 5. Téléverser

**Méthode recommandée — FTP (FileZilla)**
1. Panneau → **FTP Accounts** → noter hôte, utilisateur, mot de passe.
2. FileZilla : hôte `ftpupload.net` (ou celui affiché), port 21, identifiants FTP.
3. Se placer dans **`htdocs/`** (seule racine web, non modifiable).
4. Glisser **le contenu** de `deploy-infinityfree/` (pas le dossier lui-même) dans `htdocs/`.
5. Vérifier ensuite que `.env`, `.htaccess` et `vendor/` sont bien présents
   (FileZilla masque les fichiers commençant par un point : *Serveur → Forcer l'affichage des
   fichiers cachés*).

`htdocs/` doit ressembler à :

```
htdocs/
├── .env
├── .htaccess
├── app/  bootstrap/  config/  database/  public/  resources/  routes/  storage/  vendor/
└── artisan
```

**Méthode alternative — gestionnaire de fichiers (si le FTP est instable)**
1. Créer les archives en local (PowerShell, dossier du projet) :
   ```powershell
   Compress-Archive -Path deploy-infinityfree\* -DestinationPath app.zip
   Compress-Archive -Path deploy-infinityfree\vendor -DestinationPath vendor.zip
   ```
2. Panneau → **File Manager** → `htdocs/` → **Upload** (une archive à la fois, limite ~10 Mo
   par envoi ; découper `vendor.zip` par sous-dossiers si besoin) → clic droit → **Extract**.

**Après l'upload**
- Supprimer `bootstrap/cache/*.php` s'il en reste (cache de config local).
- Vérifier qu'aucun fichier PHP > 1 Mo n'a été rejeté :
  ```bash
  find . -name "*.php" -size +1000k
  ```
  doit ne rien afficher.

---

## 6. Envoi de mails (obligatoire pour l'inscription)

L'hébergement gratuit ne fournit ni `mail()` ni boîte mail : sans SMTP externe, le mail de
vérification d'adresse et le formulaire de contact ne partent pas (ils finiraient dans
`storage/logs/laravel.log`).

**État actuel du paquet : `MAIL_MAILER=log`**, en attendant un vrai SMTP. Conséquence directe :
les modèles `Annonce`, `Note`, etc. sont protégés par le middleware `verified`, donc **un
nouvel inscrit ne peut pas utiliser le site** (son adresse reste non vérifiée, le lien lui est
seulement écrit dans le log). Deux façons de débloquer :

- brancher un SMTP (§ ci-dessous), ou
- vérifier les comptes à la main dans phpMyAdmin :
  `UPDATE users SET email_verified_at = NOW() WHERE email = '...';`

Créer un compte SMTP gratuit (Brevo : 300 mails/jour, ou un mot de passe d'application Gmail)
puis compléter et **remettre `MAIL_MAILER=smtp`** :

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=465
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS="no-reply@github-academie.great-site.net"
MAIL_CONTACT_ADDRESS="${MAIL_FROM_ADDRESS}"
```

L'adresse d'expédition doit être autorisée chez le fournisseur SMTP (domaine ou expéditeur
validé), sinon les messages sont refusés.

---

## 7. Première mise en ligne : vérifications

1. Ouvrir `https://ton-sous-domaine.great-site.net` → la page d'accueil doit s'afficher avec le
   style (si le CSS manque : `public/build/` absent ou `public/hot` présent).
2. **Erreur 500** → ouvrir `storage/logs/laravel.log` (File Manager) ; causes usuelles :
   identifiants MySQL faux, `APP_KEY` vide, dossier `storage/` non inscriptible (mettre les
   permissions sur 755/775).
3. `/register` → créer le premier compte, recevoir le mail de vérification, cliquer le lien.
4. Se connecter, publier une annonce, téléverser une photo de profil, ouvrir une pièce jointe.
   - photo affichée → la règle `/storage/` du `.htaccess` fonctionne ;
   - pièce jointe téléchargée → `AttachmentController` sert bien le disque privé.
5. `/contact` → envoyer un message, vérifier la réception.

---

## 8. Mises à jour ultérieures

Sans SSH, chaque mise à jour se fait en local puis par upload :

```bash
npm run build                                     # assets
composer install --no-dev                         # dans deploy-infinityfree/ uniquement
```

Téléverser ensuite `app/`, `routes/`, `resources/`, `public/build/`, `config/` (et `vendor/` si les
dépendances changent). Toute nouvelle migration doit être exportée en SQL et importée via
phpMyAdmin : `database/schema/mysql-schema.sql` sera à régénérer.

---

## 9. Limites à connaître

- **Pas de worker** : `QUEUE_CONNECTION=sync`, un mail s'envoie pendant la requête (quelques
  secondes d'attente possibles).
- **Pas de cron** : aucune tâche planifiée.
- **Pas de WebSocket** : Reverb/Echo inutilisables.
- **Quota CPU/hits** : 50 000 hits/jour ; un usage intensif peut suspendre le compte.
- **Sauvegardes** : exporter la base via phpMyAdmin régulièrement (aucune sauvegarde automatique).

## 10. Alternative si les limites gênent

Le **GitHub Student Developer Pack** (si tu as une adresse universitaire) donne des crédits
DigitalOcean/Azure, utilisables pour un vrai serveur avec SSH, cron et worker. Utile seulement si
le cron ou les files d'attente deviennent nécessaires ; pour ce projet, InfinityFree suffit.
