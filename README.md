# Sameer Tours & Travels

Laravel 12 + Livewire 3 + Tailwind CSS v4 website for a Kerala overseas recruitment consultancy.
RA Licence No. 4008/RAJ/PER/1000+/3/6216/2003.

## Local setup
```bash
composer install
npm install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm run dev   # and: php artisan serve
```

## Laravel Cloud
Build commands (all three lines enabled):
```bash
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
npm ci --audit false
npm run build
```
Deploy commands:
```bash
php artisan migrate --force
php artisan db:seed --class=VacancySeeder --force
```
Environment variables: `APP_URL=https://sameertoursandtravel.com`, `MAIL_*` (SMTP), `ENQUIRY_RECIPIENT_EMAIL`. Attach a database; add a bucket if resume uploads must persist across deploys.

## Editing content
- Contact details, hours, services, FAQs, process: `config/site.php`
- Vacancies: `database/seeders/VacancySeeder.php` (re-run the seeder to update)
- Real testimonials and stories: `config/site.php` (`testimonials`, `stories`). Nothing is shown until real entries are added.
- Illustrations are regenerated with `python3 tools/generate_assets.py`.

## Before launch
Confirm office hours, review the legal pages with a lawyer, and add real photos/testimonials with consent.
