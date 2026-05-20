<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCustomization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Default customization groups applied to every product.
     *
     * Each outer array is one type group:
     *   [type, [label, price_add, is_default, sort_order], ...]
     */
    private array $defaultCustomizations = [
        [
            'type'    => 'size',
            'options' => [
                ['label' => 'S', 'price_add' => 0,  'is_default' => true,  'sort_order' => 1],
                ['label' => 'M', 'price_add' => 15, 'is_default' => false, 'sort_order' => 2],
                ['label' => 'L', 'price_add' => 30, 'is_default' => false, 'sort_order' => 3],
            ],
        ],
        [
            'type'    => 'sweetness',
            'options' => [
                ['label' => 'Non',    'price_add' => 0, 'is_default' => true,  'sort_order' => 1],
                ['label' => 'Less',   'price_add' => 0, 'is_default' => false, 'sort_order' => 2],
                ['label' => 'Medium', 'price_add' => 0, 'is_default' => false, 'sort_order' => 3],
                ['label' => 'Sweet',  'price_add' => 0, 'is_default' => false, 'sort_order' => 4],
            ],
        ],
        [
            'type'    => 'shot',
            'options' => [
                ['label' => 'Normal', 'price_add' => 0,  'is_default' => true,  'sort_order' => 1],
                ['label' => 'Shot+1', 'price_add' => 20, 'is_default' => false, 'sort_order' => 2],
                ['label' => 'Shot+2', 'price_add' => 40, 'is_default' => false, 'sort_order' => 3],
            ],
        ],
        [
            'type'    => 'syrup',
            'options' => [
                ['label' => 'None',     'price_add' => 0,  'is_default' => true,  'sort_order' => 1],
                ['label' => 'Vanilla',  'price_add' => 15, 'is_default' => false, 'sort_order' => 2],
                ['label' => 'Caramel',  'price_add' => 15, 'is_default' => false, 'sort_order' => 3],
                ['label' => 'Hazelnut', 'price_add' => 15, 'is_default' => false, 'sort_order' => 4],
            ],
        ],
        [
            'type'    => 'milk',
            'options' => [
                ['label' => 'None',       'price_add' => 0,  'is_default' => true,  'sort_order' => 1],
                ['label' => 'Oat',        'price_add' => 20, 'is_default' => false, 'sort_order' => 2],
                ['label' => 'Almond',     'price_add' => 20, 'is_default' => false, 'sort_order' => 3],
                ['label' => 'Full Cream', 'price_add' => 10, 'is_default' => false, 'sort_order' => 4],
            ],
        ],
        [
            'type'    => 'topping',
            'options' => [
                ['label' => 'None',          'price_add' => 0,  'is_default' => true,  'sort_order' => 1],
                ['label' => 'Whipped Cream', 'price_add' => 15, 'is_default' => false, 'sort_order' => 2],
                ['label' => 'Coffee Jelly',  'price_add' => 20, 'is_default' => false, 'sort_order' => 3],
            ],
        ],
    ];

    public function run(): void
    {
        $coffee = Category::where('slug', 'coffee')->firstOrFail();

        // -----------------------------------------------------------------
        // Espresso sub-group
        // -----------------------------------------------------------------
        $espressoProducts = [
            ['name' => 'Latte',              'base_price' => 80,  'is_recommended' => true,  'sort_order' => 1],
            ['name' => 'Americano',          'base_price' => 80,  'is_recommended' => true,  'sort_order' => 2],
            ['name' => 'Cappuccino',         'base_price' => 90,  'is_recommended' => false, 'sort_order' => 3],
            ['name' => 'Caramel Cold Foam',  'base_price' => 110, 'is_recommended' => true,  'sort_order' => 4],
            ['name' => 'Coffee Brown Sugar', 'base_price' => 105, 'is_recommended' => true,  'sort_order' => 5],
            ['name' => 'Cold Brew Malt',     'base_price' => 100, 'is_recommended' => true,  'sort_order' => 6],
        ];

        // -----------------------------------------------------------------
        // Drip sub-group
        // -----------------------------------------------------------------
        $dripProducts = [
            ['name' => 'Cold Foam',  'base_price' => 90, 'is_recommended' => false, 'sort_order' => 7],
            ['name' => 'Pour Over',  'base_price' => 95, 'is_recommended' => false, 'sort_order' => 8],
            ['name' => 'Cold Brew',  'base_price' => 85, 'is_recommended' => false, 'sort_order' => 9],
        ];

        $allProducts = array_merge($espressoProducts, $dripProducts);

        foreach ($allProducts as $productData) {
            $slug = Str::slug($productData['name']);

            $product = Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id'    => $coffee->id,
                    'name'           => $productData['name'],
                    'slug'           => $slug,
                    'description'    => null,
                    'image'          => null,
                    'base_price'     => $productData['base_price'],
                    'is_available'   => true,
                    'is_recommended' => $productData['is_recommended'],
                    'sort_order'     => $productData['sort_order'],
                ]
            );

            // Only create customizations when the product was just inserted,
            // to avoid duplicating on re-seed.
            if ($product->wasRecentlyCreated) {
                $this->createCustomizations($product);
            }
        }
    }

    /**
     * Attach all default customization options to the given product.
     */
    private function createCustomizations(Product $product): void
    {
        foreach ($this->defaultCustomizations as $group) {
            foreach ($group['options'] as $option) {
                ProductCustomization::create([
                    'product_id' => $product->id,
                    'type'       => $group['type'],
                    'label'      => $option['label'],
                    'price_add'  => $option['price_add'],
                    'is_default' => $option['is_default'],
                    'sort_order' => $option['sort_order'],
                ]);
            }
        }
    }
}
