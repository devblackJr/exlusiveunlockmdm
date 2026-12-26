<?php

namespace Tests\Feature;

use App\Models\App;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class AppScreenTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_the_screens_need_the_permission(): void
    {
        foreach (['/admin/apps', '/admin/apps/data', '/admin/apps/create', '/admin/apps/export'] as $page) {
            auth()->logout();
            $this->get($page)->assertRedirect(route('login'));
            $this->actingAs($this->createUser())->get($page)->assertForbidden();
        }

        $this->post('/admin/apps', ['name' => 'intruder'])->assertForbidden();
        $this->assertDatabaseMissing('apps', ['name' => 'intruder']);
    }

    public function test_a_role_with_the_permission_gets_in(): void
    {
        $this->actingAs($this->createUserWithPermissions(['admin.access', 'apps.manage']))
            ->get('/admin/apps')
            ->assertOk()
            ->assertSee(__('views.admin.apps.title'));
    }

    public function test_rows_are_listed_and_searched(): void
    {
        App::factory()->create(['name' => 'first']);
        App::factory()->create(['name' => 'second']);

        $this->actingAs($this->createAdmin())
            ->getJson('/admin/apps/data?search[value]=seco')
            ->assertOk()
            ->assertJsonPath('recordsTotal', 2)
            ->assertJsonPath('recordsFiltered', 1);
    }

    public function test_a_record_can_be_created_changed_and_deleted(): void
    {
        $this->actingAs($this->createAdmin());

        $this->post('/admin/apps', ['name' => 'first'])->assertRedirect(route('admin.apps.index'));
        $record = App::where('name', 'first')->firstOrFail();

        $this->put("/admin/apps/{$record->id}", ['name' => 'changed'])->assertSessionHasNoErrors();
        $this->assertSame('changed', $record->fresh()?->name);

        $this->delete("/admin/apps/{$record->id}")->assertRedirect(route('admin.apps.index'));
        $this->assertNull(App::find($record->id));
    }

    public function test_the_name_is_required(): void
    {
        $this->actingAs($this->createAdmin())
            ->post('/admin/apps', ['name' => ''])
            ->assertSessionHasErrors('name');
    }
}
