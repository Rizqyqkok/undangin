<?php

namespace Database\Seeders;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Media;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Template;
use App\Models\User;
use App\Models\Voucher;
use App\Services\MediaUploader;
use App\Support\TemplateRegistry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------------------------------------------------------------- users
        $admin = User::updateOrCreate(['email' => 'admin@undangin.test'], [
            'name' => 'Admin Undangin',
            'password' => Hash::make('password'),
        ]);
        $admin->forceFill(['role' => User::ROLE_ADMIN, 'email_verified_at' => now()])->save();

        $client = User::updateOrCreate(['email' => 'client@undangin.test'], [
            'name' => 'Rina Ayu',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
        ]);
        $client->forceFill(['role' => User::ROLE_CLIENT, 'email_verified_at' => now()])->save();

        // ---------------------------------------------------------------- templates (from folders)
        app(TemplateRegistry::class)->sync();

        // ---------------------------------------------------------------- plans
        $basic = Plan::updateOrCreate(['slug' => 'basic'], [
            'name' => 'Basic',
            'tagline' => 'Semua yang penting untuk hari bahagia',
            'price' => 99000,
            'duration_days' => 90,
            'features' => ['max_guests' => 300, 'max_photos' => 8, 'music' => true, 'envelope' => false, 'premium_templates' => false, 'remove_branding' => false],
            'sort' => 1,
        ]);
        $premium = Plan::updateOrCreate(['slug' => 'premium'], [
            'name' => 'Premium',
            'tagline' => 'Tanpa batas, semua template & fitur',
            'price' => 199000,
            'duration_days' => 365,
            'features' => ['max_guests' => 5000, 'max_photos' => 30, 'music' => true, 'envelope' => true, 'premium_templates' => true, 'remove_branding' => true],
            'sort' => 2,
        ]);

        Voucher::updateOrCreate(['code' => 'HEMAT20'], ['type' => 'percent', 'value' => 20, 'max_discount' => 50000, 'max_uses' => 100, 'is_active' => true, 'expires_at' => now()->addYear()]);
        Voucher::updateOrCreate(['code' => 'DISKON50K'], ['type' => 'fixed', 'value' => 50000, 'plan_id' => $premium->id, 'max_uses' => 50, 'is_active' => true]);

        // ---------------------------------------------------------------- demo invitation (published, premium)
        $template = Template::where('component', 'sakura')->firstOrFail();
        $data = $template->sample_data;
        $data['events'][0]['date'] = now()->addMonths(2)->startOfWeek()->addDays(6)->toDateString();
        $data['events'][1]['date'] = $data['events'][0]['date'];
        $data['music'] = ['title' => null];

        $demo = Invitation::withTrashed()->where('slug', 'rina-dimas')->first() ?? new Invitation;
        $demo->fill(['template_id' => $template->id, 'title' => 'Rina & Dimas', 'data' => $data, 'slug' => 'rina-dimas']);
        $demo->user()->associate($client);
        $demo->plan()->associate($premium);
        $demo->forceFill([
            'status' => Invitation::STATUS_PUBLISHED,
            'active_until' => now()->addYear(),
            'published_at' => now(),
            'deleted_at' => null,
        ])->save();

        $this->seedDemoImages($demo);

        if ($demo->guests()->doesntExist()) {
            foreach ([
                ['Budi Santoso', '081311112222', 'Keluarga'],
                ['Siti Aminah', '085722223333', 'Teman Kantor'],
                ['Andi Wijaya', '081244445555', 'Teman Kuliah'],
                ['Keluarga Pak RT', null, 'Tetangga'],
            ] as [$name, $phone, $cat]) {
                $demo->guests()->create(['name' => $name, 'phone' => Guest::normalizePhone($phone), 'category' => $cat]);
            }
            $budi = $demo->guests()->where('name', 'Budi Santoso')->first();
            $demo->rsvps()->create(['guest_id' => $budi->id, 'name' => $budi->name, 'attendance' => 'yes', 'pax' => 2]);
            $demo->rsvps()->create(['name' => 'Dewi Lestari', 'attendance' => 'maybe', 'pax' => 0]);
            $demo->wishes()->create(['guest_id' => $budi->id, 'name' => 'Budi Santoso', 'message' => 'Selamat menempuh hidup baru! Semoga sakinah, mawaddah, warahmah.']);
            $demo->wishes()->create(['name' => 'Anisa', 'message' => 'Barakallahu lakuma wa baraka alaikuma 🤍']);
            $demo->forceFill(['views_count' => 42])->save();
        }

        if ($demo->orders()->doesntExist()) {
            $order = new Order([
                'number' => Order::generateNumber(),
                'user_id' => $client->id,
                'invitation_id' => $demo->id,
                'plan_id' => $premium->id,
                'subtotal' => $premium->price,
                'discount' => 0,
                'total' => $premium->price,
                'status' => Order::STATUS_PAID,
                'payment_type' => 'qris',
                'paid_at' => now(),
            ]);
            $order->forceFill(['activated_at' => now()])->save();
        }

        $this->command?->info('Admin:  admin@undangin.test / password  (panel: /admin)');
        $this->command?->info('Client: client@undangin.test / password');
        $this->command?->info('Demo:   '.url('rina-dimas').'?to='.$demo->guests()->first()?->token);
    }

    /** Generates soft gradient placeholder photos (WebP) so the demo looks complete offline. */
    private function seedDemoImages(Invitation $demo): void
    {
        if ($demo->media()->exists()) {
            return;
        }

        $disk = MediaUploader::disk();
        $manager = new ImageManager(new Driver);
        $palettes = [['#f6d9d3', '#c0727f'], ['#fbe9e4', '#e49aa6'], ['#f3e3df', '#8b716c'], ['#fff4ec', '#d9a17f'], ['#efe4f2', '#a07aa8']];

        $make = function (string $collection, int $w, int $h, array $colors, int $sort = 0) use ($demo, $disk, $manager) {
            $img = $manager->create($w, $h)->fill($colors[0]);
            // simple diagonal bands for a photographic-ish placeholder
            for ($i = 0; $i < 6; $i++) {
                $img->drawCircle((int) ($w * (0.15 + $i * 0.15)), (int) ($h * (0.3 + ($i % 3) * 0.2)), function ($c) use ($colors, $w, $i) {
                    $c->radius((int) ($w * (0.12 + ($i % 2) * 0.08)));
                    $c->background($colors[1].'55');
                });
            }
            $id = (string) Str::ulid();
            $base = "invitations/{$demo->id}/{$collection}/{$id}";
            Storage::disk($disk)->put("$base.webp", (string) $img->toWebp(80), 'public');
            Storage::disk($disk)->put("$base-thumb.webp", (string) (clone $img)->scaleDown(640, 640)->toWebp(75), 'public');
            $og = null;
            if (in_array($collection, ['cover', 'gallery'], true)) {
                $og = "$base-og.jpg";
                Storage::disk($disk)->put($og, (string) (clone $img)->cover(1200, 630)->toJpeg(80), 'public');
            }
            $m = new Media([
                'collection' => $collection, 'disk' => $disk, 'path' => "$base.webp", 'thumb_path' => "$base-thumb.webp", 'og_path' => $og,
                'mime' => 'image/webp', 'size' => Storage::disk($disk)->size("$base.webp"), 'width' => $w, 'height' => $h, 'status' => 'ready', 'sort' => $sort,
            ]);
            $m->id = $id;
            $demo->media()->save($m);

            return $m;
        };

        $cover = $make('cover', 1080, 1600, ['#f6d9d3', '#c0727f']);
        foreach ($palettes as $i => $p) {
            $make('gallery', $i % 3 === 0 ? 1600 : 1200, $i % 3 === 0 ? 1000 : 1200, $p, $i + 1);
        }

        $data = $demo->data;
        $data['cover']['media'] = $cover->id;
        $demo->data = $data;
        $demo->save();
    }
}
