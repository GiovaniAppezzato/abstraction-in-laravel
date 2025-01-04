<?php

namespace App\Http\Controllers;

use App\Services\AbstractService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
use App\Exceptions\ValidationOnAbstractServiceException;

abstract class AbstractController extends Controller
{
    /**
     * @var array $with - Eager load relationships
     */
    protected $with = [];

    /**
     * @var array $withCount - Eager load relationships with count
     */
    protected $withCount = [];

    /**
     * @var AbstractService $service - Service layer
     */
    protected AbstractService $service;

    /**
     * @var string $storeFormRequest - form request for store method
     */
    protected $storeFormRequest;

    /**
     * @var string $updateFormRequest - form request for update method
     */
    protected $updateFormRequest;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $with = $request->has('with') ? (array) $request->get('with') : $this->with;

        $perPage = $request->get('per_page', 15);

        $data = $this->service->all($request->all(), $with, $perPage);

        return $this->successResponse($data);
    }

    /**
     * Display a listing of the resource without pagination.
     */
    public function withoutPagination(Request $request): JsonResponse
    {
        $with = $request->has('with') ? (array) $request->get('with') : $this->with;

        $orderBy = $request->get('order_by', 'id');

        $direction = $request->get('direction', 'asc');

        $data = $this->service->allWithoutPagination($request->all(), $with, $orderBy, $direction);

        return $this->successResponse($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(int|string $id): JsonResponse
    {
        $with = request()->has('with') ? (array) request()->get('with') : $this->with;

        $data = $this->service->find($id, $with);

        return $this->successResponse($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    { 
        try {
            if ($this->storeFormRequest) {
                $requestValidate = app($this->storeFormRequest);
                $request->validate($requestValidate->rules());
            }
        } catch (ValidationException $e) {
            return response()->json($e->errors(), Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            DB::beginTransaction();
            $response = $this->service->save($request->all());
            DB::commit();

            return $this->successResponse($response, Response::HTTP_CREATED);
        } catch (\Exception|ValidationOnAbstractServiceException $e) {
            DB::rollBack();

            if($e instanceof ValidationOnAbstractServiceException) {
                return $this->errorResponse($e->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int|string $id)
    {
        try {
            if ($this->updateFormRequest) {
                $requestValidate = app($this->updateFormRequest);
                $request->validate($requestValidate->rules());
            }
        } catch (ValidationException $e) {
            return response()->json($e->errors(), Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            DB::beginTransaction();
            $response = $this->service->update($id, $request->all());
            DB::commit();

            return $this->successResponse($response);
        } catch (\Exception|ValidationOnAbstractServiceException $e) {
            DB::rollBack();

            if($e instanceof ValidationOnAbstractServiceException) {
                return $this->errorResponse($e->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): JsonResponse
    {
        try {
            DB::beginTransaction();
            $this->service->delete($id);
            DB::commit();

            return $this->successResponse('Record deleted successfully.');
        } catch (\Exception|ValidationOnAbstractServiceException $e) {
            DB::rollBack();

            if($e instanceof ValidationOnAbstractServiceException) {
                return $this->errorResponse($e->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            
            return $this->errorResponse($e->getMessage());
        }
    }
}
