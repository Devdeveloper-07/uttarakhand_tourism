<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use App\Services\BookingMailer;
use App\Services\RoomAvailability;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Booking::query()->with(['user', 'payment', 'item', 'rooms']);

        if ($request->filled('status')) {
            $query->where('booking_status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->where(function (Builder $query) use ($search) {
                $query->where('booking_no', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('contact_email', 'like', "%{$search}%")
                    ->orWhereHas('user', function (Builder $userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();
        $statuses = Booking::query()
            ->whereNotNull('booking_status')
            ->distinct()
            ->orderBy('booking_status')
            ->pluck('booking_status');

        return view('admin.bookings.index', compact('bookings', 'statuses'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'payment', 'item', 'rooms.room.roomType']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($booking): void {
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            if ($lockedBooking->booking_status === 'cancelled') {
                return;
            }

            if (! in_array($lockedBooking->booking_status, ['pending', 'pending_approval', 'approved', 'confirmed'], true)) {
                abort(422, 'Only pending or confirmed bookings can be cancelled.');
            }

            $lockedBooking->update([
                'booking_status' => 'cancelled',
                'hold_expires_at' => null,
            ]);

            $payment = Payment::query()->where('booking_id', $lockedBooking->id)->lockForUpdate()->first();
            if ($payment && $payment->payment_status !== 'paid') {
                $payment->update(['payment_status' => 'failed']);
            }
        });

        $booking->refresh();
        $message = $booking->payment_status === 'paid'
            ? 'Booking cancelled and inventory released. Process any applicable refund according to your cancellation policy.'
            : 'Booking cancelled and room inventory released.';

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', $message);
    }

    /**
     * Approve a booking request: the room/villa can be allotted for these
     * dates, so the guest may now pay from My Trips on the website.
     */
    public function approve(Booking $booking): RedirectResponse
    {
        $error = null;
        DB::transaction(function () use ($booking, &$error): void {
            $locked = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            if ($locked->booking_status !== 'pending_approval') {
                $error = 'Sirf pending approval wali booking approve ho sakti hai.';
                return;
            }

            $allocations = $locked->rooms()->with('room')->get();
            if ($allocations->isNotEmpty()) {
                $rooms = $allocations->map(fn ($a) => $a->room)->filter();
                $availability = app(RoomAvailability::class)->forRooms(
                    $rooms, $locked->check_in, $locked->check_out, $locked->id
                );
                foreach ($allocations as $allocation) {
                    if ($allocation->quantity > ($availability[$allocation->room_id]['available'] ?? 0)) {
                        $error = 'Room in dates par available nahi hai, approve nahi ho sakta. Guest ko call karke dusri date/room suggest karein.';
                        return;
                    }
                }
            }

            $locked->update([
                'booking_status' => 'approved',
                // Guest gets 24 hours to pay; rooms stay reserved till then.
                'hold_expires_at' => now()->addHours(24),
            ]);
        });

        if ($error) {
            return redirect()->route('admin.bookings.show', $booking)->withErrors(['booking' => $error]);
        }

        app(BookingMailer::class)->approved($booking->refresh());

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Booking approve ho gayi. Guest ko payment ka email bhej diya hai aur My Trips me bhi option mil gaya hai (24 ghante ke liye room reserved).');
    }

    public function reject(Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($booking): void {
            $locked = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            if (! in_array($locked->booking_status, ['pending_approval', 'approved'], true)
                || $locked->payment_status === 'paid') {
                abort(422, 'Only unpaid booking requests can be rejected.');
            }

            $locked->update([
                'booking_status' => 'rejected',
                'hold_expires_at' => null,
            ]);

            $payment = Payment::query()->where('booking_id', $locked->id)->lockForUpdate()->first();
            if ($payment && $payment->payment_status !== 'paid') {
                $payment->update(['payment_status' => 'failed']);
            }
        });

        app(BookingMailer::class)->rejected($booking->refresh());

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Booking request reject kar di gayi, guest ko email bhej diya hai aur room inventory release ho gayi.');
    }
}
