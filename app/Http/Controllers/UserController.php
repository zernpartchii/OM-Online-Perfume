<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{

    public function index()
    {
        $items = Item::all();
        return view('users/index', compact('items'));
    }

    // The index method returns the view for the "users/index" page.
    // It is typically used to display the main page or landing page for the users.

    public function about()
    {
        return view('users/about');
    }

    public function profile($user_id)
    {
        $user = User::find($user_id);

        if (!$user) {
            // Handle the case when the user with the given user_id is not found
            // For example, you can redirect or show an error message
            return redirect()->back()->with('fail', 'User not found!');
        }
        return view('users/profile', ['user' => $user]);
    }

    // The about method returns the view for the "users/about" page.
    // It is used to display information or content about the users or the application.

    public function contact()
    {
        return view('users/contact');
    }

    // The contact method returns the view for the "users/contact" page.
    // It is used to display a contact form or contact information for the users.

    public function details($id)
    {
        $items = DB::select('SELECT * FROM `items` WHERE id = ?', [$id]);
        return view('users/details', compact('items'));
    }

    // The details method returns the view for the "users/details" page.
    // It is used to display detailed information or user-specific details.

    public function cart()
    {
        return view('users/cart');
    }

    // The cart method returns the view for the "users/cart" page.
    // It is used to display the user's shopping cart or items added to the cart.

    public function wishlist()
    {
        return view('users/wishlist');
    }

    // The wishlist method returns the view for the "users/wishlist" page.
    // It is used to display the user's wishlist or favorite items.

    public function registerUser(Request $request)
    {
        // Create a validator instance to validate the request data
        // The 'name' field is required
        // The 'email' field is required and must be a valid email format
        // The 'email' field must be unique in the 'users' table
        // The 'password' field is required and must have a minimum length of 6 characters

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            // Redirect back with the first validation error message and input data
            return redirect()->back()->with('fail', $validator->errors()->first())->withInput();
        }

        // Trim and retrieve input data
        $data['name'] = trim($request->input('name'));
        $data['email'] = trim($request->input('email'));
        $data['password'] = Hash::make(trim($request->input('password')));

        // Create a new user record
        $users = User::create($data);

        // Check if user creation is successful
        if ($users) {
            // Set success message and flash it to the session
            $successMessage = 'Account created successfully!';
            Session::flash('success', $successMessage);

            // Redirect to the login page
            return redirect('login');
        } else {
            // User creation failed, redirect back with a failure message
            return back()->with('fail', 'Registration failed. Please try again.');
        }
    }

    public function loginUser(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Authentication successful
            $user = User::where('email', '=', $request->email)->first();

            if ($user) {
                // Check the user role and redirect accordingly
                if ($user->role == 'admin') {
                    Session::put('adminName', $user->name);
                    $limitedName = strtok($user->name, ' ');
                    $successMessage = 'Welcome Admin! ' . $limitedName;
                    Session::flash('info', $successMessage);
                    return redirect()->route('dashboard');
                } else {
                    $successMessage = 'Welcome to OM Perfume Online!';
                    Session::put('user_id', $user->id);
                    Session::flash('info', $successMessage);
                    return redirect()->route('users/index');
                }
            }
        } else {
            // Authentication failed
            return back()->with('fail', 'Invalid credentials')->withInput();
            // return redirect()->back()->withErrors(['error' => 'Invalid credentials'])->withInput();
        }
    }


    public function logout()
    {
        Auth::logout();

        // Redirect the user to the desired location after logout
        return redirect()->route('login');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        $items = Item::where('item', 'LIKE', "%$query%")
            ->orWhere('description', 'LIKE', "%$query%")
            ->get();

        return view('users/index', compact('items'));
    }

    public function updateProfile(Request $request, User $user)
    {
        // Validate the incoming form data
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('fail', 'Opss!, Something went wrong.');
        }

        $user->update([
            'name' => $request->input('name'),
            'phone' => $request->input('phone'),
            'address' => $request->input('address'),
        ]);

        // Redirect back or return a response as needed
        // For example, you can redirect back to the profile page
        return redirect()->back()->with('success', 'Information updated successfully.');
    }


    public function updateAccount(Request $request, User $user)
    {
        // Validate the incoming form data
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6', // Updated password validation
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return redirect()->back()->with('fail', 'The password must be at least 6 characters long.');
        }

        // Update the user's profile data
        $user->update([
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);
        // Redirect back or return a response as needed
        // For example, you can redirect back to the profile page
        return redirect()->back()->with('success', 'Account updated successfully.');
    }

    public function purchase()
    {
        $user_id = Auth::user()->id; // Assuming you are using Laravel's authentication system
        $order_pending = Order::where('user_id', $user_id)->where('status', 'pending')->get();
        $order_process = Order::where('user_id', $user_id)->where('status', 'process')->get();
        $order_shipped = Order::where('user_id', $user_id)->where('status', 'shipped')->get();
        $order_delivered = Order::where('user_id', $user_id)->where('status', 'delivered')->get();
        $order_completed = Order::where('user_id', $user_id)->where('status', 'completed')->get();

        $order_pending_items_count = $order_pending->sum('total_items');
        $order_process_items_count = $order_process->sum('total_items');
        $order_shipped_items_count = $order_shipped->sum('total_items');
        $order_delivered_items_count = $order_delivered->sum('total_items');
        $order_completed_items_count = $order_completed->sum('total_items');

        return view('users.purchase', compact(
            'order_pending',
            'order_process',
            'order_shipped',
            'order_delivered',
            'order_completed',
            'order_pending_items_count',
            'order_process_items_count',
            'order_shipped_items_count',
            'order_delivered_items_count',
            'order_completed_items_count'
        ));
    }

    public function sendMessage(Request $request)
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
        $data['user_id'] = Auth::user()->id;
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
            return redirect()->route('users/contact')->with('success', 'Message sent successfully!');
        } else {
            // User creation failed, redirect back with a failure message
            return back()->with('fail', 'Opss!, Something wen wrong. Please try again.');
        }
    }
}
