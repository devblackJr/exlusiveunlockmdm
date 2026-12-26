<?php

namespace Tests\Feature;

use App\Models\Configuration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class ConfigurationScreenTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_the_screens_need_the_permission(): void
    {
        foreach (['/admin/configurations', '/admin/configurations/data', '/admin/configurations/create', '/admin/configurations/export'] as $page) {
            auth()->logout();
            $this->get($page)->assertRedirect(route('login'));
            $this->actingAs($this->createUser())->get($page)->assertForbidden();
        }

        $this->post('/admin/configurations', ['name' => 'intruder'])->assertForbidden();
        $this->assertDatabaseMissing('configurations', ['name' => 'intruder']);
    }

    public function test_a_role_with_the_permission_gets_in(): void
    {
        $this->actingAs($this->createUserWithPermissions(['admin.access', 'configurations.manage']))
            ->get('/admin/configurations')
            ->assertOk()
            ->assertSee(__('views.admin.configurations.title'));
    }

    public function test_rows_are_listed_and_searched(): void
    {
        Configuration::factory()->create(['name' => 'first']);
        Configuration::factory()->create(['name' => 'second']);

        $this->actingAs($this->createAdmin())
            ->getJson('/admin/configurations/data?search[value]=seco')
            ->assertOk()
            ->assertJsonPath('recordsTotal', 2)
            ->assertJsonPath('recordsFiltered', 1);
    }

    public function test_a_record_can_be_created_changed_and_deleted(): void
    {
        $this->actingAs($this->createAdmin());

        $this->post('/admin/configurations', ['name' => 'first'])->assertRedirect(route('admin.configurations.index'));
        $record = Configuration::where('name', 'first')->firstOrFail();

        $this->put("/admin/configurations/{$record->id}", ['name' => 'changed'])->assertSessionHasNoErrors();
        $this->assertSame('changed', $record->fresh()?->name);

        $this->delete("/admin/configurations/{$record->id}")->assertRedirect(route('admin.configurations.index'));
        $this->assertNull(Configuration::find($record->id));
    }

    public function test_the_name_is_required(): void
    {
        $this->actingAs($this->createAdmin())
            ->post('/admin/configurations', ['name' => ''])
            ->assertSessionHasErrors('name');
    }
}
