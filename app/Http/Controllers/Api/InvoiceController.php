<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Invoice\StoreInvoiceRequest;
use App\Http\Requests\Invoice\UpdateInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Services\InvoiceService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Invoices', description: 'Invoice management endpoints')]
class InvoiceController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly InvoiceService $invoiceService) {}

    #[OA\Get(
        path: '/api/customers/{customerId}/invoices',
        summary: 'List invoices for a specific customer',
        security: [['sanctum' => []]],
        tags: ['Invoices'],
        parameters: [
            new OA\Parameter(name: 'customerId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', example: 15)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Invoices retrieved successfully'),
            new OA\Response(response: 404, description: 'Customer not found'),
        ]
    )]
    public function index(Request $request, int $customerId): JsonResponse
    {
        $invoices = $this->invoiceService->listByCustomer(
            $customerId,
            (int) $request->get('per_page', 15)
        );

        $invoices->getCollection()->transform(fn ($invoice) => new InvoiceResource($invoice));

        return $this->successResponse($invoices, 'Invoices retrieved successfully');
    }

    #[OA\Post(
        path: '/api/invoices',
        summary: 'Create a new invoice',
        security: [['sanctum' => []]],
        tags: ['Invoices'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['customer_id', 'invoice_number', 'invoice_date', 'subtotal', 'tax'],
                properties: [
                    new OA\Property(property: 'customer_id', type: 'integer', example: 1),
                    new OA\Property(property: 'invoice_number', type: 'string', example: 'INV-2026-001'),
                    new OA\Property(property: 'invoice_date', type: 'string', format: 'date', example: '2026-07-06'),
                    new OA\Property(property: 'subtotal', type: 'number', format: 'float', example: 1000.00),
                    new OA\Property(property: 'tax', type: 'number', format: 'float', example: 140.00),
                    new OA\Property(property: 'discount', type: 'number', format: 'float', example: 50.00),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Invoice created successfully'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        $invoice = $this->invoiceService->create($request->validated());
        $invoice->load('customer');

        return $this->successResponse(
            new InvoiceResource($invoice),
            'Invoice created successfully',
            201
        );
    }

    #[OA\Get(
        path: '/api/invoices/{id}',
        summary: 'Get a single invoice',
        security: [['sanctum' => []]],
        tags: ['Invoices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Invoice retrieved successfully'),
            new OA\Response(response: 404, description: 'Invoice not found'),
        ]
    )]
    public function show(int $invoice): JsonResponse
    {
        $invoice = $this->invoiceService->find($invoice);

        return $this->successResponse(
            new InvoiceResource($invoice),
            'Invoice retrieved successfully'
        );
    }

    #[OA\Put(
        path: '/api/invoices/{id}',
        summary: 'Update an invoice',
        security: [['sanctum' => []]],
        tags: ['Invoices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'customer_id', type: 'integer'),
                    new OA\Property(property: 'invoice_number', type: 'string'),
                    new OA\Property(property: 'invoice_date', type: 'string', format: 'date'),
                    new OA\Property(property: 'subtotal', type: 'number', format: 'float'),
                    new OA\Property(property: 'tax', type: 'number', format: 'float'),
                    new OA\Property(property: 'discount', type: 'number', format: 'float'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Invoice updated successfully'),
            new OA\Response(response: 404, description: 'Invoice not found'),
        ]
    )]
    public function update(UpdateInvoiceRequest $request, int $invoice): JsonResponse
    {
        $invoice = $this->invoiceService->update($invoice, $request->validated());

        return $this->successResponse(
            new InvoiceResource($invoice),
            'Invoice updated successfully'
        );
    }

    #[OA\Delete(
        path: '/api/invoices/{id}',
        summary: 'Delete an invoice',
        security: [['sanctum' => []]],
        tags: ['Invoices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Invoice deleted successfully'),
            new OA\Response(response: 404, description: 'Invoice not found'),
        ]
    )]
    public function destroy(int $invoice): JsonResponse
    {
        $this->invoiceService->delete($invoice);

        return $this->successResponse(null, 'Invoice deleted successfully');
    }
}
