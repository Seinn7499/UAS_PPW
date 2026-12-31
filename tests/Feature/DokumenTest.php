<?php

use App\Models\User;
use App\Models\Kategori;
use App\Models\Dokumen;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::create([
        'name' => 'Administrator',
        'email' => 'admin@test.com',
        'password' => Hash::make('password123'),
        'role' => 'admin',
    ]);

    $this->pembaca = User::create([
        'name' => 'Pembaca',
        'email' => 'pembaca@test.com',
        'password' => Hash::make('password123'),
        'role' => 'pembaca',
    ]);

    $this->kategori = Kategori::create([
        'nama' => 'Akademik',
    ]);
});

// Admin berhasil login
test('admin berhasil login', function () {
    $response = $this->post('/login', [
        'email' => 'admin@test.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/dokumen');
    $this->assertAuthenticatedAs($this->admin);
});

// Pembaca berhasil login
test('pembaca berhasil login', function () {
    $response = $this->post('/login', [
        'email' => 'pembaca@test.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/dokumen');
    $this->assertAuthenticatedAs($this->pembaca);
});

// Pengguna yang belum login tidak bisa melihat dokumen
test('pengguna belum login diarahkan ke login', function () {
    $response = $this->get('/dokumen');

    $response->assertRedirect('/login');
});

// Pembaca tidak boleh menambah dokumen
test('pembaca tidak bisa menambah dokumen', function () {
    $response = $this->actingAs($this->pembaca)
        ->post('/dokumen', [
            'nomor' => 'DK100',
            'judul' => 'Dokumen Pengujian',
            'kategori_id' => $this->kategori->id,
        ]);

    $response->assertForbidden();
});

// Admin berhasil menambah dokumen
test('admin bisa menambah dokumen', function () {
    $response = $this->actingAs($this->admin)
        ->post('/dokumen', [
            'nomor' => 'DK100',
            'judul' => 'Dokumen Pengujian',
            'kategori_id' => $this->kategori->id,
        ]);

    $response->assertRedirect('/dokumen');

    $this->assertDatabaseHas('dokumens', [
        'nomor' => 'DK100',
        'judul' => 'Dokumen Pengujian',
    ]);
});

// Nomor dokumen tidak boleh duplikat
test('nomor dokumen harus unik', function () {
    Dokumen::create([
        'nomor' => 'DK100',
        'judul' => 'Dokumen Pertama',
        'kategori_id' => $this->kategori->id,
    ]);

    $response = $this->actingAs($this->admin)
        ->post('/dokumen', [
            'nomor' => 'DK100',
            'judul' => 'Dokumen Kedua',
            'kategori_id' => $this->kategori->id,
        ]);

    $response->assertSessionHasErrors('nomor');
});
