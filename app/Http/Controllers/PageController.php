<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // الصفحة الرئيسية أو أي صفحة Jobs
    public function index()
    {
        return view('jobs'); // resources/views/jobs.blade.php
    }

    // صفحة Bookmark
    public function bookmark()
    {
        return view('bookmark-page'); // resources/views/bookmark-page.blade.php
    }

    // لو عايز تضيف CRUD مستقبلي
    // عرض العناصر
    public function show($id)
    {
        // هنا ممكن تجيب العنصر من قاعدة البيانات
        // مثال: $job = Job::findOrFail($id);
        return view('job-details', compact('id'));
    }
public function settings()
{
    return view('settings-page');
     // ملف Blade لصفحة الإعدادات
}
public function jobPreference() {
    return view('settings.job'); // resources/views/settings/job.blade.php
}

public function faqs() {
    return view('settings.faqs');
}

public function help() {
    return view('settings.help');
}

public function privacy() {
    return view('settings.privacy');
}

public function language() {
    return view('settings.language');
}

public function notifications() {
    return view('settings.notifications');
}

    // إنشاء عنصر جديد
    public function create()
    {
        return view('create-job');
    }

    // حفظ العنصر الجديد
    public function store(Request $request)
    {
        // مثال حفظ في قاعدة البيانات
        // Job::create($request->all());
        return redirect()->route('jobs.index')->with('success', 'Job created successfully.');
    }

    // تعديل عنصر
    public function edit($id)
    {
        // $job = Job::findOrFail($id);
        return view('edit-job', compact('id'));
    }

    // تحديث عنصر
    public function update(Request $request, $id)
    {
        // $job = Job::findOrFail($id);
        // $job->update($request->all());
        return redirect()->route('jobs.index')->with('success', 'Job updated successfully.');
    }

    // حذف عنصر
    public function destroy($id)
    {
        // $job = Job::findOrFail($id);
        // $job->delete();
        return redirect()->route('jobs.index')->with('success', 'Job deleted successfully.');
    }
}
