# Islamabad Medical Clinic Satwa

Website for Islamabad Medical Clinic LLC (Br.), Satwa, Dubai.

The pages are plain HTML, CSS, and JavaScript, plus `index.php` so the homepage opens on ordinary PHP shared hosting. The server does not need Node or a build step.

Clinic details follow the copy supplied for islamabadclinicsatwa.com.

## Run locally with Docker

From this folder:

```bash
docker compose up --build
```

Then open [http://localhost:8088/](http://localhost:8088/).

Stop it with:

```bash
docker compose down
```

## Upload to PHP shared hosting

Upload these into the host's web root, usually `public_html`:

- `index.php` and `index.html`
- the other `.html` pages, including `404.html`
- `.htaccess`
- `css/`, `js/`, `images/`, `favicon/`, and `services/`

Do not upload `.git`, `Dockerfile`, `docker-compose.yml`, `docker/`, or `scripts/`. Those are only for local work.

The homepage is `index.php`. Other pages stay as `.html` files and work on Apache.

Appointment and contact forms do not store submissions. They prepare a WhatsApp message to +971 56 540 2523 or an email to hr.imcsatwa@gmail.com.

## Rebuild pages

Page HTML is generated from `scripts/build_pages.py`. This is only needed when editing that script, and it is not run on the hosting server.

```bash
python3 scripts/build_pages.py
```
