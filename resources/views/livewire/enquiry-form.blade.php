<div>
    @if ($submitted)
        <div class="rounded-2xl border border-gold-500/40 bg-gold-50 p-8 text-center" role="status">
            <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-navy-900 text-gold-400"><x-icon name="check" class="size-7" stroke="2.2" /></div>
            <h3 class="mt-5 font-display text-[1.4rem] font-bold text-navy-900">Thank you, we have your enquiry</h3>
            <p class="mx-auto mt-2 max-w-md text-[0.93rem] leading-relaxed text-ink-600">Our team will review your details and contact you on the phone number or email you provided. For anything urgent, call {{ config('site.phones.0.display') }}.</p>
            <button type="button" wire:click="another" class="btn btn-outline mt-6">Send another enquiry</button>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5" novalidate>
            {{-- Honeypot --}}
            <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
                <label>Website <input type="text" wire:model="website" tabindex="-1" autocomplete="off"></label>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="full_name" class="field-label">Full name <span class="text-stamp">*</span></label>
                    <input id="full_name" type="text" wire:model="full_name" autocomplete="name" class="field" required>
                    @error('full_name') <p class="mt-1.5 text-[0.8rem] text-stamp">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="field-label">Phone / WhatsApp <span class="text-stamp">*</span></label>
                    <input id="phone" type="tel" wire:model="phone" autocomplete="tel" placeholder="+91 98765 43210" class="field" required>
                    @error('phone') <p class="mt-1.5 text-[0.8rem] text-stamp">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="email" class="field-label">Email <span class="text-stamp">*</span></label>
                <input id="email" type="email" wire:model="email" autocomplete="email" class="field" required>
                @error('email') <p class="mt-1.5 text-[0.8rem] text-stamp">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="country_interested" class="field-label">Preferred country</label>
                    <select id="country_interested" wire:model="country_interested" class="field">
                        <option value="">Select a country</option>
                        @foreach (config('site.countries') as $c)
                            <option value="{{ $c['name'] }}">{{ $c['name'] }}</option>
                        @endforeach
                        <option value="Other">Other / not sure</option>
                    </select>
                </div>
                <div>
                    <label for="position_interested" class="field-label">Position of interest</label>
                    <input id="position_interested" type="text" wire:model="position_interested" placeholder="e.g. Welder" class="field">
                </div>
            </div>

            <div>
                <label for="message" class="field-label">Your message</label>
                <textarea id="message" wire:model="message" rows="4" placeholder="Tell us about your experience and what you are looking for." class="field"></textarea>
                @error('message') <p class="mt-1.5 text-[0.8rem] text-stamp">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="resume" class="field-label">Resume <span class="font-normal text-ink-400">(optional, PDF or Word, max 5 MB)</span></label>
                <input id="resume" type="file" wire:model="resume" accept=".pdf,.doc,.docx" class="field file:mr-4 file:rounded-full file:border-0 file:bg-navy-900 file:px-4 file:py-2 file:text-[0.8rem] file:font-semibold file:text-white">
                <div wire:loading wire:target="resume" class="mt-1.5 text-[0.8rem] text-ink-500">Uploading&hellip;</div>
                @error('resume') <p class="mt-1.5 text-[0.8rem] text-stamp">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <button type="submit" class="btn btn-gold" wire:loading.attr="disabled" wire:target="submit,resume">
                    <span wire:loading.remove wire:target="submit">Send enquiry</span>
                    <span wire:loading wire:target="submit">Sending&hellip;</span>
                </button>
                <p class="text-[0.78rem] leading-snug text-ink-500">By submitting you agree to our <a href="{{ route('privacy') }}" class="underline hover:text-navy-900">Privacy Policy</a>.</p>
            </div>
        </form>
    @endif
</div>
