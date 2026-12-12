<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Booking emails for the approval flow.
 *
 * A booking request is useless if nobody hears about it: the admin must
 * know a request is waiting, and the guest must know the moment it is
 * approved (they only get 24 hours to pay). Every send is wrapped so a
 * mail problem can never break a booking, approval or payment.
 *
 * Admin recipients: every user with role "admin", plus the optional
 * BOOKING_ADMIN_EMAIL from .env. Guest recipient: the booking's
 * contact_email. Mail itself uses the normal MAIL_* settings in .env.
 */
class BookingMailer
{
    public function requestReceived(Booking $booking): void
    {
        $lines = $this->summaryLines($booking);

        $this->send($this->adminEmails(),
            'New booking request '.$booking->booking_no.' - approval pending',
            "Ek nayi booking request aayi hai. Admin panel me approve ya reject karein:\n"
            .route('admin.bookings.show', $booking)."\n\n"
            .implode("\n", $lines)
            ."\n\nGuest ne abhi payment nahi kiya hai. Approve karne par guest ko payment ka email jayega.");

        $this->send([$booking->contact_email],
            'Booking request mil gayi - '.$booking->booking_no,
            "Namaste {$booking->contact_name},\n\n"
            ."Aapki booking request mil gayi hai. Hum room allotment check karke approve karenge, "
            ."uske baad aapko payment ke liye email aayega. Abhi koi payment nahi liya gaya hai.\n\n"
            .implode("\n", $lines)
            ."\n\nApni booking yahan dekhein: ".route('my.trips'));
    }

    public function approved(Booking $booking): void
    {
        $deadline = $booking->hold_expires_at
            ? $booking->hold_expires_at->format('d M Y, h:i A')
            : '24 ghante ke andar';

        $this->send([$booking->contact_email],
            'Booking approve ho gayi, payment karein - '.$booking->booking_no,
            "Namaste {$booking->contact_name},\n\n"
            ."Khushkhabri - aapke liye room allot ho sakta hai aur booking approve ho gayi hai.\n"
            ."Payment karke booking confirm karein: ".route('my.trips')."\n"
            ."Room {$deadline} tak reserved hai, uske baad release ho sakta hai.\n\n"
            .implode("\n", $this->summaryLines($booking)));
    }

    public function rejected(Booking $booking): void
    {
        $this->send([$booking->contact_email],
            'Booking request par update - '.$booking->booking_no,
            "Namaste {$booking->contact_name},\n\n"
            ."Maaf kijiye, in dates par ye room/package allot nahi ho payega, isliye request confirm nahi ho saki. "
            ."Koi payment nahi liya gaya hai.\n"
            ."Dusri date ya dusra option chahiye to website par nayi request bhejein ya humein call karein.\n\n"
            .implode("\n", $this->summaryLines($booking)));
    }

    /** @return string[] */
    private function summaryLines(Booking $booking): array
    {
        $booking->loadMissing(['item', 'rooms.room.roomType']);

        $lines = [
            'Booking no: '.$booking->booking_no,
            'Guest: '.$booking->contact_name.' ('.$booking->contact_phone.', '.$booking->contact_email.')',
        ];

        $itemName = $booking->item?->hotel_name ?? $booking->item?->package_name ?? null;
        if ($itemName) {
            $lines[] = ($booking->item_type === 'package' ? 'Package: ' : 'Hotel: ').$itemName;
        }

        foreach ($booking->rooms as $allocation) {
            $room = $allocation->room;
            if ($room) {
                $type = $room->roomType?->name;
                $lines[] = 'Room: '.($type ? $type.' - ' : '').$room->room_name.' x '.$allocation->quantity;
            }
        }

        if ($booking->check_in && $booking->check_out) {
            $lines[] = 'Dates: '.$booking->check_in->format('d M Y').' to '.$booking->check_out->format('d M Y');
        } elseif ($booking->travel_date) {
            $lines[] = 'Travel date: '.$booking->travel_date->format('d M Y');
        }

        $lines[] = 'Guests: '.$booking->guest;
        $lines[] = 'Total: Rs '.number_format((float) $booking->grand_total, 2);

        return $lines;
    }

    /** @return string[] */
    private function adminEmails(): array
    {
        $emails = User::query()->where('role', 'admin')->pluck('email')->all();

        $extra = config('booking.admin_email');
        if ($extra) {
            $emails[] = $extra;
        }

        return array_values(array_unique(array_filter($emails)));
    }

    /** @param string[] $recipients */
    private function send(array $recipients, string $subject, string $body): void
    {
        $recipients = array_values(array_unique(array_filter($recipients)));
        if ($recipients === []) {
            return;
        }

        try {
            Mail::raw($body, function ($message) use ($recipients, $subject): void {
                $message->to($recipients)->subject($subject);
            });
        } catch (\Throwable $exception) {
            Log::warning('Booking email could not be sent.', [
                'subject' => $subject,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
