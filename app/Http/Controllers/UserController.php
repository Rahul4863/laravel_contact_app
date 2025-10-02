<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
class UserController extends Controller
{
   function showIndex()
   {
      return view('welcome');
   }
   function ShowRegister()
   {
      return view('Register');
   }
   function UserRegister(Request $request)
   {
      $request->validate([
         'name' => 'required|string|max:255',
         'email' => 'required|email|unique:admins,email',
         'password' => 'required|min:6',
         'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
      ]);
      $photoName = null;
      if ($request->hasFile('photo')) {
         $destinationPath = public_path('uploads/admins');

         // Create directory if it doesn't exist
         if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true); // recursive = true
         }

         $photoName = time() . '_' . $request->photo->getClientOriginalName();
         $request->photo->move($destinationPath, $photoName);
      }
      DB::table('users')->insert([
         'name' => $request->name,
         'email' => $request->email,
         'password' => Hash::make($request->password),
         'photo' => $photoName,
         'status' => '1',
         'created_at' => now(),
         'updated_at' => now(),
      ]);
      return redirect()->back()->with('success', 'Admin registered successfully!');
   }
   function loginUser(Request $request)
   {
      $request->validate([
         'email' => 'required|email',
         'password' => 'required'
      ]);

      // Try to login using Auth with default users table
      if (Auth::attempt($request->only('email', 'password'))) {
         if (Auth::check()) {
            return redirect()->route('dashboard')->with('success', 'Login successful');
         }
      }

      // If login fails
      return back()->with('error', 'Invalid email or password');
   }
   public function logout(Request $request)
   {
      Auth::logout(); // logout the user

      $request->session()->invalidate(); // clear session
      $request->session()->regenerateToken(); // protect against CSRF

      return redirect('/')->with('success', 'You have been logged out.');
   }
   public function store(Request $request)
   {
      // Validate request
      $request->validate([
         'name' => 'required|string|max:255',
         'email' => 'required|email',
         'mobile' => 'required|string|max:15',
         'city' => 'required|string|max:100',
         'state' => 'required|string|max:100',
         'postal_code' => 'required|string|max:10',
         'address' => 'required|string|max:500',
         'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
      ]);

      // Handle file upload
      $photoName = null;
      if ($request->hasFile('photo')) {
         $photoName = time() . '_' . $request->photo->getClientOriginalName();
         $request->photo->move(public_path('uploads/contacts'), $photoName);
      }

      // Insert using Query Builder
      DB::table('contacts')->insert([
         'user_id' => Auth::id(),   // ✅ Store logged-in user ID
         'name' => $request->name,
         'email' => $request->email,
         'mobile' => $request->mobile,
         'city' => $request->city,
         'state' => $request->state,
         'postal_code' => $request->postal_code,
         'address' => $request->address,
         'photo' => $photoName,
         'created_at' => now(),
         'updated_at' => now(),
      ]);

      return redirect()->route('contact')->with('success', 'Contact added successfully!');
   }
   public function ShowContact()
   {
      $users = DB::table('contacts')
         ->where('user_id', Auth::id()) // only logged-in user's contacts
         ->get();
      return view('contact.contact', ['contacts' => $users]);
   }
   public function edit($id)
   {
      $contact = DB::table('contacts')->where('id', $id)->first();
      return view('contact.edit-contact', ['contact' => $contact]);
   }

   public function update(Request $request, $id)
   {

      // Validate request
      $request->validate([
         'name' => 'required|string|max:255',
         'email' => 'required|email',
         'mobile' => 'required|string|max:15',
         'city' => 'required|string|max:100',
         'state' => 'required|string|max:100',
         'postal_code' => 'required|string|max:10',
         'address' => 'required|string|max:500',
         'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
      ]);

      // Fetch existing contact
      $contact = DB::table('contacts')->where('id', $id)->first();
      if (!$contact) {
         return redirect()->back()->with('error', 'Contact not found.');
      }

      // Handle file upload
      $photoName = $contact->photo;
      if ($request->hasFile('photo')) {
         // Delete old photo if exists
         if ($contact->photo && file_exists(public_path('uploads/contacts/' . $contact->photo))) {
            unlink(public_path('uploads/contacts/' . $contact->photo));
         }
         // Upload new photo
         $photoName = time() . '_' . $request->photo->getClientOriginalName();
         $request->photo->move(public_path('uploads/contacts'), $photoName);
      }

      // Update using Query Builder
      DB::table('contacts')->where('id', $id)->update([
         'name' => $request->name,
         'email' => $request->email,
         'mobile' => $request->mobile,
         'city' => $request->city,
         'state' => $request->state,
         'postal_code' => $request->postal_code,
         'address' => $request->address,
         'photo' => $photoName,
         'updated_at' => now(),
      ]);

      return redirect()->route('contact')->with('success', 'Contact updated successfully!');
   }
   public function destroy($id)
   {
      DB::table('contacts')->where('id', $id)->delete();

      return redirect()->back()->with('contact_deleted', 'Contact deleted successfully!');
   }
   public function updatePassword(Request $request)
{
     
    $request->validate([
        'old_password' => 'required',
        'new_password' => 'required|min:2|confirmed',
        'new_password_confirmation' => 'required'
    ]);

    $userId = Auth::id();
    // Get the current password from the database
    $user = DB::table('users')->where('id', $userId)->first();
    if (!$user) {
        return back()->withErrors(['user' => 'User not found']);
    }
    if (!Hash::check($request->old_password, $user->password)) {
        return back()->withErrors(['old_password' => 'Old password does not match']);
    }
    if ($request->new_password !== $request->new_password_confirmation) {
        return back()->withErrors(['confirm_password' => 'New password and confirm password do not match']);
    }
    DB::table('users')->where('id', $userId)->update([
        'password' => Hash::make($request->new_password),
        'updated_at' => now(), // optional if your table has timestamps
    ]);

    // Logout the user
    Auth::logout();

    // Redirect to home or any page
    return redirect('/')->with('passwordchange', 'Password changed successfully. Please log in again.');
}

}