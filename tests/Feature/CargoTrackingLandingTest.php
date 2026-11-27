<?php

use App\Models\Cargo;

test('the homepage presents the branded cargo tracking landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('CARGO TRACKING SYSTEM')
        ->assertSee('Your cargo,')
        ->assertSee(route('tracking.lookup'), false);
});

test('a visitor can look up a shipment without seeing private contact details', function () {
    $cargo = Cargo::create([
        'tracking_number' => 'TRK-2026-AB12CD',
        'sender_name' => 'Private Sender Name',
        'sender_contact' => '555-0101',
        'receiver_name' => 'Private Receiver Name',
        'receiver_contact' => '555-0102',
        'origin' => 'Manila',
        'destination' => 'Cebu',
        'cargo_type' => 'Parcel',
        'weight' => 3.5,
        'shipping_fee' => 250,
        'status' => 'In Transit',
        'estimated_delivery' => '2026-12-05',
    ]);

    $cargo->histories()->create([
        'status' => 'In Transit',
        'location' => 'Manila Hub',
        'remarks' => 'Internal note not shown to public.',
    ]);

    $this->get(route('tracking.lookup', ['tracking_number' => 'trk-2026-ab12cd']))
        ->assertOk()
        ->assertSee('TRK-2026-AB12CD')
        ->assertSee('In Transit')
        ->assertSee('Manila')
        ->assertSee('Cebu')
        ->assertSee('Manila Hub')
        ->assertDontSee('Private Sender Name')
        ->assertDontSee('Private Receiver Name')
        ->assertDontSee('555-0101')
        ->assertDontSee('Internal note not shown to public.');
});

test('an unknown tracking number shows a helpful message', function () {
    $this->get(route('tracking.lookup', ['tracking_number' => 'TRK-2026-MISSING']))
        ->assertOk()
        ->assertSee('Shipment not found')
        ->assertSee('TRK-2026-MISSING');
});
