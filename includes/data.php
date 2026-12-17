<?php
// Fake demo data (frontend only)
$site = [
    'name'    => 'Sharma & Associates',
    'tagline' => 'Advocates & Legal Consultants',
    'phone'   => '+91 98765 43210',
    'email'   => 'contact@sharma-associates.example',
    'address' => '12, Demo Chambers, Court Road, New Delhi - 110001',
    'hours'   => 'Mon - Sat: 10:00 AM - 7:00 PM',
];

$practice = [
    ['slug' => 'criminal', 'title' => 'Criminal Law', 'icon' => '&#9878;', 'desc' => 'Bail, trial defence, quashing of FIRs and appeals before District Courts, High Court and Supreme Court.'],
    ['slug' => 'civil', 'title' => 'Civil Litigation', 'icon' => '&#128220;', 'desc' => 'Recovery suits, injunctions, contract disputes and property-related civil matters.'],
    ['slug' => 'family', 'title' => 'Family Law', 'icon' => '&#128106;', 'desc' => 'Divorce, child custody, maintenance, domestic violence and succession matters handled with sensitivity.'],
    ['slug' => 'corporate', 'title' => 'Corporate Law', 'icon' => '&#127970;', 'desc' => 'Company incorporation, agreements, compliance, M&A support and startup legal advisory.'],
    ['slug' => 'property', 'title' => 'Property Law', 'icon' => '&#127969;', 'desc' => 'Title verification, sale deeds, RERA matters, tenancy disputes and land litigation.'],
    ['slug' => 'ip', 'title' => 'Intellectual Property', 'icon' => '&#128161;', 'desc' => 'Trademark, copyright and patent registration, enforcement and licensing.'],
];

$team = [
    ['name' => 'Adv. Rajesh Sharma', 'role' => 'Founder & Senior Partner', 'exp' => '25 years', 'bio' => 'Specialises in criminal and constitutional law with appearances before the Supreme Court of India.'],
    ['name' => 'Adv. Priya Mehta', 'role' => 'Partner - Corporate & IP', 'exp' => '14 years', 'bio' => 'Advises startups and mid-size companies on contracts, compliance and intellectual property.'],
    ['name' => 'Adv. Arjun Verma', 'role' => 'Partner - Civil & Property', 'exp' => '12 years', 'bio' => 'Handles complex property disputes, recovery suits and arbitration matters.'],
    ['name' => 'Adv. Neha Kapoor', 'role' => 'Associate - Family Law', 'exp' => '8 years', 'bio' => 'Focuses on matrimonial disputes, mediation and child custody cases.'],
];

$testimonials = [
    ['name' => 'Amit K.', 'text' => 'Professional, prompt and honest. They guided me through my property dispute with complete clarity.'],
    ['name' => 'Sunita R.', 'text' => 'Compassionate and highly skilled. I was truly supported during a very difficult family matter.'],
    ['name' => 'TechNova Pvt. Ltd.', 'text' => 'Our go-to legal partner for contracts and compliance. Responsive and commercially minded.'],
];

$posts = [
    ['title' => 'Understanding Anticipatory Bail: Your Rights Explained', 'cat' => 'Criminal', 'date' => '12 Nov 2026', 'text' => 'Anticipatory bail protects a person from arrest in a non-bailable offence. Learn when and how to apply.'],
    ['title' => '5 Clauses Every Startup Contract Must Have', 'cat' => 'Corporate', 'date' => '28 Oct 2026', 'text' => 'From indemnity to termination, these clauses can save your business from costly disputes.'],
    ['title' => 'Property Purchase Checklist: Verify Before You Buy', 'cat' => 'Property', 'date' => '05 Oct 2026', 'text' => 'Title search, encumbrance certificate and RERA registration: what to check before signing.'],
    ['title' => 'Child Custody: How Courts Decide', 'cat' => 'Family', 'date' => '19 Sep 2026', 'text' => 'The welfare of the child is paramount. Understand the factors courts consider.'],
    ['title' => 'Trademark Registration in India: Step by Step', 'cat' => 'IP', 'date' => '02 Sep 2026', 'text' => 'Protect your brand identity with a simple, well-planned trademark filing process.'],
    ['title' => 'What to Do When You Receive a Legal Notice', 'cat' => 'Civil', 'date' => '14 Aug 2026', 'text' => 'Do not ignore it. Here are the practical steps to respond correctly and on time.'],
];

$faqs = [
    ['q' => 'How do I book a consultation?', 'a' => 'Use the booking form on the Contact page or call our office during working hours.'],
    ['q' => 'What are your consultation fees?', 'a' => 'Initial 30-minute consultation is Rs. 1,000 (demo value). Fees for representation depend on the matter.'],
    ['q' => 'Do you offer online consultations?', 'a' => 'Yes, video and phone consultations are available across India.'],
    ['q' => 'Is my information kept confidential?', 'a' => 'Absolutely. All client communication is protected by advocate-client privilege.'],
];

function active($page) {
    return basename($_SERVER['PHP_SELF']) === $page ? ' class="active"' : '';
}
