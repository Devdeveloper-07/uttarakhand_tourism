<?php $__env->startSection('body_class', 'page-home'); ?>

<?php $__env->startSection('title', 'Book Hotels & Holiday Packages in Uttarakhand'); ?>

<?php $__env->startSection('content'); ?>

<section class="mmt-home-hero">
    <div class="container">
        <div class="home-eyebrow"><span></span> UTTARAKHAND, AT YOUR PACE</div><h1>Your Himalayan escape<br><em>starts here.</em></h1>
        <p class="lead-copy">Find stays and Himalayan holiday packages across Uttarakhand — Nainital, Rishikesh, Mussoorie, Kedarnath and more.</p>

        <div class="mmt-search-card">
            <div class="mmt-search-tabs">
                <button type="button" class="mmt-search-tab active" data-tab="hotels">Hotels</button>
                <button type="button" class="mmt-search-tab" data-tab="holidays">Holiday Packages</button>
            </div>

            <form action="<?php echo e(route('hotels')); ?>" method="GET" class="mmt-search-body active" id="mmtHotelSearch">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4 mmt-field">
                        <label>City / Hotel / Location</label>
                        <input type="text" name="search" placeholder="e.g. Nainital, Mussoorie" value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-lg-3 mmt-field">
                        <label>Location</label>
                        <select name="location">
                            <option value="">All cities</option>
                            <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($loc): ?>
                                    <option value="<?php echo e($loc); ?>"><?php echo e($loc); ?></option>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-lg-3 mmt-field">
                        <label>Budget per night</label>
                        <select name="price">
                            <option value="">Any price</option>
                            <option value="1000">Under ₹1,000</option>
                            <option value="3000">Under ₹3,000</option>
                            <option value="5000">Under ₹5,000</option>
                            <option value="10000">Under ₹10,000</option>
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <button type="submit" class="mmt-search-btn">Search</button>
                    </div>
                </div>
            </form>

            <form action="<?php echo e(route('packages')); ?>" method="GET" class="mmt-search-body" id="mmtHolidaySearch">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4 mmt-field">
                        <label>Package name</label>
                        <input type="text" name="search" placeholder="e.g. Kedarnath Yatra">
                    </div>
                    <div class="col-lg-3 mmt-field">
                        <label>Destination</label>
                        <select name="destination">
                            <option value="">All destinations</option>
                            <?php $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($dest): ?>
                                    <option value="<?php echo e($dest); ?>"><?php echo e($dest); ?></option>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-lg-3 mmt-field">
                        <label>Budget</label>
                        <select name="price">
                            <option value="">Any price</option>
                            <option value="5000">Under ₹5,000</option>
                            <option value="10000">Under ₹10,000</option>
                            <option value="20000">Under ₹20,000</option>
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <button type="submit" class="mmt-search-btn">Search</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="mmt-offer-strip">
            <span class="mmt-chip"><i class="fa-solid fa-tag"></i> Curated stays</span>
            <span class="mmt-chip"><i class="fa-solid fa-mountain-sun"></i> Char Dham packages</span>
            <span class="mmt-chip"><i class="fa-solid fa-shield-halved"></i> Verified stays</span>
            <span class="mmt-chip"><i class="fa-solid fa-headset"></i> Booking support</span>
        </div>
    </div>
</section>

<section id="stats-section">
    <div class="container">
        <div class="mmt-stat-row">
            <div class="row g-0">
                <?php $__currentLoopData = $homeStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-md-3">
                    <div class="stat-item mmt-stat">
                        <div class="stat-number" data-count="<?php echo e($stat['count']); ?>">0</div>
                        <div class="stat-label"><?php echo e($stat['label']); ?></div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>

<section class="home-destinations-section">
    <div class="container">
        <div class="home-destinations-heading">
            <div>
                <span class="home-section-kicker">A FEW PLACES TO BEGIN</span>
                <h2>Find your kind of mountains</h2>
                <p>Choose a destination and explore available trips.</p>
            </div>
            <a href="<?php echo e(route('packages')); ?>" class="mmt-link">All packages</a>
        </div>
        <div class="row g-3">
            <?php $__currentLoopData = $destinations->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($destination): ?>
                    <?php
                        $destinationText = \Illuminate\Support\Str::lower($destination);
                        $destinationPackage = $featuredPackages->first(function ($package) use ($destinationText) {
                            $packageDestination = \Illuminate\Support\Str::lower($package->destination ?? '');

                            return $package->thumbnail
                                && $packageDestination !== ''
                                && (
                                    \Illuminate\Support\Str::contains($destinationText, $packageDestination)
                                    || \Illuminate\Support\Str::contains($packageDestination, $destinationText)
                                );
                        }) ?? $featuredPackages->first(fn ($package) => $package->thumbnail);
                    ?>
                    <div class="col-6 col-md-3">
                        <a class="home-destination-card" href="<?php echo e(route('packages', ['destination' => $destination])); ?>">
                            <span class="home-destination-art">
                                <?php if($destinationPackage?->thumbnail): ?>
                                    <img src="<?php echo e(asset('uploads/packages/' . $destinationPackage->thumbnail)); ?>" alt="" aria-hidden="true" loading="lazy">
                                <?php else: ?>
                                    <i class="fa-solid fa-mountain-sun" aria-hidden="true"></i>
                                <?php endif; ?>
                            </span>
                            <span class="home-destination-name"><?php echo e($destination); ?></span>
                            <span class="home-destination-link">Explore trips <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                        </a>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<section class="mmt-section home-hotels-section">
    <div class="container">
        <div class="mmt-section-head">
            <div>
                <span class="home-section-kicker">STAYS WORTH THE JOURNEY</span><h2>Find your place in the hills</h2>
                <p>Compare stays, ratings and starting prices</p>
            </div>
            <a href="<?php echo e(route('hotels')); ?>" class="mmt-link">View all</a>
        </div>

        <?php $__empty_1 = true; $__currentLoopData = $featuredHotels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="mmt-hotel-card">
                <div class="mmt-img-wrap">
                    <?php if($hotel->thumbnail): ?>
                        <img src="<?php echo e(asset('uploads/hotels/' . $hotel->thumbnail)); ?>" alt="<?php echo e($hotel->hotel_name); ?>">
                    <?php else: ?>
                        <div class="home-image-placeholder"><i class="fa-solid fa-hotel"></i></div>
                    <?php endif; ?>
                </div>
                <div class="mmt-card-body">
                    <h4><?php echo e($hotel->hotel_name); ?></h4>
                    <div class="mmt-meta">
                        <i class="fa-solid fa-location-dot"></i> <?php echo e($hotel->location); ?>

                    </div>
                    <?php if($hotel->amenities->isNotEmpty()): ?>
                        <div class="mmt-amenities">
                            <?php $__currentLoopData = $hotel->amenities->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span><?php echo e($amenity->name); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="mmt-card-price">
                    <?php if((float) $hotel->rating > 0): ?>
                        <div class="mmt-rating"><?php echo e(number_format($hotel->rating, 1)); ?>/5</div>
                    <?php endif; ?>
                    <span class="mmt-unit">Starting from</span>
                    <div class="mmt-price">₹<?php echo e(number_format($hotel->starting_price ?? 0)); ?></div>
                    <span class="mmt-unit">per night</span>
                    <a href="<?php echo e(route('hotel.details', $hotel->id)); ?>" class="mmt-book">View stay</a>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="alert alert-light text-center py-5">No hotels found yet.</div>
        <?php endif; ?>
    </div>
</section>

<section class="mmt-section home-packages-section">
    <div class="container">
        <div class="mmt-section-head">
            <div>
                <h2>Holiday packages</h2>
                <p>Pilgrimage, hills and complete Uttarakhand trips</p>
            </div>
            <a href="<?php echo e(route('packages')); ?>" class="mmt-link">View all</a>
        </div>
        <div class="row g-4">
            <?php $__empty_1 = true; $__currentLoopData = $featuredPackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-lg-4 col-md-6">
                    <div class="mmt-grid-card">
                        <div class="mmt-img-wrap">
                            <?php if($package->thumbnail): ?>
                                <img src="<?php echo e(asset('uploads/packages/' . $package->thumbnail)); ?>" alt="<?php echo e($package->package_name); ?>">
                            <?php else: ?>
                                <div class="home-image-placeholder"><i class="fa-solid fa-mountain-sun"></i></div>
                            <?php endif; ?>
                            <?php if($package->duration): ?>
                                <span class="mmt-badge"><?php echo e($package->duration); ?> Days</span>
                            <?php endif; ?>
                            <?php if($package->price > 0 && $package->booking_price < $package->price): ?>
                                <span class="mmt-off"><?php echo e((int) round((1 - ($package->booking_price / $package->price)) * 100)); ?>% OFF</span>
                            <?php endif; ?>
                        </div>
                        <div class="mmt-card-body">
                            <h4><?php echo e($package->package_name); ?></h4>
                            <div class="mmt-meta"><i class="fa-solid fa-location-dot"></i> <?php echo e($package->destination); ?></div>
                            <p><?php echo e(Str::limit($package->description, 90)); ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <div class="mmt-unit">Per person</div>
                                    <div class="mmt-price" style="font-size:22px;">₹<?php echo e(number_format($package->booking_price)); ?></div>
                                </div>
                                <a href="<?php echo e(route('package.details', $package->id)); ?>" class="mmt-book">View trip</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12"><div class="alert alert-light text-center py-5">No packages found yet.</div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="features-section" class="mmt-section mmt-why">
    <div class="container">
        <div class="mmt-section-head">
            <div>
                <h2>Why book with us</h2>
                <p>Simple booking, clear prices, Uttarakhand-focused stays and trips</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="feature-box p-4 h-100">
                    <div class="feature-icon"><i class="fa-solid fa-hotel"></i></div>
                    <h5>Verified hotels</h5>
                    <p>Browse stays with location, amenities and starting prices in one view.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box p-4 h-100">
                    <div class="feature-icon"><i class="fa-solid fa-route"></i></div>
                    <h5>Holiday packages</h5>
                    <p>Compare destinations, duration and per-person package prices.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box p-4 h-100">
                    <div class="feature-icon"><i class="fa-solid fa-tag"></i></div>
                    <h5>Clear pricing</h5>
                    <p>See the amount before checkout. No hidden steps in the booking flow.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="feature-box p-4 h-100">
                    <div class="feature-icon"><i class="fa-solid fa-headset"></i></div>
                    <h5>Trip support</h5>
                    <p>Reach the team from Contact if you need help with a booking.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="gallery-section" class="mmt-section">
    <div class="container">
        <div class="mmt-section-head">
            <div>
                <h2>Travel gallery</h2>
                <p>Moments from hills, temples and lakes of Uttarakhand</p>
            </div>
            <a href="<?php echo e(route('gallery')); ?>" class="mmt-link">View gallery</a>
        </div>
        <div class="row g-3">
            <?php $__empty_1 = true; $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $images = is_array($gallery->image) ? $gallery->image : json_decode($gallery->image, true);
                    $images = is_array($images) ? $images : [];
                ?>
                <?php if(!empty($images)): ?>
                    <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="gallery-card">
                                <img src="<?php echo e(asset('uploads/gallery/'.$image)); ?>" class="gallery-image" alt="<?php echo e($gallery->title ?? 'Uttarakhand'); ?>" loading="lazy">
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12"><div class="alert alert-light text-center py-5">Gallery photos will appear here.</div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="testimonials-section" class="mmt-section">
    <div class="container">
        <div class="mmt-section-head">
            <div>
                <h2>Traveller reviews</h2>
                <p>What guests say after their Uttarakhand trip</p>
            </div>
        </div>
        <div class="row g-4">
            <?php $__empty_1 = true; $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card p-4 h-100">
                        <div class="testimonial-stars mb-2">
                            <?php if((float) $testimonial->rating > 0): ?>
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <?php if($i <= $testimonial->rating): ?>
                                        <i class="fa-solid fa-star"></i>
                                    <?php else: ?>
                                        <i class="fa-regular fa-star"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            <?php endif; ?>
                        </div>
                        <p><?php echo e($testimonial->message); ?></p>
                        <div class="d-flex align-items-center gap-3 mt-3">
                            <?php if($testimonial->image): ?>
                                <img src="<?php echo e(asset('uploads/testimonials/' . $testimonial->image)); ?>" class="testimonial-avatar rounded-circle" width="44" height="44" alt="<?php echo e($testimonial->name); ?>">
                            <?php endif; ?>
                            <div>
                                <strong><?php echo e($testimonial->name); ?></strong>
                                <div class="mmt-unit"><?php echo e($testimonial->designation ?? 'Traveller'); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12"><div class="alert alert-light text-center py-5">Reviews will appear here.</div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="cta-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2>Ready to plan your Uttarakhand trip?</h2>
                <p>Search hotels and holiday packages, then book in a few steps.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo e(route('hotels')); ?>" id="btn-cta" class="mmt-book">Explore hotels</a>
            </div>
        </div>
    </div>
</section>

<script>
    function animateCounter(el) {
        const target = parseFloat(el.getAttribute('data-count'));
        const duration = 1400;
        const increment = target / (duration / 16);
        let current = 0;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = Math.floor(current).toLocaleString();
        }, 16);
    }

    document.querySelectorAll('.stat-number').forEach(function (el) {
        animateCounter(el);
    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\uttarakhand_tourism\resources\views/frontend/home.blade.php ENDPATH**/ ?>