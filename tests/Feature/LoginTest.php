<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginTest extends TestCase
{
    // Test halaman login bisa dibuka
    public function test_halaman_login_tampil()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    // Test login dengan data kosong
    public function test_login_kosong()
    {
        $response = $this->post('/login', [
            'username' => '',
            'password' => ''
        ]);

        $response->assertStatus(302);
    }

    // Test login password salah
    public function test_password_salah()
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'salah'
        ]);

        $response->assertStatus(302);
    }

    // Test username salah
    public function test_username_salah()
    {
        $response = $this->post('/login', [
            'username' => 'user_tidak_ada',
            'password' => '123'
        ]);

        $response->assertStatus(302);
    }

    // Test login berhasil
    public function test_login_berhasil()
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin'
        ]);

        $response->assertStatus(302);
    }
}