<?php

namespace App\Http\Controllers;

use App\Helpers\LogActivity;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    use ApiResponse;

    public function __construct()
    {
        $this->authorizeResource(Company::class, 'company');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {

            $companies = Company::withCount('employees')
                ->when($request->query('search'), function ($query, $search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")->orWhere('nit', 'like', "%{$search}%");
                    });
                })
                ->orderBy('name')
                ->paginate($this->perPage($request));

            return $this->paginatedResponse(CompanyResource::collection($companies), 'The record was showed successfully');
        } catch (\Throwable $exception) {

            LogActivity::addToLog('The record could not be showed', 'false', 'ShowAllCompanies', json_encode($request->query()), $exception->getMessage());
            return $this->errorResponse('The record could not be showed', 'Internal server error', 500);

        }

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompanyRequest $request)
    {
        try {
            DB::beginTransaction();

            $company = new Company($request->validated());
            $company->created_by = $request->user()->id;
            $company->save();

            DB::commit();

            LogActivity::addToLog('The record was saved successfully', 'true', 'StoreCompany', json_encode($request->validated()));
            return $this->successResponse(CompanyResource::make($company), 'The record was saved successfully', 201);
        } catch (\Throwable $exception) {
            DB::rollBack();

            LogActivity::addToLog('The record could not be saved', 'false', 'StoreCompany', json_encode($request->validated()), $exception->getMessage());
            return $this->errorResponse('The record could not be saved', 'Internal server error', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        return $this->successResponse(CompanyResource::make($company->loadCount('employees')), 'The record was showed successfully', 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompanyRequest $request, Company $company)
    {
        try {
            DB::beginTransaction();

            $company->fill($request->validated());
            $company->updated_by = $request->user()->id;
            $company->save();

            DB::commit();

            LogActivity::addToLog('The record was updated successfully', 'true', 'UpdateCompany', json_encode($request->validated()));

            return $this->successResponse(CompanyResource::make($company), 'The record was updated successfully', 200);
        } catch (\Throwable $exception) {

            DB::rollBack();

            LogActivity::addToLog('The record could not be updated', 'false', 'UpdateCompany', json_encode($request->validated()), $exception->getMessage());
            return $this->errorResponse('The record could not be updated', 'Internal server error', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        if ($company->employees()->exists()) {

            LogActivity::addToLog('The record could not be deleted', 'false', 'DeleteCompany', json_encode(['id' => $company->id]), 'The company has employees');
            return $this->errorResponse('The record could not be deleted', 'The company has employees, reassign or delete them first', 409);
        }

        try {
            DB::beginTransaction();

            $company->delete();

            DB::commit();

            LogActivity::addToLog('The record was deleted successfully', 'true', 'DeleteCompany', json_encode(['id' => $company->id]));
            return $this->successResponse(null, 'The record was deleted successfully', 200);
        } catch (\Throwable $exception) {

            DB::rollBack();

            LogActivity::addToLog('The record could not be deleted', 'false', 'DeleteCompany', json_encode(['id' => $company->id]), $exception->getMessage());
            return $this->errorResponse('The record could not be deleted', 'Internal server error', 500);
        }
    }
}
