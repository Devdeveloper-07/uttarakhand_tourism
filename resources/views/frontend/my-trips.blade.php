@extends('frontend.layouts.app')

@section('body_class', 'page-my-trips')

@section('title', 'My Trips')

@section('content')
    <section class="my-trips-hero">
        <div class="container">
            <span class="my-trips-eyebrow">Namaste, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
            <h1>My trips</h1>
            <p>Yahan aapki booking requests, admin approval aur payment ka status dikhega.
                Payment tabhi hoga jab admin room allotment approve kar dega.</p>
        </div>
    </section>

    <section class="my-trips-section">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success my-trips-alert">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger my-trips-alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @forelse ($bookings as $booking)
                @php
                    $itemName = data_get($booking->item, 'hotel_name')
                        ?? data_get($booking->item, 'package_name')
                        ?? 'Uttarakhand trip';
                    $status = $booking->booking_status;
                    $steps = [
                        'pending_approval' => 1,
                        'approved' => 2,
                        'confirmed' => 3,
                    ];
                    $step = $steps[$status] ?? 0;
                @endphp
                <article class="my-trip-card">
                    <div class="my-trip-head">
                        <div>
                            <h2>{{ $itemName }}</h2>
                            <span class="my-trip-ref">{{ $booking->booking_no }} ·
                                {{ $booking->item_type === 'hotel' ? 'Hotel stay' : 'Tour package' }}</span>
                        </div>
                        <span class="my-trip-status status-{{ $status }}">
                            @switch($status)
                                @case('pending_approval') Approval pending @break
                                @case('approved') Approved · payment pending @break
                                @case('confirmed') Confirmed @break
                                @case('rejected') Rejected @break
                                @case('cancelled') Cancelled @break
                                @default {{ str()->headline($status) }}
                            @endswitch
                        </span>
                    </div>

                    <div class="my-trip-facts">
                        @if ($booking->item_type === 'hotel')
                            <span><i class="fa-regular fa-calendar"></i>
                                {{ $booking->check_in?->format('d M Y') }} – {{ $booking->check_out?->format('d M Y') }}
                                ({{ $booking->check_in?->diffInDays($booking->check_out) }} nights)</span>
                            <span><i class="fa-solid fa-bed"></i> {{ $booking->room_count }}
                                {{ $booking->room_count === 1 ? 'room' : 'rooms' }}</span>
                        @else
                            <span><i class="fa-regular fa-calendar"></i> Travel date:
                                {{ $booking->travel_date?->format('d M Y') }}</span>
                        @endif
                        <span><i class="fa-solid fa-user-group"></i> {{ $booking->guest }} guests</span>
                        <span><i class="fa-solid fa-indian-rupee-sign"></i>
                            ₹{{ number_format((float) $booking->grand_total) }} total (GST included)</span>
                    </div>

                    @if ($booking->rooms->isNotEmpty())
                        <div class="my-trip-rooms">
                            @foreach ($booking->rooms as $allocation)
                                <div class="my-trip-room">
                                    <strong>{{ $allocation->room?->room_name ?? 'Room' }}</strong>
                                    <span>{{ $allocation->room?->roomType?->name ?? 'Room' }} ·
                                        {{ $allocation->quantity }} × ₹{{ number_format((float) $allocation->price) }} / night ·
                                        sleeps {{ $allocation->room?->capacity }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if (in_array($status, ['pending_approval', 'approved', 'confirmed'], true))
                        <ol class="my-trip-steps">
                            <li class="{{ $step >= 1 ? 'done' : '' }}"><span>1</span> Request bheji</li>
                            <li class="{{ $step >= 2 ? 'done' : '' }}"><span>2</span> Admin approval</li>
                            <li class="{{ $step >= 3 ? 'done' : '' }}"><span>3</span> Payment &amp; confirm</li>
                        </ol>
                    @endif

                    <div class="my-trip-actions">
                        @if ($status === 'pending_approval')
                            <p class="my-trip-note"><i class="fa-regular fa-clock"></i>
                                Admin room allotment check kar raha hai. Approve hote hi yahin
                                <strong>Pay ₹{{ number_format((float) $booking->grand_total) }}</strong> ka button aa jayega.
                                Abhi koi payment nahi lena hai.</p>
                        @elseif ($status === 'approved')
                            <p class="my-trip-note is-approved"><i class="fa-solid fa-circle-check"></i>
                                Badhai ho, aapka room allot ho gaya hai.
                                @if ($booking->hold_expires_at)
                                    Payment {{ $booking->hold_expires_at->format('d M, h:i A') }} tak kar dein,
                                    tab tak room reserved hai.
                                @endif
                            </p>
                            <form method="POST" action="{{ route('my.trips.pay', $booking) }}">
                                @csrf
                                <button type="submit" class="my-trip-pay">
                                    <i class="fa-solid fa-lock"></i>
                                    Pay ₹{{ number_format((float) $booking->grand_total) }} &amp; confirm
                                </button>
                            </form>
                        @elseif ($status === 'confirmed')
                            <p class="my-trip-note is-approved"><i class="fa-solid fa-circle-check"></i>
                                Booking confirmed hai. Milte hain pahadon me!</p>
                            @if ($booking->payment?->payment_status === 'paid')
                                <a class="my-trip-invoice" target="_blank"
                                    href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('payments.invoice', now()->addDays(30), ['payment' => $booking->payment]) }}">
                                    <i class="fa-solid fa-file-invoice"></i> Invoice dekhein
                                </a>
                            @endif
                        @elseif ($status === 'rejected')
                            <p class="my-trip-note is-rejected">Is date par room allot nahi ho paya.
                                Dusri date try karein ya call karein, hum alternative dhundh denge.</p>
                            <a class="my-trip-invoice" href="{{ route('hotels') }}">Dusre hotels dekhein</a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="my-trips-empty">
                    <i class="fa-solid fa-suitcase-rolling"></i>
                    <h2>Abhi koi trip nahi hai</h2>
                    <p>Hotel ya package choose karke booking request bhejein. Admin approve karega,
                        phir yahin se payment hoga.</p>
                    <div>
                        <a href="{{ route('hotels') }}" class="my-trip-pay">Hotels dekhein</a>
                        <a href="{{ route('packages') }}" class="my-trip-invoice">Tour packages</a>
                    </div>
                </div>
            @endforelse

            <div class="pagination-wrap">{{ $bookings->links() }}</div>
        </div>
    </section>
@endsection
