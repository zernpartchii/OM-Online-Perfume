<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Item;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ViewController extends Controller
{
    public function index()
    {
        $items = Item::all();
        return view('index', compact('items'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function login()
    {
        return view('login');
    }

    public function register()
    {
        return view('register');
    }

    public function searchproduct(Request $request)
    {
        $query = $request->input('query');

        $items = Item::where('item', 'LIKE', "%$query%")
            ->orWhere('description', 'LIKE', "%$query%")
            ->get();

        return view('index', compact('items'));
    }


    public function sendMessageGuest(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'image' => 'required|image',
            'comment' => 'required',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            // Redirect back with the first validation error message and input data
            return redirect()->back()->with('fail', $validator->errors()->first())->withInput();
        }

        // Trim and retrieve input data
        $randomId = mt_rand(1, 1000);
        $data['user_id'] = $randomId;
        $data['name'] = trim($request->input('name'));
        $data['email'] = trim($request->input('email'));
        $data['phone'] = trim($request->input('phone'));
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/images', $imageName); // Store the image file
        }
        $data['image'] = 'storage/images/' . $imageName;
        $data['comment'] = trim($request->input('comment'));

        // Create a new user record
        $contact = Contact::create($data);
        if ($contact) {
            // Set success message and flash it to the session
            return redirect()->route('contact')->with('success', 'Message sent successfully!');
        } else {
            // User creation failed, redirect back with a failure message
            return back()->with('fail', 'Opss!, Something wen wrong. Please try again.');
        }
    }
}
