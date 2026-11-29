<?php

use App\Models\Menu;
use App\Models\Order;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('menampilkan halaman login yang hanya bisa diakses lewat url', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Masuk Panel Admin');

    $this->get('/')
        ->assertOk()
        ->assertDontSee('href="http://localhost/login"', false);
});

it('mengarahkan tamu dari panel admin ke login', function () {
    $this->get('/admin')->assertRedirect('/login');
    $this->get('/admin/menus')->assertRedirect('/login');
});

it('menolak login dengan password salah', function () {
    $user = User::factory()->create(['password' => 'password']);

    $this->from('/login')
        ->post('/login', ['email' => $user->email, 'password' => 'salah'])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('email');
});

it('admin bisa login dan membuka dashboard', function () {
    $user = User::factory()->create(['password' => 'password']);

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect('/admin');

    $this->actingAs($user)->get('/admin')->assertOk()->assertSee('Dashboard');
    $this->actingAs($user)->get('/admin/profile')->assertOk()->assertSee($user->email);
});

it('admin bisa memperbarui profil dan password', function () {
    $user = User::factory()->create(['password' => 'password']);

    $this->actingAs($user)->put('/admin/profile', [
        'name' => 'Admin Baru',
        'email' => 'admin.baru@bobayam.id',
        'current_password' => 'password',
        'password' => 'passwordbaru',
        'password_confirmation' => 'passwordbaru',
    ])->assertRedirect('/admin/profile');

    $user->refresh();

    expect($user->name)->toBe('Admin Baru')
        ->and($user->email)->toBe('admin.baru@bobayam.id')
        ->and(Hash::check('passwordbaru', $user->password))->toBeTrue();
});

it('admin bisa crud menu beserta upload foto', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)->post('/admin/menus', [
        'name' => 'Menu Uji',
        'badge' => 'Baru',
        'price' => 15000,
        'description' => 'Deskripsi menu uji.',
        'portion' => 'Isi 4 pcs',
        'is_active' => 1,
        'sort_order' => 1,
        'photo' => UploadedFile::fake()->image('menu-uji.jpg'),
    ])->assertRedirect('/admin/menus');

    $menu = Menu::firstOrFail();
    expect($menu->photo_path)->not->toBeNull();
    Storage::disk('public')->assertExists($menu->photo_path);

    $this->actingAs($user)->get("/admin/menus/{$menu->id}/edit")->assertOk()->assertSee('Menu Uji');

    $this->actingAs($user)->put("/admin/menus/{$menu->id}", [
        'name' => 'Menu Uji Revisi',
        'price' => 17000,
        'is_active' => 0,
        'sort_order' => 2,
    ])->assertRedirect('/admin/menus');

    expect($menu->fresh()->name)->toBe('Menu Uji Revisi')
        ->and($menu->fresh()->photo_path)->toBe($menu->photo_path);

    $this->actingAs($user)->delete("/admin/menus/{$menu->id}")->assertRedirect('/admin/menus');

    expect(Menu::count())->toBe(0);
    Storage::disk('public')->assertMissing($menu->photo_path);
});

it('admin bisa crud testimoni dan pesanan', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/admin/testimonials', [
        'name' => 'Pelanggan Uji',
        'role' => 'Tester',
        'quote' => 'Enak banget!',
        'rating' => 4,
        'is_published' => 1,
    ])->assertRedirect('/admin/testimonials');

    $testimonial = Testimonial::firstOrFail();
    expect($testimonial->rating)->toBe(4);

    $this->actingAs($user)->put("/admin/testimonials/{$testimonial->id}", [
        'name' => 'Pelanggan Uji',
        'quote' => 'Makin enak!',
        'rating' => 5,
    ])->assertRedirect('/admin/testimonials');

    $this->actingAs($user)->post('/admin/orders', [
        'customer_name' => 'Pemesan Uji',
        'phone' => '081200000000',
        'items' => '1x Original Keju',
        'total' => 18000,
        'status' => 'baru',
    ])->assertRedirect('/admin/orders');

    $order = Order::firstOrFail();
    expect($order->statusLabel())->toBe('Baru');

    $this->actingAs($user)->put("/admin/orders/{$order->id}", [
        'customer_name' => 'Pemesan Uji',
        'phone' => '081200000000',
        'items' => '1x Original Keju',
        'total' => 18000,
        'status' => 'selesai',
    ])->assertRedirect('/admin/orders');

    expect($order->fresh()->status)->toBe('selesai');

    $this->actingAs($user)->delete("/admin/orders/{$order->id}")->assertRedirect('/admin/orders');
    $this->actingAs($user)->delete("/admin/testimonials/{$testimonial->id}")->assertRedirect('/admin/testimonials');

    expect(Order::count())->toBe(0)->and(Testimonial::count())->toBe(0);
});

it('admin bisa mengubah informasi kontak dan tampil di halaman publik', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->put('/admin/kontak', [
        'contact_whatsapp' => '0812-0000-1111',
        'contact_instagram' => '@bobayam.baru',
        'contact_email' => 'halo@bobayam.id',
    ])->assertRedirect('/admin/kontak');

    expect(Setting::get('contact_whatsapp'))->toBe('0812-0000-1111');

    $this->get('/kontak')->assertOk()->assertSee('0812-0000-1111')->assertSee('halo@bobayam.id');
    $this->get('/')->assertOk()->assertSee('0812-0000-1111');
});

it('halaman publik menampilkan data dari database', function () {
    Menu::create([
        'name' => 'Menu Publik Uji',
        'price' => 19000,
        'description' => 'Deskripsi publik.',
        'portion' => 'Isi 5 pcs',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    Testimonial::create([
        'name' => 'Testi Publik Uji',
        'role' => 'Pelanggan',
        'quote' => 'Mantap!',
        'rating' => 5,
        'is_published' => true,
    ]);

    $this->get('/produk')->assertOk()->assertSee('Menu Publik Uji')->assertSee('Rp 19.000');
    $this->get('/')->assertOk()->assertSee('Menu Publik Uji')->assertSee('Testi Publik Uji');
    $this->get('/testimoni')->assertOk();
    $this->get('/tentang')->assertOk();
    $this->get('/our-team')->assertOk();
});

it('bisa meminta tautan reset password', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->get('/forgot-password')->assertOk()->assertSee('Lupa Password');

    $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();

    Notification::assertSentTo($user, Illuminate\Auth\Notifications\ResetPassword::class);
});

it('bisa mereset password lewat tautan token', function () {
    $user = User::factory()->create(['password' => 'passwordlama']);
    $token = Password::createToken($user);

    $this->get("/reset-password/{$token}?email={$user->email}")->assertOk()->assertSee('Password Baru');

    $this->post('/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => 'passwordbaru',
        'password_confirmation' => 'passwordbaru',
    ])->assertRedirect('/login');

    expect(Hash::check('passwordbaru', $user->fresh()->password))->toBeTrue();
});

it('mencegah stored xss pada konfirmasi hapus pesanan admin', function () {
    $user = User::factory()->create();
    Order::create([
        'customer_name' => "');alert(1);//",
        'phone' => '081234567890',
        'items' => 'Bobayam x1',
        'total' => 18000,
        'cost' => 0,
        'status' => 'baru',
    ]);

    $this->actingAs($user)
        ->get('/admin/orders')
        ->assertOk()
        ->assertSee('data-confirm="Hapus pesanan dari &#039;);alert(1);//?"', false)
        ->assertSee('onsubmit="return confirm(this.dataset.confirm)"', false);
});

it('mewajibkan current_password saat mengubah email admin', function () {
    $user = User::factory()->create(['email' => 'lama@bobayam.id', 'password' => 'password123']);

    $this->actingAs($user)
        ->put('/admin/profile', [
            'name' => $user->name,
            'email' => 'baru@bobayam.id',
        ])
        ->assertSessionHasErrors('current_password');

    expect($user->fresh()->email)->toBe('lama@bobayam.id');
});

it('membatasi percobaan login gagal dengan rate limiter', function () {
    $user = User::factory()->create(['password' => 'rahasia123']);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'salah',
        ])->assertSessionHasErrors('email');
    }

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'rahasia123',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('mengembalikan pesan seragam pada forgot-password untuk mencegah enumerasi email', function () {
    Notification::fake();

    $this->post('/forgot-password', ['email' => 'tidakada@bobayam.id'])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status');
});

it('merotasi remember_token saat reset password', function () {
    $user = User::factory()->create(['password' => 'passwordlama', 'remember_token' => 'token-lama']);
    $token = Password::createToken($user);

    $this->post('/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => 'passwordbaru',
        'password_confirmation' => 'passwordbaru',
    ])->assertRedirect('/login');

    expect($user->fresh()->remember_token)->not->toBe('token-lama');
});

it('mengisi cost 0 secara default saat admin membuat pesanan dengan cost kosong', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/admin/orders', [
            'customer_name' => 'Budi',
            'phone' => '081234567890',
            'items' => 'Bobayam Original x1',
            'total' => 18000,
            'cost' => '',
            'status' => 'baru',
        ])
        ->assertRedirect('/admin/orders');

    $this->assertDatabaseHas('orders', [
        'customer_name' => 'Budi',
        'cost' => 0,
    ]);
});
