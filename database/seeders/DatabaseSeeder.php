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
                'phone' => '(503) 555-0442',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@glyphmesa.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0442',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@glyphmesa.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0442',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Glyphmesa Studio',
            'company_phone' => '(503) 555-0442',
            'company_email' => 'hello@glyphmesa.example',
            'whatsapp' => '15035550442',
            'service_area' => 'Portland, Beaverton, Lake Oswego, Gresham & metro Portland',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Identity Sprint', 'sku' => 'GM-ID', 'category' => 'service', 'unit_cost' => 1400, 'unit_price' => 7200, 'stock_qty' => 999],
            ['name' => 'Packaging Project', 'sku' => 'GM-PKG', 'category' => 'service', 'unit_cost' => 1100, 'unit_price' => 5800, 'stock_qty' => 999],
            ['name' => 'Print Collateral Set', 'sku' => 'GM-PRT', 'category' => 'service', 'unit_cost' => 480, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Illustration System', 'sku' => 'GM-ILL', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 4500, 'stock_qty' => 999],
            ['name' => 'Design Retainer Hour', 'sku' => 'GM-RET', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 135, 'stock_qty' => 999],
            ['name' => 'Paper Spec Sample Lot', 'sku' => 'SUP-PAP', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Font License Credit', 'sku' => 'SUP-FNT', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Press Check Day', 'sku' => 'GM-PRESS', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 650, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Brooks', 'email' => 'maya@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '500 NW 23rd Ave'],
            ['name' => 'Owen Hart', 'email' => 'owen@cascadebrew.example', 'phone' => '(503) 555-3310', 'company' => 'Cascade Brew Co', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '800 SE Hawthorne'],
            ['name' => 'Lina Park', 'email' => 'ops@beavertongoods.example', 'phone' => '(503) 555-3399', 'company' => 'Beaverton Goods', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4755 SW Griffith'],
            ['name' => 'Chris Ng', 'email' => 'chris.ng@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Avenue'],
            ['name' => 'Tara Mills', 'email' => 'tara@eastsideevents.example', 'phone' => '(503) 555-3177', 'company' => 'Eastside Events', 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '200 NE Division'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Identity system — Brooks', 'service_type' => 'identity', 'status' => 'scheduled', 'sq_ft' => 24, 'quoted_amount' => 7200],
            ['customer' => 1, 'title' => 'Packaging — Cascade Brew', 'service_type' => 'packaging', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 5800],
            ['customer' => 2, 'title' => 'Collateral — Beaverton Goods', 'service_type' => 'print', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 2400],
            ['customer' => 3, 'title' => 'Illustration system — Ng', 'service_type' => 'illustration', 'status' => 'completed', 'sq_ft' => 18, 'quoted_amount' => 4500, 'final_amount' => 4400],
            ['customer' => 4, 'title' => 'Retainer — Eastside Events', 'service_type' => 'retainer', 'status' => 'invoiced', 'sq_ft' => 20, 'quoted_amount' => 2700, 'final_amount' => 2700],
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
                    'notes' => 'Seeded demo job for Glyphmesa ERP.',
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
            ['title' => 'Brief kickoff — Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'kickoff',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Press check — Cascade Brew'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'press',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Identity Kits Printers Can Open Without Panic',
                'excerpt' => 'RGB logos are not a handoff.',
                'cover' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Glyphmesa ships CMYK/spot guidance and file trees so production is not archaeology.",
            ],
            [
                'title' => 'Packaging That Survives the Shelf and the Spec',
                'excerpt' => 'Pretty mockups fail at the dieline.',
                'cover' => 'https://images.unsplash.com/photo-1626785774573-4b7993143493?auto=format&fit=crop&w=1200&q=80',
                'body' => "We design with substrates and folds in the brief, not after the concept is locked.",
            ],
            [
                'title' => 'Revision Caps Keep Design Relationships Healthy',
                'excerpt' => 'Endless rounds are a process failure.',
                'cover' => 'https://images.unsplash.com/photo-1572044162444-ad60f128bdea?auto=format&fit=crop&w=1200&q=80',
                'body' => "Jobs track round counts so feedback stays decisive.",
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
            ['category' => 'issues', 'title' => 'Printer rejected RGB files', 'body' => "Export correct profiles from the job kit. Confirm bleed. Re-send with checklist."],
            ['category' => 'issues', 'title' => 'Logo looks wrong on dark packaging', 'body' => "Use reverse lockups from the identity kit. Adjust contrast tokens."],
            ['category' => 'guides', 'title' => 'Prep for an identity kickoff', 'body' => "1. Share audience notes.
2. Collect competitor samples.
3. List must-use and never-use.
4. Confirm decision makers."],
            ['category' => 'guides', 'title' => 'From moodboard to press check', 'body' => "Brief.
Concepts.
Refinement.
Production files.
Press check.
Archive."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a design brief.
3. Schedule kickoffs.
4. Track asset kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: briefs, inventory, invoices, scheduling.
Staff: production notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Font license credits show zero', 'body' => "Confirm open briefs holding licenses. Restock credits. Adjust stock after purchase."],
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
