<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class InventoryController extends Controller
{
    public function index()
    {
        // Dummy data for inventory display
        $inventoryItems = [
            [
                'item_code' => 'SUP001',
                'name' => 'Dog Food Premium',
                'category' => 'Food',
                'quantity' => 50,
                'unit' => 'kg',
                'status' => 'in-stock',
                'last_updated' => '2024-01-20'
            ],
            [
                'item_code' => 'SUP002',
                'name' => 'Cat Food Regular',
                'category' => 'Food',
                'quantity' => 5,
                'unit' => 'kg',
                'status' => 'low-stock',
                'last_updated' => '2024-01-19'
            ],
            [
                'item_code' => 'SUP003',
                'name' => 'Antibiotics',
                'category' => 'Medicine',
                'quantity' => 0,
                'unit' => 'boxes',
                'status' => 'out-of-stock',
                'last_updated' => '2024-01-18'
            ],
            [
                'item_code' => 'SUP004',
                'name' => 'Pet Shampoo',
                'category' => 'Grooming',
                'quantity' => 25,
                'unit' => 'bottles',
                'status' => 'in-stock',
                'last_updated' => '2024-01-17'
            ],
            [
                'item_code' => 'SUP005',
                'name' => 'Cat Litter',
                'category' => 'Supplies',
                'quantity' => 8,
                'unit' => 'bags',
                'status' => 'low-stock',
                'last_updated' => '2024-01-16'
            ]
        ];

        return view('admin_dashboard.inventory', compact('inventoryItems'));
    }
} 