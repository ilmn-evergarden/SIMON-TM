<?php

use App\Models\User;

test('authenticated routes have cache control headers', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
    $response->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');
    $response->assertHeader('Pragma', 'no-cache');
    $response->assertHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
});
