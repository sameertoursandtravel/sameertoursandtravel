@php $site = config('site'); @endphp
<x-layouts.app title="Terms & Conditions" description="Terms and conditions for using the Sameer Tours & Travels website and services.">
    <x-page-hero eyebrow="Legal" title="Terms & Conditions" lead="Last updated {{ $site['legal_updated'] }}" />
    <section class="section bg-white">
        <div class="wrap max-w-3xl">
            <div class="prose-legal">

<p>By using this website you agree to these terms.</p>
<h2>Our role</h2>
<p>{{ $site["name"] }} is a licensed recruitment agency (RA Licence No. {{ $site["ra_licence"] }}) that assists candidates with overseas employment. We are not the employer. Selection, offers and employment terms are decided by the employer.</p>
<h2>No guarantee</h2>
<p>We do not guarantee any job, visa, salary or travel outcome. Visas and work permits are decided by the authorities of the destination country.</p>
<h2>Your responsibilities</h2>
<ul>
<li>Provide accurate and genuine information and documents.</li>
<li>Respond to requests from our team in good time.</li>
<li>Follow the laws of India and the destination country.</li>
</ul>
<h2>Vacancies</h2>
<p>Vacancy listings are informational and may change or close without notice.</p>
<h2>Limitation of liability</h2>
<p>To the extent permitted by law, we are not liable for losses arising from employer decisions, visa refusals, delays by authorities or inaccurate documents supplied by the candidate.</p>
<h2>Governing law</h2>
<p>These terms are governed by the laws of India, with courts at Thiruvananthapuram, Kerala having jurisdiction.</p>
<h2>Contact</h2>
<p>Questions about these terms: <a href="mailto:{{ $site["emails"]["general"] }}">{{ $site["emails"]["general"] }}</a>.</p>
            </div>
        </div>
    </section>
</x-layouts.app>
