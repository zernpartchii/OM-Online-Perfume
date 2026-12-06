<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Item;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ProductController extends Controller
{
    // Your other controller methods...
    public function addItem(Request $request)
    {
        $validatedData = $request->validate([
            'item' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image file
            'qty' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            // Move the file directly to the public directory
            $image->move(public_path('images'), $imageName);
        }

        $item = new Item();
        $item->item = $request->item;
        $item->description = $request->description;
        $item->image = 'images/' . $imageName; // Store relative path
        $item->qty = $request->qty;
        $item->price = $request->price;
        $item->save();

        // Redirect back to the page with a success message
        return redirect()->back()->with('success', 'Item added successfully.');
    }

    public function updateItem(Request $request, $id)
    {
        $item = Item::find($id);

        if (!$item) {
            return redirect()->route('product')->with('fail', 'Item not found');
        }

        $request->validate([
            'item' => 'required',
            'description' => 'required',
            'qty' => 'required|numeric',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Optional image validation
        ]);

        $item->item = $request->item;
        $item->description = $request->description;
        $item->qty = $request->qty;
        $item->price = $request->price;

        if ($request->hasFile('image')) {
            // Delete the old image (optional)
            if ($item->image && file_exists(public_path($item->image))) {
                unlink(public_path($item->image));
            }

            // Store new image in public folder
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/images'), $imageName); // Store image in public/storage/images

            $item->image = 'storage/images/' . $imageName; // Save correct path
        }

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

    public function addToWishlist(Request $request)
    {
        // Get the item ID from the form input
        $itemId = $request->input('item_id');

        // Check if the user is logged in and get the user ID
        $userId = Session::has('user_id') ? Session::get('user_id') : null;

        // Create a new Wishlist instance and assign values
        $wishlist = new Wishlist();
        $wishlist->item_id = $itemId;
        $wishlist->user_id = $userId;
        $wishlist->save();

        // Return a response or redirect the user
        return redirect()->back()->with('success', 'Item added to wishlist successfully!');
    }

    public function displayWishlists()
    {
        // Assuming you have authenticated user, retrieve the wishlists for the user
        $userWishlists = Wishlist::where('user_id', auth()->user()->id)
            ->with('item')
            ->get();

        return view('/users/wishlist', ['wishlists' => $userWishlists]);
    }

    public function destroy($id)
    {
        // Find the wishlist by its ID
        $wishlist = Wishlist::findOrFail($id);

        // Check if the wishlist belongs to the authenticated user (optional)
        if ($wishlist->user_id !== auth()->user()->id) {
            return redirect()->back()->with('fail', 'You are not authorized to delete this wishlist.');
        }

        // Delete the wishlist
        $wishlist->delete();

        return redirect()->back()->with('success', 'Wishlist deleted successfully.');
    }

    public function addToCart(Request $request)
    {
        $validatedData = $request->validate([
            'item_id' => 'required',
            'user_id' => 'required',
            'qty' => 'required|integer|min:1',
        ]);

        $cartItem = new Cart($validatedData);
        $cartItem->save();

        return redirect()->back()->with('success', 'Item added to cart successfully!');
    }

    public function displayCart()
    {
        // Assuming you have authenticated user, retrieve the cart items for the user
        $userCartItems = Cart::where('user_id', auth()->user()->id)
            ->with('item')
            ->get();

        return view('/users/cart', ['cartItems' => $userCartItems]);
    }

    public function deleteCartItem($id)
    {
        // Find the cart item based on the id
        $cartItem = Cart::findOrFail($id);

        // Get the price and quantity of the item being deleted
        $price = $cartItem->item->price;
        $quantity = $cartItem->qty;

        // Delete the cart item
        $cartItem->delete();

        // Recalculate the grand total
        $grandTotal = session()->get('grandTotal');
        $grandTotal -= ($price * $quantity);
        session()->put('grandTotal', $grandTotal);

        // Redirect back or return a response as needed
        return back()->with('success', 'Item deleted successfully');
    }
}
