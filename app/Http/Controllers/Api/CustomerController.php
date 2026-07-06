<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Services\CustomerService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Customers', description: 'Customer management endpoints')]
class CustomerController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly CustomerService $customerService) {}

    #[OA\Get(
        path: '/api/customers',
        summary: 'List customers with pagination and search',
        security: [['sanctum' => []]],
        tags: ['Customers'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', example: 15)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Customers retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $customers = $this->customerService->list(
            $request->only('search'),
            (int) $request->get('per_page', 15)
        );

        $customers->getCollection()->transform(fn ($customer) => new CustomerResource($customer));

        return $this->successResponse($customers, 'Customers retrieved successfully');
    }

    #[OA\Post(
        path: '/api/customers',
        summary: 'Create a new customer',
        security: [['sanctum' => []]],
        tags: ['Customers'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'phone'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Mohamed Hassan'),
                    new OA\Property(property: 'phone', type: 'string', example: '01012345678'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'mohamed@example.com'),
                    new OA\Property(property: 'address', type: 'string', example: 'Cairo, Egypt'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Customer created successfully'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $customer = $this->customerService->create($request->validated());

        return $this->successResponse(
            new CustomerResource($customer),
            'Customer created successfully',
            201
        );
    }

    #[OA\Get(
        path: '/api/customers/{id}',
        summary: 'Get a single customer',
        security: [['sanctum' => []]],
        tags: ['Customers'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Customer retrieved successfully'),
            new OA\Response(response: 404, description: 'Customer not found'),
        ]
    )]
    public function show(int $customer): JsonResponse
    {
        $customer = $this->customerService->find($customer);

        return $this->successResponse(
            new CustomerResource($customer),
            'Customer retrieved successfully'
        );
    }

    #[OA\Put(
        path: '/api/customers/{id}',
        summary: 'Update a customer',
        security: [['sanctum' => []]],
        tags: ['Customers'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string'),
                    new OA\Property(property: 'phone', type: 'string'),
                    new OA\Property(property: 'email', type: 'string', format: 'email'),
                    new OA\Property(property: 'address', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Customer updated successfully'),
            new OA\Response(response: 404, description: 'Customer not found'),
        ]
    )]
    public function update(UpdateCustomerRequest $request, int $customer): JsonResponse
    {
        $customer = $this->customerService->update($customer, $request->validated());

        return $this->successResponse(
            new CustomerResource($customer),
            'Customer updated successfully'
        );
    }

    #[OA\Delete(
        path: '/api/customers/{id}',
        summary: 'Delete a customer',
        security: [['sanctum' => []]],
        tags: ['Customers'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Customer deleted successfully'),
            new OA\Response(response: 404, description: 'Customer not found'),
        ]
    )]
    public function destroy(int $customer): JsonResponse
    {
        $this->customerService->delete($customer);

        return $this->successResponse(null, 'Customer deleted successfully');
    }
}
