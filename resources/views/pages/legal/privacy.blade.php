@php $site = config('site'); @endphp
<x-layouts.app title="Privacy Policy" description="How Sameer Tours & Travels collects, uses and protects your personal information.">
    <x-page-hero eyebrow="Legal" title="Privacy Policy" lead="Last updated {{ $site['legal_updated'] }}" />
    <section class="section bg-white">
        <div class="wrap max-w-3xl">
            <div class="prose-legal">

<p>This policy explains how {{ $site["name"] }} ("we", "us") handles personal information collected through this website. Our office is at {{ $site["address"]["line"] }}, {{ $site["address"]["region"] }}. RA Licence No. {{ $site["ra_licence"] }}.</p>
<h2>Information we collect</h2>
<ul>
<li>Details you submit in the enquiry form: name, phone number, email address, preferred country and position, and your message.</li>
<li>A resume or CV if you choose to upload one.</li>
<li>Basic technical data such as IP address and browser type, used for security and to keep the site working.</li>
</ul>
<h2>How we use it</h2>
<ul>
<li>To respond to your enquiry and match you with suitable vacancies.</li>
<li>To share your profile with prospective employers or their representatives, only for roles you have applied for or agreed to.</li>
<li>To prevent spam and abuse of the website.</li>
</ul>
<h2>Sharing</h2>
<p>We do not sell personal information. We share it only with employers, authorities and service providers involved in your application, and where the law requires.</p>
<h2>Retention and security</h2>
<p>We keep enquiries and resumes only as long as needed for recruitment and legal obligations, and use reasonable technical and organisational measures to protect them.</p>
<h2>Cookies</h2>
<p>The site uses essential cookies for sessions and security, and stores your cookie-banner choice in your browser.</p>
<h2>Your choices</h2>
<p>You may ask us to access, correct or delete the information you have given us by writing to <a href="mailto:{{ $site["emails"]["general"] }}">{{ $site["emails"]["general"] }}</a>.</p>
            </div>
        </div>
    </section>
</x-layouts.app>
