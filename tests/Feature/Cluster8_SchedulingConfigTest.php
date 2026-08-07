<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookItem;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\TransportationVehicle;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Cluster8_SchedulingConfigTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('login_name', 'jetus')->firstOrFail();
    }

    // ---- Course Categories ----

    public function test_course_category_store_works(): void
    {
        $this->actingAs($this->admin);

        $code = 'CC' . substr(uniqid(), -7);

        $response = $this->post('/course-categories', [
            'code_course_category' => $code,
            'desc_course_category' => 'Basic Training Category',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('course_category', [
            'code_course_category' => $code,
        ]);
    }

    // ---- Courses ----

    public function test_course_store_works(): void
    {
        $this->actingAs($this->admin);

        $code = 'CRS' . substr(uniqid(), -7);

        $response = $this->post('/courses', [
            'code_course_h' => $code,
            'desc_course_h' => 'Introduction to Seamanship',
            'std_fee' => 5000,
            'active' => 'Y',
            'on_hold' => 'N',
            'allow_promo' => 'Y',
            'dollar' => 'N',
            'w_sat' => 'N',
            'in_quota' => 'Y',
            'featured' => 'N',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('course_h', [
            'code_course_h' => $code,
            'std_fee' => 5000,
        ]);
    }

    // ---- Transportation Vehicles ----

    public function test_transportation_vehicle_store_without_status_defaults_active(): void
    {
        $this->actingAs($this->admin);

        $plate = 'XYZ' . substr(uniqid(), -6);

        $response = $this->post('/transportation-vehicles', [
            'plate_no' => $plate,
            'vehicle_name' => 'Service Van',
            'model' => 'HiAce',
            'make' => 'Toyota',
            'year' => 2020,
        ]);

        $response->assertRedirect('/transportation-vehicles');
        $this->assertDatabaseHas('transportation_vehicle', [
            'plate_no' => $plate,
            'status' => 'Active',
        ]);
    }

    // ---- Books ----

    public function test_book_store_works(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post('/books', [
            'isbn_no' => '9781234567897',
            'title' => 'Maritime Safety Handbook',
            'author' => 'Capt. Reyes',
            'publisher' => 'Seafarer Press',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('book', [
            'title' => 'Maritime Safety Handbook',
        ]);
    }

    public function test_book_title_accepts_up_to_150_chars(): void
    {
        $this->actingAs($this->admin);

        $title = str_repeat('A', 150);

        $response = $this->post('/books', [
            'title' => $title,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('book', [
            'title' => $title,
        ]);
    }

    public function test_book_copy_can_be_created_and_listed(): void
    {
        $this->actingAs($this->admin);

        $book = Book::create([
            'title' => 'Navigation Basics',
            'author' => 'A. Nav',
            'login_id' => $this->admin->id,
            'last_update' => now(),
        ]);

        $propCode = 'PC-' . substr(uniqid(), -8);

        $response = $this->post("/books/{$book->id}/copies", [
            'prop_code' => $propCode,
            'location' => 'Library Room 2',
            'date_acquired' => '2026-05-01',
            'purchase_price' => 2500,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('book_item', [
            'book_id' => $book->id,
            'prop_code' => $propCode,
        ]);

        $this->get("/books/{$book->id}")->assertOk()->assertSee($propCode);
    }

    public function test_book_copy_can_be_deleted(): void
    {
        $this->actingAs($this->admin);

        $book = Book::create([
            'title' => 'Deck Operations',
            'author' => 'B. Deck',
            'login_id' => $this->admin->id,
            'last_update' => now(),
        ]);

        $copy = BookItem::create([
            'prop_code' => 'PC-' . substr(uniqid(), -8),
            'book_id' => $book->id,
            'location' => 'Archive',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $response = $this->delete("/books/copies/{$copy->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('book_item', ['id' => $copy->id]);
    }

    public function test_book_delete_blocked_when_copies_exist(): void
    {
        $this->actingAs($this->admin);

        $book = Book::create([
            'title' => 'Engine Room Guide',
            'author' => 'C. Eng',
            'login_id' => $this->admin->id,
            'last_update' => now(),
        ]);

        BookItem::create([
            'prop_code' => 'PC-' . substr(uniqid(), -8),
            'book_id' => $book->id,
            'location' => 'Engine Dept',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $response = $this->from('/books')->delete("/books/{$book->id}");

        $response->assertRedirect('/books');
        $this->assertDatabaseHas('book', ['id' => $book->id]);
    }
}
