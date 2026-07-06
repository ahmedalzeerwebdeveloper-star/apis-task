<?php

namespace App\Services;

use App\Contracts\Repositories\CustomerRepositoryInterface;
use App\Contracts\Repositories\InvoiceRepositoryInterface;
use App\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class InvoiceService
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $invoiceRepository,
        private readonly CustomerRepositoryInterface $customerRepository
    ) {}

    public function listByCustomer(int $customerId, int $perPage = 15): LengthAwarePaginator
    {
        $this->ensureCustomerExists($customerId);

        return $this->invoiceRepository->paginateByCustomer($customerId, $perPage);
    }

    public function find(int $invoiceId, ?int $customerId = null): Invoice
    {
        $invoice = $customerId
            ? $this->invoiceRepository->findByIdForCustomer($invoiceId, $customerId)
            : $this->invoiceRepository->findById($invoiceId);

        if (! $invoice) {
            throw new ModelNotFoundException('Invoice not found.');
        }

        return $invoice;
    }

    public function create(array $data): Invoice
    {
        $this->ensureCustomerExists($data['customer_id']);

        $data['discount'] = $data['discount'] ?? 0;
        $data['total'] = $this->calculateTotal(
            (float) $data['subtotal'],
            (float) $data['tax'],
            (float) $data['discount']
        );

        return $this->invoiceRepository->create($data);
    }

    public function update(int $invoiceId, array $data, ?int $customerId = null): Invoice
    {
        $invoice = $this->find($invoiceId, $customerId);

        if (isset($data['customer_id'])) {
            $this->ensureCustomerExists($data['customer_id']);
        }

        $subtotal = (float) ($data['subtotal'] ?? $invoice->subtotal);
        $tax = (float) ($data['tax'] ?? $invoice->tax);
        $discount = (float) ($data['discount'] ?? $invoice->discount);

        $data['total'] = $this->calculateTotal($subtotal, $tax, $discount);

        return $this->invoiceRepository->update($invoice, $data);
    }

    public function delete(int $invoiceId, ?int $customerId = null): void
    {
        $invoice = $this->find($invoiceId, $customerId);
        $this->invoiceRepository->delete($invoice);
    }

    public function calculateTotal(float $subtotal, float $tax, float $discount = 0): float
    {
        if ($subtotal < 0 || $tax < 0 || $discount < 0) {
            throw new InvalidArgumentException('Monetary amounts cannot be negative.');
        }

        return round($subtotal + $tax - $discount, 2);
    }

    private function ensureCustomerExists(int $customerId): void
    {
        if (! $this->customerRepository->exists($customerId)) {
            throw new ModelNotFoundException('Customer not found.');
        }
    }
}
