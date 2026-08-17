<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\City;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEventCrudTest extends TestCase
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
     * Admin dapat melihat daftar event.
     */
    public function test_admin_can_view_events_list(): void
    {
        $event = Event::create([
            'name' => 'Bandung Heritage Run',
            'description' => 'Lari keliling kota tua Bandung.',
            'event_date' => now()->addDays(10),
            'max_quota' => 200,
            'remaining_quota' => 200,
            'city_id' => $this->city->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.events.index'));

        $response->assertOk();
        $response->assertSee('Bandung Heritage Run');
        $response->assertSee('10K');
        $response->assertSee('Bandung');
    }

    /**
     * Admin dapat membuat event baru.
     * Pastikan aturan bisnis: remaining_quota otomatis sama dengan max_quota.
     */
    public function test_admin_can_create_event_with_matching_remaining_quota(): void
    {
        $postData = [
            'name' => 'Jogja Ultra Run',
            'description' => 'Lari melewati pedesaan Yogyakarta.',
            'event_date' => now()->addDays(30)->format('Y-m-d H:i:s'),
            'max_quota' => 350,
            'price' => 150000.00,
            'city_id' => $this->city->id,
            'category_id' => $this->category->id,
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.events.store'), $postData);

        $response->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('events', [
            'name' => 'Jogja Ultra Run',
            'max_quota' => 350,
            'price' => 150000.00,
            'remaining_quota' => 350, // Krusial: harus otomatis terisi 350!
            'city_id' => $this->city->id,
            'category_id' => $this->category->id,
        ]);
    }

    /**
     * Admin dapat mengupdate data event.
     */
    public function test_admin_can_update_event(): void
    {
        $event = Event::create([
            'name' => 'Jakarta Night Run',
            'description' => 'Lari malam hari.',
            'event_date' => now()->addDays(15),
            'max_quota' => 100,
            'remaining_quota' => 100,
            'price' => 100000.00,
            'city_id' => $this->city->id,
            'category_id' => $this->category->id,
        ]);

        $putData = [
            'name' => 'Jakarta Night Run (Updated Name)',
            'description' => 'Deskripsi baru.',
            'event_date' => now()->addDays(16)->format('Y-m-d H:i:s'),
            'max_quota' => 120,
            'remaining_quota' => 90, // sisa kuota berubah karena pendaftaran
            'price' => 120000.00,
            'city_id' => $this->city->id,
            'category_id' => $this->category->id,
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.events.update', $event), $putData);

        $response->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'name' => 'Jakarta Night Run (Updated Name)',
            'max_quota' => 120,
            'remaining_quota' => 90,
            'price' => 120000.00,
        ]);
    }

    /**
     * Admin dapat menghapus event.
     */
    public function test_admin_can_delete_event(): void
    {
        $event = Event::create([
            'name' => 'Event To Delete',
            'description' => 'Akan segera dihapus.',
            'event_date' => now()->addDays(5),
            'max_quota' => 50,
            'remaining_quota' => 50,
            'city_id' => $this->city->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.events.destroy', $event));

        $response->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
        ]);
    }
}
