<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CompanyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * [Description for testCreateCompany]
     *
     * @author     Andres Cantillo Nava
     */
    public function testCreateCompany()
    {
        $user = Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('api/companies',[
            'nit' => '12345654555',
            'name' => 'TEST SOLATI',
            'address' => 'TEST ADDRESS',
            'phone' => '3137399845',
            'created_by' => 999,
        ]);

        $response->assertStatus(201)->assertJsonPath('data.nit', '12345654555');

        $this->assertDatabaseHas('companies', ['nit' => '12345654555', 'created_by' => $user->id]);
    }

    /**
     * [Description for testCreateCompanyValidation]
     *
     * @author     Andres Cantillo Nava
     */
    public function testCreateCompanyValidation()
    {
        Sanctum::actingAs(User::factory()->create());
        Company::factory()->create(['nit' => '900123456']);

        $response = $this->postJson('api/companies', ['nit' => '900123456']);

        $response->assertStatus(422)->assertJsonValidationErrors(['nit', 'name', 'address', 'phone'], 'errors');
    }

    /**
     * [Description for testGetAllCompanies]
     *
     * @author     Andres Cantillo Nava
     */
    public function testGetAllCompanies()
    {
        Sanctum::actingAs(User::factory()->create());
        Company::factory(20)->create();

        $response = $this->getJson('api/companies?per_page=5');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('pagination.total', 20)
            ->assertJsonPath('pagination.last_page', 4);
    }

    /**
     * [Description for testSearchCompanies]
     *
     * @author     Andres Cantillo Nava
     */
    public function testSearchCompanies()
    {
        Sanctum::actingAs(User::factory()->create());
        Company::factory()->create(['name' => 'Solati SAS']);
        Company::factory(3)->create();

        $response = $this->getJson('api/companies?search=Solati');

        $response->assertStatus(200)->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Solati SAS');
    }

    /**
     * [Description for testShowMissingCompany]
     *
     * @author     Andres Cantillo Nava
     */
    public function testShowMissingCompany()
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('api/companies/999')->assertStatus(404)->assertJsonPath('errors', 'The record was not found');
    }

    /**
     * [Description for testOwnerCanUpdateCompany]
     *
     * @author     Andres Cantillo Nava
     */
    public function testOwnerCanUpdateCompany()
    {
        $user = Sanctum::actingAs(User::factory()->create());
        $company = Company::factory()->create(['created_by' => $user->id]);

        $response = $this->putJson("api/companies/{$company->id}", [
            'nit' => $company->nit,
            'name' => 'UPDATED NAME',
            'address' => $company->address,
            'phone' => $company->phone,
        ]);

        $response->assertStatus(200)->assertJsonPath('data.name', 'UPDATED NAME');
    }

    /**
     * [Description for testOtherUserCannotUpdateCompany]
     *
     * @author     Andres Cantillo Nava
     */
    public function testOtherUserCannotUpdateCompany()
    {
        $owner = User::factory()->create();
        $company = Company::factory()->create(['created_by' => $owner->id]);
        Sanctum::actingAs(User::factory()->create());

        $response = $this->putJson("api/companies/{$company->id}", [
            'nit' => $company->nit,
            'name' => 'UPDATED NAME',
            'address' => $company->address,
            'phone' => $company->phone,
        ]);

        $response->assertStatus(403);
    }

    /**
     * [Description for testOnlyAdminCanDeleteCompany]
     *
     * @author     Andres Cantillo Nava
     */
    public function testOnlyAdminCanDeleteCompany()
    {
        $user = Sanctum::actingAs(User::factory()->create());
        $company = Company::factory()->create(['created_by' => $user->id]);

        $this->deleteJson("api/companies/{$company->id}")->assertStatus(403);

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->deleteJson("api/companies/{$company->id}")->assertStatus(200);
        $this->assertDatabaseMissing('companies', ['id' => $company->id]);
    }

    /**
     * [Description for testCannotDeleteCompanyWithEmployees]
     *
     * @author     Andres Cantillo Nava
     */
    public function testCannotDeleteCompanyWithEmployees()
    {
        Sanctum::actingAs(User::factory()->admin()->create());
        $employee = Employee::factory()->create();

        $this->deleteJson("api/companies/{$employee->id_companies}")->assertStatus(409);
    }
}
