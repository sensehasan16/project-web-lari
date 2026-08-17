<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Services\CouponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ParticipantEventController extends Controller
{
    public function index(Request $request): View
    {
        $participant = Auth::guard('participant')->user();

        $registeredEventIds = $participant
            ? $participant->registrations()->pluck('event_id')->toArray()
            : [];

        $query = Event::with(['city', 'category'])
            ->where('event_date', '>=', now())
            ->orderBy('event_date', 'asc');

        $selectedCategory = null;
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
            $selectedCategory = (int) $request->category_id;
        }

        $events = $query->get();

        $categories = Category::orderBy('name')->get();

        return view('participant.events.index', compact(
            'events',
            'categories',
            'selectedCategory',
            'registeredEventIds'
        ));
    }

    public function showRegisterForm(Event $event, CouponService $couponService): View|\Illuminate\Http\RedirectResponse
    {
        $participant = Auth::guard('participant')->user();

        if ($event->event_date->isPast()) {
            return redirect()->route('participant.events.index')
                ->with('error', 'Event ini sudah selesai.');
        }

        if ($event->remaining_quota <= 0) {
            return redirect()->route('participant.events.index')
                ->with('error', 'Maaf, kuota event ini sudah penuh.');
        }

        $alreadyRegistered = $participant->registrations()
            ->where('event_id', $event->id)
            ->exists();

        if ($alreadyRegistered) {
            return redirect()->route('participant.events.index')
                ->with('error', 'Anda sudah terdaftar di event ini.');
        }

        $event->load(['city', 'category']);

        $couponsData = [];
        foreach ($event->coupons()->where('is_active', true)->get() as $coupon) {
            if ($coupon->isValid()) {
                $couponsData[strtoupper($coupon->code)] = [
                    'type' => $coupon->discount_type,
                    'value' => (float) $coupon->discount_value,
                ];
            }
        }

        return view('participant.events.register-form', compact('event', 'couponService', 'couponsData'));
    }
}
