<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Brand;
use App\Models\ZipCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingSpamProtectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Brand::create(['name' => 'Whirlpool']);
        ZipCode::create(['code' => '60089', 'neighborhood' => 'Buffalo Grove', 'is_active' => true]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name'        => 'Jane Doe',
            'brand'       => 'Whirlpool',
            'phone'       => '224-555-0100',
            'service'     => 'Washer Repair',
            'zip_code'    => '60089',
            'message'     => 'Washer will not drain',
            'contact_ref' => '',
            'form_ts'     => encrypt(now()->subSeconds(30)->timestamp),
        ], $overrides);
    }

    public function test_real_person_booking_is_saved(): void
    {
        $this->post('/book-service', $this->payload())
            ->assertRedirect(route('booking'))
            ->assertSessionHas('lead_tracked', true);

        $this->assertSame(1, Booking::count());
    }

    public function test_filled_honeypot_is_dropped_silently(): void
    {
        $this->post('/book-service', $this->payload(['contact_ref' => 'http://spam.example']))
            ->assertRedirect(route('booking'))
            ->assertSessionHas('success')
            ->assertSessionMissing('lead_tracked');

        $this->assertSame(0, Booking::count());
    }

    public function test_missing_or_forged_timestamp_is_dropped(): void
    {
        $this->post('/book-service', $this->payload(['form_ts' => null]));
        $this->post('/book-service', $this->payload(['form_ts' => '12345']));

        $this->assertSame(0, Booking::count());
    }

    public function test_instant_submission_is_dropped(): void
    {
        $this->post('/book-service', $this->payload(['form_ts' => encrypt(now()->timestamp)]));

        $this->assertSame(0, Booking::count());
    }
}
