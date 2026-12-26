<?php

namespace Tests\Feature;

use App\Models\AgentRelease;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class AgentReleaseScreenTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_the_screens_need_the_permission(): void
    {
        foreach (['/admin/agent-releases', '/admin/agent-releases/data', '/admin/agent-releases/create', '/admin/agent-releases/export'] as $page) {
            auth()->logout();
            $this->get($page)->assertRedirect(route('login'));
            $this->actingAs($this->createUser())->get($page)->assertForbidden();
        }

        $this->post('/admin/agent-releases', ['name' => 'intruder'])->assertForbidden();
        $this->assertDatabaseMissing('agent_releases', ['name' => 'intruder']);
    }

    public function test_a_role_with_the_permission_gets_in(): void
    {
        $this->actingAs($this->createUserWithPermissions(['admin.access', 'agent-releases.manage']))
            ->get('/admin/agent-releases')
            ->assertOk()
            ->assertSee(__('views.admin.agent_releases.title'));
    }

    public function test_rows_are_listed_and_searched(): void
    {
        AgentRelease::factory()->create(['name' => 'first']);
        AgentRelease::factory()->create(['name' => 'second']);

        $this->actingAs($this->createAdmin())
            ->getJson('/admin/agent-releases/data?search[value]=seco')
            ->assertOk()
            ->assertJsonPath('recordsTotal', 2)
            ->assertJsonPath('recordsFiltered', 1);
    }

    public function test_a_record_can_be_created_changed_and_deleted(): void
    {
        $this->actingAs($this->createAdmin());

        $this->post('/admin/agent-releases', ['name' => 'first'])->assertRedirect(route('admin.agent-releases.index'));
        $record = AgentRelease::where('name', 'first')->firstOrFail();

        $this->put("/admin/agent-releases/{$record->id}", ['name' => 'changed'])->assertSessionHasNoErrors();
        $this->assertSame('changed', $record->fresh()?->name);

        $this->delete("/admin/agent-releases/{$record->id}")->assertRedirect(route('admin.agent-releases.index'));
        $this->assertNull(AgentRelease::find($record->id));
    }

    public function test_the_name_is_required(): void
    {
        $this->actingAs($this->createAdmin())
            ->post('/admin/agent-releases', ['name' => ''])
            ->assertSessionHasErrors('name');
    }
}
