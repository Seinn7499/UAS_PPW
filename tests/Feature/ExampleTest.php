<?php

test('halaman utama mengarahkan pengguna ke login', function () {
    $response = $this->get('/');

    $response->assertRedirect('/login');
});