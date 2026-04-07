<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
public function index(Request $request)
{
    $user = auth()->user();

    $addresses = $user->addresses()
        ->orderByDesc('is_default')
        ->orderByDesc('created_at')
        ->get();

    // if ($addresses->isNotEmpty()) {
    //     return redirect()->route('checkout.index');
    // }

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'addresses' => $addresses
        ]);
    }

    return view('User.Pages.Address.index', compact('addresses'));
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'region' => 'nullable|string|max:255',
            'street' => 'nullable|string|max:255',
            'building' => 'nullable|string|max:50',
            'floor' => 'nullable|string|max:50',
            'apartment' => 'nullable|string|max:50',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'is_default' => 'boolean'
        ]);

        $user = auth()->user();

        // If setting as default, remove default from other addresses
        if ($request->boolean('is_default')) {
            $user->addresses()->update(['is_default' => false]);
        }

        // If this is the first address, make it default
        if ($user->addresses()->count() === 0) {
            $validated['is_default'] = true;
        }

        $validated['user_id'] = $user->id;
        $validated['country'] = $request->country ?? 'Egypt';

        $address = Address::create($validated);

        return response()->json([
            'success' => true,
            'address' => $address,
            'message' => 'تم إضافة العنوان بنجاح'
        ]);
    }

    public function setDefault(Request $request, Address $address)
    {
        $user = auth()->user();

        // Check ownership
        if ($address->user_id !== $user->id) {
            abort(403, 'غير مصرح');
        }

        // Update all addresses to not default
        $user->addresses()->update(['is_default' => false]);

        // Set this address as default
        $address->update(['is_default' => true]);

        return response()->json([
            'success' => true,
            'message' => 'تم تعيين العنوان الافتراضي'
        ]);
    }

    public function destroy(Request $request, Address $address)
    {
        $user = auth()->user();

        // Check ownership
        if ($address->user_id !== $user->id) {
            abort(403, 'غير مصرح');
        }

        $wasDefault = $address->is_default;
        $address->delete();

        // If deleted address was default, set another as default
        if ($wasDefault) {
            $newDefault = $user->addresses()->first();
            if ($newDefault) {
                $newDefault->update(['is_default' => true]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'تم حذف العنوان'
        ]);
    }

    public function update(Request $request, Address $address)
    {
        $user = auth()->user();

        if ($address->user_id !== $user->id) {
            abort(403, 'غير مصرح');
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'city' => 'sometimes|required|string|max:255',
            'region' => 'nullable|string|max:255',
            'street' => 'nullable|string|max:255',
            'building' => 'nullable|string|max:50',
            'floor' => 'nullable|string|max:50',
            'apartment' => 'nullable|string|max:50',
            'lat' => 'sometimes|required|numeric|between:-90,90',
            'lng' => 'sometimes|required|numeric|between:-180,180',
            'is_default' => 'boolean'
        ]);

        if (isset($validated['is_default']) && $validated['is_default']) {
            $user->addresses()->update(['is_default' => false]);
        }

        $address->update($validated);

        return response()->json([
            'success' => true,
            'address' => $address,
            'message' => 'تم تحديث العنوان'
        ]);
    }
}
