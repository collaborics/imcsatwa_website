# Islamabad Medical Clinic Satwa

Website for Islamabad Medical Clinic Satwa LLC (Br.), Satwa, Dubai.

The layout follows the Clinova clinic theme: sticky header, display headings, page heroes, service cards, booking, patient information and a dark footer. Branding, colours and copy are Islamabad Medical Clinic Satwa, not Clinova.

The site is PHP, HTML, CSS and JavaScript. Ordinary PHP shared hosting can serve it without Node.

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

Upload the contents of the upload zip into the host web root, usually `public_html`:

- `index.php`, `.htaccess`
- `includes/`, `pages/`, `api/`
- `css/`, `js/`, `images/`, `favicon/`

Do not upload `.git`, `Dockerfile`, `docker-compose.yml` or `docker/`.

The homepage is served by `index.php`. Links and assets are relative, so the site can sit in the web root or in a folder. Pretty URLs such as `/about` and `/services/x-ray` need Apache `mod_rewrite`, which is enabled in the included `.htaccess`. The runtime does not need Docker or a local machine path.

Appointment and contact forms try to email `hr.imcsatwa@gmail.com`. If the host cannot send mail, the form opens WhatsApp to +971 56 540 2523.

## Clinic details

- Phone: +971 (04) 388 6432
- WhatsApp: +971 56 540 2523
- Email: hr.imcsatwa@gmail.com
- Address: Office No. 305, Back Side, Al Maya Building, Satwa, Dubai, UAE