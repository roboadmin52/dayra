<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminStaffController extends Controller
{
    public function index()
    {
        $staffMembers = Staff::withTrashed()->get();
        return view('admin.staff.index', compact('staffMembers'));
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'phone' => 'nullable|string',
            'role' => 'required|in:admin,receptionist',
            'password' => 'required|string|min:8|confirmed',
            'pin' => 'required|string|digits:4',
        ]);

        $staff = Staff::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'pin_hash' => Hash::make($data['pin']),
            'is_active' => $request->has('is_active'),
        ]);

        AuditService::log(auth()->id(), 'staff_created', 'staff', $staff->id);

        return redirect()->route('admin.staff.index')->with('success', 'تم إضافة الموظف بنجاح');
    }

    public function edit(Staff $staff)
    {
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,' . $staff->id,
            'phone' => 'nullable|string',
            'role' => 'required|in:admin,receptionist',
        ]);

        $data['is_active'] = $request->has('is_active');
        $staff->update($data);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $staff->update(['password' => Hash::make($request->password)]);
        }

        AuditService::log(auth()->id(), 'staff_updated', 'staff', $staff->id);

        return redirect()->route('admin.staff.index')->with('success', 'تم تحديث بيانات الموظف');
    }

    public function updatePin(Request $request, Staff $staff)
    {
        $request->validate(['pin' => 'required|string|digits:4']);
        $staff->update(['pin_hash' => Hash::make($request->pin)]);

        AuditService::log(auth()->id(), 'staff_pin_updated', 'staff', $staff->id);

        return back()->with('success', 'تم تحديث رمز PIN بنجاح');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();
        return back()->with('success', 'تم تعطيل حساب الموظف');
    }

    public function restore($id)
    {
        Staff::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'تم استعادة حساب الموظف');
    }
}
