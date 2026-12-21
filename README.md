# Islamabad Medical Clinic Satwa

Static website for Islamabad Medical Clinic LLC (Br.), Satwa, Dubai.

Clinic details, services, hours, and contact information follow [islamabadclinicsatwa.com](http://islamabadclinicsatwa.com/).

## Run locally

```bash
python3 -m http.server 8000
```

Open `http://127.0.0.1:8000/`.

## Pages

- Home
- About
- Services, with one page per listed service
- Contact Us
- Appointment request
- Our Team, linked from the footer

Appointment and contact forms do not store submissions. They prepare a WhatsApp message to +971 56 540 2523 or an email to hr.imcsatwa@gmail.com.

## Rebuild pages

```bash
python3 scripts/build_pages.py
```
