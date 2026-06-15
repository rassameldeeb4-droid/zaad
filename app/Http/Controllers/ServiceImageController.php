<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceImageController extends Controller
{
    public function edit(Service $service)
    {
        return view('admin.service-image', compact('service'));
    }

    public function upload(Request $request, Service $service)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }

        $path = $request->file('image')->store('services', 'public');
        $service->update(['image' => $path]);

        return redirect()->route('filament.admin.resources.services.edit', $service)
            ->with('success', 'تم رفع الصورة بنجاح');
    }

    public function destroy(Service $service)
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
            $service->update(['image' => null]);
        }

        return redirect()->route('filament.admin.resources.services.edit', $service)
            ->with('success', 'تم حذف الصورة');
    }
}
