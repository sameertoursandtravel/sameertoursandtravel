<x-mail::message>
# New website enquiry

**Name:** {{ $enquiry->full_name }}  
**Phone:** {{ $enquiry->phone }}  
**Email:** {{ $enquiry->email }}  
**Country:** {{ $enquiry->country_interested ?: 'Not specified' }}  
**Position:** {{ $enquiry->position_interested ?: 'Not specified' }}  
**Resume:** {{ $enquiry->resume_original_name ?: 'Not attached' }}

@if ($enquiry->message)
**Message**

{{ $enquiry->message }}
@endif

Received {{ $enquiry->created_at?->timezone(config('app.timezone'))->format('j M Y, g:i A') }}. Reply to this email to respond to the candidate directly.
</x-mail::message>
