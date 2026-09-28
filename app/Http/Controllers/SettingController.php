<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Services\BeemSmsService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = CompanySetting::current();
        return view('settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = CompanySetting::current();

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'notification_receiver_email' => 'nullable|email|max:255',
            'notification_receiver_phone' => 'nullable|string|max:50',
            'beem_api_key' => 'nullable|string|max:100',
            'beem_secret_key' => 'nullable|string|max:255',
            'beem_sender_name' => 'nullable|string|max:20',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo_path'] = $request->file('logo')->store('company', 'public');
        }

        $setting->update($validated);

        return back()->with('success', 'Mipangilio ya kampuni na SMS zimesasishwa kikamilifu.');
    }

    public function testSms(Request $request, BeemSmsService $smsService)
    {
        $request->validate([
            'test_phone' => 'required|string',
            'test_message' => 'required|string|max:160',
        ]);

        $result = $smsService->sendSms($request->test_phone, $request->test_message);

        if ($result['success']) {
            return back()->with('success', "SMS ya majaribio imetumwa kikamilifu kwenda {$request->test_phone}.");
        }

        return back()->with('error', "Hitilafu ya utumaji SMS: " . ($result['message'] ?? 'Haijafanikiwa'));
    }
}
