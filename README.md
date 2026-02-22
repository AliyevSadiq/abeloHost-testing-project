# Blogy — Core PHP Blog



## Quick Start (Docker)

```bash
# 1. Clone and copy env
cp .env.example .env

# 2. Start containers
docker-compose up -d --build

# 3. Run migrations (tables are auto-created from docker-entrypoint-initdb.d)
#    If needed manually:
docker-compose exec php php database/migrations/migrate.php

# 4. Seed the database
docker-compose exec php php database/seeders/DatabaseSeeder.php

# 5. Open in browser
open http://localhost:8080
```


## Compile SCSS

```bash
php scripts/build-scss.php
```

Output: `public/css/main.css`


## AI Usage

AI (Claude) was used in the following areas of this project:

- **Smarty Template Integration** — AI assisted with integrating and structuring Smarty templates for the view layer.
- **SCSS Code & Build Pipeline** — AI assisted with writing SCSS stylesheets and setting up the SCSS-to-CSS build process (`scripts/build-scss.php`).
- **Fake Data Generation** — AI assisted with generating seed data for blogs and categories.
