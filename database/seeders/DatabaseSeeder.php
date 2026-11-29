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
                'phone' => '(512) 555-0412',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pawbridge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0412',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tech@pawbridge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0412',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pawbridge Veterinary',
            'company_phone' => '(512) 555-0412',
            'company_email' => 'hello@pawbridge.example',
            'whatsapp' => '15125550412',
            'service_area' => 'Austin, Round Rock, Cedar Park & Travis County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Wellness Exam Fee', 'sku' => 'SVC-WELL-1', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 68, 'stock_qty' => 999],
            ['name' => 'Core Vaccine Bundle (canine)', 'sku' => 'VAC-CORE-D', 'category' => 'pharmacy', 'unit_cost' => 18, 'unit_price' => 72, 'stock_qty' => 80],
            ['name' => 'Dental Cleaning Package', 'sku' => 'SVC-DENT-1', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 485, 'stock_qty' => 999],
            ['name' => 'Spay Package (canine)', 'sku' => 'SVC-SPAY-D', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Heartworm Preventative (6 mo)', 'sku' => 'PHARM-HW-6', 'category' => 'pharmacy', 'unit_cost' => 28, 'unit_price' => 78, 'stock_qty' => 120],
            ['name' => 'Ear Cytology Kit', 'sku' => 'LAB-EAR-1', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 28, 'stock_qty' => 200],
            ['name' => 'Surgical Glove Box', 'sku' => 'SUP-GLV-1', 'category' => 'supplies', 'unit_cost' => 9, 'unit_price' => 0, 'stock_qty' => 45],
            ['name' => 'Recheck Visit', 'sku' => 'SVC-FU-1', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 42, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Ortiz', 'email' => 'lena@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78756', 'address' => '3900 N Lamar'],
            ['name' => 'Chris Nguyen', 'email' => 'chris@roundrockpets.example', 'phone' => '(512) 555-3310', 'company' => null, 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main'],
            ['name' => 'Priya Das', 'email' => 'priya@cedarpark.example', 'phone' => '(512) 555-3399', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '500 N Bell'],
            ['name' => 'Omar Hale', 'email' => 'omar.hale@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S Congress'],
            ['name' => 'Gina Brooks', 'email' => 'gina@southpawrescue.example', 'phone' => '(512) 555-3177', 'company' => 'Southpaw Rescue', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '2200 W Ben White'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wellness + vaccines — Ortiz dog', 'service_type' => 'wellness', 'status' => 'scheduled', 'sq_ft' => 42, 'quoted_amount' => 140],
            ['customer' => 1, 'title' => 'Dental cleaning — Round Rock cat', 'service_type' => 'dental', 'status' => 'in_progress', 'sq_ft' => 11, 'quoted_amount' => 485],
            ['customer' => 2, 'title' => 'Diagnostics — Cedar Park pup', 'service_type' => 'diag', 'status' => 'quoted', 'sq_ft' => 28, 'quoted_amount' => 220],
            ['customer' => 3, 'title' => 'Spay surgery — Hale', 'service_type' => 'surgery', 'status' => 'completed', 'sq_ft' => 35, 'quoted_amount' => 420, 'final_amount' => 420],
            ['customer' => 4, 'title' => 'Rescue recheck batch — Southpaw', 'service_type' => 'followup', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 210, 'final_amount' => 210],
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
                    'notes' => 'Seeded demo job for Pawbridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Wellness — Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'exam',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Dental drop-off — Nguyen'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'surgery',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(8, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Annual Labs Matter Before Dentistry',
                'excerpt' => 'Looks healthy is not lab healthy.',
                'cover' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pawbridge reviews bloodwork before anesthesia so surprises show up on paper, not on the table.",
            ],
            [
                'title' => 'Vaccine Schedules Without Guesswork',
                'excerpt' => 'Core vs lifestyle depends on the pet.',
                'cover' => 'https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log due dates and remind owners before protection lapses.",
            ],
            [
                'title' => 'Surgery Day: What Owners Should Expect',
                'excerpt' => 'Drop-off, updates, discharge.',
                'cover' => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clear blocks keep techs and doctors aligned from induction to go-home instructions.",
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
            ['category' => 'issues', 'title' => 'Vaccine reaction reported after visit', 'body' => "Document symptoms, advise observation thresholds, and create a follow-up appointment on the chart."],
            ['category' => 'issues', 'title' => 'Pharmacy item out of stock at checkout', 'body' => "Offer equivalent SKU, adjust inventory, and note substitution on the invoice."],
            ['category' => 'guides', 'title' => 'Owner checklist before surgery day', 'body' => "Fasting instructions. Drop-off window. Emergency contacts. Confirm meds held."],
            ['category' => 'guides', 'title' => 'From wellness to chronic care', 'body' => "Exam.
Diagnostics.
Plan.
Pharmacy.
Recheck."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients/pets.
2. Create a visit/case.
3. Schedule exams and surgery.
4. Track pharmacy inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: visits, inventory, invoices, scheduling.
Staff: tech notes and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows meds but shelf empty', 'body' => "Run a physical count and adjust stock_qty; check open invoices holding allocations."],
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
