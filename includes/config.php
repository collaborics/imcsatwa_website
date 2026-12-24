<?php
declare(strict_types=1);

const CLINIC_NAME = 'Islamabad Medical Clinic Satwa';
const CLINIC_LEGAL = 'Islamabad Medical Clinic Satwa LLC (Br.)';
const CLINIC_PHONE_DISPLAY = '+971 (04) 388 6432';
const CLINIC_PHONE_TEL = '+97143886432';
const CLINIC_EMAIL = 'hr.imcsatwa@gmail.com';
const CLINIC_WHATSAPP_DISPLAY = '+971 56 540 2523';
const CLINIC_WHATSAPP = '971565402523';
const CLINIC_ADDRESS = 'Office No. 305, Back Side, Al Maya Building, Satwa, Dubai, UAE';
const CLINIC_MAPS = 'https://www.google.com/maps/search/?api=1&query=Islamabad+Medical+Clinic+Satwa+Dubai';
const CLINIC_MAP_EMBED = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3609.104977874384!2d55.2730689!3d25.228921!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f43da5bdba2af%3A0x6083da191d0f141a!2sIslamabad%20Medical%20Clinic%20Satwa!5e0!3m2!1sen!2sae!4v1700000000000';
const CLINIC_COPYRIGHT = 'Copyright © 2024 Islamabad Medical Clinic Satwa LLC (Br.) | Dubai. All Rights Reserved';

function clinic_hours(): array
{
    return [
        [
            'days' => 'Saturday to Thursday',
            'slots' => ['Morning 9:00 AM - 1:00 PM', 'Evening 5:00 PM - 10:00 PM'],
        ],
        [
            'days' => 'Friday',
            'slots' => ['Morning 9:00 AM - 12:00 PM', 'Evening 5:00 PM - 10:00 PM'],
        ],
    ];
}

function clinic_services(): array
{
    return [
        'general-practitioner' => [
            'name' => 'General Practitioner (GP)',
            'summary' => 'General practitioner visits listed for the clinic in Satwa.',
            'image' => '/images/heroes/gp.svg',
            'alt' => 'Graphic for general practitioner visits',
            'hero' => 'gp',
        ],
        'gynecologist' => [
            'name' => 'Gynecologist (Gyn)',
            'summary' => 'Gynecologist visits listed for the clinic in Satwa.',
            'image' => '/images/heroes/gyn.svg',
            'alt' => 'Graphic for gynecologist visits',
            'hero' => 'gyn',
        ],
        'dental' => [
            'name' => 'Dental',
            'summary' => 'Dental visits listed for the clinic in Satwa.',
            'image' => '/images/heroes/dental.svg',
            'alt' => 'Graphic for dental visits',
            'hero' => 'dental',
        ],
        'radiologist' => [
            'name' => 'Radiologist',
            'summary' => 'Radiologist services listed for the clinic in Satwa.',
            'image' => '/images/heroes/radiology.svg',
            'alt' => 'Graphic for radiologist services',
            'hero' => 'radiology',
        ],
        'general-medicine' => [
            'name' => 'General Medicine',
            'summary' => 'Walk-in general medicine at the clinic in Satwa.',
            'image' => '/images/lab.jpg',
            'alt' => 'Clinical laboratory work',
            'hero' => 'gp',
        ],
        'minor-surgical-procedures' => [
            'name' => 'Minor Surgical Procedures',
            'summary' => 'Minor surgical procedures listed among the clinic services.',
            'image' => '/images/lab.jpg',
            'alt' => 'Clinical laboratory work',
            'hero' => 'procedure',
        ],
        'lab-services' => [
            'name' => 'Lab Services',
            'summary' => 'Laboratory services at Islamabad Medical Clinic Satwa.',
            'image' => '/images/lab.jpg',
            'alt' => 'Clinical laboratory work',
            'hero' => 'lab',
        ],
        'nail-extraction' => [
            'name' => 'Nail Extraction',
            'summary' => 'Nail extraction listed among the clinic services.',
            'image' => '/images/xray.jpg',
            'alt' => 'Clinician reviewing an X-ray',
            'hero' => 'procedure',
        ],
        'radiology-services' => [
            'name' => 'Radiology Services',
            'summary' => 'Radiology services at the clinic in Satwa.',
            'image' => '/images/xray.jpg',
            'alt' => 'Clinician reviewing an X-ray',
            'hero' => 'radiology',
        ],
        'abscess' => [
            'name' => 'Abscess',
            'summary' => 'Abscess care listed among the clinic services.',
            'image' => '/images/lab.jpg',
            'alt' => 'Clinical laboratory work',
            'hero' => 'procedure',
        ],
        'x-ray' => [
            'name' => 'X-Ray',
            'summary' => 'X-ray services at Islamabad Medical Clinic Satwa.',
            'image' => '/images/xray.jpg',
            'alt' => 'Clinician reviewing an X-ray',
            'hero' => 'xray',
        ],
        'ultrasound' => [
            'name' => 'Ultrasound',
            'summary' => 'Ultrasound listed among the clinic radiology services.',
            'image' => '/images/xray.jpg',
            'alt' => 'Clinician reviewing an X-ray',
            'hero' => 'radiology',
        ],
        'wound-care' => [
            'name' => 'Wound Care',
            'summary' => 'Wound care listed among the clinic services.',
            'image' => '/images/lab.jpg',
            'alt' => 'Clinical laboratory work',
            'hero' => 'procedure',
        ],
        'minor-sutures' => [
            'name' => 'Minor Sutures',
            'summary' => 'Minor sutures listed among the clinic services.',
            'image' => '/images/xray.jpg',
            'alt' => 'Clinician reviewing an X-ray',
            'hero' => 'procedure',
        ],
    ];
}

function clinic_doctors(): array
{
    return [
        'doctor-one' => 'Doctor One',
        'doctor-two' => 'Doctor Two',
        'doctor-three' => 'Doctor Three',
        'doctor-four' => 'Doctor Four',
        'doctor-five' => 'Doctor Five',
    ];
}

function clinic_stats(): array
{
    return [
        ['value' => '3260', 'label' => 'Patients'],
        ['value' => '15', 'label' => 'Dentists'],
        ['value' => '5+', 'label' => 'Years'],
        ['value' => '2546', 'label' => 'Procedures'],
    ];
}

function clinic_insurance(): array
{
    return [
        ['file' => 'neuron-insurance.jpeg', 'alt' => 'Neuron insurance'],
        ['file' => 'life-line-insurance.jpeg', 'alt' => 'Life Line insurance'],
        ['file' => 'nas-insurance.jpeg', 'alt' => 'NAS insurance'],
        ['file' => 'aafiya-insurance.jpeg', 'alt' => 'Aafiya insurance'],
        ['file' => 'fmc-insurance.jpeg', 'alt' => 'FMC insurance'],
        ['file' => 'nextcare.jpeg', 'alt' => 'Nextcare insurance'],
        ['file' => 'inayah.jpeg', 'alt' => 'Inayah insurance'],
        ['file' => 'ngi.jpeg', 'alt' => 'NGI insurance'],
        ['file' => 'ecare.jpeg', 'alt' => 'eCare insurance'],
        ['file' => 'adnic.jpeg', 'alt' => 'ADNIC insurance'],
        ['file' => 'almaqallah.jpeg', 'alt' => 'Al Maqallah insurance'],
    ];
}

function primary_nav(): array
{
    return [
        ['label' => 'About', 'href' => '/about'],
        ['label' => 'Services', 'href' => '/services'],
        ['label' => 'Doctors', 'href' => '/doctors'],
        ['label' => 'Health Packages', 'href' => '/health-packages'],
        ['label' => 'Patient Information', 'href' => '/patient-information'],
        ['label' => 'Reviews', 'href' => '/reviews'],
        ['label' => 'Contact', 'href' => '/contact'],
    ];
}

function footer_nav(): array
{
    return [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'About', 'href' => '/about'],
        ['label' => 'Services', 'href' => '/services'],
        ['label' => 'Doctors', 'href' => '/doctors'],
        ['label' => 'Health Packages', 'href' => '/health-packages'],
        ['label' => 'Facilities', 'href' => '/facilities'],
        ['label' => 'Reviews', 'href' => '/reviews'],
        ['label' => 'Contact', 'href' => '/contact'],
    ];
}

function patient_nav(): array
{
    return [
        ['label' => 'Request an Appointment', 'href' => '/book'],
        ['label' => 'New Patients', 'href' => '/patient-information/new-patients'],
        ['label' => 'Before Your Visit', 'href' => '/patient-information/before-your-visit'],
        ['label' => 'After Your Visit', 'href' => '/patient-information/after-your-visit'],
        ['label' => 'Insurance', 'href' => '/patient-information/insurance'],
        ['label' => 'FAQs', 'href' => '/patient-information/faqs'],
    ];
}

function legal_nav(): array
{
    return [
        ['label' => 'Privacy Policy', 'href' => '/privacy'],
        ['label' => 'Terms & Conditions', 'href' => '/terms'],
        ['label' => 'Cookie Policy', 'href' => '/cookies'],
    ];
}

function patient_pages(): array
{
    return [
        'new-patients' => [
            'eyebrow' => 'Your first visit',
            'title' => 'New patients',
            'summary' => 'What to expect when you come to Islamabad Medical Clinic Satwa for the first time.',
            'sections' => [
                [
                    'heading' => 'Walk-in clinic',
                    'body' => 'Islamabad Medical Clinic Satwa is a walk-in clinic in Satwa, Dubai. You can call, WhatsApp, or send an appointment request before you arrive.',
                ],
                [
                    'heading' => 'What to bring',
                    'body' => 'A short set of documents helps the visit stay focused.',
                    'items' => [
                        'Photo identification',
                        'A list of current medicines, if you have one',
                        'Relevant previous reports, if you already have them',
                        'Insurance card, if you intend to use coverage',
                    ],
                ],
                [
                    'heading' => 'Where to find us',
                    'body' => CLINIC_ADDRESS,
                ],
            ],
        ],
        'before-your-visit' => [
            'eyebrow' => 'Preparation',
            'title' => 'Before your visit',
            'summary' => 'A simple checklist before you come to the clinic.',
            'sections' => [
                [
                    'heading' => 'Practical preparation',
                    'body' => 'If the clinic has given you instructions for a test, follow those instructions.',
                    'items' => [
                        'Bring identification and any reports you already have',
                        'Note the clinic hours for the day you plan to visit',
                        'Call or WhatsApp if you need to confirm a detail before travelling',
                    ],
                ],
            ],
        ],
        'after-your-visit' => [
            'eyebrow' => 'Follow-up',
            'title' => 'After your visit',
            'summary' => 'How to follow up after a visit to the clinic.',
            'sections' => [
                [
                    'heading' => 'Results and next steps',
                    'body' => 'If tests were taken, ask the clinic how results will be shared. Contact the clinic if a next step is unclear.',
                ],
                [
                    'heading' => 'Further visits',
                    'body' => 'You can request another visit through the appointment form, or call ' . CLINIC_PHONE_DISPLAY . '.',
                ],
            ],
        ],
        'insurance' => [
            'eyebrow' => 'Coverage',
            'title' => 'Insurance',
            'summary' => 'Insurance partners shown on the clinic website, and how to check coverage for a visit.',
            'sections' => [
                [
                    'heading' => 'Please bring your card',
                    'body' => 'If you plan to use insurance, bring your card. Coverage depends on your policy. The clinic team can advise on the process for that visit.',
                ],
                [
                    'heading' => 'Partners shown on the current clinic site',
                    'body' => 'The current Islamabad Medical Clinic Satwa website lists these insurance partners. Confirm your own cover with the clinic before a visit.',
                ],
            ],
        ],
        'faqs' => [
            'eyebrow' => 'Help',
            'title' => 'Frequently asked questions',
            'summary' => 'Clear answers about visiting Islamabad Medical Clinic Satwa.',
            'sections' => [
                [
                    'heading' => 'Common questions',
                    'body' => 'If your question is not listed, call, WhatsApp, or email the clinic.',
                ],
            ],
        ],
    ];
}

function clinic_faqs(): array
{
    return [
        [
            'q' => 'Where is the clinic located?',
            'a' => CLINIC_ADDRESS,
        ],
        [
            'q' => 'What are the clinic hours?',
            'a' => 'Saturday to Thursday, morning 9:00 AM - 1:00 PM and evening 5:00 PM - 10:00 PM. Friday, morning 9:00 AM - 12:00 PM and evening 5:00 PM - 10:00 PM.',
        ],
        [
            'q' => 'How do I request an appointment?',
            'a' => 'Use the appointment form to choose a department and doctor, then send your contact details. You can also call ' . CLINIC_PHONE_DISPLAY . ' or WhatsApp ' . CLINIC_WHATSAPP_DISPLAY . '.',
        ],
        [
            'q' => 'Is a form submission a confirmed booking?',
            'a' => 'No. A visit is confirmed when the clinic contacts you.',
        ],
        [
            'q' => 'How can I contact the clinic?',
            'a' => 'Phone ' . CLINIC_PHONE_DISPLAY . ', WhatsApp ' . CLINIC_WHATSAPP_DISPLAY . ', or email ' . CLINIC_EMAIL . '.',
        ],
    ];
}
