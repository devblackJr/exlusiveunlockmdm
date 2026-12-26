<?php

namespace Tests\Feature;

use App\Models\Device;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class DeviceScreenTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_the_screens_need_the_permission(): void
    {
        foreach (['/admin/devices', '/admin/devices/data', '/admin/devices/create', '/admin/devices/export'] as $page) {
            auth()->logout();
            $this->get($page)->assertRedirect(route('login'));
            $this->actingAs($this->createUser())->get($page)->assertForbidden();
        }

        $this->post('/admin/devices', ['name' => 'intruder'])->assertForbidden();
        $this->assertDatabaseMissing('devices', ['name' => 'intruder']);
    }

    public function test_a_role_with_the_permission_gets_in(): void
    {
        $this->actingAs($this->createUserWithPermissions(['admin.access', 'devices.manage']))
            ->get('/admin/devices')
            ->assertOk()
            ->assertSee(__('views.admin.devices.title'));
    }

    public function test_rows_are_listed_and_searched(): void
    {
        Device::factory()->create(['name' => 'first']);
        Device::factory()->create(['name' => 'second']);

        $this->actingAs($this->createAdmin())
            ->getJson('/admin/devices/data?search[value]=seco')
            ->assertOk()
            ->assertJsonPath('recordsTotal', 2)
            ->assertJsonPath('recordsFiltered', 1);
    }

    public function test_a_record_can_be_created_changed_and_deleted(): void
    {
        $this->actingAs($this->createAdmin());

        $this->post('/admin/devices', ['name' => 'first'])->assertRedirect(route('admin.devices.index'));
        $record = Device::where('name', 'first')->firstOrFail();

        $this->put("/admin/devices/{$record->id}", ['name' => 'changed'])->assertSessionHasNoErrors();
        $this->assertSame('changed', $record->fresh()?->name);

        $this->delete("/admin/devices/{$record->id}")->assertRedirect(route('admin.devices.index'));
        $this->assertNull(Device::find($record->id));
    }

    public function test_the_name_is_required(): void
    {
        $this->actingAs($this->createAdmin())
            ->post('/admin/devices', ['name' => ''])
            ->assertSessionHasErrors('name');
    }
}
