<?php

namespace App\Http\Controllers;

use App\Services\AbstractService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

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

        return response()->json($data);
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

        return response()->json($data);
    }

    public function show(int|string $id): JsonResponse
    {
        $with = request()->has('with') ? (array) request()->get('with') : $this->with;

        $data = $this->service->find($id, $with);

        return response()->json($data);
    }
}
