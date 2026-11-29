<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(970) 555-0168',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@trailmarkwildlife.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(970) 555-0168',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@trailmarkwildlife.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(970) 555-0168',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Trailmark Wildlife Control',
            'company_phone' => '(970) 555-0168',
            'company_email' => 'hello@trailmarkwildlife.example',
            'whatsapp' => '19705550168',
            'service_area' => 'Fort Collins, Loveland, Greeley, Windsor & Northern Colorado',
            'tax_rate' => '7.55',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Wildlife Inspection Visit', 'sku' => 'WC-INSP', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Exclusion Device Install', 'sku' => 'WC-EXCL', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Attic Cleanup Half-Day', 'sku' => 'WC-ATTIC', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Vent Screen Kit', 'sku' => 'SUP-VENT', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 60],
            ['name' => 'Chimney Cap Unit', 'sku' => 'SUP-CHIM', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 140, 'stock_qty' => 25],
            ['name' => 'One-Way Door Kit', 'sku' => 'EQ-OWD', 'category' => 'equipment', 'unit_cost' => 28, 'unit_price' => 85, 'stock_qty' => 30],
            ['name' => 'HEPA Vac Day', 'sku' => 'EQ-HEPA', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 12],
            ['name' => 'Board-Up Panel Pack', 'sku' => 'SUP-BU', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 70, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Grace Kim', 'email' => 'grace@example.com', 'phone' => '(970) 555-3301', 'company' => null, 'city' => 'Fort Collins', 'state' => 'CO', 'zip' => '80521', 'address' => '400 W Mountain Ave'],
            ['name' => 'Noah Blake', 'email' => 'noah@frontagerentals.com', 'phone' => '(970) 555-3310', 'company' => 'Frontage Rentals', 'city' => 'Loveland', 'state' => 'CO', 'zip' => '80537', 'address' => '500 E Eisenhower'],
            ['name' => 'Sofia Reyes', 'email' => 'ops@poudrepm.com', 'phone' => '(970) 555-3399', 'company' => 'Poudre PM', 'city' => 'Windsor', 'state' => 'CO', 'zip' => '80550', 'address' => '100 Main St'],
            ['name' => 'Ethan Cole', 'email' => 'ethan.cole@example.com', 'phone' => '(970) 555-3188', 'company' => null, 'city' => 'Greeley', 'state' => 'CO', 'zip' => '80631', 'address' => '900 8th Ave'],
            ['name' => 'Maya Chen', 'email' => 'maya@oakandpine.org', 'phone' => '(970) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Fort Collins', 'state' => 'CO', 'zip' => '80525', 'address' => '2800 E Harmony'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Raccoon exclusion — soffit repair', 'service_type' => 'exclusion', 'status' => 'scheduled', 'sq_ft' => 420, 'quoted_amount' => 1850],
            ['customer' => 1, 'title' => 'Bat colony — attic cleanup', 'service_type' => 'attic', 'status' => 'in_progress', 'sq_ft' => 900, 'quoted_amount' => 4200],
            ['customer' => 2, 'title' => 'Squirrel inspection — duplex', 'service_type' => 'inspect', 'status' => 'quoted', 'sq_ft' => 280, 'quoted_amount' => 165],
            ['customer' => 3, 'title' => 'Chimney + vent proofing', 'service_type' => 'proofing', 'status' => 'completed', 'sq_ft' => 0, 'quoted_amount' => 980, 'final_amount' => 960],
            ['customer' => 4, 'title' => 'Storm opening board-up', 'service_type' => 'board_up', 'status' => 'invoiced', 'sq_ft' => 120, 'quoted_amount' => 540, 'final_amount' => 520],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Trailmark ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.55/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.55/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.55/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Inspection — Kim raccoon'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'inspect',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Device check — Frontage bats'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'monitor',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Trapping Alone Rarely Ends Wildlife Problems',
                'excerpt' => 'Open entry points invite the next animal within days.',
                'cover' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
                'body' => "Trailmark focuses on exclusion and sealing so the structure stops inviting wildlife after the first visit.",
            ],
            [
                'title' => 'Attic Cleanup After Raccoons: What Buyers Ask',
                'excerpt' => 'Photos, insulation decisions, and odor notes matter at closing.',
                'cover' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document contaminated materials and cleanup scopes so listings and insurance files stay clear.",
            ],
            [
                'title' => 'Bat Season Timing on the Front Range',
                'excerpt' => 'Exclusion windows protect pups and keep homeowners compliant with best practice.',
                'cover' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80',
                'body' => "Trailmark schedules bat exclusion with seasonal care and explains monitoring so devices are not removed too early.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Animal returns after trapping', 'body' => "1. Re-inspect entry points at dusk.
2. Install one-way devices if activity persists.
3. Seal after quiet period.
4. Schedule monitoring."],
            ['category' => 'issues', 'title' => 'Odor remains after cleanup', 'body' => "Confirm insulation decisions, check HVAC returns, and re-treat as scoped before closing the job."],
            ['category' => 'guides', 'title' => 'Homeowner prep for attic cleanup', 'body' => "1. Clear attic access.
2. Note HVAC filter locations.
3. Secure pets.
4. Share gate codes with dispatch."],
            ['category' => 'guides', 'title' => 'From inspection to sealed home', 'body' => "Inspect.
Exclude.
Monitor.
Seal.
Sanitize.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a wildlife job.
3. Schedule inspections.
4. Track seal kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Seal kit inventory low mid-week', 'body' => "Check open jobs holding stock. Return unused screens. Reorder chimney caps if under threshold."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
