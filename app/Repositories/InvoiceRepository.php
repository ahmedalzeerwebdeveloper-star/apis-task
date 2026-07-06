<?php

namespace App\Repositories;

use App\Contracts\Repositories\InvoiceRepositoryInterface;
use App\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class InvoiceRepository extends BaseRepository implements InvoiceRepositoryInterface
{
    public function __construct(Invoice $model)
    {
        parent::__construct($model);
    }

    public function paginateByCustomer(int $customerId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->newQuery()
            ->where('customer_id', $customerId)
            ->latest('invoice_date')
            ->paginate($perPage);
    }

    public function findById(int $id): ?Invoice
    {
        return $this->newQuery()->with('customer')->find($id);
    }

    public function findByIdForCustomer(int $invoiceId, int $customerId): ?Invoice
    {
        return $this->newQuery()
            ->where('id', $invoiceId)
            ->where('customer_id', $customerId)
            ->with('customer')
            ->first();
    }

    public function create(array $data): Invoice
    {
        return $this->newQuery()->create($data);
    }

    public function update(Invoice $invoice, array $data): Invoice
    {
        $invoice->update($data);

        return $invoice->fresh(['customer']);
    }

    public function delete(Invoice $invoice): bool
    {
        return (bool) $invoice->delete();
    }

    public function getByCustomer(int $customerId): Collection
    {
        return $this->newQuery()
            ->where('customer_id', $customerId)
            ->latest('invoice_date')
            ->get();
    }
}
