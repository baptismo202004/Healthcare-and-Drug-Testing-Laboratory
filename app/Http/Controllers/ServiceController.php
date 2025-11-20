<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderByDesc('created_at')->get();
        return view('admin.services', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
        ]);

        Service::create($data);
        return back()->with('success', 'Service created successfully.');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
        ]);

        $service = Service::findOrFail($id);
        $service->update($data);
        return back()->with('success', 'Service updated successfully.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $hasBookings = DB::table('bookings')->where('service_id', $service->id)->exists();
        if ($hasBookings) {
            return back()->with('error', 'Cannot delete: service has existing bookings.');
        }
        $service->delete();
        return back()->with('success', 'Service deleted successfully.');
    }
}
