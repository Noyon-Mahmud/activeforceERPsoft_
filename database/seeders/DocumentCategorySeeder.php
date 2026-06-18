<?php

namespace Database\Seeders;

use App\Models\DocumentCategory;
use Illuminate\Database\Seeder;

class DocumentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'HRM', 'description' => 'Human Resource Management documents', 'color' => '#667eea', 'sort_order' => 1],
            ['name' => 'Office', 'description' => 'Office related documents', 'color' => '#3498db', 'sort_order' => 2],
            ['name' => 'Employee', 'description' => 'Employee related documents', 'color' => '#27ae60', 'sort_order' => 3],
            ['name' => 'Notice', 'description' => 'Official notices and announcements', 'color' => '#f39c12', 'sort_order' => 4],
            ['name' => 'PDF', 'description' => 'PDF documents', 'color' => '#e74c3c', 'sort_order' => 5],
            ['name' => 'Excel', 'description' => 'Excel spreadsheets', 'color' => '#27ae60', 'sort_order' => 6],
            ['name' => 'Word', 'description' => 'Word documents', 'color' => '#3498db', 'sort_order' => 7],
            ['name' => 'Other', 'description' => 'Other documents', 'color' => '#95a5a6', 'sort_order' => 8],
        ];

        foreach ($categories as $category) {
            DocumentCategory::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}

