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
                'phone' => '(614) 555-0195',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@levelcraftdrywall.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-0195',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@levelcraftdrywall.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-0195',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Levelcraft Drywall',
            'company_phone' => '(614) 555-0195',
            'company_email' => 'hello@levelcraftdrywall.example',
            'whatsapp' => '16145550195',
            'service_area' => 'Columbus, Dublin, Westerville, Grove City & central Ohio',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Hang Crew Day', 'sku' => 'DW-HANG', 'category' => 'service', 'unit_cost' => 380, 'unit_price' => 1400, 'stock_qty' => 999],
            ['name' => 'Tape & Finish Day', 'sku' => 'DW-TAPE', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1650, 'stock_qty' => 999],
            ['name' => 'Level 5 Skim Day', 'sku' => 'DW-L5', 'category' => 'service', 'unit_cost' => 480, 'unit_price' => 2100, 'stock_qty' => 999],
            ['name' => '4x8 Drywall Sheet Pack', 'sku' => 'SUP-SHT', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Joint Compound Bucket', 'sku' => 'SUP-MUD', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 0, 'stock_qty' => 90],
            ['name' => 'Corner Bead Bundle', 'sku' => 'SUP-BEAD', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Sanding Station (day)', 'sku' => 'EQ-SAND', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 12],
            ['name' => 'Punch Repair Visit', 'sku' => 'DW-PNCH', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 280, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ethan Cole', 'email' => 'ethan@example.com', 'phone' => '(614) 555-3301', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '100 E Broad St'],
            ['name' => 'Sofia Reyes', 'email' => 'sofia@sciotobuilds.com', 'phone' => '(614) 555-3310', 'company' => 'Scioto Builds', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '5500 Frantz Rd'],
            ['name' => 'Noah Blake', 'email' => 'ops@westervillepm.com', 'phone' => '(614) 555-3399', 'company' => 'Westerville PM', 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43081', 'address' => '21 S State St'],
            ['name' => 'Grace Kim', 'email' => 'grace.kim@example.com', 'phone' => '(614) 555-3188', 'company' => null, 'city' => 'Grove City', 'state' => 'OH', 'zip' => '43123', 'address' => '3000 Broadway'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@oakandpine.org', 'phone' => '(614) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43212', 'address' => '1400 W 5th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Basement finish — hang + tape', 'service_type' => 'hang', 'status' => 'scheduled', 'sq_ft' => 1800, 'quoted_amount' => 6400],
            ['customer' => 1, 'title' => 'Level 5 living room skim', 'service_type' => 'level5', 'status' => 'in_progress', 'sq_ft' => 900, 'quoted_amount' => 4200],
            ['customer' => 2, 'title' => 'Texture match — hallway repair', 'service_type' => 'texture', 'status' => 'quoted', 'sq_ft' => 120, 'quoted_amount' => 680],
            ['customer' => 3, 'title' => 'Water damage board replace', 'service_type' => 'replace', 'status' => 'completed', 'sq_ft' => 240, 'quoted_amount' => 2100, 'final_amount' => 2050],
            ['customer' => 4, 'title' => 'Punch list — Scioto Builds', 'service_type' => 'punch', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 980, 'final_amount' => 960],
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
                    'notes' => 'Seeded demo job for Levelcraft ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2) : 0,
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
            ['title' => 'Hang start — Cole basement'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'hang',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Level 5 light check — Scioto Builds'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'level5',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When Level 5 Is Worth the Extra Mud Day',
                'excerpt' => 'Gloss paint and grazing light expose everything.',
                'cover' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Levelcraft scopes Level 5 when windows throw hard light across walls — so paint day is not a reveal of ridges.",
            ],
            [
                'title' => 'Texture Matching After a Small Cut-Out',
                'excerpt' => 'Islands of orange peel read from across the room.',
                'cover' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80',
                'body' => "We sample existing texture and feather repairs so patches disappear under primer.",
            ],
            [
                'title' => 'Sequencing Hang, Tape, and Paint for Remodels',
                'excerpt' => 'Dry times beat wishful schedules.',
                'cover' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Mud coats need windows. Our ERP tracks them so painters are not scheduled into wet joints.",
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
            ['category' => 'issues', 'title' => 'Joints telegraph through paint', 'body' => "1. Check sheen and lighting.
2. Re-skim problem areas.
3. Sand under work lights.
4. Prime before recoat."],
            ['category' => 'issues', 'title' => 'Nail pops after HVAC season', 'body' => "Reset fasteners into framing, mud, and blend. Note seasonal movement on the job record."],
            ['category' => 'guides', 'title' => 'GC checklist before hang day', 'body' => "1. Framing inspected.
2. MEP rough complete.
3. Access clear.
4. Paint sheen known for finish level."],
            ['category' => 'guides', 'title' => 'From hang to paint-ready', 'body' => "Hang.
Tape.
Coat sequence.
Sand.
Light check.
Prime handoff."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a finish job.
3. Schedule hang/tape days.
4. Track sheets and mud.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Sheet stock zero but truck has board', 'body' => "Adjust inventory after delivery. Return unused sheets from completed rooms. Link packs to open jobs."],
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
