<?php

namespace Tests\Feature;

use App\Livewire\EnquiryForm;
use App\Models\Enquiry;
use Database\Seeders\VacancySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        $this->seed(VacancySeeder::class);

        foreach (['home', 'about', 'services', 'vacancies', 'success-stories', 'contact', 'privacy', 'terms', 'disclaimer', 'fees', 'sitemap'] as $name) {
            $this->get(route($name))->assertOk();
        }

        $this->get(route('vacancies.show', 'caregiver-israel'))->assertOk()->assertSee('Caregiver');
        $this->get('/no-such-page')->assertNotFound();
    }

    public function test_enquiry_form_saves_enquiry(): void
    {
        Livewire::test(EnquiryForm::class)
            ->set('full_name', 'Test Candidate')
            ->set('phone', '+91 98765 43210')
            ->set('email', 'test@example.com')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('enquiries', ['email' => 'test@example.com']);
        $this->assertSame(1, Enquiry::count());
    }

    public function test_enquiry_form_validates(): void
    {
        Livewire::test(EnquiryForm::class)->call('submit')->assertHasErrors(['full_name', 'phone', 'email']);
    }
}
