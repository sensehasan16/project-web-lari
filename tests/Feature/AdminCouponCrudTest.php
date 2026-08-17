<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\City;
use App\Models\Event;
use App\Models\Coupon;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCouponCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private City $city;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan admin
        $this->admin = User::factory()->create();
        $this->admin->role = 'admin';
        $this->admin->save();

        // Siapkan master data kota & kategori
        $this->city = City::create(['name' => 'Bandung']);
        $this->category = Category::create(['name' => '10K']);
    }

    /**
     * Admin dapat melihat daftar kupon.
     */
    public function test_admin_can_view_coupons_list(): void
    {
        $coupon = Coupon::create([
            'code' => 'PROMO10',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.coupons.index'));

        $response->assertOk();
        $response->assertSee('PROMO10');
    }

    /**
     * Admin dapat membuat kupon baru.
     */
    public function test_admin_can_create_coupon(): void
    {
        $postData = [
            'code' => 'SAVE50',
            'discount_type' => 'flat',
            'discount_value' => 50000,
            'is_active' => true,
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.coupons.store'), $postData);

        $response->assertRedirect(route('admin.coupons.index'));

        $this->assertDatabaseHas('coupons', [
            'code' => 'SAVE50',
            'discount_type' => 'flat',
            'discount_value' => 50000,
            'is_active' => true,
        ]);
    }

    /**
     * Admin dapat membuat event baru dan menghubungkan ke kupon.
     */
    public function test_admin_can_create_event_with_coupons(): void
    {
        $coupon = Coupon::create([
            'code' => 'SAVE20',
            'discount_type' => 'flat',
            'discount_value' => 20000,
            'is_active' => true,
        ]);

        $postData = [
            'name' => 'Run for Fun',
            'description' => 'Just for fun',
            'event_date' => now()->addDays(30)->format('Y-m-d H:i:s'),
            'max_quota' => 100,
            'price' => 100000,
            'city_id' => $this->city->id,
            'category_id' => $this->category->id,
            'coupons' => [$coupon->id],
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.events.store'), $postData);

        $response->assertRedirect(route('admin.events.index'));

        $event = Event::where('name', 'Run for Fun')->first();
        $this->assertNotNull($event);
        $this->assertTrue($event->coupons->contains($coupon->id));
    }
}
