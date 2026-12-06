<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /* ----------------------------------------------------------------- */
    /* Admin: product management                                         */
    /* ----------------------------------------------------------------- */

    public function addItem(Request $request)
    {
        $data = $this->validateItem($request, true);

        $item = new Item();
        $item->fill($this->attributes($request, $data));
        $item->image = $this->storeImage($request->file('image'));
        $item->gallery = $this->storeGallery($request);
        $item->save();

        return redirect()->back()->with('success', 'Item added successfully.');
    }

    public function updateItem(Request $request, $id)
    {
        $item = Item::find($id);

        if (!$item) {
            return redirect()->route('product')->with('fail', 'Item not found');
        }

        $data = $this->validateItem($request, false);
        $item->fill($this->attributes($request, $data));

        if ($request->hasFile('image')) {
            $this->deletePublicFile($item->image);
            $item->image = $this->storeImage($request->file('image'));
        }

        $gallery = (array) ($item->gallery ?? []);
        foreach ((array) $request->input('remove_gallery', []) as $path) {
            if (in_array($path, $gallery, true)) {
                $this->deletePublicFile($path);
                $gallery = array_values(array_diff($gallery, [$path]));
            }
        }
        $item->gallery = array_merge($gallery, $this->storeGallery($request)) ?: null;

        $item->save();

        return redirect()->route('product')->with('success', 'Item updated successfully');
    }

    public function displayItems()
    {
        $items = Item::all();
        return view('admin/product', compact('items'));
    }

    public function deleteItem(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return redirect()->back()->with('success', 'Item deleted successfully.');
    }

    public function editItem($id)
    {
        $item = Item::findOrFail($id);
        return view('admin/editproduct', compact('item'));
    }

    public function searchItems(Request $request)
    {
        $query = $request->input('query');

        $items = Item::where('item', 'LIKE', "%$query%")
            ->orWhere('description', 'LIKE', "%$query%")
            ->get();

        return view('admin/product', compact('items'));
    }

    private function validateItem(Request $request, bool $creating): array
    {
        return $request->validate([
            'item' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => ($creating ? 'required' : 'nullable') . '|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'gallery' => 'nullable|array|max:8',
            'gallery.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'qty' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|gt:price',
            'brand' => 'nullable|string|max:100',
            'gender' => ['nullable', Rule::in(array_keys(config('shop.genders')))],
            'concentration' => ['nullable', Rule::in(array_keys(config('shop.concentrations')))],
            'size_ml' => 'nullable|integer|min:1|max:5000',
            'fragrance_family' => 'nullable|string|max:50',
            'top_notes' => 'nullable|string|max:1000',
            'heart_notes' => 'nullable|string|max:1000',
            'base_notes' => 'nullable|string|max:1000',
            'scent_character' => 'nullable|string|max:255',
            'longevity' => 'nullable|string|max:255',
            'sillage' => 'nullable|string|max:255',
            'occasion' => 'nullable|string|max:255',
            'season' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:255',
        ], ['original_price.gt' => 'The original price must be higher than the selling price.']);
    }

    private function attributes(Request $request, array $data): array
    {
        $attributes = collect($data)->except(['image', 'gallery'])->map(
            fn ($value) => is_string($value) ? (trim($value) === '' ? null : trim($value)) : $value
        )->all();

        $attributes['is_featured'] = $request->boolean('is_featured');
        $attributes['is_exclusive'] = $request->boolean('is_exclusive');

        return $attributes;
    }

    private function storeImage($file): string
    {
        $name = time() . '_' . bin2hex(random_bytes(4)) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images'), $name);

        return 'images/' . $name;
    }

    private function storeGallery(Request $request): array
    {
        return array_map(fn ($file) => $this->storeImage($file), (array) $request->file('gallery', []));
    }

    private function deletePublicFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'images/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }

    /* ----------------------------------------------------------------- */
    /* Customer: wishlist                                                */
    /* ----------------------------------------------------------------- */

    public function addToWishlist(Request $request)
    {
        $data = $request->validate(['item_id' => 'required|integer|exists:items,id']);
        $userId = Auth::id();

        $existing = Wishlist::where('user_id', $userId)->where('item_id', $data['item_id'])->first();

        if ($existing && $request->boolean('toggle')) {
            $existing->delete();
            $message = 'Removed from your wishlist.';
            $inWishlist = false;
        } else {
            Wishlist::firstOrCreate(['user_id' => $userId, 'item_id' => $data['item_id']]);
            $message = 'Saved to your wishlist.';
            $inWishlist = true;
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'in_wishlist' => $inWishlist]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function displayWishlists()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->whereHas('item')
            ->with(['item' => fn ($q) => $q->withRatings()])
            ->latest()
            ->get();

        return view('shop.wishlist', compact('wishlists'));
    }

    public function destroy($id)
    {
        $wishlist = Wishlist::findOrFail($id);

        if ((int) $wishlist->user_id !== (int) Auth::id()) {
            return redirect()->back()->with('fail', 'You are not authorized to delete this wishlist.');
        }

        $wishlist->delete();

        return redirect()->back()->with('success', 'Removed from your wishlist.');
    }
}
