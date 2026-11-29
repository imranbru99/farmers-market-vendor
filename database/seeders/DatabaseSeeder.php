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
                'phone' => '(608) 555-0125',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cratefold.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(608) 555-0125',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'stall@cratefold.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(608) 555-0125',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cratefold Market',
            'company_phone' => '(608) 555-0125',
            'company_email' => 'hello@cratefold.example',
            'whatsapp' => '16085550125',
            'service_area' => 'Madison, Middleton, Fitchburg & Dane County',
            'tax_rate' => '5.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'CSA Full Share (week)', 'sku' => 'CSA-FULL-1', 'category' => 'finished', 'unit_cost' => 18, 'unit_price' => 38, 'stock_qty' => 60],
            ['name' => 'CSA Half Share (week)', 'sku' => 'CSA-HALF-1', 'category' => 'finished', 'unit_cost' => 12, 'unit_price' => 24, 'stock_qty' => 80],
            ['name' => 'Restaurant Mix Crate', 'sku' => 'WH-MIX-1', 'category' => 'finished', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'Tomato Jar 12oz', 'sku' => 'PRV-TOM-12', 'category' => 'finished', 'unit_cost' => 2.5, 'unit_price' => 8, 'stock_qty' => 120],
            ['name' => 'Produce Bag (retail)', 'sku' => 'PKG-BAG-1', 'category' => 'packaging', 'unit_cost' => 0.15, 'unit_price' => 0, 'stock_qty' => 2000],
            ['name' => 'Canopy Tent Kit', 'sku' => 'EQ-TENT-1', 'category' => 'equipment', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 4],
            ['name' => 'Farm Visit Seat', 'sku' => 'SVC-VIS-1', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 20, 'stock_qty' => 999],
            ['name' => 'Stall Day Setup', 'sku' => 'SVC-STALL-1', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 0, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(608) 555-3301', 'company' => null, 'city' => 'Madison', 'state' => 'WI', 'zip' => '53703', 'address' => '1100 Williamson St'],
            ['name' => 'Luis Ortega', 'email' => 'ops@middletonbistro.example', 'phone' => '(608) 555-3310', 'company' => 'Middleton Bistro', 'city' => 'Middleton', 'state' => 'WI', 'zip' => '53562', 'address' => '7500 University Ave'],
            ['name' => 'Harper Quinn', 'email' => 'harper@fitchburgschool.example', 'phone' => '(608) 555-3399', 'company' => 'Fitchburg School Garden', 'city' => 'Fitchburg', 'state' => 'WI', 'zip' => '53711', 'address' => '5520 Lacy Rd'],
            ['name' => 'Dev Patel', 'email' => 'dev@danekitchen.example', 'phone' => '(608) 555-3188', 'company' => 'Dane Kitchen Collective', 'city' => 'Madison', 'state' => 'WI', 'zip' => '53715', 'address' => '400 W Washington'],
            ['name' => 'Nina Brooks', 'email' => 'nina@example.com', 'phone' => '(608) 555-3177', 'company' => null, 'city' => 'Madison', 'state' => 'WI', 'zip' => '53704', 'address' => '2200 E Washington'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'CSA — Maya Chen', 'service_type' => 'csa', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 456],
            ['customer' => 1, 'title' => 'Wholesale — Middleton Bistro', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 20, 'quoted_amount' => 1100],
            ['customer' => 2, 'title' => 'School visit — Fitchburg', 'service_type' => 'edu', 'status' => 'quoted', 'sq_ft' => 25, 'quoted_amount' => 500],
            ['customer' => 3, 'title' => 'Stall Saturday — Dane Kitchen buy', 'service_type' => 'stall', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 0, 'final_amount' => 0],
            ['customer' => 4, 'title' => 'Preserves batch — Nina', 'service_type' => 'preserves', 'status' => 'invoiced', 'sq_ft' => 48, 'quoted_amount' => 384, 'final_amount' => 384],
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
                    'notes' => 'Seeded demo job for Cratefold ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (5.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2) : 0,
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
            ['title' => 'CSA pickup — Maya'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'csa',
                'starts_at' => now()->addDays(1)->setTime(16, 0),
                'ends_at' => now()->addDays(1)->setTime(17, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Farm visit — Fitchburg School'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'edu',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Pack Saturday Crates',
                'excerpt' => 'Maps beat piles.',
                'cover' => 'https://images.unsplash.com/photo-1592419044706-39796d40f98c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cratefold assigns crop to crate before dawn so the tent stays shoppable.",
            ],
            [
                'title' => 'Reading a CSA Swap Rule',
                'excerpt' => 'Flexibility without chaos.',
                'cover' => 'https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Members see pickup windows and swap limits on the share record.",
            ],
            [
                'title' => 'Wholesale Without Mystery Boxes',
                'excerpt' => 'Chefs need calendars.',
                'cover' => 'https://images.unsplash.com/photo-1461354464878-ad92f492a5a0?auto=format&fit=crop&w=1200&q=80',
                'body' => "We book harvest against menu weeks — not just when the truck is free.",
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
            ['category' => 'issues', 'title' => 'Produce wilted before market open', 'body' => "1. Check cooler logs.
2. Hold sale of affected crates.
3. Adjust load-out timing.
4. Log CAPA."],
            ['category' => 'issues', 'title' => 'CSA member missed pickup window', 'body' => "Offer farm-stand makeup if stock allows; note on member record."],
            ['category' => 'guides', 'title' => 'Prep checklist before market Saturday', 'body' => "1. Confirm harvest list.
2. Pack crates by map.
3. Load tent gear.
4. Print price cards."],
            ['category' => 'guides', 'title' => 'From CSA signup to first box', 'body' => "Waitlist.
Share size.
Pickup window.
First harvest.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add CSA members and restaurant accounts.
2. Create a harvest job.
3. Schedule pickups and visits.
4. Track crates, jars, tent gear.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: harvest jobs, inventory, invoices, scheduling.
Staff: stall notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Crate inventory shows zero mid-market', 'body' => "Return empties from completed jobs. Adjust after physical count. Check open CSA holds."],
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
