<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * Signed-in customers' contact messages. Pages, authentication, cart, checkout
 * and account features now live in ShopController, AuthController,
 * CartController, CheckoutController and AccountController.
 */
class UserController extends Controller
{
    public function sendMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'image' => 'required|image',
            'comment' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('fail', $validator->errors()->first())->withInput();
        }

        $data['user_id'] = Auth::user()->id;
        $data['name'] = trim($request->input('name'));
        $data['email'] = trim($request->input('email'));
        $data['phone'] = trim($request->input('phone'));
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->storeAs('public/images', $imageName);
        $data['image'] = 'storage/images/' . $imageName;
        $data['comment'] = trim($request->input('comment'));

        if (Contact::create($data)) {
            return redirect()->route('contact')->with('success', 'Message sent successfully!');
        }

        return back()->with('fail', 'Something went wrong. Please try again.');
    }
}
