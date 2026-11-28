<?php

namespace App\Http\Controllers;

use App\Helpers\LogActivity;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    use ApiResponse;

    public function __construct()
    {
        $this->authorizeResource(Employee::class, 'employee');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {

            $employees = Employee::with('company')
                ->when($request->integer('company_id'), function ($query, $companyId) {
                    $query->where('id_companies', $companyId);
                })
                ->orderBy('first_name')
                ->paginate($this->perPage($request));

            return $this->paginatedResponse(EmployeeResource::collection($employees), 'The record was showed successfully');
        } catch (\Throwable $exception) {

            LogActivity::addToLog('The record could not be showed', 'false', 'ShowAllEmployees', json_encode($request->query()), $exception->getMessage());
            return $this->errorResponse('The record could not be showed', 'Internal server error', 500);

        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmployeeRequest $request)
    {
        try {
            DB::beginTransaction();

            $employee = new Employee($request->validated());
            $employee->created_by = $request->user()->id;
            $employee->save();

            DB::commit();

            LogActivity::addToLog('The record was saved successfully', 'true', 'StoreEmployee', json_encode($request->validated()));
            return $this->successResponse(EmployeeResource::make($employee->load('company')), 'The record was saved successfully', 201);
        } catch (\Throwable $exception) {
            DB::rollBack();

            LogActivity::addToLog('The record could not be saved', 'false', 'StoreEmployee', json_encode($request->validated()), $exception->getMessage());
            return $this->errorResponse('The record could not be saved', 'Internal server error', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        return $this->successResponse(EmployeeResource::make($employee->load('company')), 'The record was showed successfully', 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        try {
            DB::beginTransaction();

            $employee->fill($request->validated());
            $employee->updated_by = $request->user()->id;
            $employee->save();

            DB::commit();

            LogActivity::addToLog('The record was updated successfully', 'true', 'UpdateEmployee', json_encode($request->validated()));

            return $this->successResponse(EmployeeResource::make($employee->load('company')), 'The record was updated successfully', 200);
        } catch (\Throwable $exception) {

            DB::rollBack();

            LogActivity::addToLog('The record could not be updated', 'false', 'UpdateEmployee', json_encode($request->validated()), $exception->getMessage());
            return $this->errorResponse('The record could not be updated', 'Internal server error', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        try {
            DB::beginTransaction();

            $employee->delete();

            DB::commit();

            LogActivity::addToLog('The record was deleted successfully', 'true', 'DeleteEmployee', json_encode(['id' => $employee->id]));
            return $this->successResponse(null, 'The record was deleted successfully', 200);
        } catch (\Throwable $exception) {

            DB::rollBack();

            LogActivity::addToLog('The record could not be deleted', 'false', 'DeleteEmployee', json_encode(['id' => $employee->id]), $exception->getMessage());
            return $this->errorResponse('The record could not be deleted', 'Internal server error', 500);
        }
    }
}
