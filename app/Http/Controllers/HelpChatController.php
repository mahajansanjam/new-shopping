<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\HelpChatMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HelpChatController extends Controller
{
    public function history()
    {
        $userId = (int) (Auth::id() ?? 0);
        $userName = Auth::user()->name ?? 'Store Owner';

        $messages = HelpChatMessage::query()
            ->when($userId > 0, fn ($q) => $q->where('user_id', $userId))
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->reverse()
            ->values()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'sender' => $msg->sender,
                    'message' => $msg->message,
                    'created_at' => $msg->created_at,
                    'time_formatted' => $msg->created_at ? $msg->created_at->format('h:i A') : '',
                ];
            });

        return response()->json([
            'status' => 'success',
            'history' => $messages,
            'user_name' => $userName,
        ]);
    }

    public function clear()
    {
        $userId = (int) (Auth::id() ?? 0);
        if ($userId > 0) {
            HelpChatMessage::where('user_id', $userId)->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Chat history cleared successfully.',
        ]);
    }

    public function send(Request $request)
    {
        $userId = (int) (Auth::id() ?? 0);
        $userName = Auth::user()->name ?? 'Store Owner';

        $userMsg = trim((string) ($request->input('message') ?? $request->json('message', '')));
        if (empty($userMsg)) {
            return response()->json(['status' => 'error', 'message' => 'Message cannot be empty.']);
        }

        HelpChatMessage::create([
            'user_id' => $userId,
            'user_name' => $userName,
            'sender' => 'user',
            'message' => $userMsg,
        ]);

        $lower = strtolower($userMsg);
        $botReply = '';
        $quickReplies = [];

        $dashboardUrl = route('dashboard');
        $customersUrl = route('customers.index');
        $addCustomerUrl = route('customers.create');
        $verifyAadhaarUrl = route('aadhaar.index');
        $staffUrl = route('staff.index');
        $addStaffUrl = route('staff.create');
        $testMailUrl = route('mail.test');

        if (preg_match('/(sale|revenue|gullak|order|bill|kamai|aaj ki|today sale|turnover)/i', $lower)) {
            $todayStats = Order::whereDate('created_at', Carbon::today())
                ->selectRaw('COALESCE(SUM(total_amount), 0) as revenue, COUNT(*) as count')
                ->first();
            $weekStats = Order::where('created_at', '>=', Carbon::today()->subDays(6)->startOfDay())
                ->selectRaw('COALESCE(SUM(total_amount), 0) as revenue, COUNT(*) as count')
                ->first();

            $botReply = "🌾 <b>Mahajan Karyana Live Sales Report:</b><br><br>"
                . "• <b>Today's Counter Sales:</b> ₹" . number_format((float) ($todayStats->revenue ?? 0), 2) . " <i>(" . (int) ($todayStats->count ?? 0) . " orders)</i><br>"
                . "• <b>Last 7 Days Sales Turnover:</b> ₹" . number_format((float) ($weekStats->revenue ?? 0), 2) . " <i>(" . (int) ($weekStats->count ?? 0) . " orders)</i><br><br>"
                . "You can view comprehensive analytics in the <a href='{$dashboardUrl}' class='fw-bold text-success'>Store Dashboard</a>.";

            $quickReplies = ['Customer Credit Balances', 'Ration Stock Alerts', 'Aadhaar Camera KYC'];
        } elseif (preg_match('/(khata|udhar|credit|balance|pending|customer count|kitne customer)/i', $lower)) {
            $totalCust = Customer::count();
            $totalKhata = (float) Customer::sum('current_balance');

            $botReply = "📒 <b>Customer Credit &amp; Khata Book Summary:</b><br><br>"
                . "• <b>Total Registered Customers:</b> {$totalCust}<br>"
                . "• <b>Total Outstanding Credit Balance:</b> <span class='text-danger fw-bold'>₹" . number_format($totalKhata, 2) . "</span><br><br>"
                . "You can manage customer ledgers, add credit, or clear payments in the <a href='{$customersUrl}' class='fw-bold text-success'>Customer Directory &amp; Khata</a>.";

            $quickReplies = ['How to Add a Customer?', "Today's Sales Report", 'Ration Stock Inventory'];
        } elseif (preg_match('/(stock|ration|inventory|item|saman|atta|rice|oil|cheeni|sugar)/i', $lower)) {
            $lowStock = Product::where('stock_qty', '<=', 10)->limit(5)->get();
            if ($lowStock->isNotEmpty()) {
                $lowList = $lowStock->map(fn ($p) => '• ' . e($p->name) . ' (' . e($p->category) . ") - <b>{$p->stock_qty} units remaining</b>")->toArray();
                $botReply = "⚠️ <b>Low Stock Ration Items (Reorder Required):</b><br><br>"
                    . implode('<br>', $lowList) . '<br><br>'
                    . 'Please reorder these essentials from your supplier promptly to maintain uninterrupted store stock.';
            } else {
                $botReply = "✅ <b>Ration &amp; Grocery Inventory Status:</b><br><br>"
                    . 'All essential grocery and ration items are well-stocked and operating normally.<br>'
                    . "You can review product inventory quantities in the <a href='{$dashboardUrl}#inventory' class='fw-bold text-success'>Store Inventory</a> section.";
            }

            $quickReplies = ["Today's Sales Report", 'Customer Credit Balances', 'Staff Directory'];
        } elseif (preg_match('/(aadhaar|kyc|camera|scanner|verify|scan)/i', $lower)) {
            $botReply = "📷 <b>Live Aadhaar Camera KYC Scanner Guide:</b><br><br>"
                . "1. Open <a href='{$verifyAadhaarUrl}' class='fw-bold text-success'>Aadhaar Live KYC</a> from the navigation sidebar.<br>"
                . "2. Click the <b>Turn On Camera</b> button.<br>"
                . "3. Hold any customer's Aadhaar card steadily inside the viewfinder frame.<br>"
                . "4. The camera performs instant optical recognition and verifies the UIDAI Verhoeff checksum. You can also print the <b>Official KYC Slip</b> with one click.";

            $quickReplies = ['Add Customer via Aadhaar', 'Open Aadhaar KYC Page', "Today's Sales Report"];
        } elseif (preg_match('/(add customer|naya customer|customer add|create customer|customer banana)/i', $lower)) {
            $botReply = "➕ <b>How to Register a New Customer:</b><br><br>"
                . "1. Navigate to the <a href='{$addCustomerUrl}' class='fw-bold text-success'>Add Customer</a> form.<br>"
                . "2. Fill in the customer's Name, Phone Number, Address, and Khata Category.<br>"
                . "3. You can click <b>Scan Aadhaar Card</b> to auto-fill all information in 1 second using the camera!<br>"
                . "4. Click Save to immediately add the customer to your active ledger.";

            $quickReplies = ['Open Add Customer Form', 'Aadhaar Live KYC', 'Customer Credit Balances'];
        } elseif (preg_match('/(staff|delivery|boy|helper|cashier|team|worker|naukar)/i', $lower)) {
            $staffCount = Staff::count();
            $botReply = "👔 <b>Store Staff &amp; Delivery Team:</b><br><br>"
                . "• <b>Total Registered Staff Members:</b> {$staffCount}<br>"
                . "• View all delivery personnel, cashiers, and helpers in the <a href='{$staffUrl}' class='fw-bold text-success'>Staff Directory</a>.<br>"
                . "• To onboard a new staff member, visit <a href='{$addStaffUrl}' class='fw-bold text-success'>Add Staff Member</a>.";

            $quickReplies = ['Staff Directory', 'Add Staff Member', "Today's Sales Report"];
        } elseif (preg_match('/(mail|email|mailtrap|notification|smtp)/i', $lower)) {
            $botReply = "✉️ <b>Email Notifications &amp; Mailtrap Setup:</b><br><br>"
                . 'When you register new customers, the system automatically dispatches email notifications via Mailtrap.<br>'
                . "You can verify and test email delivery on the <a href='{$testMailUrl}' class='fw-bold text-success'>Mailtrap Test &amp; Setup</a> page.";

            $quickReplies = ['Mailtrap Test Page', 'Add New Customer', 'Store Dashboard'];
        } elseif (preg_match('/^(hi|hello|hey|namaste|pranam|ram ram|kaise ho|kya hal)/i', $lower)) {
            $safeName = e($userName);
            $botReply = "Hello <b>{$safeName}!</b> 👋<br><br>"
                . 'I am your <b>Mahajan Karyana Store CRM</b> AI Assistant. How may I assist you today?<br><br>'
                . 'Feel free to ask about counter sales, customer credit balances, ration stock levels, staff members, or any CRM feature!';

            $quickReplies = ["Today's Sales Report", 'Customer Credit Balances', 'Aadhaar Camera KYC', 'Low Stock Alerts'];
        } elseif (preg_match('/(help|support|madad|guide|features|option|options)/i', $lower)) {
            $botReply = "🛠️ <b>Here is what you can ask me:</b><br><br>"
                . "• <i>'What are today's sales?'</i> - Live counter revenue and bill totals<br>"
                . "• <i>'How much customer credit is pending?'</i> - Khata balance summary<br>"
                . "• <i>'Ration stock status'</i> - Low inventory alerts on Atta, Ghee, Sugar<br>"
                . "• <i>'How to scan Aadhaar card?'</i> - Live KYC camera instructions<br>"
                . "• <i>'How to add a customer?'</i> - Quick registration steps";

            $quickReplies = ["Today's Sales Report", 'Customer Credit Balances', 'Aadhaar Live Scan', 'Ration Stock Alerts'];
        } else {
            $safeMsg = e($userMsg);
            $botReply = "I received your inquiry regarding <i>'{$safeMsg}'</i>! ✨<br><br>"
                . 'Here are helpful shortcuts to manage your karyana store operations:<br>'
                . "• Open the <a href='{$dashboardUrl}' class='fw-bold text-success'>Store Dashboard</a> for live counter sales and metrics.<br>"
                . "• Open <a href='{$customersUrl}' class='fw-bold text-success'>Customer Khata</a> to manage customer credit and payments.<br>"
                . "• Use the <a href='{$verifyAadhaarUrl}' class='fw-bold text-success'>Aadhaar KYC Scanner</a> for instant live camera verification.";

            $quickReplies = ["Today's Sales Report", 'Customer Credit Balances', 'Aadhaar Camera KYC', 'Low Stock Alerts'];
        }

        HelpChatMessage::create([
            'user_id' => $userId,
            'user_name' => 'Karyana AI Assistant',
            'sender' => 'bot',
            'message' => $botReply,
        ]);

        return response()->json([
            'status' => 'success',
            'reply' => $botReply,
            'quick_replies' => $quickReplies,
            'timestamp' => date('h:i A'),
        ]);
    }
}
