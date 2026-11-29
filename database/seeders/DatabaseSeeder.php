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
                'phone' => '(727) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@propforgemarine.com'],
            [
                'name' => 'Elena Vargas',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(727) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shop@propforgemarine.com'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(727) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'PropForge Marine Works',
            'company_phone' => '(727) 555-0194',
            'company_email' => 'hello@propforgemarine.com',
            'whatsapp' => '17275550194',
            'service_area' => 'Clearwater, St. Petersburg & Tampa Bay, FL',
            'tax_rate' => '7.5',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Yamaha Water Pump Kit 60–90hp', 'sku' => 'PF-IMP-Y60', 'category' => 'parts', 'unit_cost' => 48, 'unit_price' => 129, 'stock_qty' => 22],
            ['name' => 'Mercury Lower Unit Seal Kit', 'sku' => 'PF-SEAL-M1', 'category' => 'parts', 'unit_cost' => 36, 'unit_price' => 95, 'stock_qty' => 18],
            ['name' => 'Honda Marine Anode Set', 'sku' => 'PF-ANO-H4', 'category' => 'parts', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 40],
            ['name' => 'Gear Lube Quart (case)', 'sku' => 'PF-OIL-GL', 'category' => 'fluids', 'unit_cost' => 9, 'unit_price' => 18, 'stock_qty' => 120],
            ['name' => 'Thermostat 140°F OEM-spec', 'sku' => 'PF-THM-140', 'category' => 'parts', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 30],
            ['name' => 'AGM Starting Battery 12V', 'sku' => 'PF-BAT-AGM', 'category' => 'electrical', 'unit_cost' => 110, 'unit_price' => 189, 'stock_qty' => 12],
            ['name' => 'Shop Labor Hour', 'sku' => 'PF-LAB-1H', 'category' => 'labor', 'unit_cost' => 0, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Dockside Pickup Fee', 'sku' => 'PF-FEE-PICK', 'category' => 'fee', 'unit_cost' => 0, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ryan Cole', 'email' => 'ryan@example.com', 'phone' => '(727) 555-2201', 'company' => null, 'city' => 'Clearwater', 'state' => 'FL', 'zip' => '33767', 'address' => '300 Causeway Blvd'],
            ['name' => 'Sofia Mendes', 'email' => 'sofia@baylinecharters.com', 'phone' => '(727) 555-2210', 'company' => 'Bayline Charters', 'city' => 'St. Petersburg', 'state' => 'FL', 'zip' => '33701', 'address' => '180 Beach Dr NE'],
            ['name' => 'Omar Patel', 'email' => 'ops@suncoastmarina.com', 'phone' => '(813) 555-2299', 'company' => 'Suncoast Marina', 'city' => 'Tampa', 'state' => 'FL', 'zip' => '33602', 'address' => '401 Channelside Dr'],
            ['name' => 'Hannah Brooks', 'email' => 'hannah.brooks@example.com', 'phone' => '(727) 555-2188', 'company' => null, 'city' => 'Dunedin', 'state' => 'FL', 'zip' => '34698', 'address' => '55 Main St'],
            ['name' => 'Luis Ortega', 'email' => 'luis@gulfskiffclub.org', 'phone' => '(813) 555-2177', 'company' => 'Gulf Skiff Club', 'city' => 'Apollo Beach', 'state' => 'FL', 'zip' => '33572', 'address' => '900 Surfside Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Yamaha 115 — rough idle diagnostics', 'service_type' => 'diagnostics', 'status' => 'scheduled', 'sq_ft' => 115, 'quoted_amount' => 285],
            ['customer' => 1, 'title' => 'Mercury 150 — lower unit reseal', 'service_type' => 'lower_unit', 'status' => 'in_progress', 'sq_ft' => 150, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Fleet winterization — 4 outboards', 'service_type' => 'winterization', 'status' => 'quoted', 'sq_ft' => 90, 'quoted_amount' => 1600],
            ['customer' => 3, 'title' => 'Honda 90 — impeller + thermostat', 'service_type' => 'cooling', 'status' => 'completed', 'sq_ft' => 90, 'quoted_amount' => 420, 'final_amount' => 445],
            ['customer' => 4, 'title' => 'Charging system — stator/regulator', 'service_type' => 'electrical', 'status' => 'invoiced', 'sq_ft' => 115, 'quoted_amount' => 760, 'final_amount' => 740],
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
                    'notes' => 'Seeded demo record for PropForge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.5 / 100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1 + 7.5 / 100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1 + 7.5 / 100), 2) : 0,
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
            ['title' => 'Bay intake — Cole Yamaha 115'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Sea trial — Bayline Mercury 150'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'sea_trial',
                'starts_at' => now()->addDays(5)->setTime(13, 0),
                'ends_at' => now()->addDays(5)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Tampa Bay Outboards Overheat After a Long Sit',
                'excerpt' => 'Chewed impellers and salt-clogged intakes are the usual culprits — here is how PropForge verifies cooling before you burn a weekend.',
                'cover' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1400&q=80',
                'body' => 'A telltale that sputters after storage is rarely “just air.” Impellers harden, intakes pack with barnacle grit, and thermostats stick.

PropForge starts with a telltale flow check, then pulls the pump kit if rubber looks glazed. We also pressure-test for hidden housing cracks before calling the job done.',
            ],
            [
                'title' => 'Lower Unit Seals: Catch the Drip Before Gear Failure',
                'excerpt' => 'Milky gear oil means water intrusion. Ignoring it turns a seal kit into a full gearcase rebuild.',
                'cover' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1400&q=80',
                'body' => 'Check gear oil color every season. Creamy oil or metal glitter means stop running and schedule a pressure test.

We replace seals as a set, verify shift engagement, and leave anode notes so Clearwater salt does not eat the next set early.',
            ],
            [
                'title' => 'Pre-Season Diagnostics Checklist for Weekend Captains',
                'excerpt' => 'Compression, plugs, filters, and battery load tests take an afternoon — and prevent most no-start mornings.',
                'cover' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1400&q=80',
                'body' => 'Before first long run of the season, baseline compression across cylinders, swap tired plugs, and load-test the battery under the blower.

PropForge packages this as a documented tune visit so you know what is healthy versus what needs parts next haul-out.',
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
            ['category' => 'issues', 'title' => 'Outboard overheat alarm at cruise RPM', 'body' => '1. Reduce throttle and verify telltale stream.
2. Check intake for weeds or plastic.
3. Do not keep running if stream is weak — impeller damage escalates fast.
4. Schedule pump kit inspection with PropForge.'],
            ['category' => 'issues', 'title' => 'Milky gear oil after a beach day', 'body' => 'Water intrusion past lower seals. Stop using the motor for long runs. Drain a sample into a clear bottle, photograph it, and book a pressure test before gears pit.'],
            ['category' => 'guides', 'title' => 'How to prep your boat for shop intake', 'body' => 'Note make/model/hours. Photograph existing damage. Leave a spare prop if you have one. Unlock trailer coupler. Tell us about prior DIY electrical work — it changes diagnostic time.'],
            ['category' => 'guides', 'title' => 'Winterization timeline for Florida cold snaps', 'body' => 'Stabilize fuel, fog cylinders, drain where OEM requires, disconnect or tender the battery, and tag the next service due date in the ERP.'],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => 'Login at /admin with admin@example.com / password.
1. Add customers in CRM.
2. Create a Repair Job with engine HP and quote.
3. Schedule intake and sea trials.
4. Convert completed jobs to invoices and record payments.
5. Use AI Studio for blog drafts and troubleshooting.
6. Update Settings for phone, WhatsApp, and tax.'],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => 'Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: bay-facing records and appointment updates.
Assign roles on the Users resource.'],
            ['category' => 'troubleshoot', 'title' => 'Parts backorder delaying a lower unit job', 'body' => 'Check alternate OEM-equivalent seal kits in inventory. Notify the customer with a revised ETA. Log the backorder on job notes and keep the unit tagged so the bay is not double-booked.'],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => 'Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present.'],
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
