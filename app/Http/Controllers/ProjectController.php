<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Customer;
use App\Models\Project;
use App\Models\User;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectRepositoryInterface $projects)
    {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Project::class);

        return view('projects.index', [
            'projects' => $this->projects->paginate($request->only('search', 'status', 'stage')),
            'filters' => $request->only('search', 'status', 'stage'),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Project::class);

        return view('projects.create', [
            'project' => new Project(),
            'customers' => Customer::orderBy('company_name')->get(),
            'siteEngineers' => User::whereHas('role', fn ($query) => $query->where('slug', 'site_engineer'))->orderBy('name')->get(),
            'siteManagers' => User::whereHas('role', fn ($query) => $query->where('slug', 'site_manager'))->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $this->authorize('create', Project::class);

        $this->projects->create($request->validated() + ['created_by' => $request->user()->id]);

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project): View
    {
        $this->authorize('view', $project);

        return view('projects.show', [
            'project' => $this->projects->findFull($project),
        ]);
    }

    public function edit(Project $project): View
    {
        $this->authorize('update', $project);

        return view('projects.edit', [
            'project' => $project,
            'customers' => Customer::orderBy('company_name')->get(),
            'siteEngineers' => User::whereHas('role', fn ($query) => $query->where('slug', 'site_engineer'))->orderBy('name')->get(),
            'siteManagers' => User::whereHas('role', fn ($query) => $query->where('slug', 'site_manager'))->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $this->projects->update($project, $request->validated());

        return redirect()->route('projects.show', $project)->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        $this->projects->delete($project);

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
