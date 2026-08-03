<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Repositories\Contracts\VendorRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function __construct(private readonly VendorRepositoryInterface $vendors)
    {
    }

    public function index(Request $request): View
    {
        return view('vendors.index', [
            'vendors' => $this->vendors->paginate($request->only('search', 'status')),
            'filters' => $request->only('search', 'status'),
        ]);
    }

    public function create(): View
    {
        return view('vendors.create', ['vendor' => new Vendor()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vendor_code' => ['required', 'string', 'max:50', 'unique:vendors,vendor_code'],
            'company_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'gst_number' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $this->vendors->create($data);

        return redirect()->route('vendors.index')->with('success', 'Vendor created successfully.');
    }

    public function show(Vendor $vendor): View
    {
        return view('vendors.show', ['vendor' => $this->vendors->findFull($vendor)]);
    }

    public function edit(Vendor $vendor): View
    {
        return view('vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor): RedirectResponse
    {
        $data = $request->validate([
            'vendor_code' => ['required', 'string', 'max:50', 'unique:vendors,vendor_code,' . $vendor->id],
            'company_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'gst_number' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $this->vendors->update($vendor, $data);

        return redirect()->route('vendors.index')->with('success', 'Vendor updated successfully.');
    }

    public function destroy(Vendor $vendor): RedirectResponse
    {
        $this->vendors->delete($vendor);

        return redirect()->route('vendors.index')->with('success', 'Vendor deleted successfully.');
    }
}
