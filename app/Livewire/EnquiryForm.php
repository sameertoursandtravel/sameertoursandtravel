<?php

namespace App\Livewire;

use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use App\Models\Vacancy;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;

class EnquiryForm extends Component
{
    use WithFileUploads;

    public string $full_name = '';

    public string $phone = '';

    public string $email = '';

    public string $country_interested = '';

    public string $position_interested = '';

    public string $message = '';

    /** @var \Livewire\Features\SupportFileUploads\TemporaryUploadedFile|null */
    public $resume = null;

    /** Honeypot: real visitors never fill this in. */
    public string $website = '';

    public ?int $vacancy_id = null;

    public bool $submitted = false;

    public function mount(?int $vacancyId = null): void
    {
        if ($vacancyId && ($vacancy = Vacancy::find($vacancyId))) {
            $this->vacancy_id = $vacancy->id;
            $this->country_interested = $vacancy->country;
            $this->position_interested = $vacancy->title;
        }
    }

    protected function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'country_interested' => ['nullable', 'string', 'max:100'],
            'position_interested' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:2000'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ];
    }

    protected function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number, for example +91 98765 43210.',
            'resume.mimes' => 'Please upload your resume as a PDF or Word document.',
            'resume.max' => 'Your resume must be smaller than 5 MB.',
        ];
    }

    public function submit(): void
    {
        $this->validate();

        // Bots fill hidden fields: pretend success and do nothing.
        if ($this->website !== '') {
            $this->submitted = true;

            return;
        }

        $key = 'enquiry:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('full_name', 'You have sent several enquiries recently. Please try again in a little while, or call us directly.');

            return;
        }

        RateLimiter::hit($key, 3600);

        $disk = config('filesystems.default');
        $path = null;
        $original = null;

        if ($this->resume) {
            $original = $this->resume->getClientOriginalName();
            $path = $this->resume->store('resumes', $disk);
        }

        $enquiry = Enquiry::create([
            'full_name' => $this->full_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'country_interested' => $this->country_interested ?: null,
            'position_interested' => $this->position_interested ?: null,
            'message' => $this->message ?: null,
            'resume_path' => $path,
            'resume_disk' => $path ? $disk : null,
            'resume_original_name' => $original,
            'vacancy_id' => $this->vacancy_id,
        ]);

        // The enquiry is already saved, so a mail problem must never lose it.
        try {
            Mail::to(config('site.enquiry_recipient'))->send(new EnquiryReceived($enquiry));
        } catch (\Throwable $e) {
            Log::error('Enquiry email failed to send.', [
                'enquiry_id' => $enquiry->id,
                'error' => $e->getMessage(),
            ]);
        }

        $this->reset(['full_name', 'phone', 'email', 'country_interested', 'position_interested', 'message', 'resume', 'website']);
        $this->submitted = true;
    }

    public function another(): void
    {
        $this->submitted = false;
    }

    public function render(): View
    {
        return view('livewire.enquiry-form');
    }
}
