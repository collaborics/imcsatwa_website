#!/usr/bin/env python3
"""Generate the static Islamabad Medical Clinic pages."""

from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]

SERVICES = [
    ("general-medicine", "General Medicine"),
    ("minor-surgical-procedures", "Minor Surgical Procedures"),
    ("lab-services", "Lab Services"),
    ("nail-extraction", "Nail Extraction"),
    ("radiology-services", "Radiology Services"),
    ("abscess", "Abscess"),
    ("x-ray", "X-Ray"),
    ("ultrasound", "Ultrasound"),
    ("wound-care", "Wound Care"),
    ("minor-sutures", "Minor Sutures"),
]

INSURERS = [
    ("neuron-insurance.jpeg", "Neuron"),
    ("life-line-insurance.jpeg", "Life Line TPA"),
    ("nas-insurance.jpeg", "NAS"),
    ("aafiya-insurance.jpeg", "Aafiya"),
    ("fmc-insurance.jpeg", "FMC Network UAE"),
    ("nextcare.jpeg", "Nextcare"),
    ("inayah.jpeg", "Inayah"),
    ("ngi.jpeg", "NGI"),
    ("ecare.jpeg", "eCare International"),
]

LOGO = """<svg width="42" height="42" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M21.8419 27.4227H21.6014C21.1203 27.3264 20.7354 27.0378 20.543 26.6048L15.732 15.6838L12.7491 20.5429C12.5086 20.9759 12.0275 21.2164 11.4983 21.2164H1.44326C0.625445 21.2165 0 20.591 0 19.7732C0 18.9554 0.625445 18.33 1.44326 18.33H10.6803L14.6735 11.7869C14.9622 11.3059 15.4914 11.0653 16.0207 11.1134C16.5499 11.1615 17.0309 11.4983 17.2234 11.9794L22.2749 23.4296L26.6529 18.811C26.9416 18.5223 27.3265 18.378 27.7114 18.378H39.354C40.1719 18.378 40.7973 19.0035 40.7973 19.8213C40.7973 20.6391 40.1718 21.2645 39.354 21.2645H28.3367L22.9003 26.9896C22.6117 27.2784 22.2268 27.4227 21.8419 27.4227Z" fill="#F43A3A"/>
  <path d="M21.3608 39.9313C20.9758 39.9313 20.6391 39.787 20.3505 39.5464L7.55319 27.1821C6.97591 26.6049 6.97591 25.7389 7.50512 25.1615C8.08241 24.5842 8.99654 24.5842 9.52575 25.1134L21.3127 36.5155L36.1787 22.1306C37.9588 20.3024 39.0171 17.7045 39.0171 15.0585C39.0171 12.4124 38.0069 9.86262 36.1305 7.93822C34.5429 6.35058 32.4742 5.48461 30.1649 5.48461H30.1168C27.3264 5.48461 24.4879 6.68733 22.3711 8.85226C21.7457 9.47771 20.7835 9.47771 20.2062 8.85226C17.5601 6.35058 15.2509 5.05162 13.3265 5.05162C10.6804 5.05162 8.2268 6.11005 6.44678 7.98629C5.09967 9.33341 4.13746 11.1616 3.75264 13.1821C3.60834 13.9519 2.83851 14.4811 2.06876 14.3368C1.29902 14.0481 0.769806 13.2784 0.962265 12.5086C1.49148 9.91069 2.69421 7.60137 4.42615 5.86943C6.73547 3.41581 9.95883 2.06879 13.3746 2.06879C15.8283 2.06879 18.4262 3.31968 21.3609 5.86943C23.9108 3.75257 27.0379 2.54984 30.2132 2.54984H30.2613C33.3403 2.54984 36.1788 3.75257 38.2956 5.86943C40.7011 8.37112 42.0002 11.5945 42.0002 15.0103C42.0002 18.4261 40.653 21.7457 38.2956 24.1512L22.3711 39.5464C22.0824 39.7869 21.7457 39.9313 21.3608 39.9313Z" fill="#2471FB"/>
</svg>"""

MAP_EMBED = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3609.104977874384!2d55.2730689!3d25.228921!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f43da5bdba2af%3A0x6083da191d0f141a!2sIslamabad%20Medical%20Clinic%20Satwa!5e0!3m2!1sen!2sae!4v1700000000000"
MAP_LINK = "https://www.google.com/maps/search/?api=1&query=Islamabad+Medical+Clinic+Satwa"


def prefix(depth):
    return "../" * depth


def nav_link(href, label, current, depth):
    cur = ' aria-current="page"' if current else ""
    return f'<a href="{prefix(depth)}{href}"{cur}>{label}</a>'


def shell(title, description, depth, active, body):
    p = prefix(depth)
    links = [
        ("index.html", "Home", active == "home"),
        ("about.html", "About", active == "about"),
        ("services.html", "Services", active == "services"),
        ("contact.html", "Contact Us", active == "contact"),
    ]
    nav = "\n        ".join(nav_link(href, label, current, depth) for href, label, current in links)
    return f"""<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{title}</title>
  <meta name="description" content="{description}">
  <link rel="icon" type="image/png" sizes="32x32" href="{p}favicon/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="{p}favicon/favicon-16x16.png">
  <link rel="apple-touch-icon" href="{p}favicon/apple-touch-icon.png">
  <link rel="stylesheet" href="{p}css/styles.css">
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>
  <header class="site-header">
    <div class="wrap header-inner">
      <a class="logo" href="{p}index.html">
        {LOGO}
        <span>Islamabad <span>Medical Clinic</span></span>
      </a>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Open menu"><span></span></button>
      <nav class="nav" id="site-nav" aria-label="Primary">
        {nav}
      </nav>
      <div class="header-actions">
        <a class="phone-chip" href="tel:+97143886432">Call us +971 (04) 388 6432</a>
        <a class="btn btn-primary" href="{p}appointment.html">Book Appointment</a>
      </div>
    </div>
  </header>
  <main id="main">
    {body}
  </main>
  <footer class="site-footer">
    <div class="wrap footer-grid">
      <div>
        <a class="logo" href="{p}index.html">{LOGO}<span>Islamabad <span>Medical Clinic</span></span></a>
        <p>Islamabad Medical Clinic offers professional healthcare services with experienced doctors and staff, delivering affordable and cost-effective medical treatment. Contact us or visit our clinic today.</p>
      </div>
      <div>
        <h2>Quick Links</h2>
        <ul class="footer-links">
          <li><a href="{p}about.html">About Us</a></li>
          <li><a href="{p}services.html">Services</a></li>
          <li><a href="{p}doctors.html">Our Team</a></li>
          <li><a href="{p}contact.html">Contact us</a></li>
        </ul>
      </div>
      <div>
        <h2>Services</h2>
        <ul class="footer-links">
          <li><a href="{p}services.html">Primary Care</a></li>
          <li><a href="{p}services.html">Diagnostics</a></li>
          <li><a href="{p}services.html">Vaccinations</a></li>
          <li><a href="{p}services.html">Chronic Care</a></li>
        </ul>
      </div>
      <div>
        <h2>Contact Us</h2>
        <ul class="footer-links">
          <li>Office No. 305, Back Side, Al Maya Building, Satwa, Dubai, UAE</li>
          <li><a href="tel:+97143886432">+971 (04) 388 6432</a></li>
          <li><a href="https://wa.me/971565402523">+971 56 540 2523</a></li>
          <li><a href="mailto:hr.imcsatwa@gmail.com">hr.imcsatwa@gmail.com</a></li>
        </ul>
        <p>Saturday to Thursday<br>Morning: 9:00 AM - 1:00 PM<br>Evening: 5:00 PM - 10:00 PM</p>
        <p>Friday<br>Morning: 9:00 AM - 12:00 PM<br>Evening: 5:00 PM - 10:00 PM</p>
      </div>
    </div>
    <div class="wrap copyright">
      <p>Copyright © 2024 Islamabad Medical Clinic LLC (Br.) | Dubai. All Rights Reserved</p>
    </div>
  </footer>
  <a class="whatsapp-float" href="https://wa.me/971565402523" target="_blank" rel="noopener" aria-label="WhatsApp the clinic on +971 56 540 2523">WA</a>
  <nav class="mobile-bar" aria-label="Quick contact">
    <a href="tel:+97143886432">Call</a>
    <a href="https://wa.me/971565402523">WhatsApp</a>
    <a class="book" href="{p}appointment.html">Book</a>
  </nav>
  <script src="{p}js/site.js"></script>
</body>
</html>
"""


def service_options():
    opts = ['<option value="">Choose a Department</option>']
    for _, name in SERVICES:
        opts.append(f'<option>{name}</option>')
    return "\n            ".join(opts)


def doctor_options():
    opts = ['<option value="">Choose a Doctor</option>']
    for name in ["Doctor One", "Doctor Two", "Doctor Three", "Doctor Four", "Doctor Five"]:
        opts.append(f'<option>{name}</option>')
    return "\n            ".join(opts)


def appointment_form(kind="appointment"):
    extra = ""
    if kind == "appointment":
        extra = f"""
        <div class="form-grid">
          <div class="field">
            <label for="service">Department</label>
            <select id="service" name="service" required>
            {service_options()}
            </select>
          </div>
          <div class="field">
            <label for="doctor">Doctor</label>
            <select id="doctor" name="doctor">
            {doctor_options()}
            </select>
          </div>
        </div>
        <div class="field">
          <label for="date">Date</label>
          <input id="date" name="date" type="date">
        </div>"""
    return f"""
      <form class="form-card" data-clinic-form="{kind}" novalidate>
        <div class="field">
          <label for="name">Your name</label>
          <input id="name" name="name" type="text" autocomplete="name" required>
        </div>
        <div class="form-grid">
          <div class="field">
            <label for="phone">Phone</label>
            <input id="phone" name="phone" type="tel" autocomplete="tel" required>
          </div>
          <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="email">
          </div>
        </div>
        {extra}
        <div class="field">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="4" placeholder="Optional. Please do not include sensitive medical history."></textarea>
        </div>
        <p class="help">This form does not store your details on the website. It prepares a WhatsApp or email message to the clinic. The clinic confirms the visit.</p>
        <p class="error" role="alert"></p>
        <button class="btn btn-primary" type="submit">{"Make an Appointment" if kind == "appointment" else "Submit"}</button>
        <div class="form-result" role="status">
          <p>Your request is ready. Send it to the clinic to ask for confirmation.</p>
          <p>
            <a class="btn btn-primary" data-send-whatsapp href="https://wa.me/971565402523">Send on WhatsApp</a>
            <a class="btn btn-ghost" data-send-email href="mailto:hr.imcsatwa@gmail.com">Send by email</a>
          </p>
        </div>
      </form>"""


def cta(depth):
    p = prefix(depth)
    return f"""
    <section class="section">
      <div class="wrap">
        <div class="cta">
          <div>
            <h2>Book your appointment online</h2>
            <p>Our simple to use, online appointment process makes it easy for you to book for any one of our services and doctors.</p>
          </div>
          <a class="btn btn-light" href="{p}appointment.html">Book Appointment</a>
        </div>
      </div>
    </section>"""


def insurers(depth):
    p = prefix(depth)
    items = "\n".join(
        f'<div class="insurer"><img src="{p}images/insurance/{file}" alt="{name} logo"></div>'
        for file, name in INSURERS
    )
    return items


def write(path, html):
    dest = ROOT / path
    dest.parent.mkdir(parents=True, exist_ok=True)
    dest.write_text(html, encoding="utf-8")
    print("wrote", path)


def home():
    cards = "\n".join(
        f'''<a class="card" href="services/{slug}.html"><h3>{name}</h3><span class="more">View service</span></a>'''
        for slug, name in SERVICES
    )
    service_list = "\n".join(f"<li>{name}</li>" for _, name in SERVICES)
    body = f"""
    <section class="hero">
      <div class="wrap hero-grid">
        <div>
          <div class="eyebrow">QUALITY HEALTH CARE</div>
          <h1>Convenient, Quality Walk-in Clinic in the Heart of Dubai</h1>
          <p class="lead">Open 7 days a week, weekends &amp; evening, most holidays.</p>
          <div class="hero-actions">
            <a class="btn btn-primary" href="appointment.html">Book Appointment</a>
            <a class="btn btn-ghost" href="services.html">Services</a>
          </div>
          <p class="hero-meta">Give us a Call <a href="tel:+97143886432">+971 (04) 388 6432</a> · Send us a Message <a href="mailto:hr.imcsatwa@gmail.com">hr.imcsatwa@gmail.com</a></p>
        </div>
        <figure class="hero-photo">
          <img src="images/lab.jpg" alt="Laboratory care at Islamabad Medical Clinic">
          <figcaption class="hero-caption">Office No. 305, Back Side, Al Maya Building, Satwa, Dubai, UAE</figcaption>
        </figure>
      </div>
      <div class="wrap points">
        <article class="point"><div class="num">01</div><h3>Give us a Call</h3><p>+971 (04) 388 6432</p></article>
        <article class="point"><div class="num">02</div><h3>Send us a Message</h3><p>hr.imcsatwa@gmail.com</p></article>
        <article class="point"><div class="num">03</div><h3>Visit our Location</h3><p>Office No. 305, Back Side, Al Maya Building, Satwa, Dubai, UAE</p></article>
        <article class="point"><div class="num">04</div><h3>WhatsApp</h3><p>+971 56 540 2523</p></article>
        <article class="point"><div class="num">05</div><h3>Open 7 days</h3><p>Open 7 days a week, weekends &amp; evening, most holidays.</p></article>
      </div>
    </section>

    <section class="section">
      <div class="wrap split">
        <div class="photo-stack">
          <img src="images/lab.jpg" alt="Laboratory services">
          <img src="images/xray.jpg" alt="Radiology and X-ray services">
        </div>
        <div>
          <div class="eyebrow">TRUSTED MEDICAL CLINIC</div>
          <h2>Locate Nearby Medical Clinics and Services</h2>
          <p class="lead">Islamabad Medical Clinic is all set with Qualified, Professional and Competent Doctor and Nurses and Staff Providing a high quality and very affordable treatment to our Patients.</p>
          <ul class="list-check">{service_list}</ul>
        </div>
      </div>
    </section>

    <section class="section section-soft">
      <div class="wrap">
        <div class="section-head">
          <div>
            <div class="eyebrow">Services</div>
            <h2>Services</h2>
          </div>
          <a class="btn btn-ghost" href="services.html">All services</a>
        </div>
        <div class="cards">{cards}</div>
      </div>
    </section>

    <section class="section">
      <div class="wrap">
        <div class="stats">
          <div class="stat"><strong>3260</strong><span>Patients</span></div>
          <div class="stat"><strong>15</strong><span>Dentists</span></div>
          <div class="stat"><strong>5+</strong><span>Years</span></div>
          <div class="stat"><strong>2546</strong><span>Procedures</span></div>
        </div>
      </div>
    </section>

    <section class="section section-soft">
      <div class="wrap">
        <div class="section-head">
          <div>
            <div class="eyebrow">Insurance</div>
            <h2>Insurance</h2>
          </div>
          <a class="btn btn-ghost" href="insurance.html">Insurance</a>
        </div>
        <div class="insurers">{insurers(0)}</div>
      </div>
    </section>

    <section class="section">
      <div class="wrap">
        <div class="eyebrow">Our Process</div>
        <h2>How does it work?</h2>
        <p class="lead">Access healthcare from the comfort of your home or wherever you are.</p>
        <div class="steps">
          <article class="step"><div class="num">1</div><h3>Registration and Scheduling</h3><p>You may need to provide personal information and medical history.</p></article>
          <article class="step"><div class="num">2</div><h3>Virtual Consultation</h3><p>On the scheduled date and time, log in to your account on the clinic's platform.</p></article>
          <article class="step"><div class="num">3</div><h3>Medical Assessment</h3><p>They may ask for additional information or conduct a visual examination if necessary.</p></article>
        </div>
      </div>
    </section>
    {cta(0)}
    """
    write("index.html", shell(
        "Islamabad Medical Clinic Satwa | Dubai",
        "Walk-in clinic in Satwa, Dubai. Call +971 (04) 388 6432 or WhatsApp +971 56 540 2523.",
        0, "home", body))


def about():
    body = f"""
    <section class="page-hero">
      <div class="wrap prose">
        <div class="eyebrow">TRUSTED MEDICAL CLINIC</div>
        <h1>Locate Nearby Medical Clinics and Services</h1>
        <p class="lead">Islamabad Medical Clinic is all set with Qualified, Professional and Competent Doctor and Nurses and Staff Providing a high quality and very affordable treatment to our Patients.</p>
      </div>
    </section>
    <section class="section">
      <div class="wrap split">
        <img class="rounded" src="images/xray.jpg" alt="X-ray review image published on the current clinic website">
        <div class="prose">
          <h2>Convenient, Quality Walk-in Clinic in the Heart of Dubai</h2>
          <p>Open 7 days a week, weekends &amp; evening, most holidays.</p>
          <p>Islamabad Medical Clinic has a team of highly competent and professional doctors and staff, providing affordable and cost-effective medical treatment in a caring and patient-focused environment. Contact us today or visit our clinic for quality healthcare services.</p>
          <ul class="list-check">
            <li>Office No. 305, Back Side, Al Maya Building, Satwa, Dubai, UAE</li>
            <li>Phone +971 (04) 388 6432</li>
            <li>WhatsApp +971 56 540 2523</li>
            <li>Email <a href="mailto:hr.imcsatwa@gmail.com">hr.imcsatwa@gmail.com</a></li>
          </ul>
        </div>
      </div>
    </section>
    {cta(0)}
    """
    write("about.html", shell(
        "About | Islamabad Medical Clinic Satwa",
        "About Islamabad Medical Clinic, a walk-in clinic in Satwa, Dubai.",
        0, "about", body))


def services_index():
    cards = "\n".join(
        f'''<a class="card" href="services/{slug}.html"><h3>{name}</h3><span class="more">View service</span></a>'''
        for slug, name in SERVICES
    )
    body = f"""
    <section class="page-hero">
      <div class="wrap">
        <div class="eyebrow">Services</div>
        <h1>Services</h1>
        <p class="lead">General Medicine, Minor Surgical Procedures, Lab Services, Nail Extraction, Radiology Services, Abscess, X-Ray, Ultrasound, Wound Care, Minor Sutures.</p>
      </div>
    </section>
    <section class="section">
      <div class="wrap cards">{cards}</div>
    </section>
    {cta(0)}
    """
    write("services.html", shell(
        "Services | Islamabad Medical Clinic Satwa",
        "Services listed by Islamabad Medical Clinic in Satwa, Dubai.",
        0, "services", body))


def service_pages():
    for slug, name in SERVICES:
        others = "\n".join(
            f'<li><a href="{other}.html">{other_name}</a></li>'
            for other, other_name in SERVICES if other != slug
        )
        body = f"""
        <section class="page-hero">
          <div class="wrap prose">
            <div class="eyebrow">Services</div>
            <h1>{name}</h1>
            <p class="lead">Islamabad Medical Clinic lists {name} among its services.</p>
          </div>
        </section>
        <section class="section">
          <div class="wrap contact-grid">
            <div class="prose">
              <h2>{name}</h2>
              <p>Call <a href="tel:+97143886432">+971 (04) 388 6432</a> or WhatsApp <a href="https://wa.me/971565402523">+971 56 540 2523</a> to ask about {name}.</p>
              <p><a class="btn btn-primary" href="../appointment.html">Book Appointment</a></p>
            </div>
            <aside class="info-card">
              <h2>Other listed services</h2>
              <ul class="footer-links">{others}</ul>
            </aside>
          </div>
        </section>
        {cta(1)}
        """
        write(f"services/{slug}.html", shell(
            f"{name} | Islamabad Medical Clinic Satwa",
            f"{name} is listed by Islamabad Medical Clinic in Satwa, Dubai.",
            1, "services", body))


def doctors():
    body = f"""
    <section class="page-hero">
      <div class="wrap prose">
        <div class="eyebrow">Our Team</div>
        <h1>Our Team</h1>
        <p class="lead">Islamabad Medical Clinic is all set with Qualified, Professional and Competent Doctor and Nurses and Staff Providing a high quality and very affordable treatment to our Patients.</p>
      </div>
    </section>
    <section class="section">
      <div class="wrap prose">
        <div class="info-card">
          <h2>Appointment form doctors</h2>
          <p>The booking form lists Doctor One, Doctor Two, Doctor Three, Doctor Four, and Doctor Five. These are the labels used on the clinic form. Individual doctor names are not published.</p>
          <p>Call <a href="tel:+97143886432">+971 (04) 388 6432</a> or WhatsApp <a href="https://wa.me/971565402523">+971 56 540 2523</a>.</p>
        </div>
      </div>
    </section>
    {cta(0)}
    """
    write("doctors.html", shell(
        "Doctors | Islamabad Medical Clinic Satwa",
        "The current Islamabad Medical Clinic website does not publish doctor names.",
        0, "doctors", body))


def patient():
    body = f"""
    <section class="page-hero">
      <div class="wrap">
        <div class="eyebrow">Patient information</div>
        <h1>Plan a visit to the Satwa clinic</h1>
        <p class="lead">Hours, location, insurance logos, and contact methods below come from the current clinic website.</p>
      </div>
    </section>
    <section class="section">
      <div class="wrap cards">
        <a class="card" href="insurance.html"><h3>Insurance</h3><p>See the insurer logos displayed on the current clinic website, and confirm your plan with the clinic.</p><span class="more">Insurance</span></a>
        <a class="card" href="faqs.html"><h3>FAQs</h3><p>Answers use only details published by the clinic: hours, address, phone, WhatsApp, and listed services.</p><span class="more">Read FAQs</span></a>
        <a class="card" href="appointment.html"><h3>Appointments</h3><p>Send a request by WhatsApp or email. The clinic confirms the visit. The form does not book a confirmed slot by itself.</p><span class="more">Request a visit</span></a>
        <a class="card" href="contact.html"><h3>Contact and map</h3><p>Office No. 305, Back Side, Al Maya Building, Satwa, Dubai, UAE.</p><span class="more">Contact</span></a>
      </div>
    </section>
    <section class="section section-soft">
      <div class="wrap prose">
        <h2>Clinic timing</h2>
        <div class="hours">
          <p><strong>Saturday to Thursday</strong><br>Morning: 9:00 AM – 1:00 PM<br>Evening: 5:00 PM – 10:00 PM</p>
          <p><strong>Friday</strong><br>Morning: 9:00 AM – 12:00 PM<br>Evening: 5:00 PM – 10:00 PM</p>
        </div>
        <p>The homepage also says the clinic is open 7 days a week, weekends and evening, most holidays.</p>
      </div>
    </section>
    {cta(0)}
    """
    write("patient-information.html", shell(
        "Patient Information | Islamabad Medical Clinic Satwa",
        "Hours, insurance, and visit information for Islamabad Medical Clinic in Satwa.",
        0, "patient", body))


def insurance():
    body = f"""
    <section class="page-hero">
      <div class="wrap prose">
        <div class="eyebrow">Insurance</div>
        <h1>Insurer logos shown on the clinic website</h1>
        <p class="lead">The current Islamabad Medical Clinic website displays the logos below. It does not explain coverage, approvals, or prices. Please confirm your plan with the clinic before treatment.</p>
      </div>
    </section>
    <section class="section">
      <div class="wrap">
        <div class="insurers">{insurers(0)}</div>
        <p class="note">If you plan to use insurance, contact the clinic with your card details so the team can advise on that visit. This website does not add insurers that are not shown on the current clinic website.</p>
      </div>
    </section>
    {cta(0)}
    """
    write("insurance.html", shell(
        "Insurance | Islamabad Medical Clinic Satwa",
        "Insurer logos displayed by Islamabad Medical Clinic Satwa.",
        0, "patient", body))


def faqs():
    items = [
        ("Where is the clinic?", "Office No. 305, Back Side, Al Maya Building, Satwa, Dubai, UAE."),
        ("What are the clinic hours?", "Saturday to Thursday: morning 9:00 AM – 1:00 PM and evening 5:00 PM – 10:00 PM. Friday: morning 9:00 AM – 12:00 PM and evening 5:00 PM – 10:00 PM. The homepage also says the clinic is open 7 days a week, weekends and evening, most holidays."),
        ("How can I contact the clinic?", "Call +971 (04) 388 6432, WhatsApp +971 56 540 2523, or email hr.imcsatwa@gmail.com."),
        ("How do I request an appointment?", "Use the appointment page to prepare a WhatsApp or email request with your name, phone, service, and preferred date. Sending the request does not by itself confirm a time. The clinic confirms the visit."),
        ("Is this a walk-in clinic?", "The current homepage describes Islamabad Medical Clinic as a convenient, quality walk-in clinic in the heart of Dubai. Call ahead if you want to confirm availability for the same day."),
        ("Which services are listed?", "General Medicine, Minor Surgical Procedures, Lab Services, Nail Extraction, Radiology Services, Abscess, X-Ray, Ultrasound, Wound Care, and Minor Sutures."),
        ("Are doctor names published?", "No. The current clinic website does not name its doctors. Call or WhatsApp the clinic to ask who is available."),
        ("Does the clinic show insurance logos?", "Yes. The current website shows Neuron, Life Line, NAS, Aafiya, FMC, Nextcare, Inayah, NGI, and eCare logos. Confirm whether your plan is accepted before you visit."),
        ("Are prices published?", "No. The current clinic website does not publish prices."),
        ("Does the website describe a virtual consultation?", "Yes. The current website describes registration and scheduling, a virtual consultation on the clinic platform, and a medical assessment. It does not publish the platform address. Ask the clinic if you want that option."),
    ]
    blocks = "\n".join(
        f"<details{' open' if i == 0 else ''}><summary>{q}</summary><p>{a}</p></details>"
        for i, (q, a) in enumerate(items)
    )
    body = f"""
    <section class="page-hero">
      <div class="wrap prose">
        <div class="eyebrow">FAQs</div>
        <h1>Questions answered from the clinic website</h1>
        <p class="lead">If a detail is not published on the current clinic website, the answer says so.</p>
      </div>
    </section>
    <section class="section">
      <div class="wrap prose faq">{blocks}</div>
    </section>
    {cta(0)}
    """
    write("faqs.html", shell(
        "FAQs | Islamabad Medical Clinic Satwa",
        "Frequently asked questions for Islamabad Medical Clinic in Satwa, Dubai.",
        0, "patient", body))


def contact():
    body = f"""
    <section class="page-hero">
      <div class="wrap prose">
        <div class="eyebrow">Contact Us</div>
        <h1>Have questions? Get in touch!</h1>
        <p class="lead">Islamabad Medical Clinic has a team of highly competent and professional doctors and staff, providing affordable and cost-effective medical treatment in a caring and patient-focused environment. Contact us today or visit our clinic for quality healthcare services.</p>
      </div>
    </section>
    <section class="section">
      <div class="wrap contact-grid">
        <div class="info-card">
          <h2>Clinic details</h2>
          <ul class="info-list">
            <li><strong>Address</strong>Office No. 305, Back Side, Al Maya Building, Satwa, Dubai, UAE</li>
            <li><strong>Phone</strong><a href="tel:+97143886432">+971 (04) 388 6432</a></li>
            <li><strong>WhatsApp</strong><a href="https://wa.me/971565402523">+971 56 540 2523</a></li>
            <li><strong>Email</strong><a href="mailto:hr.imcsatwa@gmail.com">hr.imcsatwa@gmail.com</a></li>
            <li><strong>Facebook</strong><a href="https://www.facebook.com/profile.php?id=61557285292414">Facebook</a></li>
          </ul>
          <h2>Clinic Timing</h2>
          <div class="hours">
            <p><strong>Saturday to Thursday</strong><br>Morning: 9:00 AM - 1:00 PM<br>Evening: 5:00 PM - 10:00 PM</p>
            <p><strong>Friday</strong><br>Morning: 9:00 AM - 12:00 PM<br>Evening: 5:00 PM - 10:00 PM</p>
          </div>
          <p><a href="{MAP_LINK}">Open in Google Maps</a></p>
        </div>
        {appointment_form("contact")}
      </div>
    </section>
    <section class="section">
      <div class="wrap">
        <iframe class="map" title="Map of Islamabad Medical Clinic Satwa" src="{MAP_EMBED}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </section>
    """
    write("contact.html", shell(
        "Contact | Islamabad Medical Clinic Satwa",
        "Contact Islamabad Medical Clinic in Satwa. Phone +971 (04) 388 6432.",
        0, "contact", body))


def appointment():
    body = f"""
    <section class="page-hero">
      <div class="wrap prose">
        <div class="eyebrow">Appointments</div>
        <h1>Book your appointment online</h1>
        <p class="lead">Our simple to use, online appointment process makes it easy for you to book for any one of our services and doctors.</p>
      </div>
    </section>
    <section class="section">
      <div class="wrap form-layout">
        <div>
          <div class="info-card">
            <h2>Contact Us</h2>
            <ul class="info-list">
              <li><strong>Phone</strong><a href="tel:+97143886432">+971 (04) 388 6432</a></li>
              <li><strong>WhatsApp</strong><a href="https://wa.me/971565402523">+971 56 540 2523</a></li>
              <li><strong>Email</strong><a href="mailto:hr.imcsatwa@gmail.com">hr.imcsatwa@gmail.com</a></li>
              <li><strong>Address</strong>Office No. 305, Back Side, Al Maya Building, Satwa, Dubai, UAE</li>
            </ul>
            <p class="help">Saturday to Thursday mornings 9:00 AM – 1:00 PM and evenings 5:00 PM – 10:00 PM. Friday mornings 9:00 AM – 12:00 PM and evenings 5:00 PM – 10:00 PM.</p>
          </div>
        </div>
        {appointment_form("appointment")}
      </div>
    </section>
    """
    write("appointment.html", shell(
        "Book an Appointment | Islamabad Medical Clinic Satwa",
        "Request an appointment at Islamabad Medical Clinic in Satwa, Dubai.",
        0, "appointment", body))


def not_found():
    body = """
    <section class="page-hero">
      <div class="wrap prose">
        <div class="eyebrow">Page not found</div>
        <h1>That page is not on this website</h1>
        <p class="lead">Use the menu to return to the clinic pages, or call +971 (04) 388 6432.</p>
        <p><a class="btn btn-primary" href="index.html">Back to home</a></p>
      </div>
    </section>
    """
    write("404.html", shell("Page not found | Islamabad Medical Clinic Satwa", "Page not found.", 0, "", body))


if __name__ == "__main__":
    home()
    about()
    services_index()
    service_pages()
    doctors()
    patient()
    insurance()
    faqs()
    contact()
    appointment()
    not_found()
