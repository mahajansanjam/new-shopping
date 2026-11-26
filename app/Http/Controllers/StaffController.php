<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $totalStaff = Staff::count();
        $deliveryBoys = Staff::where('role', 'Delivery Boy')->where('status', 'Active')->count();
        $activeStaff = Staff::where('status', 'Active')->count();
        $totalPayroll = (float) Staff::where('status', 'Active')->sum('salary');

        $search = trim((string) $request->input('search', ''));
        $filterRole = trim((string) $request->input('role', ''));
        $filterStatus = trim((string) $request->input('status', ''));

        $staffList = Staff::query()
            ->when(!empty($search), function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('alternate_phone', 'like', "%{$search}%")
                        ->orWhere('staff_code', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->when(!empty($filterRole), fn ($q) => $q->where('role', $filterRole))
            ->when(!empty($filterStatus), fn ($q) => $q->where('status', $filterStatus))
            ->orderByDesc('id')
            ->get();

        return view('staff.index', compact(
            'staffList',
            'totalStaff',
            'deliveryBoys',
            'activeStaff',
            'totalPayroll',
            'search',
            'filterRole',
            'filterStatus'
        ));
    }

    public function create(Request $request)
    {
        $prefillName = (string) $request->input('name', '');
        $prefillIdProof = (string) ($request->input('id_proof_number') ?? $request->input('aadhaar', ''));

        return view('staff.create', compact('prefillName', 'prefillIdProof'));
    }

    public function store(Request $request)
    {
        $name = trim((string) $request->input('name', ''));
        $phone = trim((string) $request->input('phone', ''));

        if (empty($name)) {
            return response()->json(['status' => 'error', 'message' => 'Staff full name is required.']);
        }
        if (empty($phone)) {
            return response()->json(['status' => 'error', 'message' => 'Primary mobile number is required.']);
        }

        $existing = Staff::where('phone', $phone)->first();
        if ($existing) {
            return response()->json([
                'status' => 'error',
                'message' => "A staff member with mobile number ({$phone}) already exists: " . e($existing->name),
            ]);
        }

        $maxId = (int) (Staff::max('id') ?? 0);
        $staffCode = 'STF-' . str_pad($maxId + 1, 4, '0', STR_PAD_LEFT);
        $role = trim((string) $request->input('role', 'Store Helper / Packer'));

        $staff = Staff::create([
            'staff_code' => $staffCode,
            'name' => $name,
            'phone' => $phone,
            'alternate_phone' => trim((string) $request->input('alternate_phone', '')),
            'email' => trim((string) $request->input('email', '')),
            'role' => $role,
            'salary' => (float) $request->input('salary', 0.00),
            'joining_date' => !empty($request->input('joining_date')) ? trim((string) $request->input('joining_date')) : date('Y-m-d'),
            'address' => trim((string) $request->input('address', '')),
            'shift_timing' => trim((string) $request->input('shift_timing', 'Full Day (8 AM - 8 PM)')),
            'id_proof_number' => trim((string) $request->input('id_proof_number', '')),
            'status' => trim((string) $request->input('status', 'Active')),
            'notes' => trim((string) $request->input('notes', '')),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Staff member \"{$staff->name}\" ({$staffCode}) added successfully to Mahajan Karyana Store!",
            'staff_id' => $staff->id,
            'staff_code' => $staffCode,
            'staff_name' => $staff->name,
            'role' => $role,
        ]);
    }

    public function edit(Staff $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $name = trim((string) $request->input('name', ''));
        $phone = trim((string) $request->input('phone', ''));

        if (empty($name)) {
            return response()->json(['status' => 'error', 'message' => 'Staff full name is required.']);
        }
        if (empty($phone)) {
            return response()->json(['status' => 'error', 'message' => 'Primary mobile number is required.']);
        }

        $duplicate = Staff::where('phone', $phone)->where('id', '!=', $staff->id)->first();
        if ($duplicate) {
            return response()->json([
                'status' => 'error',
                'message' => "Another staff member ({$duplicate->name}) already has mobile number: {$phone}",
            ]);
        }

        $staff->update([
            'name' => $name,
            'phone' => $phone,
            'alternate_phone' => trim((string) $request->input('alternate_phone', '')),
            'email' => trim((string) $request->input('email', '')),
            'role' => trim((string) $request->input('role', 'Store Helper / Packer')),
            'salary' => (float) $request->input('salary', 0.00),
            'joining_date' => !empty($request->input('joining_date')) ? trim((string) $request->input('joining_date')) : date('Y-m-d'),
            'address' => trim((string) $request->input('address', '')),
            'shift_timing' => trim((string) $request->input('shift_timing', 'Full Day (8 AM - 8 PM)')),
            'id_proof_number' => trim((string) $request->input('id_proof_number', '')),
            'status' => trim((string) $request->input('status', 'Active')),
            'notes' => trim((string) $request->input('notes', '')),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Staff details for \"{$name}\" updated successfully.",
        ]);
    }

    public function destroy(Request $request, Staff $staff)
    {
        $staff->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Staff member removed successfully from directory.',
            ]);
        }

        return redirect()->route('staff.index', ['deleted' => 1]);
    }
}
