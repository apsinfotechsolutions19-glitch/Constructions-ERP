<div class="row g-4">
    <div class="col-md-4">
        <label class="form-label">Vendor Code</label>
        <input type="text" name="vendor_code" class="form-control" value="{{ old('vendor_code', $vendor->vendor_code) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Company Name</label>
        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $vendor->company_name) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Contact Person</label>
        <input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $vendor->contact_person) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $vendor->email) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $vendor->phone) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">GST Number</label>
        <input type="text" name="gst_number" class="form-control" value="{{ old('gst_number', $vendor->gst_number) }}">
    </div>
    <div class="col-md-8">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="4">{{ old('address', $vendor->address) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach (['active' => 'Active', 'inactive' => 'Inactive'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $vendor->status ?: 'active') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
