<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Services\AuditService;
use Illuminate\Http\Request;

class AdminRoomController extends Controller
{
    public function index()
    {
        $rooms = Room::withTrashed()->orderBy('sort_order')->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_hour' => 'required|numeric|min:0',
            'capacity_soft' => 'required|integer|min:1',
            'capacity_hard' => 'required|integer|min:1',
            'default_booking_duration_minutes' => 'required|integer|min:1',
            'status' => 'required|in:active,maintenance,inactive',
            'cleaning_status' => 'required|in:ready,needs_cleaning',
            'sort_order' => 'required|integer',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        $room = Room::create($data);
        AuditService::log(auth()->id(), 'room_created', 'room', $room->id, $data);

        return redirect()->route('admin.rooms.index')->with('success', 'تم إنشاء الغرفة بنجاح');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_hour' => 'required|numeric|min:0',
            'capacity_soft' => 'required|integer|min:1',
            'capacity_hard' => 'required|integer|min:1',
            'default_booking_duration_minutes' => 'required|integer|min:1',
            'status' => 'required|in:active,maintenance,inactive',
            'cleaning_status' => 'required|in:ready,needs_cleaning',
            'sort_order' => 'required|integer',
        ]);

        $data['is_active'] = $request->has('is_active');

        $oldPrice = $room->price_per_hour;
        $room->update($data);

        if ($oldPrice != $room->price_per_hour) {
            AuditService::log(auth()->id(), 'room_price_changed', 'room', $room->id, ['old' => $oldPrice, 'new' => $room->price_per_hour]);
        }

        return redirect()->route('admin.rooms.index')->with('success', 'تم تحديث الغرفة بنجاح');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return back()->with('success', 'تم تعطيل الغرفة');
    }

    public function restore($id)
    {
        Room::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'تم استعادة الغرفة');
    }
}
