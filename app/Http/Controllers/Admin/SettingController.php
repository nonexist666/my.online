<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\LogsActivity;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    use LogsActivity;

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'adminWhatsapp' => Setting::adminWhatsapp(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge([
            'admin_whatsapp' => PhoneNumber::normalize($request->input('admin_whatsapp')),
        ]);

        $validated = $request->validate([
            'admin_whatsapp' => ['required', 'string', 'regex:/^62[0-9]{8,13}$/'],
        ], [
            'admin_whatsapp.regex' => 'Nomor WhatsApp harus berupa nomor Indonesia yang valid (contoh 0812xxxx atau 62812xxxx).',
        ]);

        Setting::put(Setting::ADMIN_WHATSAPP, $validated['admin_whatsapp']);

        $this->logActivity('setting.updated', null, 'Nomor WhatsApp admin diperbarui menjadi '.$validated['admin_whatsapp'].'.');

        return back()->with('status', 'Pengaturan berhasil disimpan.');
    }
}
