<?php

namespace Database\Seeders;

use App\Models\Vacancy;
use Illuminate\Database\Seeder;

class VacancySeeder extends Seeder
{
    /**
     * Seeds the current openings. Re-running is safe: rows are matched on slug.
     * To open or close a role later, change its 'status' here (or in tinker)
     * and re-run:  php artisan db:seed --class=VacancySeeder --force
     */
    public function run(): void
    {
        $english = 'Good English communication preferred';

        $israel = [
            [
                'slug' => 'caregiver-israel',
                'reference_code' => 'SMR-ISR-001',
                'title' => 'Caregiver',
                'category' => 'Caregiver',
                'is_featured' => true,
                'summary' => 'Compassionate home-care support for elderly clients, with employer coordination handled by our team.',
                'description' => 'Caregivers support elderly clients with daily living at home, providing dignified personal care, companionship and a safe environment. This is a responsible, people-first role suited to patient and reliable candidates with caregiving or nursing aptitude. Sameer Tours & Travels manages registration, documentation, interview preparation and employer coordination.',
                'responsibilities' => [
                    'Assist clients with personal care, mobility and daily routines',
                    'Prepare meals and support medication reminders as instructed',
                    'Keep the living space clean, safe and comfortable',
                    'Provide companionship and report changes in the client\'s condition to the family or employer',
                ],
                'requirements' => [
                    'Prior caregiving, nursing or home-care experience preferred',
                    'Patience, compassion and physical fitness',
                    'Valid passport with sufficient validity remaining',
                    'Willingness to relocate and work in a home-care setting',
                ],
            ],
            [
                'slug' => 'general-workers-israel',
                'reference_code' => 'SMR-ISR-002',
                'title' => 'General Workers',
                'category' => 'General Worker',
                'is_featured' => true,
                'summary' => 'General duty roles across industrial, packing and support operations for overseas employers.',
                'description' => 'General workers join operational teams handling a range of practical tasks at employer sites. Roles are physical and team-oriented, and suit candidates who are reliable, adaptable and ready to learn on the job. Specific duties and site details are confirmed by the employer during the interview stage.',
                'responsibilities' => [
                    'Carry out assigned site, production or packing tasks',
                    'Follow safety instructions and workplace procedures',
                    'Support supervisors and skilled staff as required',
                    'Maintain punctuality and a clean work area',
                ],
                'requirements' => [
                    'Good physical fitness and a positive work ethic',
                    'Prior manual or factory experience is an advantage',
                    'Valid passport',
                    'Ability to follow workplace instructions; good English communication preferred',
                ],
            ],
            [
                'slug' => 'cnc-machine-operator-israel',
                'reference_code' => 'SMR-ISR-003',
                'title' => 'CNC Machine Operator',
                'category' => 'Skilled Trade',
                'is_featured' => false,
                'summary' => 'Operate and monitor CNC machinery on manufacturing lines for overseas employers.',
                'description' => 'CNC machine operators set up, run and monitor computer-controlled machinery to produce precision components. This role suits candidates with industrial training or hands-on CNC experience who can read technical drawings and maintain quality standards.',
                'responsibilities' => [
                    'Load materials, run programs and monitor CNC machine operation',
                    'Measure finished parts against drawings and tolerances',
                    'Perform routine machine checks and basic maintenance',
                    'Report faults and keep production records',
                ],
                'requirements' => [
                    'ITI / diploma or practical CNC operating experience preferred',
                    'Ability to read technical drawings and use measuring tools',
                    'Attention to detail and safety awareness',
                    $english,
                ],
            ],
            [
                'slug' => 'machine-operator-israel',
                'reference_code' => 'SMR-ISR-004',
                'title' => 'Machine Operator',
                'category' => 'Skilled Trade',
                'is_featured' => false,
                'summary' => 'Production machine operation across manufacturing and processing units.',
                'description' => 'Machine operators run and monitor production machinery in manufacturing and processing environments. Experience on factory lines is preferred, and candidates should be comfortable working in structured shifts with clear quality and safety targets.',
                'responsibilities' => [
                    'Operate production machinery according to instructions',
                    'Monitor output quality and flag defects early',
                    'Carry out routine cleaning and basic upkeep of equipment',
                    'Follow shift schedules and safety protocols',
                ],
                'requirements' => [
                    'Prior factory or machine-line experience preferred',
                    'Mechanical aptitude and reliability',
                    'Comfortable with shift-based work',
                    $english,
                ],
            ],
            [
                'slug' => 'welder-israel',
                'reference_code' => 'SMR-ISR-005',
                'title' => 'Welder',
                'category' => 'Skilled Trade',
                'is_featured' => true,
                'summary' => 'Structural and fabrication welding for construction and manufacturing employers.',
                'description' => 'Welders join fabrication and construction teams producing and assembling metal structures. Candidates should hold practical welding experience and be able to work from drawings to required standards. Trade assessments may form part of the employer interview.',
                'responsibilities' => [
                    'Weld metal components using the processes required for the job',
                    'Read drawings and prepare joints and materials',
                    'Inspect welds for quality and rework where necessary',
                    'Maintain welding equipment and follow safety procedures',
                ],
                'requirements' => [
                    'Proven welding experience (Arc / MIG / TIG as applicable)',
                    'ITI or equivalent trade qualification preferred',
                    'Ability to work from drawings',
                    $english,
                ],
            ],
            [
                'slug' => 'electrician-israel',
                'reference_code' => 'SMR-ISR-006',
                'title' => 'Electrician',
                'category' => 'Skilled Trade',
                'is_featured' => false,
                'summary' => 'Industrial and site electrical installation and maintenance for licensed employers.',
                'description' => 'Electricians install, test and maintain electrical systems on industrial and construction sites. Candidates need formal trade training and hands-on experience, with a strong commitment to safe working practice.',
                'responsibilities' => [
                    'Install and maintain wiring, panels and fittings',
                    'Test circuits and diagnose electrical faults',
                    'Work from electrical drawings and specifications',
                    'Follow all site safety and compliance requirements',
                ],
                'requirements' => [
                    'ITI Electrician certificate or equivalent',
                    'Practical site or industrial experience',
                    'Strong safety awareness',
                    $english,
                ],
            ],
            [
                'slug' => 'wood-carpenter-israel',
                'reference_code' => 'SMR-ISR-007',
                'title' => 'Wood Carpenter',
                'category' => 'Skilled Trade',
                'is_featured' => false,
                'summary' => 'Carpentry and formwork across residential and commercial construction projects.',
                'description' => 'Wood carpenters build, install and finish timber structures and formwork on construction sites. Candidates should be confident with hand and power tools and able to work accurately from drawings.',
                'responsibilities' => [
                    'Measure, cut and assemble timber components',
                    'Build and dismantle formwork for concrete work',
                    'Install doors, frames and fixtures as directed',
                    'Maintain tools and keep the work area safe',
                ],
                'requirements' => [
                    'Prior carpentry or formwork experience preferred',
                    'Comfortable with hand and power tools',
                    'Ability to read basic drawings',
                    $english,
                ],
            ],
            [
                'slug' => 'aluminium-fabricator-israel',
                'reference_code' => 'SMR-ISR-008',
                'title' => 'Aluminium Fabricator',
                'category' => 'Skilled Trade',
                'is_featured' => false,
                'summary' => 'Aluminium fabrication and installation for facade, window and interior contractors.',
                'description' => 'Aluminium fabricators cut, assemble and install aluminium frames, windows, doors and partitions. The role combines workshop fabrication with on-site fitting and rewards precision and neat finishing.',
                'responsibilities' => [
                    'Cut, drill and assemble aluminium sections to specification',
                    'Install frames, windows, doors and partitions on site',
                    'Check measurements, alignment and finish quality',
                    'Maintain tools and follow safety procedures',
                ],
                'requirements' => [
                    'Prior aluminium fabrication or fitting experience preferred',
                    'Accuracy with measurements and tools',
                    'Ability to work in a team on site',
                    $english,
                ],
            ],
        ];

        $armenia = [
            [
                'slug' => 'warehouse-jobs-armenia',
                'reference_code' => 'SMR-ARM-001',
                'title' => 'Warehouse Jobs',
                'category' => 'General Worker',
                'is_featured' => true,
                'summary' => 'Loading, sorting and inventory support in warehouses, with TRC assistance available.',
                'description' => 'Warehouse team members receive, sort, store and dispatch goods. The work is practical and shift-based, and suits dependable candidates who are comfortable with physical tasks. Sameer Tours & Travels provides guidance on the Temporary Residence Card (TRC) process for Armenia placements.',
                'responsibilities' => [
                    'Load, unload and arrange goods safely',
                    'Pick, pack and label orders accurately',
                    'Support stock counts and inventory records',
                    'Keep aisles and storage areas tidy and safe',
                ],
                'requirements' => [
                    'Good physical fitness and reliability',
                    'Warehouse or logistics experience is an advantage but not essential',
                    'Valid passport',
                    'Willingness to work in shifts',
                ],
            ],
            [
                'slug' => 'helper-jobs-armenia',
                'reference_code' => 'SMR-ARM-002',
                'title' => 'Helper Jobs',
                'category' => 'General Worker',
                'is_featured' => true,
                'summary' => 'General helper roles supporting production and site teams, with TRC assistance available.',
                'description' => 'Helpers assist skilled staff and supervisors across production and site work. No specialist experience is required, and on-the-job guidance is part of the role. TRC guidance is available for Armenia placements.',
                'responsibilities' => [
                    'Assist supervisors and skilled workers with daily tasks',
                    'Prepare materials, tools and work areas',
                    'Help with loading, cleaning and general site support',
                    'Follow instructions and safety rules at all times',
                ],
                'requirements' => [
                    'Physically fit and willing to learn',
                    'No prior experience required',
                    'Valid passport',
                    'Positive attitude and team spirit',
                ],
            ],
        ];

        $order = 1;

        foreach ($israel as $row) {
            Vacancy::updateOrCreate(
                ['slug' => $row['slug']],
                $row + [
                    'country' => 'Israel',
                    'country_code' => 'IL',
                    'english_level' => $english,
                    'trc_assistance' => false,
                    'status' => 'open',
                    'sort_order' => $order++,
                    'posted_at' => now(),
                ]
            );
        }

        foreach ($armenia as $row) {
            Vacancy::updateOrCreate(
                ['slug' => $row['slug']],
                $row + [
                    'country' => 'Armenia',
                    'country_code' => 'AM',
                    'english_level' => null,
                    'trc_assistance' => true,
                    'status' => 'open',
                    'sort_order' => $order++,
                    'posted_at' => now(),
                ]
            );
        }
    }
}
