# Installation rapide - Helios E-Commerce Insights

Guide express pour mettre en route le projet en moins de 15 minutes.

## Prerequis (a verifier)

- [ ] XAMPP installe avec Apache + MySQL
- [ ] Python 3.8+ installe et accessible via `python --version`
- [ ] Les dumps SQL des bases `helios_raw` et `helios_raw_2`

---

## Etapes

### 1. Placer le projet

Copie le dossier `pfe2026/` dans `C:\xampp\htdocs\`.

### 2. Demarrer les services

Ouvre **XAMPP Control Panel** et clique sur **Start** pour Apache et MySQL.

### 3. Verifier la configuration

Ouvre `includes/config.php` et verifie que les valeurs correspondent a ton installation :

```php
define('DB_PORT', 3307);    // Verifier ton port MySQL XAMPP
define('APP_URL', 'http://localhost:800/pfe2026');   // Verifier ton port Apache
```

Si tes ports sont differents, adapte. Fais la meme chose dans `etl/config.py`.

### 4. Creer les bases

Ouvre phpMyAdmin (`http://localhost:port/phpmyadmin`) et execute :

```sql
CREATE DATABASE helios_db    CHARACTER SET utf8mb4;
CREATE DATABASE helios_raw   CHARACTER SET utf8mb4;
CREATE DATABASE helios_raw_2 CHARACTER SET utf8mb4;
```

Importe les dumps PrestaShop dans `helios_raw` et `helios_raw_2`.

### 5. Construire le schema

```bash
cd C:\xampp\htdocs\pfe2026\etl
python build_central_schema.py
```

### 6. Creer les tables d'authentification

Dans phpMyAdmin, base `helios_db`, onglet SQL, copie-colle le contenu de `sql/auth_tables.sql` et execute.

### 7. Installer les dependances Python

```bash
pip install -r requirements.txt
```

### 8. Lancer l'ETL

```bash
cd etl
python run_real_etl.py
```

Patiente quelques minutes (selon le volume de donnees).

### 9. Creer le compte admin

Ouvre dans le navigateur :
```
http://localhost:800/pfe2026/generate_admin.php
```

**Identifiants** : `admin` / `Admin@2026`

**IMPORTANT** : Supprime ensuite `generate_admin.php`.

### 10. Tester

Ouvre :
```
http://localhost:800/pfe2026/
```

Tu dois voir la **landing page**. Clique sur **Se connecter** et entre les identifiants admin.

---

## En cas de probleme

| Symptome | Solution |
|---|---|
| Page blanche | Activer `DEBUG_MODE = true` dans `includes/config.php` |
| Erreur de connexion BDD | Verifier le port MySQL dans `config.php` |
| Redirection en boucle | Verifier `APP_URL` dans `config.php` |
| Erreur 404 | Verifier `.htaccess` (`DirectoryIndex index.php`) |
| Login refuse | Relancer `generate_admin.php` pour reinitialiser |

---

Pour plus de details, voir **README.md**.
