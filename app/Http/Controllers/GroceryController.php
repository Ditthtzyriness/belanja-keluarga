<?php

namespace App\Http\Controllers;

use App\Models\GroceryCategory;
use App\Models\GroceryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GroceryController extends Controller
{
    public function index(Request $request): View
    {
        $categoryFilter = $request->query('category');

        $categories = GroceryCategory::with('items')->orderBy('name')->get();
        $query = GroceryItem::with('category')->latest();

        if (!empty($categoryFilter)) {
            $query->where('category_id', (int) $categoryFilter);
        }

        $items = $query->get();

        $totalBudget = (int) $categories->sum('monthly_budget');
        $totalEstimated = (int) $items->sum(fn (GroceryItem $item) => $item->subtotal);
        $totalPurchased = (int) $items
            ->where('is_purchased', true)
            ->sum(fn (GroceryItem $item) => $item->subtotal);

        return view('groceries.index', [
            'categories' => $categories,
            'items' => $items,
            'selectedCategory' => $categoryFilter ? (int) $categoryFilter : null,
            'summary' => [
                'monthly_budget' => $totalBudget,
                'estimated_total' => $totalEstimated,
                'purchased_total' => $totalPurchased,
                'remaining_budget' => max(0, $totalBudget - $totalEstimated),
            ],
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'monthly_budget' => ['required', 'integer', 'min:0'],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'kategori';
        $slug = $baseSlug;
        $counter = 1;
        while (GroceryCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        GroceryCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'monthly_budget' => $validated['monthly_budget'],
        ]);

        return redirect()->route('groceries.index')->with('status', 'Kategori belanja berhasil ditambahkan.');
    }

    public function storeItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:grocery_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit' => ['required', 'string', 'max:24'],
            'estimated_price' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        GroceryItem::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'quantity' => $validated['quantity'],
            'unit' => $validated['unit'],
            'estimated_price' => $validated['estimated_price'],
            'is_purchased' => false,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('groceries.index')->with('status', 'Item belanja berhasil dicatat.');
    }

    public function togglePurchased(GroceryItem $item): RedirectResponse
    {
        $item->update([
            'is_purchased' => !$item->is_purchased,
        ]);

        return redirect()->route('groceries.index')->with('status', 'Status pembelian diperbarui.');
    }

    public function destroyItem(GroceryItem $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('groceries.index')->with('status', 'Item belanja dihapus.');
    }
}
