<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Solution;
use Illuminate\Support\Str;

class SolutionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['CRM', 'Manage leads, customers, and sales pipeline in one place.', 'bi bi-people'],
            ['Website Rental', 'Get a professional website with monthly plan and support.', 'bi bi-globe2'],
            ['Digital School', 'Student, attendance, fees, and reporting system for schools.', 'bi bi-mortarboard'],
            ['Sales Force Automation', 'Track field sales teams and automate reporting.', 'bi bi-graph-up'],
            ['PINTEL', 'Inventory and product intelligence tools for retail operations.', 'bi bi-box-seam'],
        ];

        foreach ($items as [$title, $excerpt, $icon]) {
            Solution::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'content' => "<p><strong>$title</strong> — ".$excerpt."</p><ul><li>Customizable</li><li>Secure</li><li>Support included</li></ul>",
                    'icon' => $icon,
                    'is_active' => true,
                ]
            );
        }
    }
}