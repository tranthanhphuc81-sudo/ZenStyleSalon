<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    // PUBLIC: List all services
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Service::all()
        ]);
    }

    // PROTECTED (Staff/Admin): Add new service
    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string',
            'price' => 'required|numeric',
            'duration_minutes' => 'required|integer|min:15', // Logic constraint
            'category' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('services', 'public');
            $data['image'] = $imagePath;
        }

        $service = Service::create($data);

        return response()->json(['message' => 'Service created successfully', 'data' => $service], 201);
    }

    // PROTECTED (Staff/Admin): Update service details
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        $data = $request->all();
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($service->image && Storage::disk('public')->exists($service->image)) {
                Storage::disk('public')->delete($service->image);
            }
            $imagePath = $request->file('image')->store('services', 'public');
            $data['image'] = $imagePath;
        }
        
        $service->update($data);
        return response()->json(['message' => 'Service updated', 'data' => $service]);
    }

    // ADMIN ONLY: Remove service
    public function destroy($id)
    {
        Service::destroy($id);
        return response()->json(['message' => 'Service deleted']);
    }
}