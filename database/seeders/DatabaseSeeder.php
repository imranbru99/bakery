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
                'phone' => '(615) 555-0338',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ovenlanebakery.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0338',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ovens@ovenlanebakery.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0338',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ovenlane Bakery',
            'company_phone' => '(615) 555-0338',
            'company_email' => 'hello@ovenlanebakery.example',
            'whatsapp' => '16155550338',
            'service_area' => 'Nashville, 12South, Green Hills, Downtown & central wholesale accounts',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Butter Croissant', 'sku' => 'OL-CROIS', 'category' => 'retail', 'unit_cost' => 1, 'unit_price' => 4, 'stock_qty' => 120],
            ['name' => 'Country Loaf', 'sku' => 'OL-LOAF', 'category' => 'retail', 'unit_cost' => 2, 'unit_price' => 9, 'stock_qty' => 60],
            ['name' => 'Celebration Cake (8")', 'sku' => 'OL-CAKE-8', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 85, 'stock_qty' => 25],
            ['name' => 'Cookie Box (dozen)', 'sku' => 'OL-COOK-12', 'category' => 'retail', 'unit_cost' => 6, 'unit_price' => 22, 'stock_qty' => 40],
            ['name' => 'Wholesale Pastry Tray', 'sku' => 'OL-TRAY', 'category' => 'wholesale', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 35],
            ['name' => 'Dessert Bar Package', 'sku' => 'OL-DESERT', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 380, 'stock_qty' => 10],
            ['name' => 'Kouign-Amann', 'sku' => 'OL-KA', 'category' => 'retail', 'unit_cost' => 1, 'unit_price' => 5, 'stock_qty' => 80],
            ['name' => 'Seasonal Danish', 'sku' => 'OL-DAN', 'category' => 'retail', 'unit_cost' => 1, 'unit_price' => 4, 'stock_qty' => 90],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Reed', 'email' => 'hannah@12south.example', 'phone' => '(615) 555-7701', 'company' => '12South Events', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '1400 12th Ave S'],
            ['name' => 'Jake Morrow', 'email' => 'jake.morrow@example.com', 'phone' => '(615) 555-7710', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37215', 'address' => '4000 Hillsboro Pike'],
            ['name' => 'Elena Soto', 'email' => 'elena@gulchcafe.example', 'phone' => '(615) 555-7799', 'company' => 'Gulch Corner Cafe', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '600 11th Ave S'],
            ['name' => 'Ryan Cole', 'email' => 'ryan.cole@example.com', 'phone' => '(615) 555-7188', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37206', 'address' => '1000 Fatherland St'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha@musicrow.example', 'phone' => '(615) 555-7177', 'company' => 'Music Row Offices', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '50 Music Square W'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wedding cake — 12South Events', 'service_type' => 'cake', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Cookie boxes — Morrow', 'service_type' => 'cookies', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 132],
            ['customer' => 2, 'title' => 'Wholesale trays — Gulch Cafe', 'service_type' => 'wholesale', 'status' => 'quoted', 'sq_ft' => 20, 'quoted_amount' => 960],
            ['customer' => 3, 'title' => 'Pastry pickup — Cole', 'service_type' => 'pastry', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 48, 'final_amount' => 48],
            ['customer' => 4, 'title' => 'Dessert bar — Music Row', 'service_type' => 'dessertbar', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 380, 'final_amount' => 380],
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
                    'notes' => 'Seeded demo job for Ovenlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Cake consult — Reed'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wholesale drop — Soto'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(6, 0),
                'ends_at' => now()->addDays(2)->setTime(7, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Laminate Timing Beats Wishful Cases',
                'excerpt' => 'Butter layers need cold time, not hope.',
                'cover' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ovenlane publishes bake windows so morning counts match what left the oven.",
            ],
            [
                'title' => 'Cake Deposits That Protect the Bench',
                'excerpt' => 'Design work starts after the deposit clears.',
                'cover' => 'https://images.unsplash.com/photo-1517433670267-08bbd4be890f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Celebration jobs store flavors, servings, and pickup times managers can audit.",
            ],
            [
                'title' => 'Wholesale Trays With Real Manifests',
                'excerpt' => 'Cafes deserve counts that match the invoice.',
                'cover' => 'https://images.unsplash.com/photo-1486427944299-d1955d23e34d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Trays leave with SKU lists and delivery slots in ERP.",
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
            ['category' => 'issues', 'title' => 'Croissant case empty before noon', 'body' => "1. Check bake schedule.
2. Adjust pars.
3. Offer alternate pastry.
4. Note sellout time for tomorrow's batch."],
            ['category' => 'issues', 'title' => 'Cake pickup no-show', 'body' => "Hold per policy, attempt contact, then release or restock components as written."],
            ['category' => 'guides', 'title' => 'New cake order checklist', 'body' => "1. Confirm date and servings.
2. Capture flavor and allergens.
3. Collect deposit.
4. Schedule bake slot.
5. Confirm pickup."],
            ['category' => 'guides', 'title' => 'From retail regular to wholesale trays', 'body' => "Sample the case.
Agree SKUs.
Set delivery day.
Invoice terms.
Track waste."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create cake or wholesale jobs.
3. Schedule bakes.
4. Track flour and finished goods.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: counter and bakery updates."],
            ['category' => 'troubleshoot', 'title' => 'Flour SKU shows stock but bin is empty', 'body' => "Adjust inventory after receiving. Link recipes to open lots. Recount weekly."],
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
