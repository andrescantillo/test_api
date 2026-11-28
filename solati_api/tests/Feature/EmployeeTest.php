<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * [Description for testCreateEmployee]
     *
     * @author     Andres Cantillo Nava
     */
    public function testCreateEmployee()
    {
        Sanctum::actingAs(User::factory()->create());
        $company = Company::factory()->create();

        $response = $this->postJson('api/employees',[
            'document' => '1098765432',
            'first_name' => 'Andres',
            'last_name' => 'Cantillo',
            'address' => 'TEST ADDRESS',
            'phone' => '3137399845',
            'birthday' => '1990-05-10',
            'id_companies' => $company->id,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.document', '1098765432')
            ->assertJsonPath('data.company.id', $company->id);
    }

    /**
     * [Description for testCreateEmployeeValidation]
     *
     * @author     Andres Cantillo Nava
     */
    public function testCreateEmployeeValidation()
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('api/employees',[
            'birthday' => now()->addDay()->format('Y-m-d'),
            'id_companies' => 999,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['document', 'birthday', 'id_companies'], 'errors');
    }

    /**
     * [Description for testFilterEmployeesByCompany]
     *
     * @author     Andres Cantillo Nava
     */
    public function testFilterEmployeesByCompany()
    {
        Sanctum::actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Employee::factory(3)->create(['id_companies' => $company->id]);
        Employee::factory(2)->create();

        $response = $this->getJson("api/employees?company_id={$company->id}");

        $response->assertStatus(200)->assertJsonCount(3, 'data')->assertJsonPath('pagination.total', 3);
    }

    /**
     * [Description for testOtherUserCannotUpdateEmployee]
     *
     * @author     Andres Cantillo Nava
     */
    public function testOtherUserCannotUpdateEmployee()
    {
        $employee = Employee::factory()->create(['created_by' => User::factory()->create()->id]);
        Sanctum::actingAs(User::factory()->create());

        $this->putJson("api/employees/{$employee->id}", $employee->only([
            'document', 'first_name', 'last_name', 'address', 'phone', 'id_companies',
        ]) + ['birthday' => '1990-05-10'])->assertStatus(403);
    }

    /**
     * [Description for testAdminCanDeleteEmployee]
     *
     * @author     Andres Cantillo Nava
     */
    public function testAdminCanDeleteEmployee()
    {
        Sanctum::actingAs(User::factory()->admin()->create());
        $employee = Employee::factory()->create();

        $this->deleteJson("api/employees/{$employee->id}")->assertStatus(200);

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }
}
