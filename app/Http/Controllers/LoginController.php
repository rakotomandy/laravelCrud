<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Login;
use Illuminate\Support\Facades\Hash; // Hash is used to securely encrypt passwords

class LoginController extends Controller
{
    // This controller handles all login-related operations (create, read, update, delete)

    /**
     * index() - Display all logins
     * Fetches all login records from the database and passes them to the list view
     */
    public function index()
    {
        // Login::all() retrieves all records from the 'login' table
        $logins = Login::all();
        
        // Return the 'list' view and pass the $logins variable to it
        // compact("logins") is shorthand for ['logins' => $logins]
        return view("list", compact("logins"));
    }
    
    /**
     * store() - Save a new login to the database
     * Receives form data from the welcome page, validates it, and stores it securely
     */
    public function store(Request $request)
    {
        // Validate incoming data:
        // - 'email' must be provided and be a valid email format
        // - 'password' must be provided and at least 3 characters long
        // If validation fails, Laravel automatically redirects back with errors
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:3',
        ]);

        // Create a new Login record with validated data
        // Hash::make() encrypts the password so it's not stored in plain text
        // This is a security best practice
        Login::create([
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Secure encryption of password
        ]);

        // After successful insertion, redirect to the 'list' page to show all logins
        // The 'return' keyword is important - it actually sends the redirect response
        return redirect("list");
    }


    /**
     * edit() - Show the edit form for a specific login
     * Retrieves a login record by ID and displays the edit form
     */
    public function edit($id)
    {
        // Login::find($id) queries the database for a login record with the matching ID
        // If not found, it returns null
        $login = Login::find($id);
        
        // Pass the login record to the 'edit' view so the form can display current values
        return view('edit', compact('login'));
    }

    /**
     * update() - Save changes to an existing login
     * Receives updated data from the edit form and updates the database record
     */
    public function update(Request $request, $id)
    {
        // Validate the incoming data (same rules as store())
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:3',
        ]);

        // Find the login record by ID
        $login = Login::find($id);
        
        // Update the record with new validated data
        // Hash::make() again encrypts the new password
        $login->update([
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Redirect to the list page with a success message
        // The ->with('success', '...') passes a flash message to show on the next page
        return redirect('list')->with('success', 'Login updated successfully');
    }

    /**
     * destroy() - Delete a login record
     * Finds a login by ID and removes it from the database
     */
    public function destroy($id)
    {
        // Find the login record by ID and delete it
        Login::find($id)->delete();
        
        // Redirect back to the list with a success message
        return redirect('list')->with('success', 'Login deleted successfully');
    }
}
