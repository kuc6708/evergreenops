<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Farm;
use App\Models\Field;
use App\Models\InventoryLot;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Task;
use App\Models\TreeSpecies;
use App\Models\TreeTag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Demo user
        $user = User::firstOrCreate(
            ['email' => 'demo@evergreenops.test'],
            ['name' => 'Demo User', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );

        // Farm
        $farm = Farm::firstOrCreate(
            ['slug' => 'pine-ridge'],
            [
                'name' => 'Pine Ridge Christmas Trees',
                'address' => '4821 Ridge Rd',
                'city' => 'Asheville',
                'state' => 'NC',
                'zip' => '28803',
                'phone' => '(828) 555-0192',
                'email' => 'info@pineridgetrees.com',
                'timezone' => 'America/New_York',
                'season_start_date' => Carbon::create(2024, 11, 1),
                'season_end_date' => Carbon::create(2024, 12, 24),
                'sales_tax_rate' => 7.0,
                'default_reduce_inventory_on_reservation' => true,
            ]
        );

        $farm->users()->syncWithoutDetaching([$user->id => ['role' => 'owner']]);

        // Fields
        $fieldDefs = [
            ['name' => 'North Field', 'code' => 'NF', 'acres' => 8.5, 'status' => 'active'],
            ['name' => 'South Field', 'code' => 'SF', 'acres' => 6.2, 'status' => 'active'],
            ['name' => 'Back Ridge', 'code' => 'BR', 'acres' => 12.0, 'status' => 'active'],
            ['name' => 'Creek Bottom', 'code' => 'CB', 'acres' => 4.0, 'status' => 'active'],
            ['name' => 'Spruce Hill', 'code' => 'SH', 'acres' => 7.3, 'status' => 'active'],
            ['name' => 'Pre-Cut Lot', 'code' => 'PC', 'acres' => 1.5, 'status' => 'active'],
        ];
        $fields = [];
        foreach ($fieldDefs as $def) {
            $fields[$def['code']] = Field::firstOrCreate(
                ['farm_id' => $farm->id, 'name' => $def['name']],
                array_merge($def, ['farm_id' => $farm->id])
            );
        }

        // Species
        $speciesDefs = [
            ['common_name' => 'Fraser Fir', 'scientific_name' => 'Abies fraseri', 'default_price' => 85.00],
            ['common_name' => 'Douglas Fir', 'scientific_name' => 'Pseudotsuga menziesii', 'default_price' => 65.00],
            ['common_name' => 'Balsam Fir', 'scientific_name' => 'Abies balsamea', 'default_price' => 70.00],
            ['common_name' => 'Canaan Fir', 'scientific_name' => 'Abies balsamea var. phanerolepis', 'default_price' => 75.00],
            ['common_name' => 'Scotch Pine', 'scientific_name' => 'Pinus sylvestris', 'default_price' => 45.00],
            ['common_name' => 'White Pine', 'scientific_name' => 'Pinus strobus', 'default_price' => 50.00],
            ['common_name' => 'Blue Spruce', 'scientific_name' => 'Picea pungens', 'default_price' => 90.00],
            ['common_name' => 'Norway Spruce', 'scientific_name' => 'Picea abies', 'default_price' => 60.00],
        ];
        $species = [];
        foreach ($speciesDefs as $def) {
            $species[$def['common_name']] = TreeSpecies::firstOrCreate(
                ['farm_id' => $farm->id, 'common_name' => $def['common_name']],
                array_merge($def, ['farm_id' => $farm->id, 'active' => true])
            );
        }

        // Inventory lots
        $lotDefs = [
            ['NF', 'Fraser Fir', '5_6', 'premium', 120, 8, 15, 65.00],
            ['NF', 'Fraser Fir', '6_7', 'premium', 80, 12, 18, 85.00],
            ['NF', 'Fraser Fir', '7_8', 'premium', 45, 6, 12, 110.00],
            ['NF', 'Balsam Fir', '6_7', 'standard', 60, 5, 10, 70.00],
            ['SF', 'Douglas Fir', '5_6', 'standard', 90, 4, 20, 55.00],
            ['SF', 'Douglas Fir', '7_8', 'standard', 65, 8, 20, 75.00],
            ['SF', 'Canaan Fir', '6_7', 'premium', 55, 7, 14, 75.00],
            ['SF', 'Scotch Pine', '5_6', 'economy', 40, 2, 8, 40.00],
            ['BR', 'Canaan Fir', '8_9', 'premium', 30, 6, 9, 120.00],
            ['BR', 'Blue Spruce', '6_7', 'premium', 25, 4, 7, 95.00],
            ['BR', 'Blue Spruce', '7_8', 'premium', 18, 3, 5, 125.00],
            ['BR', 'Norway Spruce', '5_6', 'standard', 50, 3, 10, 55.00],
            ['CB', 'White Pine', '6_7', 'standard', 70, 5, 12, 50.00],
            ['CB', 'White Pine', '7_8', 'standard', 35, 3, 8, 65.00],
            ['SH', 'Fraser Fir', '8_9', 'premium', 22, 4, 6, 145.00],
            ['SH', 'Blue Spruce', '9_plus', 'premium', 8, 2, 3, 185.00],
            ['PC', 'Fraser Fir', '6_7', 'standard', 40, 6, 30, 80.00],
            ['PC', 'Douglas Fir', '5_6', 'standard', 55, 4, 25, 50.00],
        ];

        $lots = [];
        foreach ($lotDefs as [$fieldCode, $speciesName, $size, $grade, $avail, $res, $sold, $price]) {
            $lot = InventoryLot::firstOrCreate(
                [
                    'farm_id' => $farm->id,
                    'field_id' => $fields[$fieldCode]->id,
                    'tree_species_id' => $species[$speciesName]->id,
                    'size_class' => $size,
                    'grade' => $grade,
                ],
                [
                    'count_available' => $avail,
                    'count_reserved' => $res,
                    'count_sold' => $sold,
                    'estimated_price' => $price,
                    'planting_year' => rand(2015, 2019),
                ]
            );
            $lots[] = $lot;
        }

        // Customers (30)
        $firstNames = ['James', 'Mary', 'Robert', 'Patricia', 'John', 'Jennifer', 'Michael', 'Linda', 'William', 'Barbara', 'David', 'Susan', 'Richard', 'Jessica', 'Joseph', 'Sarah', 'Thomas', 'Karen', 'Charles', 'Lisa', 'Gary', 'Nancy', 'Steven', 'Betty', 'Edward', 'Margaret', 'Brian', 'Sandra', 'Ronald', 'Ashley'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Wilson', 'Anderson', 'Taylor', 'Thomas', 'Jackson', 'White', 'Harris', 'Martin', 'Thompson', 'Moore', 'Young', 'Allen', 'King', 'Wright', 'Hill', 'Scott', 'Green', 'Adams', 'Nelson', 'Baker', 'Mitchell', 'Carter'];

        $customers = [];
        for ($i = 0; $i < 30; $i++) {
            $first = $firstNames[$i];
            $last = $lastNames[$i];
            $customers[] = Customer::firstOrCreate(
                ['farm_id' => $farm->id, 'first_name' => $first, 'last_name' => $last],
                [
                    'email' => strtolower($first . '.' . $last) . '@example.com',
                    'phone' => sprintf('(%d) %d-%d', rand(200, 999), rand(200, 999), rand(1000, 9999)),
                    'city' => 'Asheville',
                    'state' => 'NC',
                    'marketing_opt_in' => rand(0, 1),
                ]
            );
        }

        // Products
        $productDefs = [
            ['Wreath 24"', 'wreath', 28.00, 60, 35],
            ['Wreath 36"', 'wreath', 48.00, 30, 18],
            ['Garland Bundle', 'garland', 22.00, 40, 22],
            ['Tree Stand', 'stand', 35.00, 25, 15],
            ['Delivery', 'delivery', 45.00, 0, 8],
            ['Parking', 'parking', 5.00, 0, 40],
            ['Hayride', 'hayride', 8.00, 0, 28],
            ['Hot Chocolate', 'food', 3.00, 100, 65],
        ];
        $products = [];
        foreach ($productDefs as [$name, $type, $price, $onHand, $sold]) {
            $products[] = Product::firstOrCreate(
                ['farm_id' => $farm->id, 'name' => $name],
                ['type' => $type, 'unit_price' => $price, 'quantity_on_hand' => $onHand, 'quantity_sold' => $sold, 'active' => true, 'low_stock_threshold' => $onHand > 0 ? 5 : 0]
            );
        }

        // Tree tags (40 tags)
        $tagStatuses = array_merge(
            array_fill(0, 5, 'available'),
            array_fill(0, 20, 'reserved'),
            array_fill(0, 10, 'sold'),
            array_fill(0, 3, 'cancelled'),
            array_fill(0, 2, 'lost')
        );
        shuffle($tagStatuses);

        $tagSpecies = [$species['Fraser Fir'], $species['Douglas Fir'], $species['Canaan Fir'], $species['Blue Spruce']];
        $tagFields = [$fields['NF'], $fields['SF'], $fields['BR'], $fields['PC']];

        for ($i = 1; $i <= 40; $i++) {
            $tagNum = 'PR-' . str_pad($i, 3, '0', STR_PAD_LEFT);
            if (TreeTag::where('farm_id', $farm->id)->where('tag_number', $tagNum)->exists()) continue;

            $sp = $tagSpecies[array_rand($tagSpecies)];
            $fld = $tagFields[array_rand($tagFields)];
            $status = $tagStatuses[$i - 1];
            $sizeFt = round(rand(55, 95) / 10, 1);
            $price = $sp->default_price + rand(-10, 20);
            $customer = ($status === 'reserved' || $status === 'sold') ? $customers[array_rand($customers)] : null;

            TreeTag::create([
                'farm_id' => $farm->id,
                'field_id' => $fld->id,
                'tree_species_id' => $sp->id,
                'tag_number' => $tagNum,
                'size_feet' => $sizeFt,
                'price' => $price,
                'status' => $status,
                'customer_id' => $customer?->id,
                'reserved_at' => in_array($status, ['reserved', 'sold']) ? Carbon::now()->subDays(rand(1, 20)) : null,
                'sold_at' => $status === 'sold' ? Carbon::now()->subDays(rand(0, 10)) : null,
            ]);
        }

        // Sales (50 sales over the current season)
        $paymentMethods = ['cash', 'card', 'check', 'card', 'cash', 'card'];
        $saleCount = Sale::where('farm_id', $farm->id)->count();
        $startNum = $saleCount + 1;

        for ($s = $startNum; $s < $startNum + 50; $s++) {
            $saleDate = Carbon::create(2024, 11, 15)->addDays(rand(0, 39));
            $customer = rand(0, 1) ? $customers[array_rand($customers)] : null;
            $pm = $paymentMethods[array_rand($paymentMethods)];

            $sale = Sale::create([
                'farm_id' => $farm->id,
                'customer_id' => $customer?->id,
                'sale_number' => 'SALE-' . str_pad($s, 5, '0', STR_PAD_LEFT),
                'sale_date' => $saleDate,
                'subtotal' => 0,
                'tax' => 0,
                'discount' => 0,
                'total' => 0,
                'payment_method' => $pm,
                'payment_status' => 'paid',
            ]);

            $subtotal = 0;
            // Random tree from inventory (untagged)
            $lot = $lots[array_rand($lots)];
            $treePrice = $lot->estimated_price + rand(-5, 15);
            SaleItem::create([
                'sale_id' => $sale->id,
                'farm_id' => $farm->id,
                'inventory_lot_id' => $lot->id,
                'item_type' => 'tree',
                'description' => "{$lot->treeSpecies->common_name} {$lot->size_label}",
                'quantity' => 1,
                'unit_price' => $treePrice,
                'total' => $treePrice,
            ]);
            $subtotal += $treePrice;

            // 40% chance of an add-on product
            if (rand(0, 9) < 4) {
                $prod = $products[array_rand($products)];
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'farm_id' => $farm->id,
                    'product_id' => $prod->id,
                    'item_type' => $prod->type,
                    'description' => $prod->name,
                    'quantity' => 1,
                    'unit_price' => $prod->unit_price,
                    'total' => $prod->unit_price,
                ]);
                $subtotal += $prod->unit_price;
            }

            $tax = round($subtotal * 0.07, 2);
            $sale->update([
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $subtotal + $tax,
            ]);
        }

        // Tasks
        $taskDefs = [
            ['Shear North Field', 'shearing', 'NF', 'high', 'open'],
            ['Mow South Field', 'mowing', 'SF', 'normal', 'open'],
            ['Repair wagon', 'repair', null, 'high', 'in_progress'],
            ['Tag Fraser Fir rows', 'tagging', 'NF', 'normal', 'open'],
            ['Staff checkout tent', 'staffing', null, 'urgent', 'open'],
            ['Order wreath supplies', 'other', null, 'normal', 'done'],
            ['Update parking signs', 'repair', null, 'low', 'open'],
            ['Check lights in retail barn', 'repair', null, 'normal', 'open'],
            ['Count pre-cut inventory', 'harvest', 'PC', 'high', 'open'],
            ['Prepare opening weekend', 'staffing', null, 'urgent', 'done'],
        ];
        foreach ($taskDefs as [$title, $type, $fieldCode, $priority, $status]) {
            if (!Task::where('farm_id', $farm->id)->where('title', $title)->exists()) {
                Task::create([
                    'farm_id' => $farm->id,
                    'field_id' => $fieldCode ? $fields[$fieldCode]->id : null,
                    'title' => $title,
                    'type' => $type,
                    'priority' => $priority,
                    'status' => $status,
                    'due_date' => Carbon::now()->addDays(rand(1, 14)),
                    'completed_at' => $status === 'done' ? Carbon::now()->subDays(rand(1, 5)) : null,
                ]);
            }
        }

        $this->command->info('Demo seeded: Pine Ridge Christmas Trees');
    }
}
