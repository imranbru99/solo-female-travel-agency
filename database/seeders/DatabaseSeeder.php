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
                'phone' => '(512) 555-0984',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@soleviatravel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0984',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@soleviatravel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0984',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Solevia Solo Travel',
            'company_phone' => '(512) 555-0984',
            'company_email' => 'hello@soleviatravel.example',
            'whatsapp' => '15125550984',
            'service_area' => 'Austin, Round Rock, San Marcos & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Solo Travel Brief', 'sku' => 'SV-BRIEF', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Women-Welcoming Lodging Desk', 'sku' => 'SV-LODGE', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Safety-Aware Itinerary', 'sku' => 'SV-ITIN', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 475, 'stock_qty' => 999],
            ['name' => 'Small-Group Meetup Add-On', 'sku' => 'SV-MEET', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Destination Workshop', 'sku' => 'SV-WORK', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Personal Alarm Credit Pack', 'sku' => 'SV-SAFE', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Travel Insurance Desk Fee', 'sku' => 'SV-INS', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'SV-SUP', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 80, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '98 San Jacinto Blvd'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@roundrocksolo.example', 'phone' => '(512) 555-3310', 'company' => 'Round Rock Solo Travel Club', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main St'],
            ['name' => 'Priya Singh', 'email' => 'ops@sanmarcossolo.example', 'phone' => '(512) 555-3399', 'company' => 'San Marcos Solo Collective', 'city' => 'San Marcos', 'state' => 'TX', 'zip' => '78666', 'address' => '202 N LBJ Dr'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1700 S Congress Ave'],
            ['name' => 'Grace Kim', 'email' => 'grace@centraltxsolo.example', 'phone' => '(512) 555-3177', 'company' => 'Central Texas Solo Net', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '5601 Brodie Ln'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Ortiz', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 7, 'quoted_amount' => 145],
            ['customer' => 1, 'title' => 'Lodging - Round Rock Solo', 'service_type' => 'lodging', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 195],
            ['customer' => 2, 'title' => 'Itinerary - San Marcos Solo', 'service_type' => 'itinerary', 'status' => 'quoted', 'sq_ft' => 9, 'quoted_amount' => 475],
            ['customer' => 3, 'title' => 'Workshop - Navarro', 'service_type' => 'workshop', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 125, 'final_amount' => 125],
            ['customer' => 4, 'title' => 'Meetup add-on - Central Texas Solo', 'service_type' => 'meetup', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 255, 'final_amount' => 255],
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
                    'notes' => 'Seeded demo job for Solevia ERP.',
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
            ['title' => 'Brief - Ortiz'],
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
            ['title' => 'Lodging - Round Rock Solo'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'lodging',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Solo Briefs Need Arrival Windows on Day One',
                'excerpt' => 'A vague wishlist creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1513467535987-fd81bc7c7f8d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Solevia keeps lodging notes and hold windows on one Austin board.",
            ],
            [
                'title' => 'Women-Welcoming Lodging Fails Without Neighborhood Notes',
                'excerpt' => 'A star rating is not a safety plan.',
                'cover' => 'https://images.unsplash.com/photo-1589939705384-51874e8e5a93?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lodging jobs attach guidance before the deposit.",
            ],
            [
                'title' => 'Trip-Week Support Should Not Live in DMs Alone',
                'excerpt' => 'Solo travelers need status boards.',
                'cover' => 'https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=1200&q=80',
                'body' => "Support jobs flag urgency and the next callback.",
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
            ['category' => 'issues', 'title' => 'Late-night arrival without lodging transfer noted', 'body' => "Open the brief, attach arrival window, and book a verified transfer."],
            ['category' => 'issues', 'title' => 'Neighborhood guidance missing after itinerary locked', 'body' => "Pull the itinerary job, add lighting and transit notes, then re-share."],
            ['category' => 'guides', 'title' => 'First solo brief checklist', 'body' => "1. List dates and pace.
2. Note arrival and departure windows.
3. Share lodging preferences.
4. Flag safety priorities."],
            ['category' => 'guides', 'title' => 'From brief to boarding', 'body' => "Brief.
Lodging.
Itinerary.
Workshop.
Final docs.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create solo trips.
3. Schedule briefs.
4. Track safety packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Safety pack inventory shows zero mid-season', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
