<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GradingRule;
use App\Models\SchoolSetting;
use App\Services\AuditService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SchoolSetting::pluck('value', 'key');
        $gradingRules = GradingRule::orderByDesc('min_percentage')->get();
        return view('modules.admin.settings', compact('settings', 'gradingRules'));
    }

    public function update(Request $request)
    {
        $keys = [
            'school_name', 'school_code', 'school_address', 'school_phone',
            'school_email', 'principal_name', 'min_attendance_percentage', 'late_fee_per_day',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                SchoolSetting::setValue($key, $request->input($key));
            }
        }

        if ($request->hasFile('school_logo')) {
            $path = $request->file('school_logo')->store('school', 'public');
            SchoolSetting::setValue('school_logo', $path);
        }

        AuditService::log('settings_updated');
        return back()->with('success', 'System settings updated successfully.');
    }

    public function storeGradingRule(Request $request)
    {
        $data = $request->validate([
            'grade' => ['required', 'string', 'max:10'],
            'min_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'max_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'grade_point' => ['required', 'numeric', 'min:0', 'max:10'],
            'description' => ['nullable', 'string', 'max:100'],
        ]);
        GradingRule::create($data);
        return back()->with('success', 'Grading rule added.');
    }

    public function destroyGradingRule(GradingRule $rule)
    {
        $rule->delete();
        return back()->with('success', 'Grading rule removed.');
    }
}
