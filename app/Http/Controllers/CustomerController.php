<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Lead;
use App\Services\CustomerMailerService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $totalCustomers = Customer::count();
        $totalUdhar = (float) Customer::sum('current_balance');
        $activeKhata = Customer::where('status', 'Active')->count();

        $search = trim((string) $request->input('search', ''));
        $filterType = trim((string) $request->input('khata_type', ''));

        $customers = Customer::query()
            ->when(!empty($search), function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('customer_code', 'like', "%{$search}%")
                        ->orWhere('landmark', 'like', "%{$search}%");
                });
            })
            ->when(!empty($filterType), fn ($q) => $q->where('khata_type', $filterType))
            ->orderByDesc('id')
            ->get();

        return view('customers.index', compact(
            'customers',
            'totalCustomers',
            'totalUdhar',
            'activeKhata',
            'search',
            'filterType'
        ));
    }

    public function create(Request $request)
    {
        $prefillName = (string) $request->input('name', '');
        $prefillAadhaar = (string) $request->input('aadhaar', '');

        return view('customers.create', compact('prefillName', 'prefillAadhaar'));
    }

    public function store(Request $request)
    {
        $name = trim((string) $request->input('name', ''));
        $phone = trim((string) $request->input('phone', ''));

        if (empty($name)) {
            return response()->json(['status' => 'error', 'message' => 'Customer name is required.']);
        }
        if (empty($phone)) {
            return response()->json(['status' => 'error', 'message' => 'Primary mobile number is required.']);
        }

        $existing = Customer::where('phone', $phone)->first();
        if ($existing) {
            return response()->json([
                'status' => 'error',
                'message' => "A customer with mobile number ({$phone}) already exists: " . e($existing->name),
            ]);
        }

        $maxId = (int) (Customer::max('id') ?? 0);
        $customerCode = 'CUST-' . str_pad($maxId + 1, 4, '0', STR_PAD_LEFT);
        $openingBalance = (float) ($request->input('opening_balance', 0.00));

        $customer = Customer::create([
            'customer_code' => $customerCode,
            'name' => $name,
            'phone' => $phone,
            'alternate_phone' => trim((string) $request->input('alternate_phone', '')),
            'email' => trim((string) $request->input('email', '')),
            'address' => trim((string) $request->input('address', '')),
            'landmark' => trim((string) $request->input('landmark', '')),
            'city' => trim((string) $request->input('city', 'Local')) ?: 'Local',
            'pincode' => trim((string) $request->input('pincode', '')),
            'khata_type' => trim((string) $request->input('khata_type', 'Regular Monthly')),
            'credit_limit' => (float) $request->input('credit_limit', 5000.00),
            'opening_balance' => $openingBalance,
            'current_balance' => $openingBalance,
            'ration_preferences' => trim((string) $request->input('ration_preferences', '')),
            'delivery_day' => trim((string) $request->input('delivery_day', 'Anytime')),
            'customer_tag' => trim((string) $request->input('customer_tag', 'Regular Customer')),
            'status' => trim((string) $request->input('status', 'Active')),
            'notes' => trim((string) $request->input('notes', '')),
        ]);

        // Keep leads table synchronized for backward compatibility
        Lead::create([
            'customer_name' => $customer->name,
            'phone' => $customer->phone,
            'email' => $customer->email,
            'product_interest' => $customer->ration_preferences ?: 'Monthly Ration',
            'expected_amount' => $openingBalance,
            'status' => 'New',
        ]);

        $emailResult = CustomerMailerService::sendWelcomeEmail($customer->toArray());

        return response()->json([
            'status' => 'success',
            'message' => "Customer \"{$customer->name}\" ({$customerCode}) added successfully to Mahajan Karyana Store!",
            'customer_id' => $customer->id,
            'customer_code' => $customerCode,
            'customer_name' => $customer->name,
            'email' => $customer->email,
            'email_sent' => $emailResult['success'] ?? false,
            'email_message' => $emailResult['message'] ?? '',
            'email_needs_config' => $emailResult['needs_config'] ?? false,
        ]);
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $name = trim((string) $request->input('name', ''));
        $phone = trim((string) $request->input('phone', ''));

        if (empty($name)) {
            return response()->json(['status' => 'error', 'message' => 'Customer name is required.']);
        }
        if (empty($phone)) {
            return response()->json(['status' => 'error', 'message' => 'Primary mobile number is required.']);
        }

        $duplicate = Customer::where('phone', $phone)->where('id', '!=', $customer->id)->first();
        if ($duplicate) {
            return response()->json([
                'status' => 'error',
                'message' => "Another customer ({$duplicate->name}) already has mobile number: {$phone}",
            ]);
        }

        $currentBalance = (float) $request->input('current_balance', 0.00);
        $rationPreferences = trim((string) $request->input('ration_preferences', ''));

        $customer->update([
            'name' => $name,
            'phone' => $phone,
            'alternate_phone' => trim((string) $request->input('alternate_phone', '')),
            'email' => trim((string) $request->input('email', '')),
            'address' => trim((string) $request->input('address', '')),
            'landmark' => trim((string) $request->input('landmark', '')),
            'city' => trim((string) $request->input('city', 'Local')) ?: 'Local',
            'pincode' => trim((string) $request->input('pincode', '')),
            'khata_type' => trim((string) $request->input('khata_type', 'Regular Monthly')),
            'credit_limit' => (float) $request->input('credit_limit', 5000.00),
            'current_balance' => $currentBalance,
            'ration_preferences' => $rationPreferences,
            'delivery_day' => trim((string) $request->input('delivery_day', 'Anytime')),
            'status' => trim((string) $request->input('status', 'Active')),
            'notes' => trim((string) $request->input('notes', '')),
        ]);

        Lead::where('phone', $phone)->limit(1)->update([
            'customer_name' => $name,
            'expected_amount' => $currentBalance,
            'product_interest' => $rationPreferences,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Customer details for {$name} updated successfully.",
        ]);
    }

    public function destroy(Request $request, Customer $customer)
    {
        $customer->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Customer removed successfully.',
            ]);
        }

        return redirect()->route('customers.index', ['deleted' => 1]);
    }
}
