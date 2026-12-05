<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_terbuka_walau_database_kosong(): void
    {
        $this->withoutVite();
        $this->get('/')->assertOk();
        $this->get('/materi')->assertOk()->assertSee('Belum ada materi');
        $this->get('/quiz')->assertOk()->assertSee('Belum ada soal aktif');
    }
}
