<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isProduction()) {
            User::firstOrCreate(
                ['email' => 'admin@bobayam.id'],
                [
                    'name' => 'Admin Bobayam',
                    'password' => Hash::make((string) env('SEED_ADMIN_PASSWORD', Str::random(24))),
                ],
            );
        }

        $menus = [
            [
                'name' => 'Bobayam Original Keju',
                'badge' => 'Best Seller',
                'price' => 18000,
                'description' => 'bola - bola ayam gurih dengan balutan tepung renyah dan isian keju lumer klasik.',
                'portion' => 'Isi 6 pcs',
            ],
            [
                'name' => 'Bobayam Double Mozza',
                'badge' => 'Ekstra Lumer',
                'price' => 22000,
                'description' => 'Porsi keju mozzarella dua kali lebih melimpah dengan sensasi tarikan keju panjang.',
                'portion' => 'Isi 6 pcs',
            ],
            [
                'name' => 'Bobayam Pedas Lava',
                'badge' => 'Favorit Pedas',
                'price' => 20000,
                'description' => 'Perpaduan daging ayam berbumbu pedas nendang dan keju lumer yang creamy.',
                'portion' => 'Isi 6 pcs',
            ],
            [
                'name' => 'Bobayam Party Box',
                'badge' => 'Hemat Ramean',
                'price' => 45000,
                'description' => 'Paket spesial isi campur varian Original, Mozza, dan Pedas Lava plus saus pilihan.',
                'portion' => 'Isi 16 pcs',
            ],
        ];

        foreach ($menus as $index => $menu) {
            Menu::updateOrCreate(
                ['name' => $menu['name']],
                $menu + ['sort_order' => $index + 1, 'is_active' => true],
            );
        }

        $testimonials = [
            [
                'name' => 'Rina Kartika',
                'role' => 'Mahasiswi',
                'quote' => 'Luarnya renyah banget, pas digigit kejunya langsung lumer di mulut. Bobayam wajib jadi camilan tiap nugas!',
            ],
            [
                'name' => 'Dimas Pratama',
                'role' => 'Pekerja Kantoran',
                'quote' => 'Varian Double Mozza dan Pedas Lava juara sih. Rasanya gurih daging ayamnya berasa, nggak cuma tepung.',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'role' => 'Ibu Rumah Tangga',
                'quote' => 'Anak-anak suka banget sama Bobayam. Praktis juga kalau beli yang Party Box buat kumpul keluarga di akhir pekan.',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial + ['rating' => 5, 'is_published' => true],
            );
        }

        Setting::put('contact_whatsapp', '+62 812-3456-7890');
        Setting::put('contact_instagram', '@bobayam.id');
        Setting::put('contact_email', 'hello@bobayam.id');

        if (Order::count() === 0) {
            Order::create([
                'customer_name' => 'Andi Saputra',
                'phone' => '0812-3456-7890',
                'address' => 'Jl. Melati No. 12, Jakarta Selatan',
                'items' => '2x Bobayam Original Keju, 1x Double Mozza',
                'total' => 58000,
                'status' => 'diproses',
                'note' => 'Saus keju dipisah.',
            ]);

            Order::create([
                'customer_name' => 'Maya Anggraini',
                'phone' => '0857-1122-3344',
                'address' => 'Ambil sendiri di outlet',
                'items' => '1x Bobayam Party Box',
                'total' => 45000,
                'status' => 'baru',
                'note' => 'Ambil jam 17.00.',
            ]);
        }
    }
}
