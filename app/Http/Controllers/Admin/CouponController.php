<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(): View
    {
        $coupons = Coupon::withCount('events')->orderBy('code')->get();

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create(): View
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'code'           => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'description'    => ['nullable', 'string', 'max:255'],
            'discount_type'  => ['required', 'in:flat,percent'],
            'discount_value' => ['required', 'numeric', 'min:0'],
            'is_active'      => ['nullable'],
            'valid_from'     => ['nullable', 'date'],
            'valid_until'    => ['nullable', 'date'],
        ];

        if ($request->filled('valid_from')) {
            $rules['valid_until'][] = 'after_or_equal:valid_from';
        }

        $validated = $request->validate($rules);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->has('is_active');

        Coupon::create($validated);

        return redirect()->route('admin.coupons.index')->with('success', 'Kupon berhasil ditambahkan.');
    }

    public function edit(Coupon $coupon): View
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $rules = [
            'code'           => ['required', 'string', 'max:50', 'unique:coupons,code,' . $coupon->id],
            'description'    => ['nullable', 'string', 'max:255'],
            'discount_type'  => ['required', 'in:flat,percent'],
            'discount_value' => ['required', 'numeric', 'min:0'],
            'is_active'      => ['nullable'],
            'valid_from'     => ['nullable', 'date'],
            'valid_until'    => ['nullable', 'date'],
        ];

        if ($request->filled('valid_from')) {
            $rules['valid_until'][] = 'after_or_equal:valid_from';
        }

        $validated = $request->validate($rules);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->has('is_active');

        $coupon->update($validated);

        return redirect()->route('admin.coupons.index')->with('success', 'Kupon berhasil diperbarui.');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', 'Kupon berhasil dihapus.');
    }
}
