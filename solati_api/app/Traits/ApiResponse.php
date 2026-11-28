<?php

namespace App\Traits;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

trait ApiResponse{

    protected function successResponse($data, $message = null, $code = 200, $aPagination = null)
	{
		return response()->json([
			'status'=> 'Success',
			'message' => $message,
			'data' => $data,
			'pagination' => $aPagination,
			'errors' => null,
			'code' => $code
		], $code);
	}

    protected function paginatedResponse(AnonymousResourceCollection $collection, $message = null)
    {
        $paginator = $collection->resource;

        return $this->successResponse($collection->resolve(), $message, 200, [
            'total' => $paginator->total(),
            'per_page' => $paginator->perPage(),
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
        ]);
    }

	protected function errorResponse($errorMessages, $errors = [], $code = 404)
	{
		return response()->json([
			'status'=>'Error',
			'message' => $errorMessages,
			'data' => null,
            'errors' => $errors,
            'code' => $code
		], $code);
	}

}
