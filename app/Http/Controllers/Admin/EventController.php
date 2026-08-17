<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\Event;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    
    public function index(): View
    {
        $events = Event::with(['city', 'category'])
            ->withCount(['registrations' => function ($query) {
                $query->where('payment_status', 'paid');
            }])
            ->latest('event_date')
            ->get();

        $totalEvents           = $events->count();
        $activeCount          = $events->where('status', 'active')->count();
        $completedCount       = $events->where('status', 'completed')->count();
        $waitlistedCount      = $events->where('status', 'waitlisted')->count();
        $totalPaidParticipants = \App\Models\Registration::where('payment_status', 'paid')->count();

        return view('admin.events.index', compact(
            'events',
            'totalEvents',
            'activeCount',
            'completedCount',
            'waitlistedCount',
            'totalPaidParticipants'
        ));
    }

    public function create(): View
    {
        $cities = City::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $coupons = Coupon::orderBy('code')->get();

        return view('admin.events.create', compact('cities', 'categories', 'coupons'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_date'  => ['required', 'date'],
            'city_id'     => ['required', 'exists:cities,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'max_quota'   => ['required', 'integer', 'min:1'],
            'price'       => ['required', 'numeric', 'min:0'],
            'coupons'     => ['nullable', 'array'],
            'coupons.*'   => ['exists:coupons,id'],
        ]);

        $validated['remaining_quota'] = $validated['max_quota'];

        $event = Event::create($validated);

        if ($request->has('coupons')) {
            $event->coupons()->sync($request->coupons);
        }

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event): View
    {
        $cities = City::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $coupons = Coupon::orderBy('code')->get();

        return view('admin.events.edit', compact('event', 'cities', 'categories', 'coupons'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'event_date'       => ['required', 'date'],
            'city_id'          => ['required', 'exists:cities,id'],
            'category_id'      => ['required', 'exists:categories,id'],
            'max_quota'        => ['required', 'integer', 'min:1'],
            'remaining_quota'  => ['required', 'integer', 'min:0', 'lte:max_quota'],
            'price'            => ['required', 'numeric', 'min:0'],
            'coupons'          => ['nullable', 'array'],
            'coupons.*'        => ['exists:coupons,id'],
        ]);

        $event->update($validated);

        $event->coupons()->sync($request->coupons ?? []);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }
}