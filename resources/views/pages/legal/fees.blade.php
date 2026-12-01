@php $site = config('site'); @endphp
<x-layouts.app title="Service & Fee Policy" description="How service charges and third-party fees work at Sameer Tours & Travels.">
    <x-page-hero eyebrow="Legal" title="Service & Fee Policy" lead="Last updated {{ $site['legal_updated'] }}" />
    <section class="section bg-white">
        <div class="wrap max-w-3xl">
            <div class="prose-legal">

<p>We believe candidates should know what they will pay, and why, before they commit.</p>
<h2>Our principles</h2>
<ul>
<li>Service charges are explained to you in advance, before you are asked to pay.</li>
<li>Every payment is acknowledged with an official receipt. Please keep it.</li>
<li>Charges for government fees, attestation, apostille, translation, courier and travel insurance are paid to third parties and are separate from our service charges.</li>
<li>We never promise a job or visa in exchange for payment.</li>
<li>Recruitment charges are subject to the rules applicable to licensed recruitment agencies in India.</li>
</ul>
<h2>Questions about fees</h2>
<p>Please ask our team for the current schedule applicable to your role and country. Write to <a href="mailto:{{ $site["emails"]["general"] }}">{{ $site["emails"]["general"] }}</a> or call {{ $site["phones"][0]["display"] }}.</p>
            </div>
        </div>
    </section>
</x-layouts.app>
