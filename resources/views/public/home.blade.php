@extends('layouts.app')
@section('title', 'Find your bodim')

@section('content')

{{-- ================= HERO + SEARCH SECTION ================= --}}
<div class="row justify-content-center align-items-center py-4 py-md-5">
    <div class="col-lg-9 text-center">
        <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill"
             style="background:#FFF4E8; color:#E65C00; font-weight:600; font-size:0.9rem;">
            🇱🇰 Sri Lanka's smart boarding finder
        </div>

        <h1 class="display-5 fw-bold mb-3" style="line-height:1.2;">
            Find your bodim near <br class="d-md-none">
            <span style="color:#FF6A00;">your campus</span> or
            <span style="color:#D99B00;">workplace</span>
        </h1>

        <p class="text-muted mb-4 fs-5">
            Pick where you go — see verified boarding places sorted by distance.
        </p>

        <div class="card p-3 p-md-4 mx-auto shadow-sm" style="max-width: 760px; border-radius: 20px;">
            <form action="{{ route('search') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-8">
                    <select name="place" class="form-select form-select-lg" required>
                        <option value="">📍 Select campus or workplace</option>
                        @foreach($places as $place)
                            <option value="{{ $place->id }}">{{ $place->name }} — {{ $place->town }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary btn-lg w-100" type="submit">Search</button>
                </div>
            </form>
        </div>

        <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
            <span class="badge bg-success">✓ Verified listings</span>
            <span class="badge bg-warning">📍 Distance sorted</span>
            <span class="badge" style="background:#FF6A00;color:#fff;">★ Student reviews</span>
        </div>
    </div>
</div>

{{-- ================= SERVICES SECTION ================= --}}
<section id="services" class="py-5">
    <div class="text-center mb-4">
        <span class="badge mb-2" style="background:#FFF4E8;color:#E65C00;font-weight:600;">Our Services</span>
        <h2 class="fw-bold">How <span style="color:#FF6A00;">BodimLK</span> Helps You</h2>
        <p class="text-muted">Everything you need to find the perfect boarding place safely and quickly.</p>
    </div>

    @php
        $services = [
            [
                'img' => 'images/services/service1.jpg', // 📸 PHOTO: Service 1
                'title' => 'Smart Campus Search',
                'desc' => 'Select your university or workplace and see boarding places sorted by straight-line distance.',
                'icon' => '📍',
            ],
            [
                'img' => 'images/services/service2.jpg', // 📸 PHOTO: Service 2
                'title' => 'Verified Listings',
                'desc' => 'Every listing is reviewed and approved by our admin team before it appears in search results.',
                'icon' => '✅',
            ],
            [
                'img' => 'images/services/service3.jpg', // 📸 PHOTO: Service 3
                'title' => 'Easy Visit Requests',
                'desc' => 'Request a visit on a chosen date, and the owner can accept or reject directly from their dashboard.',
                'icon' => '📅',
            ],
            [
                'img' => 'images/services/service4.jpg', // 📸 PHOTO: Service 4
                'title' => 'Compare & Review',
                'desc' => 'Save up to 3 listings to compare side by side, and leave reviews only after a real accepted visit.',
                'icon' => '⭐',
            ],
        ];
    @endphp

    <div class="row g-4">
        @foreach($services as $s)
            @php $hasImg = file_exists(public_path($s['img'])); @endphp
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 text-center service-card">
                    {{-- Service Photo --}}
                    <div class="service-img-wrap"
                         @if($hasImg)
                             onclick="openImageModal('{{ asset($s['img']) }}', '{{ addslashes($s['title']) }}', '{{ addslashes($s['desc']) }}')"
                         @endif
                         title="{{ $hasImg ? 'Click to view full image' : '' }}">
                        @if($hasImg)
                            <img src="{{ asset($s['img']) }}" alt="{{ $s['title'] }}">
                            <span class="zoom-hint">🔍 View</span>
                        @else
                            <div class="d-flex align-items-center justify-content-center w-100 h-100"
                                 style="background:linear-gradient(135deg,#FFF4E8,#FFE082);color:#FF6A00;font-size:2.5rem;">
                                {{ $s['icon'] }}
                            </div>
                        @endif
                    </div>

                    <div class="card-body">
                        <div class="mb-2" style="font-size:1.6rem;">{{ $s['icon'] }}</div>
                        <h5 class="fw-bold mb-2">{{ $s['title'] }}</h5>
                        <p class="text-muted small mb-0">{{ $s['desc'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ================= GALLERY SECTION (Owl Carousel) ================= --}}
<section id="gallery" class="py-5 rounded-4" style="background:#FFFFFF; border:1px solid rgba(255,106,0,0.12);">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge mb-2" style="background:#FFF4E8;color:#E65C00;font-weight:600;">Gallery</span>
            <h2 class="fw-bold">Explore <span style="color:#FF6A00;">Boarding Places</span></h2>
            <p class="text-muted">Photos from our verified listings across Sri Lanka.</p>
        </div>

        @php
            // 📸 PHOTO: Gallery photos 6ක් — public/images/gallery/ ඇතුළේ දාන්න
            $gallery = [
                ['img' => 'images/gallery/gallery1.jpg', 'caption' => 'Single Room – Colombo'],
                ['img' => 'images/gallery/gallery2.jpg', 'caption' => 'Annex – Peradeniya'],
                ['img' => 'images/gallery/gallery3.jpg', 'caption' => 'Shared Room – Malabe'],
                ['img' => 'images/gallery/gallery4.jpg', 'caption' => 'House – Moratuwa'],
                ['img' => 'images/gallery/gallery5.jpg', 'caption' => 'Study Area – Kelaniya'],
                ['img' => 'images/gallery/gallery6.jpg', 'caption' => 'Cozy Room – Homagama'],
            ];
        @endphp

        <div class="owl-carousel gallery-carousel owl-theme">
            @foreach($gallery as $i => $g)
                @php $hasImg = file_exists(public_path($g['img'])); @endphp
                <div class="item">
                    <div class="gallery-card position-relative overflow-hidden rounded-4 shadow-sm service-card">
                        @if($hasImg)
                            <div class="service-img-wrap" style="height:240px;"
                                 onclick="openImageModal('{{ asset($g['img']) }}', '{{ addslashes($g['caption']) }}', 'Verified listing photo')"
                                 title="Click to view full image">
                                <img src="{{ asset($g['img']) }}" alt="{{ $g['caption'] }}">
                                <span class="zoom-hint">🔍 View</span>
                            </div>
                        @else
                            <div class="d-flex flex-column align-items-center justify-content-center"
                                 style="height:240px;background:linear-gradient(135deg,#FFF4E8,#FFD54F);color:#E65C00;">
                                <span style="font-size:2.2rem;">📷</span>
                                <small class="fw-semibold mt-1">{{ $g['caption'] }}</small>
                                <small class="text-muted" style="font-size:0.72rem;">gallery{{ $i+1 }}.jpg</small>
                            </div>
                        @endif
                        <div class="gallery-caption p-2 text-center fw-semibold small"
                             style="background:#FFF9F2;color:#E65C00;border-top:2px solid #FFE082;">
                            {{ $g['caption'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ABOUT US SECTION --}}
<section id="about" class="py-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-5">
            {{-- 📸 PHOTO: About Us photo — public/images/about.jpg --}}
            @if(file_exists(public_path('images/about.jpg')))
                <img src="{{ asset('images/about.jpg') }}" alt="About BodimLK"
                     class="img-fluid rounded-4 shadow-sm" style="width:100%;max-height:380px;object-fit:cover;">
            @else
                <div class="d-flex flex-column align-items-center justify-content-center rounded-4"
                     style="height:340px;background:linear-gradient(135deg,#FF6A00,#FFC107);color:#fff;">
                    <span style="font-size:3rem;">🏠</span>
                    <h5 class="mt-2 fw-bold">BodimLK</h5>
                    <small>Add your photo to <code>public/images/about.jpg</code></small>
                </div>
            @endif
        </div>
        <div class="col-lg-7">
            <span class="badge mb-2" style="background:#FFF4E8;color:#E65C00;font-weight:600;">About Us</span>
            <h2 class="fw-bold mb-3">Making Boarding Search <span style="color:#FF6A00;">Simple & Trusted</span></h2>
            <p class="text-muted">
                Finding a good boarding place near a campus or workplace in Sri Lanka usually means
                walking around, asking friends, or scrolling through scattered social media posts.
                Prices, facilities and distances are hard to compare — and many listings are out of date.
            </p>
            <p class="text-muted">
                <strong>BodimLK</strong> solves this by letting you search by the place you travel to.
                Pick your university or workplace, filter by rent, gender, room type and facilities,
                and see admin-verified boarding places sorted by distance — on a list or on a map.
            </p>
            <div class="row g-3 mt-3">
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3 h-100">
                        <h4 class="fw-bold mb-0" style="color:#FF6A00;">100%</h4>
                        <small class="text-muted">Verified listings</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3 h-100">
                        <h4 class="fw-bold mb-0" style="color:#FF6A00;">7+</h4>
                        <small class="text-muted">Campuses & workplaces</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3 h-100">
                        <h4 class="fw-bold mb-0" style="color:#FF6A00;">Map</h4>
                        <small class="text-muted">Distance view</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3 h-100">
                        <h4 class="fw-bold mb-0" style="color:#FF6A00;">★ 1–5</h4>
                        <small class="text-muted">Real reviews</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CONTACT SECTION --}}
<section id="contact" class="py-5">
    <div class="text-center mb-4">
        <span class="badge mb-2" style="background:#FFF4E8;color:#E65C00;font-weight:600;">Contact</span>
        <h2 class="fw-bold">Get in <span style="color:#FF6A00;">Touch</span></h2>
        <p class="text-muted">Have a question or need help? Send us a message.</p>
    </div>

    <div class="row g-4">
        {{-- Contact Info --}}
        <div class="col-lg-5">
            <div class="card p-4 h-100">
                <h5 class="fw-bold mb-3">Contact Information</h5>

                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:42px;height:42px;background:#FFF4E8;color:#FF6A00;">📍</div>
                    <div>
                        <strong>Address</strong><br>
                        <small class="text-muted">Colombo, Sri Lanka</small>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:42px;height:42px;background:#FFF4E8;color:#FF6A00;">📞</div>
                    <div>
                        <strong>Phone</strong><br>
                        <small class="text-muted">+94 77 000 0000</small>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:42px;height:42px;background:#FFF4E8;color:#FF6A00;">✉️</div>
                    <div>
                        <strong>Email</strong><br>
                        <small class="text-muted">hello@bodimlk.lk</small>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:42px;height:42px;background:#FFF4E8;color:#FF6A00;">🕒</div>
                    <div>
                        <strong>Support Hours</strong><br>
                        <small class="text-muted">Mon – Sat, 9:00 AM – 6:00 PM</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contact Form --}}
        <div class="col-lg-7">
            <div class="card p-4 h-100">
                <h5 class="fw-bold mb-3">Send a Message</h5>

                @if(session('contact_success'))
                    <div class="alert alert-success">{{ session('contact_success') }}</div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Nimal Perera">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="you@example.com">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" required placeholder="How can we help?">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Message</label>
                        <textarea name="message" rows="4" class="form-control" required placeholder="Write your message..."></textarea>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary px-4">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0" style="background:#FFF4E8;">
                <h5 class="modal-title fw-bold" id="imageModalTitle" style="color:#E65C00;"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3" style="background:#FFF9F2;">
                <img id="imageModalSrc" src="" alt=""
                     class="img-fluid rounded-3 shadow-sm"
                     style="max-height: 72vh; width: auto; max-width: 100%; object-fit: contain;">
                <p id="imageModalDesc" class="text-muted mt-3 mb-0 small"></p>
            </div>
        </div>
    </div>
</div>

@endsection

{{-- ================= OWL CAROUSEL CSS & JS ================= --}}
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<style>
    /* Card outline + hover */
    .service-card {
        border: 2px solid #FFB74D !important;
        border-radius: 18px !important;
        box-shadow: 0 6px 18px rgba(255, 106, 0, 0.10);
        transition: all 0.25s ease;
        overflow: hidden;
    }
    .service-card:hover {
        border-color: #FF6A00 !important;
        transform: translateY(-5px);
        box-shadow: 0 14px 30px rgba(255, 106, 0, 0.18);
    }

    /* Image wrapper */
    .service-img-wrap {
        position: relative;
        height: 185px;
        width: 100%;
        overflow: hidden;
        border-bottom: 3px solid #FFC107;
        cursor: pointer;
        background: #FFF4E8;
    }
    .service-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center; /* Screenshots වල උඩ කොටස පැහැදිලිව පෙන්නයි */
        transition: transform 0.35s ease;
    }
    .service-img-wrap:hover img {
        transform: scale(1.06);
    }

    /* "View" badge on hover */
    .zoom-hint {
        position: absolute;
        bottom: 8px;
        right: 10px;
        background: rgba(255, 106, 0, 0.92);
        color: #fff;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 999px;
        opacity: 0;
        transition: opacity 0.2s;
        pointer-events: none;
    }
    .service-img-wrap:hover .zoom-hint {
        opacity: 1;
    }

    /* Owl Carousel custom buttons */
    .gallery-carousel .owl-nav button {
        position: absolute;
        top: 40%;
        transform: translateY(-50%);
        width: 40px;
        height: 40px;
        border-radius: 50% !important;
        background: #FF6A00 !important;
        color: #fff !important;
        font-size: 1.4rem !important;
        line-height: 1 !important;
        box-shadow: 0 4px 12px rgba(255,106,0,0.35);
        opacity: 1 !important;
    }
    .gallery-carousel .owl-nav .owl-prev { left: -14px; }
    .gallery-carousel .owl-nav .owl-next { right: -14px; }
    .gallery-carousel .owl-dots { margin-top: 14px; text-align: center; }
    .gallery-carousel .owl-dot span {
        background: #FFD54F !important;
        width: 10px !important;
        height: 10px !important;
    }
    .gallery-carousel .owl-dot.active span {
        background: #FF6A00 !important;
        width: 24px !important;
        border-radius: 999px;
    }
    @media (max-width: 576px) {
        .gallery-carousel .owl-nav .owl-prev { left: 4px; }
        .gallery-carousel .owl-nav .owl-next { right: 4px; }
    }

    /* Image Preview Modal */
    #imageModal .modal-content {
        border-radius: 18px;
        border: 2px solid #FFB74D;
        overflow: hidden;
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
    // 1. Owl Carousel initialize
    $(document).ready(function(){
        $('.gallery-carousel').owlCarousel({
            loop: true,
            margin: 16,
            nav: true,
            dots: true,
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            smartSpeed: 600,
            responsive: {
                0:    { items: 1 },
                576:  { items: 2 },
                768:  { items: 3 },
                992:  { items: 4 }
            }
        });
    });

    // 2. Image Modal function (තනියම script block එකේ — nested script නෑ)
    function openImageModal(src, title, desc) {
        const modalEl = document.getElementById('imageModal');
        if (!modalEl) return;

        document.getElementById('imageModalSrc').src = src;
        document.getElementById('imageModalTitle').textContent = title || '';
        document.getElementById('imageModalDesc').textContent = desc || '';

        let modal = bootstrap.Modal.getInstance(modalEl);
        if (!modal) {
            modal = new bootstrap.Modal(modalEl);
        }
        modal.show();
    }
</script>
@endpush