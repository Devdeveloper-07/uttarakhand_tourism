    @extends('frontend.layouts.app')

    @section('body_class', 'page-package-detail')

    @section('title',' Tour Package')

    @push('styles')
        <link rel="stylesheet" href="{{ asset('frontend/css/package-detail.css') }}?v={{ filemtime(public_path('frontend/css/package-detail.css')) }}">
    @endpush

    @section('content')

@php
    $pendingPackageBooking = session('booking.pending.type') === 'package'
        && (int) session('booking.pending.id') === (int) $package->id
        ? session('booking.pending.form', [])
        : [];
    $bookingUser = auth()->user();
@endphp

    @php
        $bookingUnitPrice = $package->booking_price;
        $discountPercent = $package->price > 0 && $bookingUnitPrice < $package->price
            ? (int) round((1 - ($bookingUnitPrice / $package->price)) * 100)
            : 0;
        $maxTravelers = $package->max_person
            ? min(20, max(1, (int) $package->max_person))
            : 20;
        $initialTravelers = min(2, $maxTravelers);
    @endphp

    <section class="detail-hero package-detail-hero">
        <div class="container">
            @php
                $mainImage = $package->thumbnail ? asset('uploads/packages/'.$package->thumbnail) : null;
                $galleryImages = [];
                if(!empty($package->gallery_images)) {
                    if(is_string($package->gallery_images)) {
                        $decoded = json_decode($package->gallery_images, true);
                        if(is_array($decoded)) {
                            $galleryImages = $decoded;
                        }
                    } elseif(is_array($package->gallery_images)) {
                        $galleryImages = $package->gallery_images;
                    }
                }

                $galleryMainIsFirst = !$package->thumbnail && !empty($galleryImages);
                if($galleryMainIsFirst) {
                    $mainImage = asset('uploads/packages/gallery/'.$galleryImages[0]);
                }

                $allImages = $mainImage ? [$mainImage] : [];
                foreach($galleryImages as $index => $img) {
                    if($galleryMainIsFirst && $index === 0) {
                        continue;
                    }
                    $allImages[] = asset('uploads/packages/gallery/'.$img);
                }

                $hasGallery = count($galleryImages) > 0;
            @endphp

            <div class="detail-gallery {{ $hasGallery ? 'has-thumbs' : 'no-thumbs' }}">
                <div class="gallery-main">
                    @if($mainImage)
                        <img src="{{ $mainImage }}" alt="{{ $package->package_name }}" id="mainGalleryImage" class="main-image">
                    @else
                        <div class="detail-image-placeholder" id="mainGalleryImage" role="img" aria-label="No package image available"><i class="fa-solid fa-mountain-sun" aria-hidden="true"></i></div>
                    @endif
                    <div class="gallery-overlay">
                        @if(count($allImages) > 1)
                        <button class="btn-gallery-nav prev" onclick="changeMainImage(-1)">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button class="btn-gallery-nav next" onclick="changeMainImage(1)">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                        @endif
                        @if(count($allImages) > 1)
                        <button class="btn-view-all" onclick="openLightbox()">
                            <i class="fa-solid fa-images"></i> View All Photos ({{ count($allImages) }})
                        </button>
                        @endif
                    </div>
                </div>

                @if($hasGallery)
                <div class="gallery-thumbs">
                    <div class="thumb-item active" onclick="setMainImage('{{ $mainImage }}',this)">
                        <img src="{{ $mainImage }}" alt="Main">
                    </div>
                    @foreach($galleryImages as $index => $img)
                    @if(!$galleryMainIsFirst || $index !== 0)
                    <div class="thumb-item" onclick="setMainImage('{{ asset('uploads/packages/gallery/'.$img) }}',this)">
                        <img src="{{ asset('uploads/packages/gallery/'.$img) }}" alt="Gallery">
                    </div>
                    @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </section>

    <section class="detail-header package-detail-header">
        <div class="container">
            <div class="detail-header-inner">
                <div class="detail-header-left">
                    <nav class="detail-breadcrumb">
                        <a href="{{ route('home') }}">Home</a>
                        <i class="fa-solid fa-chevron-right"></i>
                        <a href="{{ route('packages') }}">Packages</a>
                        <i class="fa-solid fa-chevron-right"></i>
                        <span>{{ $package->package_name }}</span>
                    </nav>

                    <div class="detail-title-wrap">
                        <h1 class="detail-title">{{ $package->package_name }}</h1>
                        <div class="detail-badges">
                            @if($discountPercent > 0)
                            <span class="detail-badge discount">
                                <i class="fa-solid fa-tag"></i> {{ $discountPercent }}% OFF
                            </span>
                            @endif
                            @if($package->is_best_seller)
                            <span class="detail-badge bestseller">
                                <i class="fa-solid fa-fire"></i> Best Seller
                            </span>
                            @endif
                            <span class="detail-badge verified">
                                <i class="fa-solid fa-shield-halved"></i> Verified
                            </span>
                        </div>
                    </div>

                    <div class="detail-meta">
                        <span class="meta-item">
                            <i class="fa-solid fa-location-dot"></i> {{ $package->destination }}
                        </span>
                        <span class="meta-divider"></span>
                        <span class="meta-item">
                            <i class="fa-regular fa-clock"></i> {{ max($package->duration - 1, 0) }} Nights / {{ $package->duration }} Days
                        </span>
                        <span class="meta-divider"></span>
                        @if($package->group_size)
                            <span class="meta-item">
                                <i class="fa-solid fa-users"></i> Group: {{ $package->group_size }} People
                            </span>
                        @endif
                        <span class="meta-divider"></span>
                        <span class="meta-item rating">
                            @if((float) $package->rating > 0)
                                @php $rating = (float) $package->rating; @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($rating))
                                        <i class="fa-solid fa-star"></i>
                                    @elseif($i - 0.5 <= $rating)
                                        <i class="fa-solid fa-star-half-stroke"></i>
                                    @else
                                        <i class="fa-regular fa-star"></i>
                                    @endif
                                @endfor
                                <strong>{{ number_format($rating, 1) }}</strong>
                                @if($package->reviews_count)
                                    ({{ number_format($package->reviews_count) }} reviews)
                                @endif
                            @endif
                        </span>
                    </div>
                </div>

                <div class="detail-header-right d-none d-lg-block">
                    <div class="price-card-sticky">
                        <div class="price-display">
                            @if($bookingUnitPrice < $package->price)
                            <span class="original-price">₹{{ number_format($package->price) }}</span>
                            @endif
                            <div class="current-price">
                                <span class="price-label">Starting from</span>
                                <span class="price-value">₹{{ number_format($bookingUnitPrice) }}</span>
                                <span class="price-per">per person</span>
                            </div>
                            @if($bookingUnitPrice < $package->price)
                            <span class="save-tag">Save ₹{{ number_format($package->price - $bookingUnitPrice) }}</span>
                            @endif
                        </div>
                        <button class="btn-book-now" onclick="scrollToBooking()">
                            <i class="fa-solid fa-calendar-check"></i> Request booking
                        </button>
                        <div class="price-guarantee">
                            <i class="fa-solid fa-check-circle"></i> Clear pricing, GST ke saath
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="detail-content package-detail-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">

                    <div class="content-card highlights-card">
                        <h3 class="card-title"><i class="fa-solid fa-bolt"></i> Quick Highlights</h3>
                        <div class="highlights-grid">
                            <div class="highlight-item">
                                <div class="highlight-icon"><i class="fa-solid fa-hotel"></i></div>
                                <div class="highlight-text">
                                    <span class="highlight-label">Accommodation</span>
                                    <span class="highlight-value">3/4 Star Hotels</span>
                                </div>
                            </div>
                            <div class="highlight-item">
                                <div class="highlight-icon"><i class="fa-solid fa-utensils"></i></div>
                                <div class="highlight-text">
                                    <span class="highlight-label">Meals</span>
                                    <span class="highlight-value">Breakfast & Dinner</span>
                                </div>
                            </div>
                            <div class="highlight-item">
                                <div class="highlight-icon"><i class="fa-solid fa-bus"></i></div>
                                <div class="highlight-text">
                                    <span class="highlight-label">Transport</span>
                                    <span class="highlight-value">AC Vehicle</span>
                                </div>
                            </div>
                            <div class="highlight-item">
                                <div class="highlight-icon"><i class="fa-solid fa-camera"></i></div>
                                <div class="highlight-text">
                                    <span class="highlight-label">Sightseeing</span>
                                    <span class="highlight-value">All Major Spots</span>
                                </div>
                            </div>
                            <div class="highlight-item">
                                <div class="highlight-icon"><i class="fa-solid fa-user-tie"></i></div>
                                <div class="highlight-text">
                                    <span class="highlight-label">Guide</span>
                                    <span class="highlight-value">Expert Local Guide</span>
                                </div>
                            </div>
                            <div class="highlight-item">
                                <div class="highlight-icon"><i class="fa-solid fa-headset"></i></div>
                                <div class="highlight-text">
                                    <span class="highlight-label">Support</span>
                                    <span class="highlight-value">24/7 Assistance</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="content-card">
                        <h3 class="card-title"><i class="fa-solid fa-circle-info"></i> About This Package</h3>
                        <div class="package-description">
                            {!! $package->description !!}
                        </div>
                    </div>

                    <div class="content-card" id="itinerarySection">
                        <h3 class="card-title"><i class="fa-solid fa-route"></i> Itinerary</h3>
                        <div class="itinerary-timeline">
                            @php
                                $itineraryData = [];
                                if(!empty($package->itinerary)) {
                                    if(is_array($package->itinerary)) {
                                        $itineraryData = $package->itinerary;
                                    } elseif(is_string($package->itinerary)) {
                                        $decoded = json_decode($package->itinerary, true);
                                        if(is_array($decoded)) {
                                            $itineraryData = $decoded;
                                        } else {
                                            $lines = explode("\n", $package->itinerary);
                                            $currentDay = null;
                                            $currentDesc = [];

                                            foreach($lines as $line) {
                                                $line = trim($line);
                                                if(empty($line)) continue;

                                                if(preg_match('/^Day\s+(\d+)\s*[–\-–]\s*(.+)$/i', $line, $matches)) {
                                                    if($currentDay !== null) {
                                                        $itineraryData[] = [
                                                            'day' => 'Day ' . $currentDay['num'],
                                                            'title' => $currentDay['title'],
                                                            'description' => implode("\n", $currentDesc)
                                                        ];
                                                    }
                                                    $currentDay = ['num' => $matches[1], 'title' => $matches[2]];
                                                    $currentDesc = [];
                                                } elseif($currentDay !== null && !preg_match('/^\d+\s+Days/i', $line)) {
                                                    $currentDesc[] = $line;
                                                }
                                            }

                                            if($currentDay !== null) {
                                                $itineraryData[] = [
                                                    'day' => 'Day ' . $currentDay['num'],
                                                    'title' => $currentDay['title'],
                                                    'description' => implode("\n", $currentDesc)
                                                ];
                                            }
                                        }
                                    }
                                }

                                if(empty($itineraryData)) {
                                    $itineraryData = [
                                        ['day' => 'Day 1', 'title' => 'Arrival & Check-in', 'description' => 'Welcome to your destination. Check-in to hotel and rest. Evening local sightseeing.'],
                                        ['day' => 'Day 2', 'title' => 'Full Day Exploration', 'description' => 'Visit major attractions and enjoy local cuisine.'],
                                        ['day' => 'Day 3', 'title' => 'Adventure Activities', 'description' => 'Experience thrilling adventure activities and nature walks.'],
                                        ['day' => 'Day 4', 'title' => 'Departure', 'description' => 'After breakfast, check-out from hotel. Transfer to airport/railway station.']
                                    ];
                                }
                            @endphp

                            @foreach($itineraryData as $index => $day)
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <span class="day-number">{{ $index + 1 }}</span>
                                </div>
                                <div class="timeline-content">
                                    <button type="button" class="timeline-header" id="itineraryToggle{{ $index }}" onclick="toggleItinerary(this)" aria-expanded="false" aria-controls="itineraryDay{{ $index }}">
                                        <div class="timeline-title-wrap">
                                            <h4 class="timeline-title">{{ $day['title'] ?? 'Day ' . ($index + 1) }}</h4>
                                            <span class="timeline-day">{{ $day['day'] ?? 'Day ' . ($index + 1) }}</span>
                                        </div>
                                        <i class="fa-solid fa-chevron-down toggle-icon"></i>
                                    </button>
                                    <div class="timeline-body" id="itineraryDay{{ $index }}" role="region" aria-labelledby="itineraryToggle{{ $index }}">
                                        <div class="timeline-desc">
                                            {!! nl2br(e($day['description'] ?? 'Detailed itinerary for this day.')) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="content-card">
                        <div class="inex-tabs">
                            <button class="inex-tab active" onclick="switchInEx('inclusions',this)">
                                <i class="fa-solid fa-check-circle"></i> Inclusions
                            </button>
                            <button class="inex-tab" onclick="switchInEx('exclusions',this)">
                                <i class="fa-solid fa-times-circle"></i> Exclusions
                            </button>
                        </div>

                        @php
                            $inclusions = [];
                            if(!empty($package->inclusions)) {
                                if(is_array($package->inclusions)) {
                                    $inclusions = $package->inclusions;
                                } elseif(is_string($package->inclusions)) {
                                    $decoded = json_decode($package->inclusions, true);
                                    $inclusions = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode("\n", $package->inclusions)));
                                }
                            }
                            if(empty($inclusions)) {
                                $inclusions = ['Hotel accommodation on twin sharing basis','Daily breakfast and dinner','AC vehicle for all transfers & sightseeing','All applicable taxes','Professional tour guide','Entry fees to monuments'];
                            }

                            $exclusions = [];
                            if(!empty($package->exclusions)) {
                                if(is_array($package->exclusions)) {
                                    $exclusions = $package->exclusions;
                                } elseif(is_string($package->exclusions)) {
                                    $decoded = json_decode($package->exclusions, true);
                                    $exclusions = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode("\n", $package->exclusions)));
                                }
                            }
                            if(empty($exclusions)) {
                                $exclusions = ['Airfare / Train tickets','Personal expenses','Travel insurance','Lunch meals','Optional activities','Tips and gratuities'];
                            }
                        @endphp

                        <div class="inex-content" id="inclusionsContent">
                            <ul class="inex-list">
                                @foreach($inclusions as $item)
                                <li><i class="fa-solid fa-check"></i> {{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="inex-content hidden" id="exclusionsContent">
                            <ul class="inex-list exclusions">
                                @foreach($exclusions as $item)
                                <li><i class="fa-solid fa-times"></i> {{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="content-card">
                        <h3 class="card-title"><i class="fa-solid fa-circle-exclamation"></i> Important Information</h3>
                        <div class="info-grid">
                            <div class="info-item">
                                <i class="fa-solid fa-calendar-days"></i>
                                <div>
                                    <span class="info-label">Best Time</span>
                                    <span class="info-value">{{ $package->best_time ?? 'March - June, Sept - Nov' }}</span>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fa-solid fa-temperature-half"></i>
                                <div>
                                    <span class="info-label">Temperature</span>
                                    <span class="info-value">{{ $package->temperature ?? '15°C - 25°C' }}</span>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fa-solid fa-person-hiking"></i>
                                <div>
                                    <span class="info-label">Difficulty</span>
                                    <span class="info-value">{{ $package->difficulty ?? 'Easy to Moderate' }}</span>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fa-solid fa-language"></i>
                                <div>
                                    <span class="info-label">Languages</span>
                                    <span class="info-value">{{ $package->languages ?? 'Hindi, English, Local' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <div class="col-lg-4">
                    <div class="detail-sidebar">
                        <div class="sidebar-card booking-card" id="bookingCard">
                            <h4><i class="fa-solid fa-calendar-check"></i> Book This Package</h4>
                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    {{ $errors->first() }}
                                </div>
                            @endif
                            <form action="{{ route('package.booking.start', $package) }}" method="POST">
                                @csrf
                                <input type="hidden" name="checkout_token" value="{{ session('new_checkout_token', old('checkout_token', data_get($pendingPackageBooking, 'checkout_token', (string) \Illuminate\Support\Str::uuid()))) }}">
                                <input type="hidden" name="package_id" value="{{ $package->id }}">

                                <div class="form-group">
                                    <label><i class="fa-regular fa-calendar"></i> Travel Date</label>
                                    <input type="date" class="form-control" name="travel_date" value="{{ old('travel_date', data_get($pendingPackageBooking, 'travel_date')) }}" required min="{{ date('Y-m-d') }}">
                                </div>

                                <div class="form-group">
                                    <label><i class="fa-solid fa-users"></i> Number of Travelers</label>
                                    <div class="traveler-counter">
                                        <button type="button" class="counter-btn" aria-label="Remove one traveler" onclick="updateTravelers(-1)">-</button>
                                        <input type="number" name="travelers" value="{{ old('travelers', data_get($pendingPackageBooking, 'travelers', $initialTravelers)) }}" min="1" max="{{ $maxTravelers }}" id="travelerCount" readonly>
                                        <button type="button" class="counter-btn" aria-label="Add one traveler" onclick="updateTravelers(1)">+</button>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label><i class="fa-solid fa-user"></i> Full Name</label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', $bookingUser?->name ?? '') }}" placeholder="Enter your name" maxlength="120" @auth required @endauth>
                                </div>

                                <div class="form-group">
                                    <label><i class="fa-solid fa-phone"></i> Phone Number</label>
                                    <input type="tel" class="form-control" name="phone" value="{{ old('phone', $bookingUser?->detail?->mobile ?? '') }}" placeholder="+91 98765 43210" maxlength="24" @auth required @endauth>
                                </div>

                                <div class="form-group">
                                    <label><i class="fa-solid fa-envelope"></i> Email</label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email', $bookingUser?->email ?? '') }}" placeholder="your@email.com" maxlength="255" @auth required @endauth>
                                </div>

                                <div class="price-calc">
                                    <div class="calc-row">
                                        <span>Package Price (per person)</span>
                                        <span>₹{{ number_format($bookingUnitPrice) }}</span>
                                    </div>
                                    <div class="calc-row">
                                        <span>Travelers</span>
                                        <span id="calcTravelers">x {{ $initialTravelers }}</span>
                                    </div>
                                    @if($bookingUnitPrice < $package->price)
                                    <div class="calc-row discount">
                                        <span>You save</span>
                                        <span id="calcDiscount">-₹{{ number_format(($package->price - $bookingUnitPrice) * $initialTravelers) }}</span>
                                    </div>
                                    @endif
                                    <div class="calc-row total">
                                        <span>Base Amount (before GST)</span>
                                        <span id="calcTotal">₹{{ number_format($bookingUnitPrice * $initialTravelers) }}</span>
                                    </div>
                                </div>

                                <button type="submit" class="btn-book-submit">
                                    <i class="fa-solid fa-paper-plane"></i> Request booking
                                </button>

                                <div class="booking-trust">
                                    <span><i class="fa-solid fa-lock"></i> Payment admin approval ke baad hi</span>
                                    <span><i class="fa-solid fa-rotate-left"></i> Free Cancellation</span>
                                </div>
                            </form>
                        </div>

                        <div class="sidebar-card">
                            <h4><i class="fa-solid fa-thumbs-up"></i> Why Book With Us?</h4>
                            <ul class="why-us-list">
                                <li><i class="fa-solid fa-check"></i> Approval ke baad hi payment</li>
                                <li><i class="fa-solid fa-check"></i> 24/7 Customer Support</li>
                                <li><i class="fa-solid fa-check"></i> Verified Local Guides</li>
                                <li><i class="fa-solid fa-check"></i> Free Cancellation</li>
                                <li><i class="fa-solid fa-check"></i> No Hidden Charges</li>
                                <li><i class="fa-solid fa-check"></i> Customizable Packages</li>
                            </ul>
                        </div>

                        <div class="sidebar-card help-card">
                            <h4><i class="fa-solid fa-headset"></i> Need Help?</h4>
                            <p>Our travel experts are here to assist you 24/7</p>
                            <a href="tel:+919876543210" class="help-phone">
                                <i class="fa-solid fa-phone"></i> +91 98765 43210
                            </a>
                            <a href="https://wa.me/919876543210" class="help-whatsapp" target="_blank">
                                <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($relatedPackages->count() > 0)
    <section class="related-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">More Options</span>
                <h2 class="section-title">Similar Packages You May Like</h2>
            </div>

            <div class="related-carousel" id="relatedCarousel">
                <button class="carousel-btn prev" onclick="scrollRelated(-1)">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div class="related-track">
                    @foreach($relatedPackages as $related)
                    <div class="related-card">
                        <div class="related-image">
                            @if($related->thumbnail)
                            <img src="{{ asset('uploads/packages/'.$related->thumbnail) }}" alt="{{ $related->package_name }}">
                            @else
                            <div class="listing-image-placeholder" aria-label="No package image available"><i class="fa-solid fa-mountain-sun" aria-hidden="true"></i></div>
                            @endif
                            <span class="related-duration"><i class="fa-regular fa-clock"></i> {{ $related->duration }} Days</span>
                        </div>
                        <div class="related-body">
                            <span class="related-location"><i class="fa-solid fa-location-dot"></i> {{ $related->destination }}</span>
                            <h4 class="related-title">{{ $related->package_name }}</h4>
                            <div class="related-footer">
                                <span class="related-price">₹{{ number_format($related->price) }}</span>
                                <a href="{{ route('package.details', $related->id) }}" class="btn-related">View <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <button class="carousel-btn next" onclick="scrollRelated(1)">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>
    @endif

    <!-- ===== MOBILE STICKY BOOKING BAR ===== -->
    <div class="mobile-booking-bar d-lg-none">
        <div class="mobile-price">
            <span class="mobile-label">Starting from</span>
            <span class="mobile-value">₹{{ number_format($bookingUnitPrice) }}</span>
            <span class="mobile-per">/person</span>
        </div>
        <button class="btn-mobile-book" onclick="scrollToBooking()">
            <i class="fa-solid fa-calendar-check"></i> Request booking
        </button>
    </div>

    <!-- ===== LIGHTBOX ===== -->
    <div class="lightbox" id="lightbox">
        <button class="lightbox-close" onclick="closeLightbox()"><i class="fa-solid fa-xmark"></i></button>
        <button class="lightbox-nav prev" onclick="lightboxNav(-1)"><i class="fa-solid fa-chevron-left"></i></button>
        <img src="" alt="Gallery" id="lightboxImage">
        <button class="lightbox-nav next" onclick="lightboxNav(1)"><i class="fa-solid fa-chevron-right"></i></button>
        <div class="lightbox-counter"><span id="lightboxCurrent">1</span> / <span id="lightboxTotal">1</span></div>
    </div>

    @endsection

    @push('scripts')
    <script>
    // ===== GALLERY =====
    let currentImageIndex = 0;
    let detailGalleryImages = [];

    // Collect all images from the page
    document.querySelectorAll('.thumb-item img').forEach(img => {
        detailGalleryImages.push(img.src);
    });

    // If no thumbs, use main image only
    if(detailGalleryImages.length === 0) {
        const mainImg = document.getElementById('mainGalleryImage');
        if(mainImg) detailGalleryImages.push(mainImg.src);
    }

    function setMainImage(src, thumb) {
        const mainImg = document.getElementById('mainGalleryImage');
        if(mainImg) mainImg.src = src;
        document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
        if(thumb) thumb.classList.add('active');
    }

    function changeMainImage(direction) {
        if(detailGalleryImages.length <= 1) return;
        const thumbs = document.querySelectorAll('.thumb-item');
        let active = 0;
        thumbs.forEach((t, i) => { if(t.classList.contains('active')) active = i; });
        const next = (active + direction + thumbs.length) % thumbs.length;
        if(thumbs[next]) thumbs[next].click();
    }

    // ===== LIGHTBOX =====
    function openLightbox() {
        if(detailGalleryImages.length === 0) return;
        const lightbox = document.getElementById('lightbox');
        const mainImg = document.getElementById('mainGalleryImage');
        currentImageIndex = detailGalleryImages.indexOf(mainImg?.src) || 0;
        if(currentImageIndex < 0) currentImageIndex = 0;

        const lbImg = document.getElementById('lightboxImage');
        if(lbImg) lbImg.src = detailGalleryImages[currentImageIndex];

        const curr = document.getElementById('lightboxCurrent');
        const total = document.getElementById('lightboxTotal');
        if(curr) curr.textContent = currentImageIndex + 1;
        if(total) total.textContent = detailGalleryImages.length;

        lightbox.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('lightbox').classList.remove('show');
        document.body.style.overflow = '';
    }

    function lightboxNav(direction) {
        if(detailGalleryImages.length <= 1) return;
        currentImageIndex = (currentImageIndex + direction + detailGalleryImages.length) % detailGalleryImages.length;
        const lbImg = document.getElementById('lightboxImage');
        if(lbImg) lbImg.src = detailGalleryImages[currentImageIndex];
        const curr = document.getElementById('lightboxCurrent');
        if(curr) curr.textContent = currentImageIndex + 1;
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        const lightbox = document.getElementById('lightbox');
        if(!lightbox || !lightbox.classList.contains('show')) return;
        if(e.key === 'Escape') closeLightbox();
        if(e.key === 'ArrowLeft') lightboxNav(-1);
        if(e.key === 'ArrowRight') lightboxNav(1);
    });

    // ===== ITINERARY TOGGLE =====
    function toggleItinerary(header) {
        const body = header.nextElementSibling;
        const icon = header.querySelector('.toggle-icon');
        if(!body) return;
        const isOpen = header.getAttribute('aria-expanded') !== 'true';
        header.setAttribute('aria-expanded', String(isOpen));
        body.classList.toggle('open', isOpen);
        if(icon) icon.style.transform = isOpen ? 'rotate(180deg)' : 'rotate(0deg)';
    }

    // ===== INCLUSIONS/EXCLUSIONS TABS =====
    function switchInEx(type, btn) {
        document.querySelectorAll('.inex-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');

        const inc = document.getElementById('inclusionsContent');
        const exc = document.getElementById('exclusionsContent');
        if(inc) inc.classList.toggle('hidden', type !== 'inclusions');
        if(exc) exc.classList.toggle('hidden', type !== 'exclusions');
    }

    // ===== FAQ ACCORDION =====
    function toggleFaq(question) {
        const item = question.closest('.faq-item');
        if(!item) return;
        const answer = item.querySelector('.faq-answer');
        const icon = item.querySelector('.faq-icon');
        if(!answer || !icon) return;

        const isOpen = answer.style.maxHeight && answer.style.maxHeight !== '0px';

        // Close all
        document.querySelectorAll('.faq-answer').forEach(a => a.style.maxHeight = null);
        document.querySelectorAll('.faq-icon').forEach(i => {
            i.classList.remove('fa-minus');
            i.classList.add('fa-plus');
        });

        if(!isOpen) {
            answer.style.maxHeight = answer.scrollHeight + 'px';
            icon.classList.remove('fa-plus');
            icon.classList.add('fa-minus');
        }
    }

    // ===== TRAVELER COUNTER =====
    function updateTravelers(change) {
        const input = document.getElementById('travelerCount');
        if(!input) return;
        let val = parseInt(input.value) + change;
        val = Math.max(1, Math.min(20, val));
        input.value = val;

        const calcTravelers = document.getElementById('calcTravelers');
        if(calcTravelers) calcTravelers.textContent = 'x ' + val;

        const price = {{ $bookingUnitPrice }};
        const savingsPerTraveler = {{ max(0, $package->price - $bookingUnitPrice) }};
        let total = price * val;

        if(savingsPerTraveler > 0) {
            const discAmount = savingsPerTraveler * val;
            const calcDiscount = document.getElementById('calcDiscount');
            if(calcDiscount) calcDiscount.textContent = '-₹' + discAmount.toLocaleString('en-IN');
        }

        const calcTotal = document.getElementById('calcTotal');
        if(calcTotal) calcTotal.textContent = '₹' + total.toLocaleString('en-IN');
    }

    // ===== SCROLL TO BOOKING =====
    function scrollToBooking() {
        const booking = document.getElementById('bookingCard');
        if(booking) {
            booking.scrollIntoView({ behavior: 'smooth', block: 'center' });
            booking.classList.add('highlight');
            setTimeout(() => booking.classList.remove('highlight'), 2000);
        }
    }

    // ===== RELATED CAROUSEL =====
    function scrollRelated(direction) {
        const track = document.querySelector('.related-track');
        if(!track) return;
        const cardWidth = 320;
        track.scrollBy({ left: direction * cardWidth, behavior: 'smooth' });
    }

    // ===== ANIMATIONS =====
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.content-card, .related-card').forEach(el => {
        observer.observe(el);
    });
    </script>
    @endpush
