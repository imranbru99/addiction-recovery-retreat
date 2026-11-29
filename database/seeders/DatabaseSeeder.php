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
                'phone' => '(541) 555-3805',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@rivermark.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(541) 555-3805',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'stays@rivermark.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(541) 555-3805',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rivermark Recovery Lodges',
            'company_phone' => '(541) 555-3805',
            'company_email' => 'hello@rivermark.example',
            'whatsapp' => '15415553805',
            'service_area' => 'Bend, Central Oregon & U.S. addiction recovery retreat corridors',
            'tax_rate' => '7.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'RM-BRIEF', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 285, 'stock_qty' => 999],
            ['name' => 'Program Match Desk', 'sku' => 'RM-PROG', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 580, 'stock_qty' => 999],
            ['name' => 'Recovery Calendar', 'sku' => 'RM-CAL', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 245, 'stock_qty' => 999],
            ['name' => 'Sober Kit Routing', 'sku' => 'RM-KIT', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Recovery Lodging Desk', 'sku' => 'RM-LODGE', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 190, 'stock_qty' => 999],
            ['name' => 'Sober Credit Pack', 'sku' => 'RM-SOBER', 'category' => 'supplies', 'unit_cost' => 44, 'unit_price' => 0, 'stock_qty' => 28],
            ['name' => 'Private Host Add-On', 'sku' => 'RM-PRIV', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 290, 'stock_qty' => 999],
            ['name' => 'Stay-Week Support Day', 'sku' => 'RM-SUP', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 130, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(541) 555-3901', 'company' => null, 'city' => 'Bend', 'state' => 'OR', 'zip' => '97702', 'address' => '70 SW Century Dr'],
            ['name' => 'Evan Brooks', 'email' => 'evan@redmondrecover.example', 'phone' => '(541) 555-3910', 'company' => 'Redmond Recover Collective', 'city' => 'Redmond', 'state' => 'OR', 'zip' => '97756', 'address' => '100 SW Cascade Ave'],
            ['name' => 'Maya Quinn', 'email' => 'ops@sistersServe.example', 'phone' => '(541) 555-3999', 'company' => 'Sisters Serve Collective', 'city' => 'Sisters', 'state' => 'OR', 'zip' => '97759', 'address' => '200 E Cascade Ave'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(541) 555-3188', 'company' => null, 'city' => 'Sunriver', 'state' => 'OR', 'zip' => '97707', 'address' => '222 Abbot Dr'],
            ['name' => 'Avery Ng', 'email' => 'avery@rivermarknet.example', 'phone' => '(541) 555-3177', 'company' => 'Rivermark Network', 'city' => 'Bend', 'state' => 'OR', 'zip' => '97701', 'address' => '300 NW Bond St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 285],
            ['customer' => 1, 'title' => 'Program - Redmond Recover', 'service_type' => 'program', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 580],
            ['customer' => 2, 'title' => 'Calendar - Sisters Serve', 'service_type' => 'calendar', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 245],
            ['customer' => 3, 'title' => 'Kit - Park', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 110, 'final_amount' => 110],
            ['customer' => 4, 'title' => 'Lodging - Rivermark Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 190, 'final_amount' => 190],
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
                    'notes' => 'Seeded demo job for Rivermark ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.60/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Program - Redmond Recover'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'program',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Program Windows on Day One',
                'excerpt' => 'A vague circle list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rivermark keeps quiet holds and kit counts on one Bend board.",
            ],
            [
                'title' => 'Recovery Calendars Fail Without Quieter Backups',
                'excerpt' => 'A pin alone is not an addiction recovery plan.',
                'cover' => 'https://images.unsplash.com/photo-1498654200943-275ca7078888?auto=format&fit=crop&w=1200&q=80',
                'body' => "Calendar jobs attach circle notes before arrival locks.",
            ],
            [
                'title' => 'Sober Kits Need Inventory Credits',
                'excerpt' => 'Group chats lose journal counts.',
                'cover' => 'https://images.unsplash.com/photo-1600026453346-a76540c222bc?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per stay.",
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
            ['category' => 'issues', 'title' => 'Program cancelled after lodging days locked', 'body' => "Open the program desk, hold lodging days, then update the stay with alternate circles."],
            ['category' => 'issues', 'title' => 'Sober kit short mid-retreat', 'body' => "Pull the kit board, reissue pack notes, then confirm with the host desk."],
            ['category' => 'guides', 'title' => 'First addiction recovery retreat intake checklist', 'body' => "1. List goals and dates.
2. Note program preferences.
3. Share quiet windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From intake to last steady morning', 'body' => "Intake.
Program match.
Recovery calendar.
Sober kit routing.
Recovery lodging.
Stay-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create recovery stays.
3. Schedule intakes.
4. Track sober kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stays, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-stay', 'body' => "Reconcile issued packs against open stays, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
