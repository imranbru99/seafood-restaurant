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
                'phone' => '(843) 555-0612',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@saltkeel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(843) 555-0612',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'host@saltkeel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(843) 555-0612',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Saltkeel Kitchen',
            'company_phone' => '(843) 555-0612',
            'company_email' => 'hello@saltkeel.example',
            'whatsapp' => '18435550612',
            'service_area' => 'Charleston, Mount Pleasant, Folly Beach & Lowcountry catering',
            'tax_rate' => '9.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Raw Bar Dozen', 'sku' => 'SK-OYST', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 36, 'stock_qty' => 999],
            ['name' => 'Catch Plate', 'sku' => 'SK-CATCH', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 42, 'stock_qty' => 999],
            ['name' => 'Shrimp Boil Ticket', 'sku' => 'SK-BOIL', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 38, 'stock_qty' => 999],
            ['name' => 'Banquet Cover Credit', 'sku' => 'SK-BANQ', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Ice & Cooler Pack', 'sku' => 'SUP-ICE', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'House Cocktail Sauce', 'sku' => 'RTL-SAUCE', 'category' => 'retail', 'unit_cost' => 2, 'unit_price' => 9, 'stock_qty' => 90],
            ['name' => 'Old Bay Retail Tin', 'sku' => 'RTL-SPICE', 'category' => 'retail', 'unit_cost' => 3, 'unit_price' => 11, 'stock_qty' => 70],
            ['name' => 'Raw Bar Knife Kit', 'sku' => 'EQ-KNIFE', 'category' => 'equipment', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 16],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Claire Benton', 'email' => 'claire@example.com', 'phone' => '(843) 555-4501', 'company' => null, 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29401', 'address' => '100 Broad St'],
            ['name' => 'James Okoro', 'email' => 'james@harborweddings.example', 'phone' => '(843) 555-4510', 'company' => 'Harbor Weddings', 'city' => 'Mount Pleasant', 'state' => 'SC', 'zip' => '29464', 'address' => '200 Coleman Blvd'],
            ['name' => 'Nina Walsh', 'email' => 'ops@follyinn.example', 'phone' => '(843) 555-4599', 'company' => 'Folly Inn', 'city' => 'Folly Beach', 'state' => 'SC', 'zip' => '29439', 'address' => '1 Center St'],
            ['name' => 'Omar Diaz', 'email' => 'omar.diaz@example.com', 'phone' => '(843) 555-4288', 'company' => null, 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29403', 'address' => '400 King St'],
            ['name' => 'Sara Kim', 'email' => 'sara@lowcountrylegal.example', 'phone' => '(843) 555-4277', 'company' => 'Lowcountry Legal', 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29401', 'address' => '50 Meeting St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Raw bar table — Benton', 'service_type' => 'raw_bar', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 72],
            ['customer' => 1, 'title' => 'Wedding seafood — Harbor Weddings', 'service_type' => 'catering', 'status' => 'in_progress', 'sq_ft' => 110, 'quoted_amount' => 8800],
            ['customer' => 2, 'title' => 'Inn banquet — Folly Inn', 'service_type' => 'private', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 3200],
            ['customer' => 3, 'title' => 'Shrimp boil — Diaz', 'service_type' => 'shrimp', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 180, 'final_amount' => 180],
            ['customer' => 4, 'title' => 'Office platters — Lowcountry Legal', 'service_type' => 'platters', 'status' => 'invoiced', 'sq_ft' => 18, 'quoted_amount' => 720, 'final_amount' => 720],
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
                    'notes' => 'Seeded demo job for Saltkeel ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2) : 0,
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
            ['title' => 'Wedding tasting — Harbor'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(16, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Private dining — Folly Inn'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(21, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Receiving Notes Beat Mystery Specials',
                'excerpt' => 'Catch of day should mean something landed.',
                'cover' => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1200&q=80',
                'body' => "Saltkeel keeps boat notes on the ticket so the board matches the cooler.",
            ],
            [
                'title' => 'Charleston Heat and Raw Bar Safety',
                'excerpt' => 'Warm nights shrink cold-chain windows.',
                'cover' => 'https://images.unsplash.com/photo-1615141982883-c7ad0e69fd62?auto=format&fit=crop&w=1200&q=80',
                'body' => "We pace shucking and ice plans around how Lowcountry evenings actually feel.",
            ],
            [
                'title' => 'Banquets Without Guesswork Allergen Sheets',
                'excerpt' => 'Private dining needs clarity, not surprises.',
                'cover' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cover counts, shellfish flags, and course timing live on the event ticket.",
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
            ['category' => 'issues', 'title' => 'Oysters unavailable mid-service', 'body' => "Tide and supply shift daily. Ask for the receiving board or a cooked alternative."],
            ['category' => 'issues', 'title' => 'Catering ice melted early', 'body' => "Confirm cooler count on the ticket. Prefer shorter drop windows in summer."],
            ['category' => 'guides', 'title' => 'Prep for a seafood reservation', 'body' => "1. Note shellfish allergies.
2. Ask about catch specials.
3. Confirm party size.
4. Arrive on time for raw bar seats."],
            ['category' => 'guides', 'title' => 'From dock to plate', 'body' => "Receive.
Log.
Prep.
Cook or shuck.
Serve.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add diners/clients.
2. Create a cover or banquet ticket.
3. Schedule private dining.
4. Track seafood stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: covers, inventory, invoices, scheduling.
Staff: ticket notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Shellfish stock shows zero mid-week', 'body' => "Reconcile open banquet tickets holding product. Restock high-use SKUs. Adjust stock_qty after count."],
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
