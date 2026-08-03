<?php

namespace App\Repositories\Eloquent;

use App\Models\Vendor;
use App\Repositories\Contracts\VendorRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class VendorRepository implements VendorRepositoryInterface
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return Vendor::query()
            ->withCount('purchaseOrders')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('vendor_code', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%")
                        ->orWhere('contact_person', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->orderBy('company_name')
            ->paginate(12)
            ->withQueryString();
    }

    public function findFull(Vendor $vendor): Vendor
    {
        return $vendor->load(['purchaseOrders.project']);
    }

    public function create(array $data): Vendor
    {
        return Vendor::create($data);
    }

    public function update(Vendor $vendor, array $data): Vendor
    {
        $vendor->update($data);

        return $vendor->refresh();
    }

    public function delete(Vendor $vendor): void
    {
        $vendor->delete();
    }
}
