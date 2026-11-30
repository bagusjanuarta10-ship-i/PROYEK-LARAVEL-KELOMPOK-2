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

        $response->assertStatus(200);
    }

    public function test_gusnan_portfolio_links_to_ananda_task_crud(): void
    {
        $this->get(route('gusnan.index'))
            ->assertOk()
            ->assertSee('id="proyek"', false)
            ->assertSee('Buka CRUD Tugas Ananda')
            ->assertSee(route('ananda.index', ['menu' => 'daftar-tugas']), false);
    }
}
