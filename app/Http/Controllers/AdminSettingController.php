<?php

namespace App\Http\Controllers;

use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminSettingController extends Controller
{
    // ==============================
    // HALAMAN PENGATURAN
    // ==============================

    public function index()
    {
        abort_unless(
            auth()->user()?->role === 'admin',
            403
        );

        $settings = PlatformSetting::current();

        $settings->load('updater');

        return view(
            'admin.reports.settings',
            compact('settings')
        );
    }

    // ==============================
    // SIMPAN PENGATURAN
    // ==============================

    public function update(Request $request)
    {
        abort_unless(
            auth()->user()?->role === 'admin',
            403
        );

        $data = $request->validate([

            'commission_rate' =>
                'required|numeric|min:0|max:100|decimal:0,2',

            'first_warning_days' =>
                'required|integer|min:1|max:365',

            'final_warning_days' =>
                'required|integer|gt:first_warning_days|max:365',

            'no_product_limit_days' =>
                'required|integer|gt:final_warning_days|max:365',

            'inactivity_warning_days' =>
                'required|integer|min:1|max:365',

            'inactivity_limit_days' =>
                'required|integer|gt:inactivity_warning_days|max:365',

            'auto_deactivate' =>
                'required|boolean',

        ], [

            'commission_rate.required' =>
                'Tarif komisi wajib diisi.',

            'commission_rate.min' =>
                'Tarif komisi tidak boleh kurang dari 0%.',

            'commission_rate.max' =>
                'Tarif komisi tidak boleh lebih dari 100%.',

            'final_warning_days.gt' =>
                'Peringatan terakhir harus setelah peringatan pertama.',

            'no_product_limit_days.gt' =>
                'Batas waktu tanpa produk harus setelah peringatan terakhir.',

            'inactivity_limit_days.gt' =>
                'Batas ketidakaktifan harus setelah peringatan ketidakaktifan.',

        ]);

        $data['auto_deactivate'] =
            $request->boolean('auto_deactivate');

        DB::transaction(function () use ($data, $request) {

            $settings = PlatformSetting::whereKey(1)
                ->lockForUpdate()
                ->firstOrFail();

            $oldValues = $settings->only(
                array_keys($data)
            );

            $settings->fill($data);

            if ($settings->isDirty()) {

                $settings->updated_by =
                    $request->user()->id;

                $settings->save();

                DB::table('platform_setting_histories')
                    ->insert([

                        'user_id' => $request->user()->id,

                        'old_values' => json_encode(
                            $oldValues
                        ),

                        'new_values' => json_encode(
                            $settings->only(
                                array_keys($data)
                            )
                        ),

                        'created_at' => now(),
                        'updated_at' => now(),

                    ]);
            }
        });

        return redirect()
            ->route('admin.reports.settings')
            ->with(
                'success',
                'Pengaturan platform berhasil disimpan.'
            );
    }
}
