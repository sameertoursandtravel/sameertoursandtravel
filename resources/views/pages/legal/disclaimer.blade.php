@php $site = config('site'); @endphp
<x-layouts.app title="Disclaimer" description="Important disclaimer about overseas job vacancies and recruitment outcomes.">
    <x-page-hero eyebrow="Legal" title="Disclaimer" lead="Last updated {{ $site['legal_updated'] }}" />
    <section class="section bg-white">
        <div class="wrap max-w-3xl">
            <div class="prose-legal">

<p>Information on this website is provided in good faith for general guidance.</p>
<ul>
<li>Registration with {{ $site["name"] }} does not guarantee a job, interview, visa or travel date.</li>
<li>Vacancies are subject to employer requirements, selection, interview and visa approval, and may close at any time.</li>
<li>Salary, benefits and working conditions are set by the employer and confirmed in the employment contract.</li>
<li>Immigration and labour rules change. Always confirm current requirements with the official authorities.</li>
<li>Our images are illustrations and do not depict specific employers or candidates.</li>
</ul>
<p><strong>Stay safe:</strong> verify any recruiting agent on the Government of India eMigrate portal, never pay without an official receipt, and be cautious of guaranteed-job promises. Our RA Licence No. is {{ $site["ra_licence"] }}.</p>
            </div>
        </div>
    </section>
</x-layouts.app>
