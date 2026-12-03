<?php

namespace Tests\Feature;

use App\Models\GroceryCategory;
use App\Models\GroceryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroceryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_category_and_grocery_item_and_toggle_status(): void
    {
        $this->post('/categories', [
            'name' => 'Kebutuhan Harian',
            'monthly_budget' => 1000000,
        ])->assertRedirect('/');

        $category = GroceryCategory::firstOrFail();

        $this->post('/items', [
            'category_id' => $category->id,
            'name' => 'Minyak Goreng 2L',
            'quantity' => 2,
            'unit' => 'pack',
            'estimated_price' => 36000,
        ])->assertRedirect('/');

        $item = GroceryItem::firstOrFail();
        $this->assertSame(72000, $item->subtotal);

        $this->patch("/items/{$item->id}/toggle")->assertRedirect('/');
        $this->assertTrue($item->fresh()->is_purchased);
    }
}
