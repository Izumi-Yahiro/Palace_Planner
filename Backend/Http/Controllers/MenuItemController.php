<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MenuItemController extends Controller
{
    public function index()
    {
        try {
            $menuItems = MenuItem::with('menu')->get();
            return response()->json($menuItems);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch menu items'], 500);
        }
    }

    public function show($id)
    {
        try {
            $menuItem = MenuItem::with('menu')->findOrFail($id);
            return response()->json($menuItem);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Menu item not found'], 404);
        }
    }

    public function store(Request $request)
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'menu_id' => 'required|exists:menus,id',
            'category' => 'required|in:veg,non-veg,custom',
            'is_available' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $menuItem = MenuItem::create($request->all());
            return response()->json($menuItem, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to create menu item'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'menu_id' => 'sometimes|required|exists:menus,id',
            'category' => 'sometimes|required|in:veg,non-veg,custom',
            'is_available' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $menuItem = MenuItem::findOrFail($id);
            $menuItem->update($request->all());
            return response()->json($menuItem);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update menu item'], 500);
        }
    }

    public function destroy($id)
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        try {
            $menuItem = MenuItem::findOrFail($id);
            $menuItem->delete();
            return response()->json(['message' => 'Menu item deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete menu item'], 500);
        }
    }
} 