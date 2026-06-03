<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MenuController extends Controller
{


    // List all menus
    public function index(Request $request)
    {
        $query = Menu::with('menuItems');
        
        if ($request->has('palace_id')) {
            $query->where('palace_id', $request->palace_id);
        }
        
        return response()->json($query->get());
    }

    // Show a single menu
    public function show($id)
    {
        $menu = Menu::with('menuItems')->findOrFail($id);
        return response()->json($menu);
    }

    // Create a menu for a palace
    public function store(Request $request)
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $validated = $request->validate([
            'palace_id' => 'required|exists:palaces,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $menu = Menu::create($validated);
        return response()->json($menu, 201);
    }

    // Update a menu
    public function update(Request $request, $id)
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $menu = Menu::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $menu->update($validated);
        return response()->json($menu);
    }

    // Delete a menu
    public function destroy($id)
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return response()->json(['message' => 'Menu deleted successfully']);
    }
} 