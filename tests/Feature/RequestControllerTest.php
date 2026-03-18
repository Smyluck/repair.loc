<?php

namespace Tests\Feature;

use App\Models\Request as ReqModel;
use App\Models\User;
use App\RequestStatus;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RequestControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
    }

    public function test_create_request()
    {
        $user = User::factory()->create(['role' => UserRole::Dispatcher]);

        $this->actingAs($user);

        $data = [
            'clientName' => 'Test Client',
            'phone' => '+7(123)456-78-90',
            'address' => 'Test Address',
            'problemText' => 'Test Problem',
        ];

        $response = $this->post(route('dashboard.requests.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('requests', $data + ['status' => RequestStatus::New->value]);
    }

    public function test_assign_master()
    {
        $dispatcher = User::factory()->create(['role' => UserRole::Dispatcher]);
        $master = User::factory()->create(['role' => UserRole::Master]);
        $request = ReqModel::factory()->create(['status' => RequestStatus::New->value, 'assignedTo' => null]);

        $this->assertTrue($request->exists);

        $this->assertDatabaseHas('users', ['id' => $master->id, 'role' => UserRole::Master->value]);
        $this->assertDatabaseHas('requests', ['id' => $request->id, 'status' => RequestStatus::New->value]);

        $this->actingAs($dispatcher);

        $data = [
            'status' => RequestStatus::Assigned->value,
            'assignedTo' => $master->id,
        ];

        $response = $this->put(route('dashboard.requests.update', $request->id), $data);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('requests', ['id' => $request->id, 'status' => RequestStatus::Assigned->value, 'assignedTo' => $master->id]);
    }
}