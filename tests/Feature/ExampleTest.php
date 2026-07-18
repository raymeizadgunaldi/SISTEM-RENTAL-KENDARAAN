<?php

use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $this->seed(SettingSeeder::class);

    $response = $this->get('/login');

    $response->assertStatus(200);
});
