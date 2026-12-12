@extends('frontend.layouts.app')

@section('body_class', 'page-hotel-detail')

@section('title', $hotel->hotel_name)

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <link rel="stylesheet"
        href="{{ asset('frontend/css/hotel-premium.css') }}?v={{ filemtime(public_path('frontend/css/hotel-premium.css')) }}">
@endpush

@section('content')

    @php
        $pendingHotelBooking =
            session('booking.pending.type') === 'hotel' && (int) session('booking.pending.id') === (int) $hotel->id
                ? session('booking.pending.form', [])
                : [];
        $bookingUser = auth()->user();
    @endphp

    <section class="mmt-hero" id="mmtHero">
        <div class="mmt-hero-top">
            @if ($hotel->thumbnail)
                <img class="hotel-cover-image" src="{{ asset('uploads/hotels/' . $hotel->thumbnail) }}"
                    alt="{{ $hotel->hotel_name }}" fetchpriority="high">
            @else
                <div class="hotel-cover-placeholder" aria-hidden="true"><i class="fa-solid fa-hotel"></i></div>
            @endif
            <div class="container" id="mmtHeroContainer">
                <div class="mmt-breadcrumb" id="mmtBreadcrumb">
                    <a href="{{ route('home') }}" id="mmtBreadcrumbHome">Home</a>
                    <i class="fa-solid fa-chevron-right" id="mmtBreadcrumbSep"></i>
                    <a href="{{ route('hotels') }}" id="mmtBreadcrumbHotels">Hotels</a>
                    <i class="fa-solid fa-chevron-right" id="mmtBreadcrumbSep2"></i>
                    <span id="mmtBreadcrumbCurrent">{{ $hotel->hotel_name }}</span>
                </div>
                <div class="mmt-hero-header" id="mmtHeroHeader">
                    <div class="mmt-hotel-info" id="mmtHotelInfo">
                        <h1 id="mmtHotelName">{{ $hotel->hotel_name }}</h1>
                        <div class="mmt-hotel-meta" id="mmtHotelMeta">
                            <span class="mmt-star-badge" id="mmtStarBadge">
                                <i class="fa-solid fa-star" id="mmtStarIcon"></i> {{ $hotel->star_rating ?? '4' }} Star
                            </span>
                            <span class="mmt-location-text" id="mmtLocationText">
                                <i class="fa-solid fa-location-dot" id="mmtLocationIcon"></i>
                                {{ $hotel->location }}@if ($hotel->city)
                                    , {{ $hotel->city }}
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="mmt-hotel-actions" id="mmtHotelActions">
                        <button class="mmt-action-btn" id="mmtShareBtn" onclick="shareHotel()">
                            <i class="fa-solid fa-share-nodes"></i> Share
                        </button>
                        <button class="mmt-action-btn mmt-save-btn" id="mmtSaveBtn" onclick="toggleSave(this)">
                            <i class="fa-regular fa-heart"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <div class="mmt-sticky-bar" id="mmtStickyBar">
        <div class="container" id="mmtStickyContainer">
            <div class="mmt-sticky-inner" id="mmtStickyInner">
                <div class="mmt-sticky-info" id="mmtStickyInfo">
                    <div class="mmt-sticky-price" id="mmtStickyPrice">
                        <span class="mmt-sticky-curr"
                            id="mmtStickyCurr">₹{{ number_format($displayPrice ?? $hotel->starting_price ?? 0) }}</span>
                        <span class="mmt-sticky-unit" id="mmtStickyUnit">/ night</span>
                    </div>
                    <div class="mmt-sticky-rating" id="mmtStickyRating">
                        @if ((float) $hotel->rating > 0)
                            <span class="mmt-sticky-score"
                                id="mmtStickyScore">{{ number_format($hotel->rating, 1) }}</span>
                        @endif
                    </div>
                </div>
                <div class="mmt-sticky-actions" id="mmtStickyActions">
                    <a href="#bookingSection" class="mmt-sticky-btn mmt-sticky-primary" id="mmtStickyBook">Request booking</a>
                    <a href="tel:+919876543210" class="mmt-sticky-btn mmt-sticky-secondary" id="mmtStickyCall">
                        <i class="fa-solid fa-phone"></i> Call
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="mmt-main" id="mmtMain">
        <div class="container" id="mmtMainContainer">
            <div class="row" id="mmtMainRow">
                <div class="col-lg-8" id="mmtMainLeft">

                    <div class="mmt-rating-strip" id="mmtRatingStrip">
                        @if ((float) $hotel->rating > 0)
                            <div class="mmt-rating-box" id="mmtRatingBox">
                                <div class="mmt-rating-score" id="mmtRatingScore">{{ number_format($hotel->rating, 1) }}
                                </div>
                                <div class="mmt-rating-label" id="mmtRatingLabel">Guest rating</div>
                            </div>
                        @endif
                        <div class="mmt-highlights" id="mmtHighlights">
                            <div class="mmt-highlight-item"><i
                                    class="fa-solid fa-location-dot"></i><span>{{ $hotel->location }}@if ($hotel->city)
                                        , {{ $hotel->city }}
                                    @endif
                                </span></div>
                            @if ($roomSummary['total_rooms'] > 0)
                                <div class="mmt-highlight-item"><i
                                        class="fa-solid fa-bed"></i><span>{{ $roomSummary['total_rooms'] }} rooms ·
                                        {{ $roomSummary['types'] }} room {{ $roomSummary['types'] === 1 ? 'type' : 'types' }}</span></div>
                            @endif
                            @if ($hotel->amenities->isNotEmpty())
                                <div class="mmt-highlight-item"><i
                                        class="fa-solid fa-list-check"></i><span>{{ $hotel->amenities->count() }} listed
                                        amenities</span></div>
                            @endif
                        </div>
                    </div>

                    <div class="mmt-quick-info" id="mmtQuickInfo">
                        <div class="mmt-info-card" id="mmtInfoCard1">
                            <div class="mmt-info-icon" id="mmtInfoIcon1"><i class="fa-regular fa-clock"></i></div>
                            <div class="mmt-info-text" id="mmtInfoText1">
                                <span class="mmt-info-label" id="mmtInfoLabel1">Check-in / Check-out</span>
                                <span class="mmt-info-value" id="mmtInfoValue1">12:00 PM / 11:00 AM</span>
                            </div>
                        </div>
                        <div class="mmt-info-card" id="mmtInfoCard2">
                            <div class="mmt-info-icon" id="mmtInfoIcon2"><i class="fa-solid fa-bed"></i></div>
                            <div class="mmt-info-text" id="mmtInfoText2">
                                <span class="mmt-info-label" id="mmtInfoLabel2">Room Types</span>
                                <span class="mmt-info-value"
                                    id="mmtInfoValue2">{{ $roomSummary['types'] }} {{ $roomSummary['types'] === 1 ? 'type' : 'types' }} · {{ $roomSummary['total_rooms'] }} rooms</span>
                            </div>
                        </div>
                        <div class="mmt-info-card" id="mmtInfoCard3">
                            <div class="mmt-info-icon" id="mmtInfoIcon3"><i class="fa-solid fa-wifi"></i></div>
                            <div class="mmt-info-text" id="mmtInfoText3">
                                <span class="mmt-info-label" id="mmtInfoLabel3">Amenities</span>
                                <span class="mmt-info-value" id="mmtInfoValue3">{{ $hotel->amenities->count() }}
                                    listed</span>
                            </div>
                        </div>
                        <div class="mmt-info-card" id="mmtInfoCard4">
                            <div class="mmt-info-icon" id="mmtInfoIcon4"><i class="fa-solid fa-user-group"></i></div>
                            <div class="mmt-info-text" id="mmtInfoText4">
                                <span class="mmt-info-label" id="mmtInfoLabel4">Sleeps</span>
                                <span class="mmt-info-value" id="mmtInfoValue4">Up to {{ $roomSummary['max_capacity'] }} guests / room</span>
                            </div>
                        </div>
                    </div>

                    <div class="mmt-card" id="mmtOverviewCard">
                        <div class="mmt-card-header" id="mmtOverviewHeader">
                            <i class="fa-solid fa-hotel" id="mmtOverviewIcon"></i>
                            <h2 id="mmtOverviewTitle">About This Property</h2>
                        </div>
                        <div class="mmt-card-body" id="mmtOverviewBody">
                            <p class="mmt-description" id="mmtDescription">{!! nl2br(e($hotel->description)) !!}</p>
                            <div class="mmt-read-more" id="mmtReadMore">
                                <button onclick="toggleDescription()" id="mmtReadMoreBtn">Read More <i
                                        class="fa-solid fa-chevron-down"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="mmt-card" id="mmtAmenitiesCard">
                        <div class="mmt-card-header" id="mmtAmenitiesHeader">
                            <i class="fa-solid fa-list-check" id="mmtAmenitiesIcon"></i>
                            <h2 id="mmtAmenitiesTitle">Amenities</h2>
                        </div>
                        <div class="mmt-card-body" id="mmtAmenitiesBody">
                            <div class="mmt-amenities-grid" id="mmtAmenitiesGrid">
                                @forelse($hotel->amenities as $amenity)
                                    <div class="mmt-amenity-item" id="mmtAmenity{{ $loop->iteration }}">
                                        <div class="mmt-amenity-icon"><i class="fa-solid fa-check"></i></div>
                                        <span>{{ $amenity->name }}</span>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">No amenities have been listed for this stay.</p>
                                @endforelse
                            </div>
                            <button class="mmt-show-all-btn" id="mmtShowAllAmenities" onclick="toggleAmenities()">
                                Show All Amenities <i class="fa-solid fa-chevron-down"></i>
                            </button>
                        </div>
                    </div>


                    <div class="mmt-card hotel-rooms-card" id="roomsSection">
                        <div class="mmt-card-header">
                            <i class="fa-solid fa-bed"></i>
                            <h2>Rooms &amp; rates</h2>
                        </div>
                        <div class="mmt-card-body">
                            @if ($hotel->rooms->isNotEmpty())
                                <p class="hotel-rooms-summary">
                                    {{ $roomSummary['types'] }} room {{ $roomSummary['types'] === 1 ? 'type' : 'types' }} ·
                                    {{ $roomSummary['total_rooms'] }} rooms in total ·
                                    rates from ₹{{ number_format((float) $roomSummary['min_price']) }} / night.
                                    Pick your dates in the booking box to see live availability.
                                </p>
                                <div class="hotel-room-list">
                                    @foreach ($hotel->rooms as $room)
                                        <article class="hotel-room-card" data-room-card="{{ $room->id }}">
                                            <div class="hotel-room-media">
                                                @if ($room->image_path)
                                                    <img src="{{ asset('storage/' . $room->image_path) }}"
                                                        alt="{{ $room->room_name }}" loading="lazy">
                                                @elseif ($hotel->thumbnail)
                                                    <img src="{{ asset('uploads/hotels/' . $hotel->thumbnail) }}"
                                                        alt="{{ $room->room_name }}" loading="lazy">
                                                @else
                                                    <div class="listing-image-placeholder"><i class="fa-solid fa-bed"></i></div>
                                                @endif
                                                <span class="hotel-room-type">{{ $room->roomType?->name ?? 'Room' }}</span>
                                            </div>
                                            <div class="hotel-room-body">
                                                <h3>{{ $room->room_name }}</h3>
                                                <div class="hotel-room-facts">
                                                    <span><i class="fa-solid fa-user-group"></i> Sleeps {{ $room->capacity }}</span>
                                                    <span><i class="fa-solid fa-door-open"></i> {{ (int) $room->total_rooms }} {{ (int) $room->total_rooms === 1 ? 'room' : 'rooms' }} of this type</span>
                                                    @if ($room->room_number)
                                                        <span><i class="fa-solid fa-hashtag"></i> {{ $room->room_number }}</span>
                                                    @endif
                                                </div>
                                                @if ($room->description)
                                                    <p class="hotel-room-desc">{{ $room->description }}</p>
                                                @endif
                                                @if ($room->amenities)
                                                    <div class="hotel-room-amenities">
                                                        @foreach ($room->amenities as $roomAmenity)
                                                            <span>{{ $roomAmenity }}</span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                                <div class="hotel-room-foot">
                                                    <div class="hotel-room-price">
                                                        <strong>₹{{ number_format((float) $room->price_per_night) }}</strong>
                                                        <small>/ night · GST extra</small>
                                                    </div>
                                                    <span class="hotel-room-availability" data-room-card-availability>
                                                        @php $todayRoom = $todayAvailability[$room->id] ?? null; @endphp
                                                        @if ($todayRoom)
                                                            Aaj {{ $todayRoom['available'] }}/{{ $todayRoom['total'] }} available
                                                            @if ($todayRoom['available'] < $todayRoom['total'])
                                                                · {{ $todayRoom['total'] - $todayRoom['available'] }} liye hue
                                                            @endif
                                                        @endif
                                                        Select dates for availability
                                                    </span>
                                                    <button type="button" class="hotel-room-select"
                                                        data-select-room="{{ $room->id }}">Select room</button>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @else
                                <div class="hotel-rooms-empty">
                                    <i class="fa-solid fa-bed"></i>
                                    <p><strong>Room types jald update honge.</strong><br>
                                        Tab tak aap dates aur rooms select karke booking request bhej
                                        sakte hain. Admin approve karega, phir payment ka option
                                        My Trips me aa jayega.</p>
                                    <a href="#bookingSection" class="hotel-room-select">Request booking</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mmt-card" id="mmtLocationCard">
                        <div class="mmt-card-header" id="mmtLocationHeader">
                            <i class="fa-solid fa-map-location-dot" id="mmtLocationHeaderIcon"></i>
                            <h2 id="mmtLocationTitle">Location</h2>
                        </div>
                        <div class="mmt-card-body" id="mmtLocationBody">
                            <div class="mmt-location-info" id="mmtLocationInfo">
                                <div class="mmt-location-icon-big" id="mmtLocationIconBig">
                                    <i class="fa-solid fa-location-crosshairs"></i>
                                </div>
                                <div class="mmt-location-text" id="mmtLocationTextBlock">
                                    <h4 id="mmtLocationName">{{ $hotel->location }}</h4>
                                    @if ($hotel->address)
                                        <p id="mmtLocationAddress">{{ $hotel->address }}</p>
                                    @endif
                                </div>
                            </div>

                            @php
                                $fullAddress = trim(
                                    ($hotel->location ?? '') .
                                        ' ' .
                                        ($hotel->address ?? '') .
                                        ' ' .
                                        ($hotel->city ?? '') .
                                        ' ' .
                                        ($hotel->state ?? '') .
                                        ' ' .
                                        ($hotel->pincode ?? ''),
                                );
                            @endphp

                            <div class="mmt-map-wrapper" id="mmtMapWrapper">
                                <div id="hotelMap" class="mmt-map-container"></div>
                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($fullAddress) }}"
                                    target="_blank" class="mmt-direction-btn" id="mmtDirectionBtn">
                                    <i class="fa-solid fa-location-arrow"></i>
                                    <span>Get Directions</span>
                                </a>
                            </div>

                            <div class="mmt-nearby" id="mmtNearby">
                                <h4 id="mmtNearbyTitle">What's Nearby</h4>
                                <div class="mmt-nearby-grid" id="mmtNearbyGrid">
                                    <div class="mmt-nearby-item" id="mmtNearby1">
                                        <i class="fa-solid fa-plane"></i>
                                        <span>Airport <small>12 km</small></span>
                                    </div>
                                    <div class="mmt-nearby-item" id="mmtNearby2">
                                        <i class="fa-solid fa-train"></i>
                                        <span>Railway Station <small>5 km</small></span>
                                    </div>
                                    <div class="mmt-nearby-item" id="mmtNearby3">
                                        <i class="fa-solid fa-bus"></i>
                                        <span>Bus Stand <small>2 km</small></span>
                                    </div>
                                    <div class="mmt-nearby-item" id="mmtNearby4">
                                        <i class="fa-solid fa-mountain-sun"></i>
                                        <span>Tourist Spot <small>3 km</small></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mmt-card" id="mmtReviewsCard">
                        <div class="mmt-card-header" id="mmtReviewsHeader">
                            <i class="fa-solid fa-comments" id="mmtReviewsIcon"></i>
                            <h2 id="mmtReviewsTitle">Guest Reviews</h2>
                        </div>
                        <div class="mmt-card-body" id="mmtReviewsBody">
                            <div class="mmt-review-summary" id="mmtReviewSummary">
                                <div class="mmt-review-score-box" id="mmtReviewScoreBox">
                                    @if ((float) $hotel->rating > 0)
                                        <span class="mmt-review-number"
                                            id="mmtReviewNumber">{{ number_format($hotel->rating, 1) }}</span>
                                        <div class="mmt-review-stars" id="mmtReviewStars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="fa-solid fa-star {{ $i <= $hotel->rating ? '' : 'empty' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="mmt-review-based" id="mmtReviewBased">Guest rating</span>
                                    @else
                                        <span class="mmt-review-based">No guest rating has been added.</span>
                                    @endif
                                </div>
                            </div>

                            <div class="mmt-recent-reviews" id="mmtRecentReviews">
                                <h4 id="mmtRecentTitle">Property information</h4>
                                <p class="mb-0">The rating shown here is the property rating saved in the system.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mmt-card" id="mmtRulesCard">
                        <div class="mmt-card-header" id="mmtRulesHeader">
                            <i class="fa-solid fa-clipboard-list" id="mmtRulesIcon"></i>
                            <h2 id="mmtRulesTitle">House Rules & Policies</h2>
                        </div>
                        <div class="mmt-card-body" id="mmtRulesBody">
                            <div class="mmt-rules-grid" id="mmtRulesGrid">
                                <div class="mmt-rule-item" id="mmtRule1">
                                    <i class="fa-solid fa-clock"></i>
                                    <div>
                                        <strong>Check-in</strong>
                                        <span>From 12:00 PM</span>
                                    </div>
                                </div>
                                <div class="mmt-rule-item" id="mmtRule2">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                    <div>
                                        <strong>Check-out</strong>
                                        <span>Until 11:00 AM</span>
                                    </div>
                                </div>
                                <div class="mmt-rule-item" id="mmtRule3">
                                    <i class="fa-solid fa-ban-smoking"></i>
                                    <div>
                                        <strong>No Smoking</strong>
                                        <span>Smoking not allowed</span>
                                    </div>
                                </div>
                                <div class="mmt-rule-item" id="mmtRule4">
                                    <i class="fa-solid fa-paw"></i>
                                    <div>
                                        <strong>Pets</strong>
                                        <span>Not allowed</span>
                                    </div>
                                </div>
                                <div class="mmt-rule-item" id="mmtRule5">
                                    <i class="fa-solid fa-champagne-glasses"></i>
                                    <div>
                                        <strong>Parties</strong>
                                        <span>Not allowed</span>
                                    </div>
                                </div>
                                <div class="mmt-rule-item" id="mmtRule6">
                                    <i class="fa-solid fa-child-reaching"></i>
                                    <div>
                                        <strong>Children</strong>
                                        <span>All ages welcome</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-lg-4" id="mmtMainRight">
                    <div class="mmt-booking-card" id="bookingSection">
                        <div class="mmt-booking-header" id="mmtBookingHeader">
                            <div class="mmt-price-tag" id="mmtPriceTag">
                                <div class="mmt-price-wrap" id="mmtPriceWrap">
                                    <span class="mmt-price-currency" id="mmtPriceCurrency">₹</span>
                                    <span class="mmt-price-value"
                                        id="mmtPriceValue">{{ number_format($displayPrice ?? $hotel->starting_price ?? 0) }}</span>
                                </div>
                                <span class="mmt-price-unit" id="mmtPriceUnit">per room / night · GST by tariff
                                    slab</span>
                            </div>
                            <div class="mmt-price-guarantee" id="mmtPriceGuarantee">
                                <i class="fa-solid fa-tag" id="mmtPriceGuaranteeIcon"></i>
                                <span id="mmtPriceGuaranteeText">{{ $roomSummary['types'] }} room {{ $roomSummary['types'] === 1 ? 'type' : 'types' }}</span>
                            </div>
                        </div>

                        <div class="mmt-booking-body" id="mmtBookingBody">
                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    @foreach ($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif
                            <form id="mmtBookingForm" class="mmt-booking-form" method="POST"
                                action="{{ route('hotel.booking.start', $hotel) }}"
                                data-availability-url="{{ route('hotel.availability', $hotel) }}">
                                @csrf
                                <input type="hidden" name="checkout_token"
                                    value="{{ session('new_checkout_token', old('checkout_token', data_get($pendingHotelBooking, 'checkout_token', (string) \Illuminate\Support\Str::uuid()))) }}">
                                <div class="mmt-form-row" id="mmtFormRow">
                                    <div class="mmt-form-group" id="mmtFormGroupCheckin">
                                        <label for="mmtCheckinDate" id="mmtLabelCheckin">
                                            <i class="fa-regular fa-calendar" id="mmtIconCheckin"></i> Check-in
                                        </label>
                                        <div class="mmt-input-box" id="mmtInputBoxCheckin">
                                            <input type="date" name="check_in" id="mmtCheckinDate"
                                                min="{{ now()->toDateString() }}"
                                                value="{{ old('check_in', data_get($pendingHotelBooking, 'check_in', request('check_in'))) }}"
                                                required>
                                        </div>
                                    </div>
                                    <div class="mmt-form-group" id="mmtFormGroupCheckout">
                                        <label for="mmtCheckoutDate" id="mmtLabelCheckout">
                                            <i class="fa-regular fa-calendar-check" id="mmtIconCheckout"></i> Check-out
                                        </label>
                                        <div class="mmt-input-box" id="mmtInputBoxCheckout">
                                            <input type="date" name="check_out" id="mmtCheckoutDate"
                                                min="{{ now()->addDay()->toDateString() }}"
                                                value="{{ old('check_out', data_get($pendingHotelBooking, 'check_out', request('check_out'))) }}"
                                                required>
                                        </div>
                                    </div>
                                </div>

                                <div class="mmt-form-group" id="mmtFormGroupGuests">
                                    <label for="mmtGuestSelect" id="mmtLabelGuests">
                                        <i class="fa-solid fa-user-group" id="mmtIconGuests"></i> Guests
                                    </label>
                                    <div class="mmt-input-box" id="mmtInputBoxGuests">
                                        <select id="mmtGuestSelect" name="guests" required>
                                            <option value="" disabled {{ old('guests') ? '' : 'selected' }}>Select
                                                guests</option>
                                            @foreach (range(1, 20) as $guestCount)
                                                <option value="{{ $guestCount }}"
                                                    {{ old('guests', data_get($pendingHotelBooking, 'guests')) == $guestCount ? 'selected' : '' }}>
                                                    {{ $guestCount }} {{ $guestCount === 1 ? 'Guest' : 'Guests' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <i class="fa-solid fa-chevron-down mmt-select-arrow" id="mmtGuestSelectArrow"></i>
                                    </div>
                                </div>

                                @if ($hotel->rooms->isNotEmpty())
                                    <div class="mmt-form-group">
                                        <label><i class="fa-solid fa-bed"></i> Select rooms · {{ $roomSummary['total_rooms'] }} rooms, {{ $roomSummary['types'] }} types</label>
                                        <div class="d-grid gap-2">
                                            @foreach ($hotel->rooms as $room)
                                                <label
                                                    class="d-flex align-items-center justify-content-between gap-3 border rounded-3 bg-white p-3"
                                                    data-room-option="{{ $room->id }}" data-room-price="{{ (float) $room->price_per_night }}" data-room-capacity="{{ (int) $room->capacity }}">
                                                    <span>
                                                        @if ($room->image_path)
                                                            <img src="{{ asset('storage/' . $room->image_path) }}"
                                                                alt="{{ $room->room_name }}" class="d-block rounded mb-2"
                                                                style="width:92px;height:64px;object-fit:cover">
                                                        @endif
                                                        <strong class="d-block">{{ $room->room_name }}</strong>
                                                        <small class="text-muted">
                                                            {{ $room->roomType?->name ?? 'Room' }} · Sleeps
                                                            {{ $room->capacity }} ·
                                                            ₹{{ number_format((float) $room->price_per_night, 2) }} / night
                                                            ·
                                                            {{ (int) $room->total_rooms }} total
                                                        </small>
                                                        @if ($room->amenities)
                                                            <small
                                                                class="d-block text-muted">{{ implode(' · ', $room->amenities) }}</small>
                                                        @endif
                                                        <small class="d-block fw-semibold text-primary"
                                                            data-room-availability>
                                                            @php $todayRoom = $todayAvailability[$room->id] ?? null; @endphp
                                                            @if ($todayRoom)
                                                                Aaj {{ $todayRoom['available'] }}/{{ $todayRoom['total'] }} rooms available
                                                                — dates select karke apni dates ki availability dekhein
                                                            @else
                                                                Select dates to see availability
                                                            @endif
                                                        </small>
                                                        <small class="d-block text-muted" data-room-daily></small>
                                                    </span>
                                                    <select class="form-select" style="width: 118px"
                                                        name="room_allocations[{{ $room->id }}]"
                                                        data-room-quantity="{{ $room->id }}"
                                                        data-room-selected="{{ old("room_allocations.{$room->id}", data_get($pendingHotelBooking, "room_allocations.{$room->id}", 0)) }}"
                                                        disabled
                                                        aria-label="Quantity of {{ $room->room_name }}">
                                                        <option value="0">0 room</option>
                                                    </select>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @elseif ($hasRoomInventory)
                                    <div class="alert alert-warning">No rooms are currently available at this hotel.</div>
                                @else
                                    <div class="mmt-form-group" id="mmtFormGroupRooms">
                                        <label for="mmtRoomSelect" id="mmtLabelRooms">
                                            <i class="fa-solid fa-bed" id="mmtIconRooms"></i> Rooms chahiye
                                        </label>
                                        <div class="mmt-input-box" id="mmtInputBoxRooms">
                                            <select id="mmtRoomSelect" name="rooms" required>
                                                @foreach (range(1, 20) as $roomCount)
                                                    <option value="{{ $roomCount }}"
                                                        {{ old('rooms', data_get($pendingHotelBooking, 'rooms', 1)) == $roomCount ? 'selected' : '' }}>
                                                        {{ $roomCount . ' ' . ($roomCount === 1 ? 'Room' : 'Rooms') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <i class="fa-solid fa-chevron-down mmt-select-arrow"
                                                id="mmtRoomSelectArrow"></i>
                                        </div>
                                        <small class="text-muted d-block mt-2">
                                            Dates aur rooms select karke request bhejein. Admin approve
                                            karega, phir My Trips me GST ke saath payment ka option aayega.
                                        </small>
                                    </div>
                                @endif

                                <div class="mmt-form-group" id="mmtFormGroupName">
                                    <label for="mmtGuestName"><i class="fa-solid fa-user"></i> Full Name</label>
                                    <div class="mmt-input-box">
                                        <input type="text" name="name" id="mmtGuestName"
                                            value="{{ old('name', $bookingUser?->name ?? '') }}" autocomplete="name"
                                            maxlength="120" @auth required @endauth>
                                    </div>
                                </div>

                                <div class="mmt-form-group" id="mmtFormGroupPhone">
                                    <label for="mmtGuestPhone"><i class="fa-solid fa-phone"></i> Phone Number</label>
                                    <div class="mmt-input-box">
                                        <input type="tel" name="phone" id="mmtGuestPhone"
                                            value="{{ old('phone', $bookingUser?->detail?->mobile ?? '') }}"
                                            autocomplete="tel" maxlength="24" @auth required @endauth>
                                    </div>
                                </div>

                                <div class="mmt-form-group" id="mmtFormGroupEmail">
                                    <label for="mmtGuestEmail"><i class="fa-solid fa-envelope"></i> Email</label>
                                    <div class="mmt-input-box">
                                        <input type="email" name="email" id="mmtGuestEmail"
                                            value="{{ old('email', $bookingUser?->email ?? '') }}" autocomplete="email"
                                            maxlength="255" @auth required @endauth>
                                    </div>
                                </div>


                                @if ($hotel->rooms->isNotEmpty())
                                    <div class="hotel-price-summary" id="hotelPriceSummary" hidden>
                                        <div><span id="hotelSummaryNights">—</span><strong id="hotelSummarySubtotal">₹0</strong></div>
                                        <div><span id="hotelSummaryCapacity">Select rooms to see capacity</span><span>GST extra</span></div>
                                        <p id="hotelSummaryWarning" class="hotel-summary-warning" hidden></p>
                                    </div>
                                @endif
                                <div class="mmt-trust-features" id="mmtTrustFeatures">
                                    <div class="mmt-trust-item" id="mmtTrust1">
                                        <div class="mmt-trust-icon" id="mmtTrustIcon1"><i class="fa-solid fa-check"></i>
                                        </div>
                                        <span id="mmtTrustText1">Contact us for cancellation policy</span>
                                    </div>
                                    <div class="mmt-trust-item" id="mmtTrust2">
                                        <div class="mmt-trust-icon" id="mmtTrustIcon2"><i class="fa-solid fa-check"></i>
                                        </div>
                                        <span id="mmtTrustText2">Payment admin approval ke baad hi</span>
                                    </div>
                                    <div class="mmt-trust-item" id="mmtTrust3">
                                        <div class="mmt-trust-icon" id="mmtTrustIcon3"><i class="fa-solid fa-check"></i>
                                        </div>
                                        <span id="mmtTrustText3">Approval ke baad My Trips me pay karein</span>
                                    </div>
                                    <div class="mmt-trust-item" id="mmtTrust4">
                                        <div class="mmt-trust-icon" id="mmtTrustIcon4"><i class="fa-solid fa-check"></i>
                                        </div>
                                        <span id="mmtTrustText4">Breakfast included</span>
                                    </div>
                                </div>

                                <button type="submit" class="mmt-btn-book" id="mmtBtnBook">
                                    <span id="mmtBtnBookText">Request booking</span>
                                    <i class="fa-solid fa-arrow-right" id="mmtBtnBookIcon"></i>
                                </button>
                            </form>

                            <div class="mmt-booking-note" id="mmtBookingNote">
                                <i class="fa-solid fa-shield-halved" id="mmtBookingNoteIcon"></i>
                                <span id="mmtBookingNoteText">Abhi payment nahi hoga — pehle admin room allotment approve karega</span>
                            </div>
                        </div>

                        <div class="mmt-quick-contact" id="mmtQuickContact">
                            <a href="https://wa.me/919876543210" target="_blank" class="mmt-quick-btn mmt-whatsapp"
                                id="mmtBtnWhatsApp">
                                <i class="fa-brands fa-whatsapp" id="mmtBtnWhatsAppIcon"></i>
                                <span id="mmtBtnWhatsAppText">WhatsApp</span>
                            </a>
                            <a href="tel:+919876543210" class="mmt-quick-btn mmt-call" id="mmtBtnCall">
                                <i class="fa-solid fa-phone" id="mmtBtnCallIcon"></i>
                                <span id="mmtBtnCallText">Call Now</span>
                            </a>
                        </div>

                        <div class="mmt-faq-section" id="mmtFaqSection">
                            <h4 id="mmtFaqTitle"><i class="fa-regular fa-circle-question" id="mmtFaqTitleIcon"></i> Quick
                                FAQs</h4>
                            <div class="mmt-faq-item" id="mmtFaqItem1">
                                <button type="button" class="mmt-faq-question" onclick="toggleFaq(this)"
                                    id="mmtFaqQuestion1" aria-expanded="false" aria-controls="mmtFaqAnswer1">
                                    <span id="mmtFaqQText1">Is breakfast included?</span>
                                    <i class="fa-solid fa-chevron-down" id="mmtFaqQIcon1"></i>
                                </button>
                                <div class="mmt-faq-answer" id="mmtFaqAnswer1" role="region"
                                    aria-labelledby="mmtFaqQuestion1">
                                    <p id="mmtFaqAnsText1">Yes, complimentary breakfast is included with all room bookings.
                                    </p>
                                </div>
                            </div>
                            <div class="mmt-faq-item" id="mmtFaqItem2">
                                <button type="button" class="mmt-faq-question" onclick="toggleFaq(this)"
                                    id="mmtFaqQuestion2" aria-expanded="false" aria-controls="mmtFaqAnswer2">
                                    <span id="mmtFaqQText2">Pet-friendly policy?</span>
                                    <i class="fa-solid fa-chevron-down" id="mmtFaqQIcon2"></i>
                                </button>
                                <div class="mmt-faq-answer" id="mmtFaqAnswer2" role="region"
                                    aria-labelledby="mmtFaqQuestion2">
                                    <p id="mmtFaqAnsText2">We welcome pets with prior notice. Additional charges may apply.
                                    </p>
                                </div>
                            </div>
                            <div class="mmt-faq-item" id="mmtFaqItem3">
                                <button type="button" class="mmt-faq-question" onclick="toggleFaq(this)"
                                    id="mmtFaqQuestion3" aria-expanded="false" aria-controls="mmtFaqAnswer3">
                                    <span id="mmtFaqQText3">Airport transfer available?</span>
                                    <i class="fa-solid fa-chevron-down" id="mmtFaqQIcon3"></i>
                                </button>
                                <div class="mmt-faq-answer" id="mmtFaqAnswer3" role="region"
                                    aria-labelledby="mmtFaqQuestion3">
                                    <p id="mmtFaqAnsText3">Yes, paid airport transfers can be arranged. Contact us for
                                        details.</p>
                                </div>
                            </div>
                        </div>

                        <div class="mmt-social-grid" id="mmtSocialGrid">
                            <h4 id="mmtSocialTitle">Follow Us</h4>
                            <div class="mmt-social-links" id="mmtSocialLinks">
                                <a href="#" class="mmt-social-link" id="mmtSocialFacebook"><i
                                        class="fa-brands fa-facebook-f" id="mmtSocialFacebookIcon"></i></a>
                                <a href="#" class="mmt-social-link" id="mmtSocialInstagram"><i
                                        class="fa-brands fa-instagram" id="mmtSocialInstagramIcon"></i></a>
                                <a href="#" class="mmt-social-link" id="mmtSocialTwitter"><i
                                        class="fa-brands fa-x-twitter" id="mmtSocialTwitterIcon"></i></a>
                                <a href="#" class="mmt-social-link" id="mmtSocialYoutube"><i
                                        class="fa-brands fa-youtube" id="mmtSocialYoutubeIcon"></i></a>
                            </div>
                        </div>

                        <div class="mmt-booking-footer" id="mmtBookingFooter">
                            <div class="mmt-contact-item" id="mmtContactItemPhone">
                                <div class="mmt-contact-icon" id="mmtContactIconPhone"><i class="fa-solid fa-phone"
                                        id="mmtContactIconPhoneImg"></i></div>
                                <div class="mmt-contact-text" id="mmtContactTextPhone">
                                    <small id="mmtContactLabelPhone">Call Us</small>
                                    <span id="mmtContactValuePhone">+91 98765 43210</span>
                                </div>
                            </div>
                            <div class="mmt-contact-item" id="mmtContactItemEmail">
                                <div class="mmt-contact-icon" id="mmtContactIconEmail"><i class="fa-solid fa-envelope"
                                        id="mmtContactIconEmailImg"></i></div>
                                <div class="mmt-contact-text" id="mmtContactTextEmail">
                                    <small id="mmtContactLabelEmail">Email</small>
                                    <span id="mmtContactValueEmail">bookings@uttarakhand.com</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mmt-related-section" id="mmtRelatedSection">
        <div class="container" id="mmtRelatedContainer">
            <div class="mmt-section-header" id="mmtRelatedHeader">
                <span class="mmt-section-label" id="mmtRelatedLabel">You May Also Like</span>
                <h2 id="mmtRelatedTitle">Related Hotels</h2>
                <p id="mmtRelatedDesc">Discover more premium stays in similar locations</p>
                <div class="mmt-divider" id="mmtRelatedDivider"></div>
            </div>

            @if ($relatedHotels && $relatedHotels->count() > 0)
                <div class="row g-4" id="mmtRelatedRow">
                    @foreach ($relatedHotels as $item)
                        <div class="{{ $relatedHotels->count() <= 2 ? 'col-lg-6' : 'col-lg-3' }} col-md-6"
                            id="mmtRelatedCol{{ $item->id }}">
                            <div class="mmt-related-card" id="mmtRelatedCard{{ $item->id }}">
                                <div class="mmt-related-img-wrap" id="mmtRelatedImgWrap{{ $item->id }}">
                                    @if ($item->thumbnail)
                                        <img src="{{ asset('uploads/hotels/' . $item->thumbnail) }}"
                                            alt="{{ $item->hotel_name }}" loading="lazy"
                                            id="mmtRelatedImg{{ $item->id }}">
                                    @else
                                        <div class="listing-image-placeholder" aria-label="No hotel image available"><i
                                                class="fa-solid fa-hotel" aria-hidden="true"></i></div>
                                    @endif
                                    @if ((float) $item->rating > 0)
                                        <div class="mmt-related-badge" id="mmtRelatedBadge{{ $item->id }}">
                                            <i class="fa-solid fa-star" id="mmtRelatedBadgeIcon{{ $item->id }}"></i>
                                            <span
                                                id="mmtRelatedBadgeValue{{ $item->id }}">{{ number_format($item->rating, 1) }}</span>
                                        </div>
                                    @endif
                                    <div class="mmt-related-save" id="mmtRelatedSave{{ $item->id }}"
                                        onclick="event.preventDefault(); toggleSave(this)">
                                        <i class="fa-regular fa-heart"></i>
                                    </div>
                                </div>
                                <div class="mmt-related-body" id="mmtRelatedBody{{ $item->id }}">
                                    <h4 id="mmtRelatedName{{ $item->id }}">{{ $item->hotel_name }}</h4>
                                    <div class="mmt-related-location" id="mmtRelatedLocation{{ $item->id }}">
                                        <i class="fa-solid fa-location-dot"
                                            id="mmtRelatedLocationIcon{{ $item->id }}"></i>
                                        <span id="mmtRelatedLocationText{{ $item->id }}">{{ $item->location }}</span>
                                    </div>
                                    <div class="mmt-related-footer" id="mmtRelatedFooter{{ $item->id }}">
                                        <div class="mmt-related-price" id="mmtRelatedPrice{{ $item->id }}">
                                            <span
                                                id="mmtRelatedPriceValue{{ $item->id }}">₹{{ number_format($item->starting_price ?? ($item->price ?? 0)) }}</span>
                                            <small id="mmtRelatedPriceUnit{{ $item->id }}">/ night</small>
                                        </div>
                                        <a href="{{ route('hotel.details', $item->id) }}" class="mmt-btn-related"
                                            id="mmtBtnRelated{{ $item->id }}">
                                            <span id="mmtBtnRelatedText{{ $item->id }}">View</span> <i
                                                class="fa-solid fa-arrow-right"
                                                id="mmtBtnRelatedIcon{{ $item->id }}"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mmt-no-related" id="mmtNoRelated">
                    <i class="fa-solid fa-hotel" id="mmtNoRelatedIcon"></i>
                    <h4 id="mmtNoRelatedTitle">No Related Hotels Found</h4>
                    <p id="mmtNoRelatedText">Explore all hotels to find your perfect stay.</p>
                    <a href="{{ route('hotels') }}" class="mmt-btn-explore" id="mmtBtnExplore">Browse All Hotels</a>
                </div>
            @endif
        </div>
       
    </section>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var hotelMap = L.map('hotelMap', {
                center: [30.3165, 78.0322],
                zoom: 14,
                scrollWheelZoom: false,
                attributionControl: false
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(hotelMap);

            var hotelIcon = L.divIcon({
                className: 'custom-hotel-marker',
                html: '<div class="marker-pin"><i class="fa-solid fa-hotel"></i></div><div class="marker-pulse"></div>',
                iconSize: [50, 50],
                iconAnchor: [25, 50]
            });

            L.marker([30.3165, 78.0322], {
                    icon: hotelIcon
                }).addTo(hotelMap)
                .bindPopup(
                    '<div class="map-popup"><h6>{{ $hotel->hotel_name }}</h6><p><i class="fa-solid fa-location-dot"></i> {{ $hotel->location }}</p></div>'
                    )
                .openPopup();

            L.control.attribution({
                position: 'bottomleft'
            }).addTo(hotelMap);
        });

        const stickyBar = document.getElementById('mmtStickyBar');
        const heroSection = document.getElementById('mmtHero');

        window.addEventListener('scroll', () => {
            if (window.scrollY > heroSection.offsetHeight - 100) {
                stickyBar.classList.add('visible');
            } else {
                stickyBar.classList.remove('visible');
            }
        });

        function toggleFaq(btn) {
            const item = btn.closest('.mmt-faq-item');
            const answer = item?.querySelector('.mmt-faq-answer');
            if (!item || !answer) return;

            const willOpen = btn.getAttribute('aria-expanded') !== 'true';
            document.querySelectorAll('#mmtFaqSection .mmt-faq-item').forEach(faqItem => {
                const question = faqItem.querySelector('.mmt-faq-question');
                const panel = faqItem.querySelector('.mmt-faq-answer');
                const faqIcon = question?.querySelector('i');
                if (question) question.setAttribute('aria-expanded', 'false');
                if (panel) panel.style.maxHeight = '0px';
                if (faqIcon) faqIcon.style.transform = 'rotate(0deg)';
            });

            if (willOpen) {
                btn.setAttribute('aria-expanded', 'true');
                answer.style.maxHeight = answer.scrollHeight + 'px';
                const icon = btn.querySelector('i');
                if (icon) icon.style.transform = 'rotate(180deg)';
            }
        }

        function openLightbox() {
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });

        function toggleSave(btn) {
            const icon = btn.querySelector('i');
            if (icon.classList.contains('fa-regular')) {
                icon.classList.remove('fa-regular');
                icon.classList.add('fa-solid');
                icon.style.color = '#ef4444';
            } else {
                icon.classList.remove('fa-solid');
                icon.classList.add('fa-regular');
                icon.style.color = '';
            }
        }

        function shareHotel() {
            if (navigator.share) {
                navigator.share({
                    title: document.title,
                    url: window.location.href
                });
            } else {
                navigator.clipboard.writeText(window.location.href);
                alert('Link copied to clipboard!');
            }
        }

        function toggleDescription() {
            const desc = document.getElementById('mmtDescription');
            const btn = document.getElementById('mmtReadMoreBtn');
            desc.classList.toggle('expanded');
            if (desc.classList.contains('expanded')) {
                btn.innerHTML = 'Read Less <i class="fa-solid fa-chevron-up"></i>';
            } else {
                btn.innerHTML = 'Read More <i class="fa-solid fa-chevron-down"></i>';
            }
        }

        function toggleAmenities() {
            const grid = document.getElementById('mmtAmenitiesGrid');
            const btn = document.getElementById('mmtShowAllAmenities');
            grid.classList.toggle('expanded');
            if (grid.classList.contains('expanded')) {
                btn.innerHTML = 'Show Less Amenities <i class="fa-solid fa-chevron-up"></i>';
            } else {
                btn.innerHTML = 'Show All Amenities <i class="fa-solid fa-chevron-down"></i>';
            }
        }

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>

    @if ($hotel->rooms->isNotEmpty())
        <script>
            (() => {
                const form = document.getElementById('mmtBookingForm');
                const checkIn = document.getElementById('mmtCheckinDate');
                const checkOut = document.getElementById('mmtCheckoutDate');
                if (!form || !checkIn || !checkOut) return;

                let activeRequest;
                let availabilityState = 'idle';
                const quantityInputs = [...form.querySelectorAll('[data-room-quantity]')];

                function updateCheckoutMinimum() {
                    if (!checkIn.value) return;
                    const [year, month, day] = checkIn.value.split('-').map(Number);
                    const minimum = new Date(Date.UTC(year, month - 1, day + 1)).toISOString().slice(0, 10);
                    checkOut.min = minimum;
                    if (checkOut.value && checkOut.value < minimum) checkOut.value = '';
                }

                async function refreshAvailability() {
                    quantityInputs.forEach((input) => {
                        input.disabled = true;
                    });
                    if (!checkIn.value || !checkOut.value || checkOut.value <= checkIn.value) {
                        availabilityState = 'idle';
                        document.querySelectorAll('[data-room-availability]').forEach((node) => {
                            node.textContent = 'Select valid dates to see availability';
                        });
                        document.querySelectorAll('[data-room-card-availability]').forEach((node) => {
                            node.textContent = 'Select dates for availability';
                            node.classList.remove('is-available', 'is-low', 'is-soldout');
                        });
                        updateSummary();
                        document.querySelectorAll('[data-room-daily]').forEach((node) => {
                            node.textContent = '';
                        });
                        return;
                    }

                    if (activeRequest) activeRequest.abort();
                    activeRequest = new AbortController();
                    availabilityState = 'loading';
                    quantityInputs.forEach((input) => {
                        input.value = 0;
                    });

                    const url = new URL(form.dataset.availabilityUrl, window.location.origin);
                    url.searchParams.set('check_in', checkIn.value);
                    url.searchParams.set('check_out', checkOut.value);

                    try {
                        const response = await fetch(url, {
                            headers: {
                                Accept: 'application/json'
                            },
                            signal: activeRequest.signal,
                        });
                        if (!response.ok) throw new Error('Availability lookup failed.');
                        const result = await response.json();

                        result.rooms.forEach((room) => {
                            const input = form.querySelector(`[data-room-quantity="${room.id}"]`);
                            const status = form.querySelector(
                                `[data-room-option="${room.id}"] [data-room-availability]`);
                            const daily = form.querySelector(
                                `[data-room-option="${room.id}"] [data-room-daily]`);
                            if (!input || !status || !daily) return;

                            const available = Number(room.available);
                            // Dropdown me sirf utne hi rooms dikhenge jitne available hain
                            const wanted = Number(input.value || input.dataset.roomSelected || 0);
                            input.innerHTML = '';
                            for (let qty = 0; qty <= available; qty++) {
                                const opt = document.createElement('option');
                                opt.value = qty;
                                opt.textContent = qty === 0 ? '0 room' : qty + (qty === 1 ? ' room' : ' rooms');
                                input.appendChild(opt);
                            }
                            input.value = Math.min(wanted, available);
                            input.disabled = available < 1;
                            status.textContent = available < 1 ?
                                'Sold out for these dates' :
                                available <= 2 ?
                                `Only ${available} room${available === 1 ? '' : 's'} left` :
                                `${available} rooms available`;
                            daily.textContent = room.daily.map((night) =>
                                `${night.date}: ${night.available} available`
                            ).join(' · ');
                            const cardBadge = document.querySelector(
                                `[data-room-card="${room.id}"] [data-room-card-availability]`);
                            if (cardBadge) {
                                cardBadge.textContent = status.textContent;
                                cardBadge.classList.toggle('is-soldout', available < 1);
                                cardBadge.classList.toggle('is-low', available >= 1 && available <= 2);
                                cardBadge.classList.toggle('is-available', available > 2);
                            }
                        });
                        availabilityState = 'ready';
                        updateSummary();
                    } catch (error) {
                        if (error.name === 'AbortError') return;
                        availabilityState = 'error';
                        quantityInputs.forEach((input) => {
                            input.disabled = true;
                        });
                        document.querySelectorAll('[data-room-availability]').forEach((node) => {
                            node.textContent = 'Availability could not be checked. Please try again.';
                        });
                    }
                }

                const summaryBox = document.getElementById('hotelPriceSummary');
                const guestSelect = document.getElementById('mmtGuestSelect');

                function nightsBetween() {
                    if (!checkIn.value || !checkOut.value) return 0;
                    const diff = (new Date(checkOut.value) - new Date(checkIn.value)) / 86400000;
                    return diff > 0 ? diff : 0;
                }

                function updateSummary() {
                    if (!summaryBox) return;
                    const nights = nightsBetween();
                    let rooms = 0, capacity = 0, perNight = 0;
                    quantityInputs.forEach((input) => {
                        const qty = Number(input.value) || 0;
                        const option = form.querySelector(`[data-room-option="${input.dataset.roomQuantity}"]`);
                        rooms += qty;
                        capacity += qty * Number(option?.dataset.roomCapacity || 0);
                        perNight += qty * Number(option?.dataset.roomPrice || 0);
                    });
                    summaryBox.hidden = !(nights > 0 && rooms > 0);
                    if (summaryBox.hidden) return;
                    document.getElementById('hotelSummaryNights').textContent =
                        `${rooms} room${rooms === 1 ? '' : 's'} × ${nights} night${nights === 1 ? '' : 's'}`;
                    document.getElementById('hotelSummarySubtotal').textContent =
                        '₹' + (perNight * nights).toLocaleString('en-IN');
                    document.getElementById('hotelSummaryCapacity').textContent =
                        `Sleeps up to ${capacity} guest${capacity === 1 ? '' : 's'}`;
                    const guests = Number(guestSelect?.value || 0);
                    const warning = document.getElementById('hotelSummaryWarning');
                    const overCapacity = guests > 0 && guests > capacity;
                    warning.hidden = !overCapacity;
                    if (overCapacity) {
                        warning.textContent =
                            `Selected rooms sleep ${capacity}, but you chose ${guests} guests. Add another room.`;
                    }
                }

                quantityInputs.forEach((input) => input.addEventListener('input', updateSummary));
                guestSelect?.addEventListener('change', updateSummary);

                document.querySelectorAll('[data-select-room]').forEach((button) => {
                    button.addEventListener('click', () => {
                        const roomId = button.dataset.selectRoom;
                        document.getElementById('bookingSection')
                            ?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        const option = form.querySelector(`[data-room-option="${roomId}"]`);
                        option?.classList.add('room-option-highlight');
                        setTimeout(() => option?.classList.remove('room-option-highlight'), 1800);
                        const input = form.querySelector(`[data-room-quantity="${roomId}"]`);
                        if (!checkIn.value || !checkOut.value) {
                            checkIn.focus();
                        } else if (input && !input.disabled && Number(input.value) === 0) {
                            input.value = 1;
                            updateSummary();
                        }
                    });
                });

                checkIn.addEventListener('change', () => {
                    updateCheckoutMinimum();
                    refreshAvailability();
                });
                checkOut.addEventListener('change', refreshAvailability);
                form.addEventListener('submit', (event) => {
                    if (availabilityState !== 'ready') {
                        event.preventDefault();
                        if (availabilityState !== 'loading') refreshAvailability();
                        return;
                    }
                    const selected = quantityInputs.filter((input) => Number(input.value) > 0);
                    if (selected.length === 0) {
                        event.preventDefault();
                        alert('Select at least one available room for your dates.');
                        return;
                    }
                    const capacity = selected.reduce((sum, input) => {
                        const option = form.querySelector(`[data-room-option="${input.dataset.roomQuantity}"]`);
                        return sum + Number(input.value) * Number(option?.dataset.roomCapacity || 0);
                    }, 0);
                    const guests = Number(document.getElementById('mmtGuestSelect')?.value || 0);
                    if (guests > capacity) {
                        event.preventDefault();
                        alert(`Selected rooms sleep ${capacity} guests. Please add another room for ${guests} guests.`);
                    }
                });

                updateCheckoutMinimum();
                if (checkIn.value && checkOut.value) refreshAvailability();
            })();
        </script>
    @endif

@endsection
