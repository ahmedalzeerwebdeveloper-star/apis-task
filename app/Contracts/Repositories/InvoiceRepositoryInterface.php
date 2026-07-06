<?php

namespace App\Contracts\Repositories;

use App\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface InvoiceRepositoryInterface
{
    public function paginateByCustomer(int $customerId, int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Invoice;

    public function findByIdForCustomer(int $invoiceId, int $customerId): ?Invoice;

    public function create(array $data): Invoice;

    public function update(Invoice $invoice, array $data): Invoice;

    public function delete(Invoice $invoice): bool;

    public function getByCustomer(int $customerId): Collection;
}
