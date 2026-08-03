<div class="row g-4">
    <div class="col-md-4">
        <label class="form-label">Project Number</label>
        <input type="text" name="project_number" class="form-control" value="{{ old('project_number', $project->project_number) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Project Name</label>
        <input type="text" name="project_name" class="form-control" value="{{ old('project_name', $project->project_name) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Customer</label>
        <select name="customer_id" class="form-select" required>
            <option value="">Select customer</option>
            @foreach ($customers as $customerOption)
                <option value="{{ $customerOption->id }}" @selected(old('customer_id', $project->customer_id) == $customerOption->id)>{{ $customerOption->company_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Site Address</label>
        <input type="text" name="site_address" class="form-control" value="{{ old('site_address', $project->site_address) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Location</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $project->location) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Estimated Cost</label>
        <input type="number" step="0.01" name="estimated_cost" class="form-control" value="{{ old('estimated_cost', $project->estimated_cost) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Start Date</label>
        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional($project->start_date)->format('Y-m-d')) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Expected End Date</label>
        <input type="date" name="expected_end_date" class="form-control" value="{{ old('expected_end_date', optional($project->expected_end_date)->format('Y-m-d')) }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Priority</label>
        <select name="priority" class="form-select" required>
            @foreach (['low', 'medium', 'high', 'critical'] as $priority)
                <option value="{{ $priority }}" @selected(old('priority', $project->priority ?: 'medium') === $priority)>{{ ucfirst($priority) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Status</label>
        <input type="text" name="status" class="form-control" value="{{ old('status', $project->status ?: 'draft') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Site Engineer</label>
        <select name="site_engineer_id" class="form-select">
            <option value="">Select site engineer</option>
            @foreach ($siteEngineers as $engineer)
                <option value="{{ $engineer->id }}" @selected(old('site_engineer_id', $project->site_engineer_id) == $engineer->id)>{{ $engineer->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Site Manager</label>
        <select name="site_manager_id" class="form-select">
            <option value="">Select site manager</option>
            @foreach ($siteManagers as $manager)
                <option value="{{ $manager->id }}" @selected(old('site_manager_id', $project->site_manager_id) == $manager->id)>{{ $manager->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $project->description) }}</textarea>
    </div>
    <input type="hidden" name="current_stage" value="{{ old('current_stage', $project->current_stage ?: 'site_engineer') }}">
</div>
