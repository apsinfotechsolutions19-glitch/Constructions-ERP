<?php

namespace Database\Seeders;

use App\Models\Attachment;
use App\Models\AuditLog;
use App\Models\Budget;
use App\Models\Customer;
use App\Models\DailyProgressReport;
use App\Models\Expense;
use App\Models\GoodsReceivedNote;
use App\Models\Inventory;
use App\Models\MaterialConsumption;
use App\Models\Milestone;
use App\Models\ProgressPhoto;
use App\Models\Project;
use App\Models\ProjectApproval;
use App\Models\ProjectCompletion;
use App\Models\ProjectMaterial;
use App\Models\ProjectRequest;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\User;
use App\Models\Vendor;
use App\Notifications\WorkflowStageNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ConstructionDemoSeeder extends Seeder
{
    private const USER_EMAILS = [
        'superadmin' => 'superadmin@gmail.com',
        'admin' => 'admin@apserp.test',
        'finance_manager' => 'finance@apserp.test',
        'project_manager' => 'projects@apserp.test',
        'site_engineer' => 'engineer@apserp.test',
        'procurement_officer' => 'procurement@apserp.test',
        'warehouse_manager' => 'warehouse@apserp.test',
        'site_manager' => 'sitemanager@apserp.test',
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $users = User::whereIn('email', array_values(self::USER_EMAILS))->get()->keyBy('email');
            $customers = Customer::whereIn('customer_code', [
                'CUS-0001',
                'CUS-0002',
                'CUS-0003',
                'CUS-0004',
                'CUS-0005',
            ])->get()->keyBy('customer_code');
            $vendors = $this->seedVendors();
            $definitions = $this->projectDefinitions();
            $projects = $this->seedProjects($definitions, $users, $customers);

            $this->seedBudgets($projects, $users);
            $purchaseOrders = $this->seedPurchaseOrders($projects, $vendors, $users);
            $this->seedGoodsReceipts($projects, $purchaseOrders, $users);
            $this->seedProgress($projects, $users);
            $this->seedCompletion($projects, $users);
            $this->seedNotifications($definitions, $projects, $users);
        });
    }

    private function seedVendors(): Collection
    {
        $vendors = [
            [
                'vendor_code' => 'VEN-0001',
                'company_name' => 'Shakti Cement Distributors',
                'contact_person' => 'Nitin Shah',
                'email' => 'sales@shakticement.test',
                'phone' => '+91 98200 11221',
                'gst_number' => '27AAKCS4821R1Z8',
                'address' => 'Plot 18, Taloja Industrial Area, Navi Mumbai, Maharashtra 410208',
                'status' => 'active',
            ],
            [
                'vendor_code' => 'VEN-0002',
                'company_name' => 'Bharat Steel and Alloys',
                'contact_person' => 'Pooja Bansal',
                'email' => 'orders@bharatsteel.test',
                'phone' => '+91 98100 33445',
                'gst_number' => '07AAHCB7624M1Z3',
                'address' => '44 Industrial Estate, Okhla Phase II, New Delhi 110020',
                'status' => 'active',
            ],
            [
                'vendor_code' => 'VEN-0003',
                'company_name' => 'Prime Electrical Solutions',
                'contact_person' => 'Amit Kulkarni',
                'email' => 'projects@primeelectrical.test',
                'phone' => '+91 98450 77661',
                'gst_number' => '29AAKFP1935Q1Z6',
                'address' => '21 Peenya Industrial Area, Bengaluru, Karnataka 560058',
                'status' => 'active',
            ],
            [
                'vendor_code' => 'VEN-0004',
                'company_name' => 'Coastal Plumbing Works',
                'contact_person' => 'Farhan Ali',
                'email' => 'contact@coastalplumbing.test',
                'phone' => '+91 99460 22338',
                'gst_number' => '32AAJFC6482A1Z1',
                'address' => '7 Port Road, Willingdon Island, Kochi, Kerala 682003',
                'status' => 'inactive',
            ],
        ];

        foreach ($vendors as $attributes) {
            Vendor::updateOrCreate(
                ['vendor_code' => $attributes['vendor_code']],
                $attributes,
            );
        }

        return Vendor::whereIn('vendor_code', array_column($vendors, 'vendor_code'))
            ->get()
            ->keyBy('vendor_code');
    }

    private function projectDefinitions(): array
    {
        return [
            'PRJ-2026-001' => [
                'project_name' => 'Orion Corporate Tower',
                'customer_code' => 'CUS-0001',
                'site_address' => 'Marol MIDC, Andheri East, Mumbai, Maharashtra 400093',
                'location' => 'Mumbai, Maharashtra',
                'estimated_cost' => 18500000,
                'start_date' => '2026-08-01',
                'expected_end_date' => '2027-05-31',
                'priority' => 'high',
                'description' => 'Twelve-storey commercial office tower with basement parking and rooftop utilities.',
                'status' => 'pending_project_manager_approval',
                'current_stage' => 'project_manager',
                'approved_stages' => [],
            ],
            'PRJ-2026-002' => [
                'project_name' => 'Greenstone Logistics Hub',
                'customer_code' => 'CUS-0002',
                'site_address' => 'Sector 68, Gurugram, Haryana 122101',
                'location' => 'Gurugram, Haryana',
                'estimated_cost' => 12400000,
                'start_date' => '2026-07-20',
                'expected_end_date' => '2027-02-28',
                'priority' => 'critical',
                'description' => 'Warehouse and distribution complex with loading bays and fire-safety systems.',
                'status' => 'pending_finance_approval',
                'current_stage' => 'finance_manager',
                'approved_stages' => ['project_manager'],
            ],
            'PRJ-2026-003' => [
                'project_name' => 'Horizon Riverside Residences',
                'customer_code' => 'CUS-0003',
                'site_address' => 'Kakkanad Riverside Road, Kochi, Kerala 682030',
                'location' => 'Kochi, Kerala',
                'estimated_cost' => 9800000,
                'start_date' => '2026-06-15',
                'expected_end_date' => '2027-01-31',
                'priority' => 'medium',
                'description' => 'Residential apartment block with landscaped common areas and clubhouse.',
                'status' => 'pending_procurement',
                'current_stage' => 'procurement_officer',
                'approved_stages' => ['project_manager', 'finance_manager'],
            ],
            'PRJ-2026-004' => [
                'project_name' => 'BlueBrick Retail Pavilion',
                'customer_code' => 'CUS-0004',
                'site_address' => 'OMR Service Road, Sholinganallur, Chennai, Tamil Nadu 600119',
                'location' => 'Chennai, Tamil Nadu',
                'estimated_cost' => 7200000,
                'start_date' => '2026-05-20',
                'expected_end_date' => '2026-12-20',
                'priority' => 'high',
                'description' => 'Retail pavilion with structural glazing, food court, and service facilities.',
                'status' => 'pending_warehouse',
                'current_stage' => 'warehouse_manager',
                'approved_stages' => ['project_manager', 'finance_manager', 'procurement_officer'],
            ],
            'PRJ-2026-005' => [
                'project_name' => 'Metroline Transit Workshop',
                'customer_code' => 'CUS-0005',
                'site_address' => 'Vatva Industrial Estate, Ahmedabad, Gujarat 382445',
                'location' => 'Ahmedabad, Gujarat',
                'estimated_cost' => 15600000,
                'start_date' => '2026-04-01',
                'expected_end_date' => '2027-03-31',
                'priority' => 'high',
                'description' => 'Maintenance workshop with heavy-duty flooring, inspection pits, and stores.',
                'status' => 'ready_for_site_execution',
                'current_stage' => 'site_manager',
                'approved_stages' => ['project_manager', 'finance_manager', 'procurement_officer', 'warehouse_manager'],
            ],
            'PRJ-2026-006' => [
                'project_name' => 'Apex Innovation Centre',
                'customer_code' => 'CUS-0001',
                'site_address' => 'Hinjewadi Phase III, Pune, Maharashtra 411057',
                'location' => 'Pune, Maharashtra',
                'estimated_cost' => 21500000,
                'start_date' => '2026-01-15',
                'expected_end_date' => '2026-11-30',
                'priority' => 'critical',
                'description' => 'Technology campus with laboratories, collaboration spaces, and central utilities.',
                'status' => Project::STATUS_IN_PROGRESS,
                'current_stage' => 'site_manager',
                'approved_stages' => ['project_manager', 'finance_manager', 'procurement_officer', 'warehouse_manager', 'site_manager'],
            ],
            'PRJ-2026-007' => [
                'project_name' => 'Greenstone Community Hospital',
                'customer_code' => 'CUS-0002',
                'site_address' => 'Dwarka Sector 19, New Delhi, Delhi 110075',
                'location' => 'New Delhi, Delhi',
                'estimated_cost' => 27800000,
                'start_date' => '2025-06-01',
                'expected_end_date' => '2026-06-30',
                'priority' => 'high',
                'description' => 'One-hundred-bed community hospital with emergency, diagnostics, and inpatient wings.',
                'status' => Project::STATUS_COMPLETED,
                'current_stage' => 'project_completion',
                'approved_stages' => ['project_manager', 'finance_manager', 'procurement_officer', 'warehouse_manager', 'site_manager', 'project_completion'],
            ],
        ];
    }

    private function seedProjects(array $definitions, Collection $users, Collection $customers): Collection
    {
        $projects = collect();
        $siteEngineer = $users->get(self::USER_EMAILS['site_engineer']);
        $siteManager = $users->get(self::USER_EMAILS['site_manager']);

        foreach ($definitions as $projectNumber => $definition) {
            $project = Project::updateOrCreate(
                ['project_number' => $projectNumber],
                [
                    'project_name' => $definition['project_name'],
                    'customer_id' => $customers->get($definition['customer_code'])->id,
                    'site_engineer_id' => $siteEngineer->id,
                    'site_manager_id' => $siteManager->id,
                    'site_address' => $definition['site_address'],
                    'location' => $definition['location'],
                    'estimated_cost' => $definition['estimated_cost'],
                    'start_date' => $definition['start_date'],
                    'expected_end_date' => $definition['expected_end_date'],
                    'priority' => $definition['priority'],
                    'description' => $definition['description'],
                    'status' => $definition['status'],
                    'current_stage' => $definition['current_stage'],
                    'approved_at' => count($definition['approved_stages']) >= 2
                        ? Carbon::parse($definition['start_date'])->subDays(10)
                        : null,
                    'completed_at' => $definition['status'] === Project::STATUS_COMPLETED
                        ? Carbon::parse('2026-06-28 17:30:00')
                        : null,
                    'created_by' => $siteEngineer->id,
                ],
            );

            if ($project->wasRecentlyCreated) {
                $project->forceFill([
                    'created_at' => Carbon::parse($definition['start_date'])->subDays(20),
                ])->saveQuietly();
            }

            $projects->put($projectNumber, $project);
            $this->seedProjectRequest($project, $definition, $siteEngineer);
            $this->seedApprovals($project, $definition['approved_stages'], $users);
        }

        return $projects;
    }

    private function seedProjectRequest(Project $project, array $definition, User $siteEngineer): void
    {
        $submittedAt = Carbon::parse($definition['start_date'])->subDays(18)->setTime(10, 30);
        $projectRequest = ProjectRequest::updateOrCreate(
            ['project_id' => $project->id],
            [
                'site_engineer_id' => $siteEngineer->id,
                'site_location' => $definition['location'],
                'estimated_cost' => $definition['estimated_cost'],
                'material_requirements' => 'Cement, reinforcement steel, ready-mix concrete, electrical conduits, and plumbing supplies.',
                'remarks' => 'Initial site survey and quantity assessment completed.',
                'status' => 'submitted',
                'submitted_at' => $submittedAt,
            ],
        );

        $materials = [
            ['material' => 'OPC Cement 53 Grade', 'quantity' => 1200, 'unit' => 'Bags'],
            ['material' => 'TMT Reinforcement Steel', 'quantity' => 32, 'unit' => 'Tonnes'],
            ['material' => 'M30 Ready-Mix Concrete', 'quantity' => 280, 'unit' => 'Cu.m'],
        ];

        foreach ($materials as $index => $material) {
            ProjectMaterial::updateOrCreate(
                [
                    'project_request_id' => $projectRequest->id,
                    'material' => $material['material'],
                ],
                $material + [
                    'required_date' => Carbon::parse($definition['start_date'])->addDays(7 + ($index * 10)),
                    'remarks' => 'Approved brand and test certificate required.',
                ],
            );
        }

        Attachment::updateOrCreate(
            [
                'project_id' => $project->id,
                'category' => 'project_documents',
                'original_name' => strtolower($project->project_number).'-site-plan.pdf',
            ],
            [
                'attachable_id' => $projectRequest->id,
                'attachable_type' => $projectRequest->getMorphClass(),
                'file_path' => 'seed-documents/'.strtolower($project->project_number).'-site-plan.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 245760,
                'uploaded_by' => $siteEngineer->id,
            ],
        );

        AuditLog::updateOrCreate(
            [
                'project_id' => $project->id,
                'event' => 'project.request_submitted',
                'stage' => 'site_engineer',
            ],
            [
                'user_id' => $siteEngineer->id,
                'remarks' => 'Project request submitted with material requirements.',
                'ip_address' => '127.0.0.1',
                'payload' => ['status' => 'pending_project_manager_approval'],
            ],
        );
    }

    private function seedApprovals(Project $project, array $stages, Collection $users): void
    {
        $stageActors = [
            'project_manager' => 'project_manager',
            'finance_manager' => 'finance_manager',
            'procurement_officer' => 'procurement_officer',
            'warehouse_manager' => 'warehouse_manager',
            'site_manager' => 'site_manager',
            'project_completion' => 'admin',
        ];

        foreach ($stages as $index => $stage) {
            $actor = $users->get(self::USER_EMAILS[$stageActors[$stage]]);
            $actedAt = Carbon::parse($project->start_date)->subDays(14)->addDays($index * 2)->setTime(14, 15);

            ProjectApproval::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'stage' => $stage,
                    'status' => 'approved',
                ],
                [
                    'action_by' => $actor->id,
                    'remarks' => ucfirst(str_replace('_', ' ', $stage)).' review completed and approved.',
                    'ip_address' => '127.0.0.1',
                    'acted_at' => $actedAt,
                ],
            );

            AuditLog::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'event' => 'project.workflow_action',
                    'stage' => $stage,
                ],
                [
                    'user_id' => $actor->id,
                    'remarks' => 'Workflow stage approved.',
                    'ip_address' => '127.0.0.1',
                    'payload' => ['action' => 'approved', 'stage' => $stage],
                ],
            );
        }
    }

    private function seedBudgets(Collection $projects, Collection $users): void
    {
        $budgets = [
            'PRJ-2026-003' => [9200000, 1500000],
            'PRJ-2026-004' => [6900000, 1200000],
            'PRJ-2026-005' => [14800000, 2500000],
            'PRJ-2026-006' => [20500000, 3500000],
            'PRJ-2026-007' => [27000000, 5000000],
        ];
        $financeManager = $users->get(self::USER_EMAILS['finance_manager']);

        foreach ($budgets as $projectNumber => [$budget, $advance]) {
            Budget::updateOrCreate(
                ['project_id' => $projects->get($projectNumber)->id],
                [
                    'budget' => $budget,
                    'advance_amount' => $advance,
                    'expense_head' => 'Civil Construction and MEP Works',
                    'remarks' => 'Budget includes a five percent contingency reserve.',
                    'approved_by' => $financeManager->id,
                ],
            );
        }
    }

    private function seedPurchaseOrders(Collection $projects, Collection $vendors, Collection $users): Collection
    {
        $definitions = [
            'PRJ-2026-004' => ['po_number' => 'PO-2026-0041', 'vendor_code' => 'VEN-0001', 'status' => 'ordered', 'order_date' => '2026-07-08'],
            'PRJ-2026-005' => ['po_number' => 'PO-2026-0032', 'vendor_code' => 'VEN-0002', 'status' => 'delivered', 'order_date' => '2026-06-12'],
            'PRJ-2026-006' => ['po_number' => 'PO-2026-0024', 'vendor_code' => 'VEN-0001', 'status' => 'delivered', 'order_date' => '2026-05-18'],
            'PRJ-2026-007' => ['po_number' => 'PO-2026-0017', 'vendor_code' => 'VEN-0003', 'status' => 'delivered', 'order_date' => '2026-03-10'],
        ];
        $procurementOfficer = $users->get(self::USER_EMAILS['procurement_officer']);
        $purchaseOrders = collect();

        foreach ($definitions as $projectNumber => $definition) {
            $items = [
                ['item_name' => 'OPC Cement 53 Grade', 'quantity' => 500, 'rate' => 410],
                ['item_name' => 'TMT Reinforcement Steel 12mm', 'quantity' => 8, 'rate' => 61500],
            ];
            $subTotal = collect($items)->sum(fn (array $item) => $item['quantity'] * $item['rate']);
            $taxTotal = round($subTotal * 0.18, 2);

            $purchaseOrder = PurchaseOrder::updateOrCreate(
                ['po_number' => $definition['po_number']],
                [
                    'project_id' => $projects->get($projectNumber)->id,
                    'vendor_id' => $vendors->get($definition['vendor_code'])->id,
                    'status' => $definition['status'],
                    'sub_total' => $subTotal,
                    'tax_total' => $taxTotal,
                    'grand_total' => $subTotal + $taxTotal,
                    'order_date' => $definition['order_date'],
                    'sent_at' => Carbon::parse($definition['order_date'])->setTime(11, 0),
                    'created_by' => $procurementOfficer->id,
                ],
            );

            foreach ($items as $item) {
                $lineTotal = $item['quantity'] * $item['rate'];
                $tax = round($lineTotal * 0.18, 2);

                PurchaseOrderItem::updateOrCreate(
                    [
                        'purchase_order_id' => $purchaseOrder->id,
                        'item_name' => $item['item_name'],
                    ],
                    $item + [
                        'tax' => $tax,
                        'total' => $lineTotal + $tax,
                    ],
                );
            }

            AuditLog::updateOrCreate(
                [
                    'project_id' => $projects->get($projectNumber)->id,
                    'event' => 'procurement.po_created',
                    'stage' => 'procurement_officer',
                ],
                [
                    'user_id' => $procurementOfficer->id,
                    'remarks' => 'Purchase order created and sent to vendor.',
                    'ip_address' => '127.0.0.1',
                    'payload' => ['po_number' => $purchaseOrder->po_number],
                ],
            );

            $purchaseOrders->put($projectNumber, $purchaseOrder);
        }

        return $purchaseOrders;
    }

    private function seedGoodsReceipts(Collection $projects, Collection $purchaseOrders, Collection $users): void
    {
        $definitions = [
            'PRJ-2026-005' => ['grn_number' => 'GRN-2026-0032', 'received_date' => '2026-06-18', 'cement_out' => 0, 'steel_out' => 0],
            'PRJ-2026-006' => ['grn_number' => 'GRN-2026-0024', 'received_date' => '2026-05-25', 'cement_out' => 285, 'steel_out' => 3.5],
            'PRJ-2026-007' => ['grn_number' => 'GRN-2026-0017', 'received_date' => '2026-03-18', 'cement_out' => 480, 'steel_out' => 7.25],
        ];
        $warehouseManager = $users->get(self::USER_EMAILS['warehouse_manager']);

        foreach ($definitions as $projectNumber => $definition) {
            $project = $projects->get($projectNumber);
            $purchaseOrder = $purchaseOrders->get($projectNumber);
            $grn = GoodsReceivedNote::updateOrCreate(
                ['grn_number' => $definition['grn_number']],
                [
                    'purchase_order_id' => $purchaseOrder->id,
                    'project_id' => $project->id,
                    'received_date' => $definition['received_date'],
                    'received_quantity' => 508,
                    'accepted_quantity' => 506,
                    'rejected_quantity' => 2,
                    'remarks' => 'Materials inspected; two cement bags rejected due to transit damage.',
                    'received_by' => $warehouseManager->id,
                ],
            );

            $inventory = [
                ['material_name' => 'OPC Cement 53 Grade', 'stock_in' => 498, 'stock_out' => $definition['cement_out']],
                ['material_name' => 'TMT Reinforcement Steel 12mm', 'stock_in' => 8, 'stock_out' => $definition['steel_out']],
            ];

            foreach ($inventory as $item) {
                Inventory::updateOrCreate(
                    ['project_id' => $project->id, 'material_name' => $item['material_name']],
                    $item + ['balance' => $item['stock_in'] - $item['stock_out']],
                );
            }

            Attachment::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'category' => 'grn_files',
                    'original_name' => strtolower($grn->grn_number).'-delivery-note.pdf',
                ],
                [
                    'attachable_id' => $grn->id,
                    'attachable_type' => $grn->getMorphClass(),
                    'file_path' => 'seed-documents/'.strtolower($grn->grn_number).'-delivery-note.pdf',
                    'mime_type' => 'application/pdf',
                    'file_size' => 98304,
                    'uploaded_by' => $warehouseManager->id,
                ],
            );

            AuditLog::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'event' => 'warehouse.grn_recorded',
                    'stage' => 'warehouse_manager',
                ],
                [
                    'user_id' => $warehouseManager->id,
                    'remarks' => 'Goods receipt and stock entry completed.',
                    'ip_address' => '127.0.0.1',
                    'payload' => ['grn_number' => $grn->grn_number],
                ],
            );
        }
    }

    private function seedProgress(Collection $projects, Collection $users): void
    {
        $reports = [
            [
                'project_number' => 'PRJ-2026-006',
                'report_date' => '2026-07-10',
                'task' => 'Second-floor slab reinforcement and shuttering',
                'completed_percent' => 68,
                'weather' => 'Cloudy',
                'labour_count' => 42,
                'equipment_used' => 'Tower crane, bar cutting machine',
                'daily_expenses' => 48500,
                'expense_head' => 'Site Labour and Equipment',
                'milestone' => ['title' => 'Structural Frame', 'progress' => 68, 'target_date' => '2026-08-15'],
                'consumptions' => [['OPC Cement 53 Grade', 140, 'Bags'], ['TMT Reinforcement Steel 12mm', 1.8, 'Tonnes']],
            ],
            [
                'project_number' => 'PRJ-2026-006',
                'report_date' => '2026-07-12',
                'task' => 'Second-floor concrete pour',
                'completed_percent' => 74,
                'weather' => 'Clear',
                'labour_count' => 51,
                'equipment_used' => 'Concrete pump, transit mixers',
                'daily_expenses' => 62500,
                'expense_head' => 'Concrete Works',
                'milestone' => ['title' => 'Second-floor Slab', 'progress' => 100, 'target_date' => '2026-07-12'],
                'consumptions' => [['OPC Cement 53 Grade', 145, 'Bags'], ['TMT Reinforcement Steel 12mm', 1.7, 'Tonnes']],
            ],
            [
                'project_number' => 'PRJ-2026-007',
                'report_date' => '2026-06-20',
                'task' => 'Final MEP testing and commissioning',
                'completed_percent' => 96,
                'weather' => 'Clear',
                'labour_count' => 28,
                'equipment_used' => 'Testing meters, load bank',
                'daily_expenses' => 78000,
                'expense_head' => 'Testing and Commissioning',
                'milestone' => ['title' => 'MEP Commissioning', 'progress' => 100, 'target_date' => '2026-06-20'],
                'consumptions' => [['OPC Cement 53 Grade', 220, 'Bags'], ['TMT Reinforcement Steel 12mm', 3.5, 'Tonnes']],
            ],
            [
                'project_number' => 'PRJ-2026-007',
                'report_date' => '2026-06-27',
                'task' => 'Snag closure and client handover inspection',
                'completed_percent' => 100,
                'weather' => 'Light rain',
                'labour_count' => 16,
                'equipment_used' => 'Access platform, inspection tools',
                'daily_expenses' => 36500,
                'expense_head' => 'Handover Works',
                'milestone' => ['title' => 'Client Handover', 'progress' => 100, 'target_date' => '2026-06-28'],
                'consumptions' => [['OPC Cement 53 Grade', 260, 'Bags'], ['TMT Reinforcement Steel 12mm', 3.75, 'Tonnes']],
            ],
        ];
        $siteManager = $users->get(self::USER_EMAILS['site_manager']);

        foreach ($reports as $definition) {
            $project = $projects->get($definition['project_number']);
            $report = DailyProgressReport::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'report_date' => $definition['report_date'],
                    'task' => $definition['task'],
                ],
                [
                    'completed_percent' => $definition['completed_percent'],
                    'remarks' => 'Work completed according to the approved method statement and safety checklist.',
                    'weather' => $definition['weather'],
                    'labour_count' => $definition['labour_count'],
                    'equipment_used' => $definition['equipment_used'],
                    'daily_expenses' => $definition['daily_expenses'],
                    'created_by' => $siteManager->id,
                ],
            );

            Expense::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'daily_progress_report_id' => $report->id,
                    'expense_head' => $definition['expense_head'],
                ],
                [
                    'amount' => $definition['daily_expenses'],
                    'expense_date' => $definition['report_date'],
                    'remarks' => 'Daily site expense recorded with progress report.',
                ],
            );

            $photoName = strtolower($project->project_number).'-'.$definition['report_date'].'.jpg';
            ProgressPhoto::updateOrCreate(
                [
                    'daily_progress_report_id' => $report->id,
                    'file_path' => 'seed-photos/'.$photoName,
                ],
                ['file_type' => 'photo'],
            );

            Attachment::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'category' => 'site_photos',
                    'original_name' => $photoName,
                ],
                [
                    'attachable_id' => $report->id,
                    'attachable_type' => $report->getMorphClass(),
                    'file_path' => 'seed-photos/'.$photoName,
                    'mime_type' => 'image/jpeg',
                    'file_size' => 512000,
                    'uploaded_by' => $siteManager->id,
                ],
            );

            Milestone::updateOrCreate(
                ['project_id' => $project->id, 'title' => $definition['milestone']['title']],
                [
                    'progress_percent' => $definition['milestone']['progress'],
                    'target_date' => $definition['milestone']['target_date'],
                    'completed_date' => $definition['milestone']['progress'] === 100 ? $definition['report_date'] : null,
                    'status' => $definition['milestone']['progress'] === 100 ? 'completed' : 'in_progress',
                    'remarks' => 'Progress verified by the site manager.',
                ],
            );

            foreach ($definition['consumptions'] as [$material, $quantity, $unit]) {
                MaterialConsumption::updateOrCreate(
                    [
                        'project_id' => $project->id,
                        'material_name' => $material,
                        'consumption_date' => $definition['report_date'],
                    ],
                    [
                        'quantity' => $quantity,
                        'unit' => $unit,
                        'remarks' => 'Issued from site inventory against daily work.',
                    ],
                );
            }
        }
    }

    private function seedCompletion(Collection $projects, Collection $users): void
    {
        $project = $projects->get('PRJ-2026-007');
        ProjectCompletion::updateOrCreate(
            ['project_id' => $project->id],
            [
                'final_cost' => 26685000,
                'budget_used' => 26685000,
                'cost_variance' => 315000,
                'start_date' => '2025-06-01',
                'completion_date' => '2026-06-28',
                'total_duration' => 392,
                'project_summary' => 'The hospital was completed ahead of the contractual end date after successful testing, statutory inspections, and client handover.',
                'vendor_summary' => 'Major vendors met quality and delivery requirements; all final invoices and warranties were reconciled.',
            ],
        );

        AuditLog::updateOrCreate(
            [
                'project_id' => $project->id,
                'event' => 'project.completed',
                'stage' => 'project_completion',
            ],
            [
                'user_id' => $users->get(self::USER_EMAILS['admin'])->id,
                'remarks' => 'Completion report approved and project handed over.',
                'ip_address' => '127.0.0.1',
                'payload' => ['status' => Project::STATUS_COMPLETED, 'final_cost' => 26685000],
            ],
        );
    }

    private function seedNotifications(array $definitions, Collection $projects, Collection $users): void
    {
        $stageRecipients = [
            'project_manager' => 'project_manager',
            'finance_manager' => 'finance_manager',
            'procurement_officer' => 'procurement_officer',
            'warehouse_manager' => 'warehouse_manager',
            'site_manager' => 'site_manager',
            'project_completion' => 'admin',
        ];

        foreach ($definitions as $projectNumber => $definition) {
            $project = $projects->get($projectNumber);
            $recipient = $users->get(self::USER_EMAILS[$stageRecipients[$definition['current_stage']]]);
            $message = $definition['status'] === Project::STATUS_COMPLETED
                ? "Project {$project->project_name} has been completed and handed over."
                : "Project {$project->project_name} is at the ".str_replace('_', ' ', $definition['current_stage']).' stage.';
            $timestamp = Carbon::parse($definition['start_date'])->subDays(5);

            DB::table('notifications')->updateOrInsert(
                ['id' => $this->notificationId($projectNumber)],
                [
                    'type' => WorkflowStageNotification::class,
                    'notifiable_type' => $recipient->getMorphClass(),
                    'notifiable_id' => $recipient->id,
                    'data' => json_encode([
                        'project_id' => $project->id,
                        'project_name' => $project->project_name,
                        'project_number' => $project->project_number,
                        'status' => $project->status,
                        'message' => $message,
                    ], JSON_THROW_ON_ERROR),
                    'read_at' => $definition['status'] === Project::STATUS_COMPLETED ? $timestamp->copy()->addDay() : null,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );
        }
    }

    private function notificationId(string $projectNumber): string
    {
        $hex = md5('apserp-demo-notification-'.$projectNumber);

        return sprintf(
            '%s-%s-%s-%s-%s',
            substr($hex, 0, 8),
            substr($hex, 8, 4),
            substr($hex, 12, 4),
            substr($hex, 16, 4),
            substr($hex, 20, 12),
        );
    }
}
