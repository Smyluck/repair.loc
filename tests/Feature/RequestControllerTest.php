<?php

namespace Tests\Feature;

use App\Models\Request as ReqModel;
use App\Models\User;
use App\RequestStatus;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Request;
use App\Services\RequestService;

class RequestControllerTest extends TestCase
{
    use RefreshDatabase;

    private RequestService $requestService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
        $this->requestService = app(RequestService::class);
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

    public function test_concurrent_take_prevents_race_condition1(): void
    {
        $request = Request::factory()->create([
            'status' => RequestStatus::Assigned->value,
            'assignedTo' => null
        ]);
        
    
        $master1 = User::factory()->create(['role' => UserRole::Master]);
        $master2 = User::factory()->create(['role' => UserRole::Master]);
        
        // Симулируем параллельные запросы
        $result1 = $this->requestService->take($request->fresh(), $master1);
        $result2 = $this->requestService->take($request->fresh(), $master2);
        
        // Один должен быть успешен, другой нет
        $this->assertTrue($result1 xor $result2);
        
        // Проверяем финальное состояние
        $request->refresh();
        $this->assertEquals(RequestStatus::InProgress->value, $request->status);
        $this->assertNotNull($request->assignedTo);
    }

    public function test_concurrent_take_prevents_race_condition2(): void
    {
        $master1 = User::factory()->create(['role' => UserRole::Master]);
        $master2 = User::factory()->create(['role' => UserRole::Master]);

        $request = Request::factory()->create([
            'status' => RequestStatus::Assigned->value,
            'assignedTo' => $master1->id
        ]);
        
     
        // Симулируем параллельные запросы
        $result1 = $this->requestService->take($request->fresh(), $master1);
        $result2 = $this->requestService->take($request->fresh(), $master2);
        
        // Один должен быть успешен, другой нет
        $this->assertTrue($result1 xor $result2);
        
        // Проверяем финальное состояние
        $request->refresh();
        $this->assertEquals(RequestStatus::InProgress->value, $request->status);
        $this->assertNotNull($request->assignedTo);
    }
}