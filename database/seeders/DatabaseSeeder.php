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
                'phone' => '(503) 555-0312',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@copperfinchcoffee.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0312',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'bar@copperfinchcoffee.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0312',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperfinch Coffee',
            'company_phone' => '(503) 555-0312',
            'company_email' => 'hello@copperfinchcoffee.example',
            'whatsapp' => '15035550312',
            'service_area' => 'Portland, Alberta Arts, NE neighborhoods & Metro wholesale accounts',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Espresso Drink', 'sku' => 'CF-ESP', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 5, 'stock_qty' => 999],
            ['name' => 'Pour-Over', 'sku' => 'CF-PO', 'category' => 'service', 'unit_cost' => 2, 'unit_price' => 6, 'stock_qty' => 999],
            ['name' => '12oz Bag — House Blend', 'sku' => 'CF-BAG-12', 'category' => 'retail', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 120],
            ['name' => '5lb Wholesale Bag', 'sku' => 'CF-WH-5', 'category' => 'wholesale', 'unit_cost' => 28, 'unit_price' => 72, 'stock_qty' => 60],
            ['name' => 'Catering Airpot Kit', 'sku' => 'CF-CAT', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 30],
            ['name' => 'Cupping Ticket', 'sku' => 'CF-CUP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Pastry (retail)', 'sku' => 'CF-PAST', 'category' => 'retail', 'unit_cost' => 1, 'unit_price' => 4, 'stock_qty' => 80],
            ['name' => 'Merch Mug', 'sku' => 'CF-MUG', 'category' => 'retail', 'unit_cost' => 4, 'unit_price' => 22, 'stock_qty' => 50],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lila Nguyen', 'email' => 'lila@albertastudio.example', 'phone' => '(503) 555-6601', 'company' => 'Alberta Studio Collective', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97211', 'address' => '2000 NE Alberta'],
            ['name' => 'Chris Harlan', 'email' => 'chris.harlan@example.com', 'phone' => '(503) 555-6610', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97212', 'address' => '1500 NE 15th'],
            ['name' => 'Maya Ortiz', 'email' => 'maya@pearlcafe.example', 'phone' => '(503) 555-6699', 'company' => 'Pearl Side Cafe', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '400 NW 11th'],
            ['name' => 'Ben Asher', 'email' => 'ben.asher@example.com', 'phone' => '(503) 555-6188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '800 SE Hawthorne'],
            ['name' => 'Zoe Kim', 'email' => 'zoe@officepark.example', 'phone' => '(503) 555-6177', 'company' => 'Lloyd Office Park', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97232', 'address' => '700 NE Multnomah'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wholesale route — Alberta Studio', 'service_type' => 'wholesale', 'status' => 'scheduled', 'sq_ft' => 10, 'quoted_amount' => 720],
            ['customer' => 1, 'title' => 'Cupping seats — Harlan', 'service_type' => 'cupping', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 210],
            ['customer' => 2, 'title' => 'Catering kit — Pearl Side', 'service_type' => 'catering', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 55],
            ['customer' => 3, 'title' => 'Retail bags — Asher', 'service_type' => 'espresso', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 72, 'final_amount' => 72],
            ['customer' => 4, 'title' => 'Office catering — Lloyd', 'service_type' => 'catering', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 165, 'final_amount' => 165],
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
                    'notes' => 'Seeded demo job for Copperfinch ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Wholesale tasting — Nguyen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Cupping workshop — Harlan'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'class',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(19, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Roast Dates Guests Can Read',
                'excerpt' => 'Freshness is a label, not a vibe.',
                'cover' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80',
                'body' => "Copperfinch prints roast windows on bags and cafe lots so baristas are not improvising.",
            ],
            [
                'title' => 'Wholesale Routes Without Ghost Invoices',
                'excerpt' => 'Delivery is not complete until the invoice matches the bags.',
                'cover' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1200&q=80',
                'body' => "Routes store bag counts and terms managers can audit.",
            ],
            [
                'title' => 'Pastry Pars That Survive Peak',
                'excerpt' => 'Morning boards beat afternoon surprise empty cases.',
                'cover' => 'https://images.unsplash.com/photo-1442512595331-e89e73839903?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pars expire daily and feed the next bake call.",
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
            ['category' => 'issues', 'title' => 'Espresso dial drifted mid-shift', 'body' => "1. Check dose and yield notes.
2. Recalibrate grind.
3. Log the change.
4. Taste and confirm before queue builds."],
            ['category' => 'issues', 'title' => 'Wholesale bag short on delivery', 'body' => "Count against the order, update inventory, and issue credit or replacement per account terms."],
            ['category' => 'guides', 'title' => 'New wholesale account checklist', 'body' => "1. Cup samples.
2. Agree bag size.
3. Set delivery day.
4. Issue first invoice.
5. Save contacts."],
            ['category' => 'guides', 'title' => 'From cafe regular to subscription bags', 'body' => "Pick a blend.
Choose pickup cadence.
Pay invoice.
Track roast dates.
Adjust volume."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add accounts.
2. Create wholesale or cafe jobs.
3. Schedule deliveries.
4. Track bean and pastry stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: bar and wholesale updates."],
            ['category' => 'troubleshoot', 'title' => 'Bag SKU shows stock but hopper is empty', 'body' => "Adjust inventory after roasting. Link drinks to open lots. Recount after peak."],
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
