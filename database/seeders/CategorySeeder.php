<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Default categories to seed.
     * Format: [name, icon, color]
     */
    private array $categories = [
        ['Food',          '🍔', '#F97316'],
        ['Fuel',          '⛽', '#EF4444'],
        ['Shopping',      '🛍️', '#A855F7'],
        ['Bills',         '🧾', '#3B82F6'],
        ['Salary',        '💰', '#22C55E'],
        ['ATM',           '🏧', '#64748B'],
        ['Transfer',      '↔️', '#06B6D4'],
        ['UPI',           '📱', '#8B5CF6'],
        ['Investment',    '📈', '#10B981'],
        ['Medical',       '🏥', '#EC4899'],
        ['Travel',        '✈️', '#F59E0B'],
        ['Entertainment', '🎬', '#6366F1'],
        ['Others',        '📂', '#94A3B8'],
    ];

    public function run(): void
    {
        foreach ($this->categories as [$name, $icon, $color]) {
            Category::firstOrCreate(
                ['name' => $name],
                [
                    'icon'      => $icon,
                    'color'     => $color,
                    'parent_id' => null,
                ]
            );
        }

        $this->command->info('✅ ' . count($this->categories) . ' default categories seeded.');
    }
}
