<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Routing\Controller;

class UserController extends Controller
{


    /**
     * Display a listing of all users
     */
    public function index()
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $users = User::select('id', 'name', 'email', 'role', 'created_at')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json($users);
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        // Check if user is admin
        $currentUser = auth()->user();
        if (!$currentUser) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        if (!$currentUser->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,user',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user->only(['id', 'name', 'email', 'role', 'created_at'])
        ], 201);
    }

    /**
     * Display the specified user
     */
    public function show($id)
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $user = User::select('id', 'name', 'email', 'role', 'created_at')
                   ->findOrFail($id);

        return response()->json($user);
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        // Check if user is admin
        $currentUser = auth()->user();
        if (!$currentUser) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        if (!$currentUser->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'role' => 'required|in:admin,user',
        ]);

        // Prevent admin from changing their own role to user
        if ($user->id === auth()->id() && $request->role === 'user') {
            return response()->json([
                'message' => 'You cannot change your own role to user'
            ], 422);
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user->only(['id', 'name', 'email', 'role', 'created_at'])
        ]);
    }

    /**
     * Remove the specified user
     */
    public function destroy($id)
    {
        // Check if user is admin
        $currentUser = auth()->user();
        if (!$currentUser) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        if (!$currentUser->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $user = User::findOrFail($id);

        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return response()->json([
                'message' => 'You cannot delete your own account'
            ], 422);
        }

        // Prevent deleting other admins
        if ($user->role === 'admin') {
            return response()->json([
                'message' => 'Cannot delete admin users'
            ], 422);
        }

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }

    /**
     * Get comprehensive dashboard statistics
     */
    public function stats()
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $stats = [
            'totalUsers' => User::count(),
            'totalPalaces' => \App\Models\Palace::count(),
            'totalBookings' => \App\Models\Booking::count(),
            'totalMenus' => \App\Models\Menu::count(),
            'totalMenuItems' => \App\Models\MenuItem::count(),
            'revenue' => \App\Models\Booking::sum('total_amount'),
            'adminUsers' => User::where('role', 'admin')->count(),
            'regularUsers' => User::where('role', 'user')->count(),
            'recentUsers' => User::where('created_at', '>=', now()->subDays(30))->count(),
            'recentBookings' => \App\Models\Booking::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        return response()->json($stats);
    }
} 