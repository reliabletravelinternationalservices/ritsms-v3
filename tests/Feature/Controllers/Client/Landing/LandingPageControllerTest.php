<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('client can view the landing page', function () {
    $response = $this->get(route('client.landing'));

    $response
        ->assertOk()
        ->assertInertia(
            fn(Assert $page) => $page
                ->component('client/home/LandingPage')
        );
});
