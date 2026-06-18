<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(RefreshDatabase::class);

pest()->extend(TestCase::class);

describe('Unit - Submit Cerita Penipuan', function () {
    /** @var \\Illuminate\\Foundation\\Testing\\TestCase $this */

    it('submit cerita gagal karena content kosong', function () {
        $response = $this->post('/stories', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'content' => '',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['content']);
    });
});


