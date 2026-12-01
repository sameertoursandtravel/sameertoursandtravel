<?php

/*
|--------------------------------------------------------------------------
| Sameer Tours & Travels - site content
|--------------------------------------------------------------------------
| Single source of truth for contact details, compliance information and
| page copy. Edit here; no template changes needed.
*/

return [

    'name' => 'Sameer Tours & Travels',
    'tagline' => 'Your Trusted Overseas Recruitment Partner',
    'domain' => 'sameertoursandtravel.com',
    'ra_licence' => '4008/RAJ/PER/1000+/3/6216/2003',

    'emails' => [
        'general' => 'info@sameertoursandtravel.com',
        'careers' => 'career@sameertoursandtravel.com',
    ],

    // Where website enquiries are delivered.
    'enquiry_recipient' => env('ENQUIRY_RECIPIENT_EMAIL', 'info@sameertoursandtravel.com'),

    'phones' => [
        ['display' => '+91 79076 54764', 'tel' => '+917907654764'],
        ['display' => '+91 73563 64780', 'tel' => '+917356364780'],
    ],

    'address' => [
        'line' => 'Statue, Trivandrum',
        'locality' => 'Thiruvananthapuram',
        'region' => 'Kerala',
        'country' => 'India',
    ],

    'map_query' => 'Statue, Thiruvananthapuram, Kerala, India',

    // Please confirm these with the office before launch.
    'hours' => [
        ['days' => 'Monday - Saturday', 'time' => '9:30 AM - 6:00 PM'],
        ['days' => 'Sunday', 'time' => 'Closed'],
    ],

    'whatsapp_channel' => 'https://whatsapp.com/channel/0029VbBhfPx47XeJhhDYV026',

    // Optional: a WhatsApp chat number, digits only with country code (e.g. 917907654764).
    // When set, a "Chat on WhatsApp" button appears on the Contact page.
    'whatsapp_chat' => env('WHATSAPP_CHAT_NUMBER'),

    // Social links appear in the footer only when a URL is set.
    'socials' => [
        'facebook' => env('SOCIAL_FACEBOOK'),
        'instagram' => env('SOCIAL_INSTAGRAM'),
        'youtube' => env('SOCIAL_YOUTUBE'),
        'linkedin' => env('SOCIAL_LINKEDIN'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Real testimonials and success stories
    |--------------------------------------------------------------------------
    | Only add entries with the candidate's written consent. Examples:
    |
    | 'testimonials' => [
    |     ['name' => 'Full Name', 'role' => 'Caregiver, Israel', 'quote' => '...'],
    | ],
    | 'stories' => [
    |     ['country' => 'Israel', 'type' => 'Visa Approval', 'title' => '...',
    |      'image' => 'images/stories/example.jpg', 'caption' => '...'],
    | ],
    */
    'testimonials' => [],
    'stories' => [],

    /*
    |--------------------------------------------------------------------------
    | Our process
    |--------------------------------------------------------------------------
    */
    'process' => [
        [
            'title' => 'Registration',
            'icon' => 'clipboard',
            'text' => 'Tell us about your experience, preferred country and role. We open your candidate file and confirm which current vacancies suit your profile.',
            'points' => ['Share your CV and passport details', 'Discuss suitable vacancies', 'Receive a clear list of next steps'],
        ],
        [
            'title' => 'Document Verification',
            'icon' => 'shield',
            'text' => 'We check your passport, certificates and experience records, and start any attestation, apostille or police clearance work that is needed.',
            'points' => ['Passport validity check', 'Education and experience certificates', 'PCC, attestation and apostille guidance'],
        ],
        [
            'title' => 'Interview',
            'icon' => 'chat',
            'text' => 'Interview guidance and mock sessions help you prepare, followed by the employer interview coordinated through our team.',
            'points' => ['Guidance on common questions', 'English communication practice', 'Employer interview coordination'],
        ],
        [
            'title' => 'Visa Processing',
            'icon' => 'stamp',
            'text' => 'Once selected, we guide you through the visa and work permit requirements for your destination country and coordinate with the employer.',
            'points' => ['Visa requirement guidance', 'Application document preparation', 'Employer and authority coordination'],
        ],
        [
            'title' => 'Travel Assistance',
            'icon' => 'ticket',
            'text' => 'We guide you on ticketing, travel insurance and a pre-departure checklist so you travel prepared.',
            'points' => ['Ticketing guidance', 'Travel insurance guidance', 'Pre-departure briefing'],
        ],
        [
            'title' => 'Departure',
            'icon' => 'plane',
            'text' => 'On the day you fly, we support you with airport departure assistance and a final check of everything you need to carry.',
            'points' => ['Airport departure assistance', 'Final document check', 'Ongoing updates through WhatsApp'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Why choose us
    |--------------------------------------------------------------------------
    */
    'why' => [
        ['icon' => 'user', 'title' => 'Professional Guidance', 'text' => 'A real person guides you from your first enquiry to departure day, so you always know the next step.'],
        ['icon' => 'eye', 'title' => 'Transparent Process', 'text' => 'Every stage, requirement and cost is explained clearly and in advance, with no surprises along the way.'],
        ['icon' => 'briefcase', 'title' => 'Experienced Team', 'text' => 'Our team handles overseas recruitment, visa guidance and candidate support every day.'],
        ['icon' => 'doc', 'title' => 'Documentation Support', 'text' => 'Passports, attestations, apostille, affidavits and certificates are handled under one roof.'],
        ['icon' => 'chat', 'title' => 'Interview Assistance', 'text' => 'Guidance and mock interviews help you walk into the employer interview prepared and confident.'],
        ['icon' => 'shield', 'title' => 'Trusted Recruitment', 'text' => 'We operate as a licensed Recruitment Agency, and our licence number is displayed openly across this site.'],
    ],

    'values' => [
        ['icon' => 'shield', 'title' => 'Integrity', 'text' => 'We say what we can and cannot do, and we never promise guaranteed jobs or earnings.'],
        ['icon' => 'eye', 'title' => 'Transparency', 'text' => 'Candidates know the process, the requirements and the fees before they commit.'],
        ['icon' => 'users', 'title' => 'Care', 'text' => 'Every candidate is moving to a new country. We treat that journey with the seriousness it deserves.'],
        ['icon' => 'award', 'title' => 'Professionalism', 'text' => 'Accurate paperwork, clear communication and timely follow-up on every file.'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Services
    |--------------------------------------------------------------------------
    */
    'services' => [

        'recruitment' => [
            ['icon' => 'globe', 'title' => 'International Job Assistance', 'text' => 'We match your skills and experience with current overseas openings and guide your application.'],
            ['icon' => 'clipboard', 'title' => 'Candidate Registration', 'text' => 'A structured registration so your profile is ready when a suitable vacancy opens.'],
            ['icon' => 'file-text', 'title' => 'CV Preparation', 'text' => 'A clear, employer-ready CV formatted for overseas recruiters.'],
            ['icon' => 'chat', 'title' => 'Interview Guidance', 'text' => 'What employers ask, how to answer, and how to present yourself well.'],
            ['icon' => 'users', 'title' => 'Interview Training', 'text' => 'Mock interviews with feedback, including English communication practice.'],
            ['icon' => 'building', 'title' => 'Employer Coordination', 'text' => 'We liaise with employers and their representatives on your behalf.'],
            ['icon' => 'stamp', 'title' => 'Visa Guidance', 'text' => 'Step-by-step guidance on visa requirements and application documents.'],
            ['icon' => 'ticket', 'title' => 'Travel Assistance', 'text' => 'Guidance on ticketing, insurance and getting ready to travel.'],
            ['icon' => 'plane', 'title' => 'Airport Departure Assistance', 'text' => 'Support on departure day, from documents to check-in readiness.'],
        ],

        'documentation' => [
            ['icon' => 'passport', 'title' => 'Passport Assistance', 'text' => 'Guidance on new applications, renewals and corrections.'],
            ['icon' => 'shield', 'title' => 'Police Clearance Certificate (PCC)', 'text' => 'Help applying for the PCC required by most overseas employers.'],
            ['icon' => 'stamp', 'title' => 'Apostille Services', 'text' => 'Apostille support so your Indian documents are accepted abroad.'],
            ['icon' => 'pen', 'title' => 'Notary Attestation', 'text' => 'Notarisation of documents for official and overseas use.'],
            ['icon' => 'certificate', 'title' => 'Certificate Attestation', 'text' => 'Attestation of certificates through the appropriate authorities.'],
            ['icon' => 'cap', 'title' => 'Educational Certificate Verification', 'text' => 'Support with verification of academic and trade qualifications.'],
            ['icon' => 'baby', 'title' => 'Birth Certificate Assistance', 'text' => 'Help obtaining or correcting birth certificates.'],
            ['icon' => 'heart', 'title' => 'Marriage Certificate Assistance', 'text' => 'Help with marriage certificate registration and copies.'],
            ['icon' => 'pen', 'title' => 'Affidavit Drafting', 'text' => 'Clear, correctly worded affidavits for your application.'],
            ['icon' => 'scale', 'title' => 'Legal Affidavit Services', 'text' => 'Affidavits prepared and processed for legal and official purposes.'],
            ['icon' => 'cap', 'title' => 'SSLC Certificate Assistance', 'text' => 'Help with SSLC duplicates, corrections and verification.'],
            ['icon' => 'id', 'title' => 'Aadhaar Assistance', 'text' => 'Guidance on Aadhaar updates and corrections.'],
            ['icon' => 'card', 'title' => 'PAN Card Assistance', 'text' => 'Support with new PAN applications and corrections.'],
            ['icon' => 'translate', 'title' => 'Document Translation Support', 'text' => 'Translation support for documents required by employers or authorities.'],
            ['icon' => 'umbrella', 'title' => 'Travel Insurance Guidance', 'text' => 'Guidance on choosing travel insurance that meets destination requirements.'],
            ['icon' => 'folder', 'title' => 'General Documentation Assistance', 'text' => 'Help with any other document you need for your overseas move.'],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Destinations
    |--------------------------------------------------------------------------
    */
    'countries' => [
        'israel' => [
            'name' => 'Israel',
            'flag' => "\u{1F1EE}\u{1F1F1}",
            'image' => 'images/scene-israel.svg',
            'headline' => 'Caregiving, skilled trades and general work',
            'text' => 'Israel is one of our core destinations, with openings for caregivers, general workers and skilled tradespeople including CNC and machine operators, welders, electricians, wood carpenters and aluminium fabricators.',
            'tags' => ['Caregiver', 'General Workers', 'CNC Operators', 'Welders', 'Electricians', 'Carpenters', 'Aluminium Fabricators'],
            'note' => 'Good English communication preferred.',
        ],
        'armenia' => [
            'name' => 'Armenia',
            'flag' => "\u{1F1E6}\u{1F1F2}",
            'image' => 'images/scene-armenia.svg',
            'headline' => 'Warehouse and helper roles with TRC assistance',
            'text' => 'Armenia offers warehouse and helper positions with a straightforward entry process. Our team also provides assistance with the Temporary Residence Card (TRC) for placements in Armenia.',
            'tags' => ['Warehouse Jobs', 'Helper Jobs', 'TRC Assistance'],
            'note' => 'TRC assistance available.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Typical documents
    |--------------------------------------------------------------------------
    */
    'documents' => [
        'Passport with sufficient validity remaining',
        'Updated CV / resume',
        'Passport-size photographs',
        'Educational and trade certificates',
        'Experience certificates (where applicable)',
        'Police Clearance Certificate (we can help you apply)',
        'Aadhaar and PAN details',
    ],

    /*
    |--------------------------------------------------------------------------
    | FAQs
    |--------------------------------------------------------------------------
    */
    'faqs' => [
        [
            'q' => 'How do I apply for an overseas job through Sameer Tours & Travels?',
            'a' => 'Open the vacancy you are interested in and use the Apply Now button, or send an enquiry through our Contact page. Our team will contact you to understand your experience, check your documents and explain the next steps.',
        ],
        [
            'q' => 'Is a job guaranteed once I register?',
            'a' => 'No. Registration does not guarantee a job offer, visa approval or specific earnings. Selection depends on the employer, your interview and approval by the relevant authorities. We guide and support you at every stage.',
        ],
        [
            'q' => 'Which documents do I need to get started?',
            'a' => 'Typically a passport with sufficient validity, an updated CV, passport-size photographs and your educational and experience certificates. Requirements vary by role and country, and we will confirm exactly what is needed for your vacancy.',
        ],
        [
            'q' => 'Do I need to speak English?',
            'a' => 'For roles in Israel, good English communication is preferred. Each vacancy lists its language expectations, and our interview training can help you build confidence.',
        ],
        [
            'q' => 'What is a TRC and do you help with it?',
            'a' => 'TRC stands for Temporary Residence Card, the residence permit used for working placements in Armenia. We provide TRC assistance for Armenia placements.',
        ],
        [
            'q' => 'How can I verify your Recruitment Agency licence?',
            'a' => 'Our RA Licence No. 4008/RAJ/PER/1000+/3/6216/2003 is shown on every page. You can also check the status of any recruiting agent on the Government of India eMigrate portal, and we encourage every candidate to do so.',
        ],
        [
            'q' => 'Are there any fees, and will I get a receipt?',
            'a' => 'Any service fees are explained to you before you proceed. Whatever agency you use, always ask for an official receipt for any payment and keep it safely. See our Service & Fee Policy for details.',
        ],
        [
            'q' => 'How do I get notified about new vacancies?',
            'a' => 'Join our WhatsApp Channel. New overseas job updates are posted there first, and you can leave the channel at any time.',
        ],
    ],

    // Shown on legal pages.
    'legal_updated' => 'December 2026',

];
