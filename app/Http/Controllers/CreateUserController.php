<?php

namespace App\Http\Controllers;

use App\Models\User; // Assuming you have a User model already set up
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CreateUserController extends Controller
{
    // Show the form to create a new user
    public function index()
    {
        // Ambil semua data pengguna dari tabel users
        $users = User::all();

        // Kembalikan view dengan data pengguna
        return view('create_user.index', compact('users'));
    }
    public function create()
    {
        return view('create_user.create'); // create.blade.php for the form
    }

    // Store a new user in the database
    public function store(Request $request)
    {
        // Validate input data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'nim' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'program' => 'required|string|max:255',
            'year' => 'required|integer',
            'status' => 'required|string|max:255',
            'profile_picture' => 'nullable|image|max:2048', // optional
        ]);

        // Handle file upload if there's a profile picture
        if ($request->hasFile('profile_picture')) {
            $profilePicturePath = $request->file('profile_picture')->store('profile_pictures', 'public');
        } else {
            $profilePicturePath = null;
        }

        // Create new user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash the password
            'nim' => $request->nim,
            'phone' => $request->phone,
            'department' => $request->department,
            'program' => $request->program,
            'year' => $request->year,
            'status' => $request->status,
            'profile_picture' => $profilePicturePath,
        ]);

        // Redirect with success message
        return redirect()->route('create_user.store')->with('success', 'User created successfully');
    }

    // Show the form to edit an existing user
    public function edit($id)
    {
        $user = User::findOrFail($id); // Find the user or throw 404 if not found
        return view('create_user.edit', compact('user')); // edit.blade.php for the form
    }

    // Update an existing user's details
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id); // Find the user or throw 404 if not found

        // Validate input data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'nim' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'program' => 'required|string|max:255',
            'year' => 'required|integer',
            'status' => 'required|string|max:255',
            'profile_picture' => 'nullable|image|max:2048', // optional
        ]);

        // Handle file upload if there's a profile picture
        if ($request->hasFile('profile_picture')) {
            $profilePicturePath = $request->file('profile_picture')->store('profile_pictures', 'public');
        } else {
            $profilePicturePath = $user->profile_picture;
        }

        // Update user data
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password, // Only hash if password is set
            'nim' => $request->nim,
            'phone' => $request->phone,
            'department' => $request->department,
            'program' => $request->program,
            'year' => $request->year,
            'status' => $request->status,
            'profile_picture' => $profilePicturePath,
        ]);

        // Redirect with success message
        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }

    // Show details of a specific user
    public function show($id)
    {
        $user = User::findOrFail($id); // Find the user or throw 404 if not found
        return view('users.show', compact('user')); // show.blade.php for displaying details
    }
}
