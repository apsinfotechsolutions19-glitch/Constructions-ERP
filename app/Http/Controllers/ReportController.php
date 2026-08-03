<?php

namespace App\Http\Controllers;

use App\Exports\ProjectsExport;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\GoodsReceivedNote;
use App\Models\Project;
use App\Models\PurchaseOrder;
use App\Models\Vendor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index', [
            'cards' => [
                'projects' => Project::count(),
                'customers' => Customer::count(),
                'vendors' => Vendor::count(),
                'grns' => GoodsReceivedNote::count(),
                'purchases' => PurchaseOrder::count(),
                'expenses' => Expense::sum('amount'),
            ],
            'projects' => Project::with('customer')->latest()->limit(15)->get(),
        ]);
    }

    public function excel()
    {
        return Excel::download(new ProjectsExport(), 'construction-projects.xlsx');
    }

    public function pdf(): Response
    {
        $projects = Project::with('customer', 'budget', 'completion')->latest()->get();

        return Pdf::loadView('reports.pdf', compact('projects'))
            ->download('construction-projects-report.pdf');
    }
}
