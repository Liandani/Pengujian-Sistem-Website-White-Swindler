<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(RefreshDatabase::class);

pest()->extend(TestCase::class);

describe('Feature - Search & Submit Story', function () {
    it('Search komik berdasarkan category', function () {
        // Endpoint pencarian konten di repo ini adalah filter category pada /comics?category=...
        /** @var \Illuminate\Testing\TestResponse $response */
        $response = $this->get('/comics?category=General');
        $response->assertStatus(200);
    });

    it('Submit cerita berhasil', function () {
        $response = $this->post('/stories', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'content' => 'Ini contoh cerita penipuan yang valid',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');
    });

    it('Submit cerita gagal karena content kosong', function () {
        $response = $this->post('/stories', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'content' => '',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['content']);
    });
});


