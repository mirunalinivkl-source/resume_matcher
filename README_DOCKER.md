Resume Matcher — Docker & Deploy Guide

Overview
This repository contains a PHP/MySQL application. The Docker artifacts here let you run the full app (Apache+PHP + MySQL) locally and prepare for deployment to container platforms (Fly.io, Render, DigitalOcean App Platform).

Files added
- `Dockerfile` — builds an Apache+PHP image and copies the app into /var/www/html
- `docker-compose.yml` — local stack: web (build), db (MySQL), phpmyadmin
- `.dockerignore` — excludes unnecessary files
- `.env.example` — example env values

Local development
1. Copy `.env.example` to `.env` and edit DB credentials if desired.
2. Start the stack:

```cmd
cd C:\xampp\htdocs\resume_matcher
docker-compose up --build
```

3. The app will be available at: http://localhost:8080
   phpMyAdmin at: http://localhost:8081 (user: root, password: rootpassword)

Importing the database
1. Use phpMyAdmin or a MySQL client to import `database.sql` into the `resume_matcher` database.

Deploying to a container host
Option A — Fly.io
- Install flyctl, create an app: `flyctl launch` (choose a region, set app name)
- Add a `fly.toml` and push: `flyctl deploy`
- Create a managed Postgres or use a managed MySQL add-on and set secrets with `flyctl secrets set DB_PASSWORD=...`.

Quick Fly.io steps (recommended for a single public URL)
1. Install flyctl: https://fly.io/docs/hands-on/install-flyctl/
2. Login: `flyctl auth login`
3. Create or reuse an app name and build/deploy (from project root):

```cmd
docker build -t resume-matcher:latest .
flyctl apps create resume-matcher
flyctl deploy --local-only --image resume-matcher:latest --app resume-matcher
```

4. Set DB secrets (after you provision a managed MySQL or use external DB):

```cmd
flyctl secrets set DB_HOST=your_db_host DB_USERNAME=user DB_PASSWORD=secret DB_DATABASE=resume_matcher
```

5. Open the app:

```cmd
flyctl open --app resume-matcher
```

Note: Fly.io offers managed Postgres; if you prefer MySQL you can run a separate managed DB on another provider and configure the app to use it.

Option B — Render
- Create a new Web Service and connect your GitHub repo. Set the build command to `docker build -t resume_matcher .` or choose Docker deployment.
- Create a Managed Database (MySQL) and set environment variables in the service settings.

Notes
- This Docker setup uses file copy into the image; for production consider using a multi-stage build and not mounting local files.
- Ensure `config.php` reads DB credentials from environment variables for production. See the next step to adapt `config.php`.
