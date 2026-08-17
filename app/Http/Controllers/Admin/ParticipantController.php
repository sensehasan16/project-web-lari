<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ParticipantController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::with(['city', 'category'])
            ->withCount('registrations')
            ->latest('event_date')
            ->get();

        $selectedEventId = $request->query('event_id');
        $selectedEvent   = null;

        if ($selectedEventId) {
            $selectedEvent = $events->firstWhere('id', $selectedEventId);
        }

        $query = Registration::with(['participant', 'event.category', 'event.city'])
            ->latest();

        if ($selectedEvent) {
            $query->where('event_id', $selectedEvent->id);
        }

        $registrations = $query->get();

        $registeredCount = $registrations->count();
        $maxQuota        = $selectedEvent
            ? $selectedEvent->max_quota
            : $events->sum('max_quota');

        $totalRevenue = $registrations
            ->where('payment_status', 'paid')
            ->sum('final_price');

        $jerseySizes = ['S', 'M', 'L', 'XL', 'XXL'];
        $jerseyBreakdown = collect($jerseySizes)->mapWithKeys(function ($size) use ($registrations) {
            return [$size => $registrations->where('jersey_size', $size)->count()];
        });

        return view('admin.participants.index', compact(
            'events',
            'selectedEvent',
            'registrations',
            'registeredCount',
            'maxQuota',
            'totalRevenue',
            'jerseyBreakdown'
        ));
    }

    public function exportCsv(Request $request): Response
    {
        $selectedEventId = $request->query('event_id');
        $selectedEvent   = null;

        if ($selectedEventId) {
            $selectedEvent = Event::find($selectedEventId);
        }

        $query = Registration::with(['participant', 'event.category', 'event.city'])
            ->latest();

        if ($selectedEvent) {
            $query->where('event_id', $selectedEvent->id);
        }

        $registrations = $query->get();

        // Build filename
        $filename = $selectedEvent
            ? 'peserta_' . \Str::slug($selectedEvent->name) . '_' . now()->format('Ymd_His') . '.csv'
            : 'peserta_semua_event_' . now()->format('Ymd_His') . '.csv';

        // Build CSV content
        $headers = [
            'No', 'ID Registrasi', 'Nama Lengkap', 'NIK', 'Nomor BIB',
            'Event', 'Kategori', 'Kota',
            'Email', 'No. WhatsApp/HP', 'Jenis Kelamin', 'Ukuran Jersey',
            'Kode Kupon', 'Harga Asli (Rp)', 'Total Bayar (Rp)', 'Status Pembayaran',
            'Tanggal Daftar',
        ];

        $rows = [];
        $no   = 1;
        foreach ($registrations as $reg) {
            $gender = match ($reg->gender) {
                'male'   => 'Laki-laki',
                'female' => 'Perempuan',
                default  => ucfirst($reg->gender ?? '-'),
            };

            $status = match ($reg->payment_status) {
                'paid'    => 'Lunas',
                'pending' => 'Menunggu Pembayaran',
                default   => 'Hangus / Batal',
            };

            $rows[] = [
                $no++,
                '#GORUN-' . str_pad($reg->id, 4, '0', STR_PAD_LEFT),
                $reg->full_name,
                $reg->nik ?? '-',
                $reg->bib_number ?? '-',
                $reg->event->name ?? '-',
                $reg->event->category->name ?? '-',
                $reg->event->city->name ?? '-',
                $reg->email,
                $reg->phone,
                $gender,
                strtoupper($reg->jersey_size ?? '-'),
                $reg->coupon_code ?? '-',
                $reg->event->price ?? 0,
                $reg->final_price,
                $status,
                $reg->created_at->format('d/m/Y H:i'),
            ];
        }

        // Generate CSV string
        $output = fopen('php://temp', 'r+');
        // UTF-8 BOM for Excel compatibility
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, $headers);
        foreach ($rows as $row) {
            fputcsv($output, $row);
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ]);
    }

    public function destroyPending(Registration $registration): RedirectResponse
    {
        if ($registration->payment_status === 'paid') {
            return back()->with('error', 'Registrasi yang sudah lunas tidak dapat dihapus.');
        }

        DB::transaction(function () use ($registration) {
            // Restore quota ke event
            Event::where('id', $registration->event_id)->increment('remaining_quota');
            $registration->delete();
        });

        return back()->with('success', 'Registrasi peserta berhasil dihapus dan kuota dikembalikan.');
    }

    public function purgeUnpaid(Request $request): RedirectResponse
    {
        $selectedEventId = $request->input('event_id');

        $query = Registration::where('payment_status', 'pending');

        if ($selectedEventId) {
            $query->where('event_id', $selectedEventId);
        }

        $pendingRegistrations = $query->get();
        $count = $pendingRegistrations->count();

        if ($count === 0) {
            return back()->with('info', 'Tidak ada registrasi pending yang perlu dihapus.');
        }

        DB::transaction(function () use ($pendingRegistrations) {
            // Kelompokkan per event dan restore quota sekaligus
            $quotaMap = $pendingRegistrations->groupBy('event_id')->map->count();

            foreach ($quotaMap as $eventId => $restoreCount) {
                Event::where('id', $eventId)->increment('remaining_quota', $restoreCount);
            }

            Registration::whereIn('id', $pendingRegistrations->pluck('id'))->delete();
        });

        return back()->with('success', "{$count} registrasi pending berhasil dihapus dan kuota dikembalikan.");
    }

    public function eventParticipants(Event $event): View
    {
        request()->merge(['event_id' => $event->id]);
        return $this->index(request());
    }
}
