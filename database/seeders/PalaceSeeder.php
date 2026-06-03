<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Palace;
use App\Models\Menu;
use App\Models\MenuItem;

class PalaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample palaces
        $palaces = [
            [
                'name' => 'Royal Palace',
                'location' => 'Mumbai, Maharashtra',
                'capacity' => 200,
                'description' => 'Luxurious palace with modern amenities and beautiful architecture',
                'price_per_hour' => 5000,
            ],
            [
                'name' => 'Grand Ballroom',
                'location' => 'Delhi, NCR',
                'capacity' => 150,
                'description' => 'Elegant ballroom perfect for weddings and corporate events',
                'price_per_hour' => 4000,
            ],
            [
                'name' => 'Crystal Palace',
                'location' => 'Bangalore, Karnataka',
                'capacity' => 100,
                'description' => 'Intimate palace with crystal chandeliers and premium services',
                'price_per_hour' => 3500,
            ],
        ];

        foreach ($palaces as $palaceData) {
            $palace = Palace::create($palaceData);

            // Create menu for each palace
            $menu = Menu::create([
                'name' => $palace->name . ' Menu',
                'description' => 'Premium catering menu for ' . $palace->name,
                'palace_id' => $palace->id,
            ]);

            // Create sample menu items
            $menuItems = [
                [
                    'name' => 'Chicken Biryani',
                    'description' => 'Aromatic basmati rice with tender chicken and spices',
                    'price' => 450,
                    'category' => 'non-veg',
                    'is_available' => true,
                ],
                [
                    'name' => 'Paneer Tikka',
                    'description' => 'Grilled cottage cheese with Indian spices',
                    'price' => 350,
                    'category' => 'veg',
                    'is_available' => true,
                ],
                [
                    'name' => 'Butter Chicken',
                    'description' => 'Creamy tomato-based curry with tender chicken',
                    'price' => 500,
                    'category' => 'non-veg',
                    'is_available' => true,
                ],
                [
                    'name' => 'Dal Makhani',
                    'description' => 'Slow-cooked black lentils with cream and butter',
                    'price' => 250,
                    'category' => 'veg',
                    'is_available' => true,
                ],
                [
                    'name' => 'Gulab Jamun',
                    'description' => 'Sweet milk dumplings in sugar syrup',
                    'price' => 150,
                    'category' => 'custom',
                    'is_available' => true,
                ],
            ];

            foreach ($menuItems as $itemData) {
                MenuItem::create([
                    ...$itemData,
                    'menu_id' => $menu->id,
                ]);
            }
        }

        echo "Sample palaces and menus created successfully!\n";
    }
} 