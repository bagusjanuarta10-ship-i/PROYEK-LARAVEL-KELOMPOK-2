<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnandaCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_list_shows_an_empty_state(): void
    {
        $this->get(route('ananda.index', ['menu' => 'daftar-tugas']))
            ->assertOk()
            ->assertSee('Belum ada tugas')
            ->assertSee('Tambah tugas');
    }

    public function test_sidebar_menu_switches_the_visible_panel(): void
    {
        $this->get(route('ananda.index', ['menu' => 'ringkasan']))
            ->assertOk()
            ->assertSee('Selamat datang, Ananda')
            ->assertSee('aria-current="page"', false);

        $this->get(route('ananda.index', ['menu' => 'daftar-tugas']))
            ->assertOk()
            ->assertSee('Cari tugas atau mata kuliah')
            ->assertDontSee('Selamat datang, Ananda');

        $this->get(route('ananda.index', ['menu' => 'tambah-tugas']))
            ->assertOk()
            ->assertSee('id="create-title"', false)
            ->assertSee('Tambah tugas</h1>', false);

        $this->get(route('ananda.index', ['menu' => 'tenggat']))
            ->assertOk()
            ->assertSee('Jadwal tenggat')
            ->assertDontSee('id="create-title"', false);
    }

    public function test_user_can_create_edit_and_delete_a_task(): void
    {
        $taskData = [
            'judul' => 'Laporan Laravel',
            'mata_kuliah' => 'Pemrograman Web',
            'tenggat' => '2026-12-10',
            'status' => 'Belum dikerjakan',
        ];

        $this->post(route('ananda.store'), $taskData)
            ->assertRedirect(route('ananda.index', ['menu' => 'daftar-tugas']));

        $task = Task::firstOrFail();
        $this->assertDatabaseHas('tasks', [
            'judul' => $taskData['judul'],
            'mata_kuliah' => $taskData['mata_kuliah'],
            'status' => $taskData['status'],
        ]);
        $this->assertSame('2026-12-10', $task->tenggat->format('Y-m-d'));
        $this->get(route('ananda.index', ['menu' => 'daftar-tugas']))
            ->assertOk()
            ->assertSee('Belum dikerjakan')
            ->assertSee('1 tugas');
        $this->get(route('ananda.index', ['menu' => 'daftar-tugas', 'q' => 'Pemrograman']))
            ->assertOk()
            ->assertSee('Laporan Laravel');
        $this->get(route('ananda.index', ['menu' => 'daftar-tugas', 'q' => 'Tidak ditemukan']))
            ->assertOk()
            ->assertSee('Tidak ada tugas yang cocok');
        $this->get(route('ananda.edit', $task))->assertOk()->assertSee('Laporan Laravel');

        $this->put(route('ananda.update', $task), [
            ...$taskData,
            'judul' => 'Laporan CRUD Laravel',
            'status' => 'Sedang dikerjakan',
        ])->assertRedirect(route('ananda.index', ['menu' => 'daftar-tugas']));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'judul' => 'Laporan CRUD Laravel',
            'status' => 'Sedang dikerjakan',
        ]);

        $this->delete(route('ananda.destroy', $task))
            ->assertRedirect(route('ananda.index', ['menu' => 'daftar-tugas']));

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_task_creation_validates_required_fields_and_status(): void
    {
        $this->post(route('ananda.store'), [
            'judul' => '',
            'mata_kuliah' => 'Pemrograman Web',
            'tenggat' => '2026-12-10',
            'status' => 'Tidak dikenal',
        ])->assertSessionHasErrors(['judul', 'status']);

        $this->assertDatabaseCount('tasks', 0);
    }
}
