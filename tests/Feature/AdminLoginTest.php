<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Tests\TestCase;

uses(RefreshDatabase::class);

pest()->extend(TestCase::class);

describe('Feature - Admin Login', function () {
    it('login admin berhasil', function () {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@whiteswindler.test',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@whiteswindler.test',
            'password' => 'password123',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');
    });

    it('login admin gagal karena role bukan admin', function () {
        User::create([
            'name' => 'User',
            'email' => 'user@whiteswindler.test',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'user@whiteswindler.test',
            'password' => 'password123',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['email']);
    });
});

