<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Buka Profil Gusnan')
            ->assertSee('href="/gusnan"', false)
            ->assertDontSee('Buka CRUD Tugas Kuliah Ananda');
    }

    public function test_gusnan_portfolio_links_to_its_task_crud_project(): void
    {
        $this->get(route('gusnan.index'))
            ->assertOk()
            ->assertSee('id="proyek"', false)
            ->assertSee('CRUD Tugas Gusnan')
            ->assertSee('Buka CRUD Tugas Gusnan')
            ->assertDontSee('Buka CRUD Tugas Ananda')
            ->assertSee(route('ananda.index', ['menu' => 'daftar-tugas']), false);
    }
}
