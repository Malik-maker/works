<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Industry;

class CategoryAndIndustrySeeder extends Seeder
{
    public function run(): void
    {
        // Categories (e.g. job types)
        $categories = [
            ['name' => 'Software Development', 'description' => 'Jobs related to software engineering and development.'],
            ['name' => 'Sales & Marketing', 'description' => 'Marketing, business development, and sales roles.'],
            ['name' => 'Customer Service', 'description' => 'Customer support and relationship management.'],
            ['name' => 'Finance & Accounting', 'description' => 'Banking, accounting, and financial analysis roles.'],
            ['name' => 'Human Resources', 'description' => 'HR management and recruitment.'],
            ['name' => 'Education & Training', 'description' => 'Teaching and educational administration.'],
            ['name' => 'Healthcare', 'description' => 'Medical, nursing, and public health roles.'],
            ['name' => 'Engineering', 'description' => 'Civil, mechanical, and electrical engineering jobs.'],
            ['name' => 'Design & Creative', 'description' => 'UI/UX design, graphics, and creative media.'],
            ['name' => 'Logistics & Supply Chain', 'description' => 'Procurement, transport, and warehouse management.'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }

        // Industries
        $industries = [
            ['name' => 'Information Technology', 'description' => 'Tech companies and digital services.'],
            ['name' => 'Finance', 'description' => 'Banking, insurance, and investment.'],
            ['name' => 'Education', 'description' => 'Schools, universities, and training centers.'],
            ['name' => 'Healthcare', 'description' => 'Hospitals, clinics, and medical research.'],
            ['name' => 'Manufacturing', 'description' => 'Production and industrial sectors.'],
            ['name' => 'Construction', 'description' => 'Building and civil works companies.'],
            ['name' => 'Agriculture', 'description' => 'Farming, agritech, and food processing.'],
            ['name' => 'Hospitality', 'description' => 'Hotels, tourism, and catering.'],
            ['name' => 'Retail & E-commerce', 'description' => 'Shops and online marketplaces.'],
            ['name' => 'Media & Communication', 'description' => 'TV, radio, PR, and advertising.'],
        ];

        foreach ($industries as $industry) {
            Industry::firstOrCreate(['name' => $industry['name']], $industry);
        }
    }
}
