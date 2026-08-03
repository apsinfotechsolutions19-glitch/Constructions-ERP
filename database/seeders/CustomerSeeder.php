<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $createdBy = User::where('email', 'superadmin@gmail.com')->value('id');

        $customers = [
            [
                'customer_code' => 'CUS-0001',
                'company_name' => 'Apex Buildcon Private Limited',
                'contact_person' => 'Rohan Mehta',
                'email' => 'rohan.mehta@apexbuildcon.test',
                'phone' => '+91 98765 43210',
                'gst_number' => '27AABCA1234F1Z5',
                'address' => '14 Skyline Business Park, Andheri East, Mumbai, Maharashtra 400093',
                'status' => 'active',
            ],
            [
                'customer_code' => 'CUS-0002',
                'company_name' => 'Greenstone Infra Projects LLP',
                'contact_person' => 'Neha Sharma',
                'email' => 'neha.sharma@greenstone.test',
                'phone' => '+91 98111 22334',
                'gst_number' => '07AAFCG5678L1Z2',
                'address' => '82 Nehru Place, New Delhi, Delhi 110019',
                'status' => 'active',
            ],
            [
                'customer_code' => 'CUS-0003',
                'company_name' => 'Horizon Civil Works',
                'contact_person' => 'Arjun Nair',
                'email' => 'arjun.nair@horizoncivil.test',
                'phone' => '+91 97455 66778',
                'gst_number' => '32AAGFH9012C1Z7',
                'address' => '26 Marine Drive, Ernakulam, Kochi, Kerala 682031',
                'status' => 'active',
            ],
            [
                'customer_code' => 'CUS-0004',
                'company_name' => 'BlueBrick Developers Private Limited',
                'contact_person' => 'Priya Iyer',
                'email' => 'priya.iyer@bluebrick.test',
                'phone' => '+91 98840 11223',
                'gst_number' => '33AABCB3456D1Z9',
                'address' => '5 Cathedral Road, Gopalapuram, Chennai, Tamil Nadu 600086',
                'status' => 'inactive',
            ],
            [
                'customer_code' => 'CUS-0005',
                'company_name' => 'Metroline Contractors',
                'contact_person' => 'Vikram Patel',
                'email' => 'vikram.patel@metroline.test',
                'phone' => '+91 98980 44556',
                'gst_number' => '24AAHFM7890P1Z4',
                'address' => '110 Ashram Road, Navrangpura, Ahmedabad, Gujarat 380009',
                'status' => 'inactive',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['customer_code' => $customer['customer_code']],
                $customer + ['created_by' => $createdBy],
            );
        }
    }
}
