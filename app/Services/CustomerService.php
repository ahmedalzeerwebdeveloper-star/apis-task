<?php

namespace App\Services;

use App\Contracts\Repositories\CustomerRepositoryInterface;
use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CustomerService
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customerRepository
    ) {}

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->customerRepository->paginate($filters, $perPage);
    }

    public function find(int $id): Customer
    {
        $customer = $this->customerRepository->findById($id);

        if (! $customer) {
            throw new ModelNotFoundException('Customer not found.');
        }

        return $customer;
    }

    public function create(array $data): Customer
    {
        return $this->customerRepository->create($data);
    }

    public function update(int $id, array $data): Customer
    {
        $customer = $this->find($id);

        return $this->customerRepository->update($customer, $data);
    }

    public function delete(int $id): void
    {
        $customer = $this->find($id);
        $this->customerRepository->delete($customer);
    }
}
