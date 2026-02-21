@extends('frontEnd.layouts.master')
@section('title', 'Home')
@push('seo')
    <meta name="description" content="{!! $generalsetting->meta_description !!}" />
    <meta name="keyword" content="{!! $generalsetting->meta_keyword !!}" />

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $generalsetting->name }}" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ URL::to('/') }}" />
    <meta property="og:image" content="{{ asset($generalsetting->og_baner) }}" />
    <meta property="og:description" content="{!! $generalsetting->meta_description !!}" />
    @endpush @push('css')
    <link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.theme.default.min.css') }}" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.css" rel="stylesheet" />
    @endpush @section('content')
    <!-- <section class="slider-section">
        <div class="container">
            <div class="row">
                {{-- 
            <div class="col-sm-3 hidetosm">
                <div class="sidebar-menu">
                    <ul class="hideshow">
                        @foreach ($menucategories as $key => $category)
                            <li>
                                <a href="{{ route('category', $category->slug) }}">
                                    <img src="{{ asset($category->image) }}" alt="" />
                                    {{ $category->name }}
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                                <ul class="sidebar-submenu">
                                    @foreach ($category->subcategories as $key => $subcategory)
                                        <li>
                                            <a href="{{ route('subcategory', $subcategory->slug) }}">
                                                {{ $subcategory->subcategoryName }} <i
                                                    class="fa-solid fa-chevron-right"></i> </a>
                                            <ul class="sidebar-childmenu">
                                                @foreach ($subcategory->childcategories as $key => $childcat)
                                                    <li>
                                                        <a href="{{ route('products', $childcat->slug) }}">
                                                            {{ $childcat->childcategoryName }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            --}}
                <div class="col-sm-12">
                    <div class="home-slider-container">
                        <div class="main_slider owl-carousel">
                            @foreach ($sliders as $key => $value)
                                <div class="slider-item">
                                    <img src="{{ asset($value->image) }}" alt="" />

                                </div>
                               
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

<section class="hero-section">

    <!-- Background Image -->
    <div class="hero-bg">
        <img src="{{ asset('public/frontEnd/images/hero-moving.jpg') }}" alt="Moving truck in Doha Qatar">
        <div class="hero-overlay"></div>
    </div>

    <div class="container hero-container">

        <div class="hero-row">

            <!-- Left Content -->
            <div class="hero-left">

                <span class="hero-badge">
                    #1 Moving Company in Qatar
                </span>

                <h1 class="hero-title">
                    Reliable Moving & Shifting Services in 
                    <span class="gold-text">Qatar</span>
                </h1>

                <p class="hero-subtitle">
                    Safe. Fast. Affordable.
                </p>

                <!-- Buttons -->
                <div class="hero-buttons">

                    <a href="tel:+97455044134" class="btn btn-light">
                        📞 Call Now
                    </a>

                    <a href="https://wa.me/97455044134" target="_blank" class="btn btn-whatsapp">
                        WhatsApp Now
                    </a>

                </div>

                <!-- Features -->
                <div class="hero-features">
                    <span>🛡 Licensed & Insured</span>
                    <span>⏰ 24/7 Support</span>
                    <span>⭐ 5-Star Rated</span>
                </div>

            </div>


            <!-- Right Quote Form -->
            <div class="hero-right">

                <div class="quote-card">

                    <h3>Get a Free Quote</h3>
                    <p>Fill in the details and we'll get back to you within 30 minutes.</p>

                   <form action="{{ route('customer.ordersave') }}" method="POST" data-parsley-validate="">
                        @csrf

                        <input type="text" name="name" placeholder="Your Name" required>
                        <input type="tel" name="phone" placeholder="Phone Number" required>
                        
                         <div class="form-row">
                          <input type="text" name="moving_from" placeholder="Moving From" required>
                           <input type="text" name="moving_to" placeholder="Moving To" required>
                          </div>
                         <div class="form-group">
                         <label for="details" class="form-label">
                           Additional Details
                          </label>
  
                           <textarea 
                            id="details"
                          name="details" 
                               rows="5"
                             placeholder="E.g., number of rooms, floor level, special fragile items..."
                             required>
                           </textarea>
                  </div>
<input type="hidden" name="order_mode" value="quick">
                  <div class="form-group">
                   <button  class="order_place btn btn-primary" type="submit">
                            Request Quote
                        </button>
                       </div>             
          

                      
                    </form>
@if ($errors->any())
    <div style="color:red">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
                </div>

            </div>

        </div>
    </div>
</section>
<style>
    /* Textarea */
textarea {
    width: 100%;
    min-height: 100px;   /* bigger height */
    padding: 5px;
    border-radius: 14px;
    border: 1px solid #ddd;
    font-size: 14px;
    resize: vertical;
    transition: 0.3s ease;
}

/* Focus effect */
textarea:focus {
    outline: none;
    border-color: #ff5a2c;
    box-shadow: 0 0 0 3px rgba(255,90,44,0.15);
}
    /* Two Column Row */
.form-row {
    display: flex;
   
}
    /* ===== Hero Section ===== */
.hero-section {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
}

.hero-bg {
    position: absolute;
    inset: 0;
}

.hero-bg img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: rgba(10, 20, 40, 0.75);
}

/* Container */
.hero-container {
    position: relative;
    z-index: 2;
}

.container {
    max-width: 1200px;
    margin: auto;
    padding: 0 20px;
}

/* Row Layout */
.hero-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 60px;
}

/* Left Content */
.hero-left {
    flex: 1;
    color: #fff;
}

.hero-badge {
    display: inline-block;
    background: linear-gradient(90deg, #ff5a2c, #e8c76a);
    color: #000;
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 20px;
}

.hero-title {
    font-size: 50px;
    font-weight: bold;
    line-height: 1.2;
    margin-bottom: 20px;
}

.gold-text {
    color: #ff5a2c;
}

.hero-subtitle {
    font-size: 22px;
    color: rgba(255,255,255,0.8);
    margin-bottom: 30px;
}

/* Buttons */
.hero-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn {
    padding: 14px 28px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    display: inline-block;
}

.btn-light {
    background: #fff;
    color: #000;
}

.btn-whatsapp {
    background: #F7931E;
    color: #fff;
}

.btn-primary {
    background: #F7931E !important;
    color: #fff;
    border: none;
    width: 100%;
}

/* Features */
.hero-features {
    margin-top: 40px;
    display: flex;
    gap: 30px;
    font-size: 14px;
    color: rgba(255,255,255,0.7);
}

/* Quote Card */
.hero-right {
    flex: 1;
}

.quote-card {
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 10px;
}

.quote-card h3 {
    font-size: 24px;
    margin-bottom: 10px;
}

.quote-card p {
    font-size: 14px;
    margin-bottom: 20px;
    color: #666;
}

.quote-card input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ddd;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-row {
        flex-direction: column;
        gap: 40px;
    }

    .hero-title {
        font-size: 36px;
    }

    .hero-features {
        flex-direction: column;
        gap: 15px;
    }
}
</style>

    <!-- <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="sec_title">
                        <h3 class="section-title-header">
                            <div class="timer_inner">
                                <div class="">
                                    <span class="section-title-name"> Top Categories </span>
                                </div>
                            </div>
                        </h3>
                    </div>
                </div>

                {{-- <div class="col-sm-12">
                <div class="topcategory">
                    @foreach ($menucategories as $key => $value)
                        <div class="cat_item">
                            <div class="cat_img">
                                <a href="{{ route('category', $value->slug) }}">
                                    <img src="{{ asset($value->image) }}" alt="" />
                                </a>
                            </div>
                            <div class="cat_name">
                                <a href="{{ route('category', $value->slug) }}">
                                    {{ $value->name }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div> --}}

                <div class="col-sm-12">
                    <div class="category-sliger owl-carousel">
                        @foreach ($frontcategory as $key => $value)
                            <div>
                                <div class="text-center ">
                                    <a href="{{ route('category', $value->slug) }}">
                                        <img class="" src="{{ asset($value->image) }}" alt=""
                                            style="border: 2px solid #1A1A1A; border-radius: 50%; width: 100%; height: auto;" />
                                    </a>
                                </div>
                                <div class="text-center">
                                    <a href="{{ route('category', $value->slug) }}">
                                        <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $value->name }}
                                        </div>

                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section> -->

<!-- moving service   -->

<section class="moving-section">

    <div class="container">

        <!-- Section Heading -->
        <div class="moving-heading">

            <div class="moving-heading-left">
                <span class="moving-label">🚚 LATEST PROJECTS</span>

                <h2 class="moving-title">
                    Every move counts discover
                    <span>our latest work</span>
                </h2>
            </div>

            <div class="moving-heading-right">
                <p>
                    Take a closer look at our recent projects and see how we turn every move into a seamless experience.
                    From small local moves to large-scale relocations, we’re proud to showcase the care.
                </p>
            </div>

        </div>

        <!-- Gallery Grid -->
        <div class="moving-grid">

            <!-- Item -->
            <div class="moving-card">
                <img src="{{ asset('public/frontEnd/images/moving.jpg') }}">
                <div class="moving-overlay"></div>
                <h3>Urban Retreat Relocation</h3>
            </div>

            <div class="moving-card">
                <img src="{{ asset('public/frontEnd/images/moving2.jpg') }}">
                <div class="moving-overlay"></div>
                <h3>Cityscape Transitions</h3>
            </div>

            <div class="moving-card">
                <img src="{{ asset('public/frontEnd/images/moving-5.jpg') }}">
                <div class="moving-overlay"></div>
                <h3>Luxury Living Moves</h3>
            </div>

            <div class="moving-card">
                <img src="{{ asset('public/frontEnd/images/moving-6.jpg') }}">
                <div class="moving-overlay"></div>
                <h3>Seamless Office Relocation</h3>
            </div>

            <div class="moving-card">
                <img src="{{ asset('public/frontEnd/images/moving-8.jpg') }}">
                <div class="moving-overlay"></div>
                <h3>Suburban Dream Shifts</h3>
            </div>

            <div class="moving-card">
                <img src="{{ asset('public/frontEnd/images/moving-7.jpg') }}">
                <div class="moving-overlay"></div>
                <h3>Corporate Move</h3>
            </div>

        </div>

    </div>

</section>
<style>
    /* ===== Section ===== */
.moving-section {
    padding: 120px 0;
    background: #f5f5f5;
}

.container {
    max-width: 1300px;
    margin: auto;
    padding: 0 20px;
}

/* ===== Heading Layout ===== */
.moving-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 70px;
    gap: 40px;
}

.moving-heading-left {
    flex: 50%;
}

.moving-heading-right {
    flex: 50%;
}

.moving-label {
    font-size: 14px;
    font-weight: 600;
    color: #ff5a2c;
    letter-spacing: 1px;
    display: block;
    margin-bottom: 15px;
}

.moving-title {
    font-size: 42px;
    font-weight: 700;
    line-height: 1.2;
}

.moving-title span {
    color: #ff5a2c;
}

.moving-heading-right p {
    font-size: 15px;
    color: #555;
    line-height: 1.7;
}

/* ===== Grid ===== */
.moving-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
}

/* ===== Card ===== */
.moving-card {
    position: relative;
    flex: 1 1 calc(33.333% - 30px);
    height: 320px;
    border-radius: 30px;
    overflow: hidden;
    cursor: pointer;
}

.moving-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

/* Hover Zoom */
.moving-card:hover img {
    transform: scale(1.1);
}

/* Gradient Overlay */
.moving-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.6), rgba(0,0,0,0));
}

/* Title Inside Image */
.moving-card h3 {
    position: absolute;
    bottom: 25px;
    left: 25px;
    color: #fff;
    font-size: 18px;
    font-weight: 600;
}

/* ===== Responsive ===== */
@media (max-width: 992px) {

    .moving-heading {
        flex-direction: column;
    }

    .moving-card {
        flex: 1 1 calc(50% - 30px);
    }

    .moving-title {
        font-size: 32px;
    }
}

@media (max-width: 576px) {

    .moving-card {
        flex: 1 1 100%;
        height: 260px;
    }
}
</style>




<section class="services-modern-section">

    <div class="container">

        <!-- Top Label -->
        <div class="services-heading">
            <span class="services-small">🚚 OUR SERVICES</span>

            <h2 class="services-title">
                Reliable moving services built
                <br>
                <span>around you</span>
            </h2>
        </div>


        <!-- Services Row -->
        <div class="services-row">

            <!-- 1 -->
            <div class="service-card">
                <div class="service-icon">🏠</div>
                <h3 class="service-title">Home Relocation</h3>
                <p>Complete residential moving with care and precision.</p>
            </div>

            <!-- 2 -->
            <div class="service-card">
                <div class="service-icon">🏢</div>
                <h3 class="service-title">Office Shifting</h3>
                <p>Minimize downtime with our corporate relocation experts.</p>
            </div>

            <!-- 3 -->
            <div class="service-card">
                <div class="service-icon">🛋</div>
                <h3 class="service-title">Furniture Moving</h3>
                <p>Safe handling and transport of all furniture types.</p>
            </div>

            <!-- 4 -->
            <div class="service-card">
                <div class="service-icon">📦</div>
                <h3 class="service-title">Packing & Unpacking</h3>
                <p>Professional packing with premium materials.</p>
            </div>

            <!-- 5 -->
            <div class="service-card">
                <div class="service-icon">🌍</div>
                <h3 class="service-title">International Relocation</h3>
                <p>Seamless cross-border moves worldwide.</p>
            </div>

            <!-- 6 -->
            <div class="service-card">
                <div class="service-icon">🏬</div>
              <h3 class="service-title">Storage Solutions</h3>
                <p>Secure climate-controlled storage facilities.</p>
            </div>

        </div>



    </div>
</section>
<style>
    .service-title {
    font-size: 20px;
    font-weight: 700;
    color: #111;
    margin-bottom: 12px;
    letter-spacing: 0.5px;
    position: relative;
}

/* Small underline effect */
.service-title::after {
    content: "";
    width: 40px;
    height: 3px;
    background: #c9a227;
    display: block;
    margin-top: 8px;
    border-radius: 2px;
}
    /* ===== Section ===== */
.services-preview {
    padding: 80px 0;
    background: #f9f9f9;
}

.container {
    max-width: 1200px;
    margin: auto;
    padding: 0 20px;
}

/* ===== Section Heading ===== */
.section-heading {
    text-align: center;
    margin-bottom: 50px;
}

.heading-label {
    display: block;
    font-size: 13px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: #c9a227;
    margin-bottom: 8px;
}

.heading-title {
    font-size: 36px;
    font-weight: bold;
    margin-bottom: 15px;
}

.heading-subtitle {
    max-width: 650px;
    margin: 0 auto;
    font-size: 16px;
    color: #666;
}

/* ===== Services Row (Flex Grid) ===== */
.services-row {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    justify-content: center;
}

/* ===== Service Card ===== */
.service-card {
    flex: 1 1 calc(33.333% - 25px);
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
    text-align: left;
}

/* Hover Lift Effect */
.service-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

.service-card h3 {
    font-size: 18px;
    margin-bottom: 10px;
}

.service-card p {
    font-size: 14px;
    color: #666;
}

/* Icon Box */
.service-icon-box {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    background: linear-gradient(90deg, #c9a227, #e8c76a);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 15px;
    transition: transform 0.3s ease;
}

.service-card:hover .service-icon-box {
    transform: scale(1.1);
}

/* Button */
.services-btn {
    text-align: center;
    margin-top: 50px;
}

.btn-outline {
    padding: 12px 28px;
    border: 2px solid #c9a227;
    color: #c9a227;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-outline:hover {
    background: #c9a227;
    color: #fff;
}

/* ===== Responsive ===== */
@media (max-width: 992px) {
    .service-card {
        flex: 1 1 calc(50% - 25px);
    }
}

@media (max-width: 600px) {
    .service-card {
        flex: 1 1 100%;
    }
}
</style>

<!-- 
<section class="brand-video-section">

    <div class="container">

        <div class="brand-video-row">

          
            <div class="brand-text">

                <span class="video-tag">How We Work</span>

                <h2 class="video-heading">
                    See How We Move Your Home
                    <span>Safely & Professionally</span>
                </h2>

                <p class="video-desc">
                    Our trained moving specialists carefully pack, secure,
                    transport and deliver your belongings across Qatar
                    with maximum safety and efficiency.
                </p>

                <ul class="brand-features">
                    <li><span>✔</span> Damage-Free Guarantee</li>
                    <li><span>✔</span> On-Time Delivery</li>
                    <li><span>✔</span> Experienced Moving Crew</li>
                </ul>

            </div>

            <div class="brand-video-box">
                <video controls preload="metadata">
                    <source src="{{ asset('frontEnd/videos/moving-process.mp4') }}" type="video/mp4">
                </video>
            </div>

        </div>

    </div>

</section> -->

<style>
    /* ===== Brand Orange Section ===== */
.brand-video-section {
    padding: 50px 0;
   
}

.container {
    max-width: 1300px;
    margin: auto;
    padding: 0 20px;
}

/* Layout */
.brand-video-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 80px;
}

/* Text Side */
.brand-text {
    flex: 0 0 40%;
}

.video-tag {
    display: inline-block;
    font-size: 13px;
    letter-spacing: 3px;
    text-transform: uppercase;
    background: #F7931E;
    padding: 6px 14px;
    border-radius: 30px;
    margin-bottom: 18px;
    font-weight: 600;
}

.video-heading {
    font-size: 38px;
    font-weight: 700;
    margin-bottom: 20px;
    line-height: 1.3;
}

.video-heading span {
    color:#F7931E;
}

.video-desc {
    margin-bottom: 25px;
    line-height: 1.7;
    font-size: 16px;
}

.brand-features {
    list-style: none;
    padding: 0;
}

.brand-features li {
    margin-bottom: 12px;
    font-weight: 500;
}

.brand-features span {
    margin-right: 8px;
}

/* Video Side */
.brand-video-box {
    flex: 0 0 60%;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 30px 60px rgba(0,0,0,0.35);
    background: #fff;
    padding: 12px;
}

.brand-video-box video {
    width: 100%;
    height: 520px;
    object-fit: cover;
    border-radius: 20px;
}

/* Responsive */
@media (max-width: 992px) {
    .brand-video-row {
        flex-direction: column;
    }

    .brand-text,
    .brand-video-box {
        flex: 100%;
    }

    .brand-video-box video {
        height: 350px;
    }
}
</style>

<section class="testimonial-modern-section">

    <div class="container">

        <!-- Heading -->
        <div class="testimonial-heading">
            <span class="testimonial-label">🚚 TESTIMONIALS</span>

            <h2>
                Words of appreciation from <span>our customers</span>
            </h2>
        </div>

        <!-- Testimonial Wrapper -->
        <div class="testimonial-wrapper">

            <!-- Left Arrow -->
            <div class="testimonial-arrow left">‹</div>

            <!-- Cards Row -->
            <div class="testimonial-row">

                <!-- Card 1 -->
                <div class="testimonial-card">
                    <div class="client-img">
                        <img src="{{ asset('frontEnd/images/user1.jpg') }}">
                    </div>

                    <h4>Carolina S., <span>Move Consultant</span></h4>

                    <div class="stars">★★★★★</div>

                    <p>
                        From the first phone call to the final box, everything was seamless. 
                        The movers were friendly, efficient, and went above and beyond to 
                        make sure my furniture arrived safely. Amazing experience!
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="testimonial-card">
                    <div class="client-img">
                        <img src="{{ asset('frontEnd/images/user2.jpg') }}">
                    </div>

                    <h4>Johan D., <span>Relocation Specialist</span></h4>

                    <div class="stars">★★★★★</div>

                    <p>
                        From the first phone call to the final box, everything was seamless. 
                        The movers were friendly, efficient, and went above and beyond to 
                        make sure my furniture arrived safely. Amazing experience!
                    </p>
                </div>

            </div>

            <!-- Right Arrow -->
            <div class="testimonial-arrow right">›</div>

        </div>

    </div>

</section>
<style>
   /* Section */
.testimonial-modern-section {
    padding: 120px 0;
    background: #f4f4f4;
    position: relative;
}

/* Heading */
.testimonial-heading {
    text-align: center;
    margin-bottom: 70px;
}

.testimonial-label {
    font-size: 13px;
    color: #ff5a2c;
    font-weight: 600;
    letter-spacing: 1px;
    display: block;
    margin-bottom: 15px;
}

.testimonial-heading h2 {
    font-size: 40px;
    font-weight: 700;
}

.testimonial-heading h2 span {
    color: #ff5a2c;
}

/* Wrapper */
.testimonial-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 30px;
}

/* Row */
.testimonial-row {
    display: flex;
    gap: 40px;
}

/* Card */
.testimonial-card {
    background: #ffffff;
    border-radius: 25px;
    padding: 50px 40px;
    text-align: center;
    width: 450px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.06);
    position: relative;
}

/* Client Image */
.client-img {
    position: absolute;
    top: -35px;
    left: 50%;
    transform: translateX(-50%);
}

.client-img img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    border: 4px solid #ffffff;
    object-fit: cover;
}

/* Name */
.testimonial-card h4 {
    margin-top: 40px;
    font-size: 16px;
    font-weight: 600;
}

.testimonial-card h4 span {
    display: block;
    font-size: 13px;
    color: #777;
    font-weight: 400;
}

/* Stars */
.stars {
    color: #ff5a2c;
    margin: 15px 0;
}

/* Text */
.testimonial-card p {
    font-size: 14px;
    color: #555;
    line-height: 1.6;
}

/* Arrows */
.testimonial-arrow {
    width: 45px;
    height: 45px;
    background: #ff5a2c;
    color: #ffffff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 20px;
    transition: 0.3s ease;
}

.testimonial-arrow:hover {
    background: #e94a1f;
}

/* Responsive */
@media (max-width: 992px) {

    .testimonial-row {
        flex-direction: column;
        align-items: center;
    }

    .testimonial-card {
        width: 90%;
        margin-bottom: 40px;
    }

    .testimonial-wrapper {
        flex-direction: column;
    }

    .testimonial-arrow {
        display: none;
    }

    .testimonial-heading h2 {
        font-size: 28px;
    }
}
</style>


<section class="work-process-section">

    <div class="container">

        <!-- Heading -->
        <div class="process-heading">
            <span class="process-label">🚚 OUR WORK PROCESS</span>

            <h2>
                Reliable moving services built
                <br>
                <span>around you</span>
            </h2>
        </div>

        <!-- Steps Row -->
       <div class="process-row">

    <!-- STEP 1 -->
    <div class="process-step">
        <div class="process-circle">👤<span class="step-number">1</span></div>
        <h3>Get A Quote</h3>
        <p>Start by contacting us for a free personalized quote.</p>
    </div>

    <!-- Arrow -->
    <svg class="process-arrow" viewBox="0 0 140 60">
        <defs>
            <marker id="arrowhead" markerWidth="10" markerHeight="7"
                refX="10" refY="3.5" orient="auto">
                <polygon points="0 0, 10 3.5, 0 7" fill="#ff5a2c" />
            </marker>
        </defs>
        <path d="M10 40 C 50 0, 90 60, 130 30"
            stroke="#ff5a2c"
            stroke-width="2.5"
            fill="none"
            stroke-dasharray="6 6"
            marker-end="url(#arrowhead)"/>
    </svg>

    <!-- STEP 2 -->
    <div class="process-step">
        <div class="process-circle">📦<span class="step-number">2</span></div>
        <h3>Plan Your Move</h3>
        <p>Create a customized moving plan.</p>
    </div>

    <!-- Arrow -->
    <svg class="process-arrow" viewBox="0 0 140 60">
        <path d="M10 30 C 50 60, 90 0, 130 40"
            stroke="#ff5a2c"
            stroke-width="2.5"
            fill="none"
            stroke-dasharray="6 6"
            marker-end="url(#arrowhead)"/>
    </svg>

    <!-- STEP 3 -->
    <div class="process-step">
        <div class="process-circle">🚚<span class="step-number">3</span></div>
        <h3>Safe & Secure Moving</h3>
        <p>We carefully transport your belongings.</p>
    </div>

    <!-- Arrow -->
    <svg class="process-arrow" viewBox="0 0 140 60">
        <path d="M10 40 C 50 0, 90 60, 130 30"
            stroke="#ff5a2c"
            stroke-width="2.5"
            fill="none"
            stroke-dasharray="6 6"
            marker-end="url(#arrowhead)"/>
    </svg>

    <!-- STEP 4 -->
    <div class="process-step">
        <div class="process-circle">🏠<span class="step-number">4</span></div>
        <h3>Unpack & Settle In</h3>
        <p>We help you settle comfortably.</p>
    </div>

</div>


    </div>

</section>

<style>
    /* ===== Section ===== */
.work-process-section {
    padding: 50px 0;
    background: linear-gradient(135deg, #073a42, #0b4f56);
    color: #ffffff;
    position: relative;
}

/* Container */
.container {
    max-width: 1300px;
    margin: auto;
    padding: 0 20px;
}

/* Heading */
.process-heading {
    text-align: center;
    margin-bottom: 100px;
}

.process-label {
    font-size: 14px;
    font-weight: 600;
    color: #ff5a2c;
    display: block;
    margin-bottom: 20px;
}

.process-heading h2 {
    font-size: 44px;
    font-weight: 700;
}

.process-heading span {
    color: #ff5a2c;
}

/* Row */
.process-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 40px;
    position: relative;
}

/* Step */
.process-step {
    text-align: center;
    flex: 1;
}

/* Orange Circle */
.process-circle {
    width: 160px;
    height: 160px;
    background: #ff5a2c;
    border-radius: 50%;
    margin: 0 auto 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    position: relative;
}

/* Dashed Outer Border */
.process-circle::before {
    content: "";
    position: absolute;
    width: 185px;
    height: 185px;
    border: 2px dashed rgba(255,255,255,0.4);
    border-radius: 50%;
}

/* Step Number Badge */
.step-number {
    position: absolute;
    bottom: -15px;
    background: #ffffff;
    color: #ff5a2c;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    font-weight: 700;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Text */
.process-step h3 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 12px;
}

.process-step p {
    font-size: 14px;
    color: rgba(255,255,255,0.8);
    line-height: 1.6;
}

/* Responsive */
@media (max-width: 992px) {

    .process-row {
        flex-direction: column;
        gap: 80px;
    }

    .process-heading h2 {
        font-size: 30px;
    }
}
</style>




<section class="faq-modern-section">
    <div class="faq-container">
        <div class="faq-modern-row">

            <!-- LEFT SIDE CARD -->
            <div class="faq-card">
                <span class="faq-small-label">
                    <i class="fas fa-truck"></i> FREQUENTLY ASKED QUESTIONS
                </span>

                <h2 class="faq-main-title">
                    Answers to your <span>moving questions</span>
                </h2>

                <div class="faq-items">
                    <!-- Item 1 (Active by default) -->
                    <div class="faq-item active">
                        <button class="faq-question">How far in advance should I book my move?</button>
                        <div class="faq-answer">
                            We recommend booking your move at least 2–4 weeks in advance to ensure availability, especially during peak seasons.
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="faq-item">
                        <button class="faq-question">Do you provide packing materials?</button>
                        <div class="faq-answer">
                            Yes, we provide premium-quality packing materials for maximum protection.
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="faq-item">
                        <button class="faq-question">Are my belongings insured during the move?</button>
                        <div class="faq-answer">
                            Absolutely. We offer insurance coverage for your belongings.
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE IMAGE -->
            <div class="faq-image-box">
                <img src="{{ asset('public/frontEnd/images/faq-image.jpg') }}" alt="Moving Service">
                
                <!-- Video Trigger -->
                <!-- <div class="video-trigger">
                    <div class="video-text-rotate">
                        <svg viewBox="0 0 100 100">
                            <path id="circlePath" d="M 50, 50 m -37, 0 a 37,37 0 1,1 74,0 a 37,37 0 1,1 -74,0" fill="none" />
                            <text font-size="24" font-weight="bold" fill="#F7931E">
                                <textPath href="#circlePath">WATCH VIDEO • WATCH VIDEO • </textPath>
                            </text>
                        </svg>
                    </div>
                    <div class="play-icon-center">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#F7931E">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </div>
                </div> -->
            </div>

        </div>
    </div>
</section>

<script>
    // Simple Accordion Logic
    document.querySelectorAll('.faq-question').forEach(button => {
        button.addEventListener('click', () => {
            const item = button.parentElement;
            const isActive = item.classList.contains('active');
            
            // Close all other items
            document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
            
            // Toggle current item
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
</script>
<style>
/* Import Font */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

.faq-modern-section {
    padding: 120px 0;
    background: #ffffff;
    font-family: 'Inter', sans-serif;
    overflow: hidden;
    position: relative;
}

.faq-container {
    max-width: 1300px;
    margin: auto;
    padding: 0 20px;
}

.faq-modern-row {
    display: flex;
    align-items: center;
    position: relative;
}

/* LEFT CARD */
.faq-card {
    flex: 0 0 55%;
    background: #ffffff;
    border-radius: 40px;
    padding: 60px;
    box-shadow: 0 30px 100px rgba(0,0,0,0.08);
    z-index: 2; /* Sits on top */
    border: 1px solid #f8fafc;
}

.faq-small-label {
    font-size: 11px;
    color: #94a3b8;
    letter-spacing: 2px;
    font-weight: 700;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.faq-small-label i {
    color: #F7931E;
}

.faq-main-title {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 40px;
    line-height: 1.2;
    color: #0f172a;
}

.faq-main-title span {
    color: #F7931E;
}

/* FAQ Items */
.faq-item {
    border-bottom: 1px solid #f1f5f9;
}

.faq-item:last-child {
    border-bottom: none;
}

.faq-question {
    width: 100%;
    padding: 24px 0;
    background: none;
    border: none;
    text-align: left;
    font-weight: 600;
    font-size: 18px;
    color: #1e293b;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: color 0.3s ease;
}

.faq-question:hover {
    color: #F7931E;
}

.faq-item.active .faq-question {
    color: #F7931E;
}

.faq-question::after {
    content: "\2304"; /* Down chevron symbol */
    font-size: 20px;
    color: #94a3b8;
    transition: transform 0.3s ease;
}

.faq-item.active .faq-question::after {
    transform: rotate(180deg);
    color: #F7931E;
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease, padding 0.4s ease;
    font-size: 15px;
    color: #64748b;
    line-height: 1.6;
}

.faq-item.active .faq-answer {
    max-height: 200px; /* Adjust based on content */
    padding-bottom: 25px;
}

/* RIGHT IMAGE BOX */
.faq-image-box {
    flex: 0 0 55%;
    margin-left: -10%; /* The Overlap Effect */
    z-index: 1;
    position: relative;
}

.faq-image-box img {
    width: 100%;
    height: 700px;
    object-fit: cover;
    border-radius: 50px;
    box-shadow: 0 40px 80px rgba(0,0,0,0.15);
}

/* VIDEO BUTTON */
.video-trigger {
    position: absolute;
    top: 50%;
    left: 25%; /* Positioned near the overlap */
    transform: translate(-50%, -50%);
    width: 130px;
    height: 130px;
    cursor: pointer;
}

.video-text-rotate {
    width: 100%;
    height: 100%;
    animation: spin 10s linear infinite;
}

.play-icon-center {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 65px;
    height: 65px;
    background: #ffffff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.video-trigger:hover .play-icon-center {
    transform: translate(-50%, -50%) scale(1.1);
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 992px) {
    .faq-modern-row {
        flex-direction: column;
    }
    .faq-card {
        flex: 100%;
        padding: 40px 30px;
        margin-bottom: 40px;
    }
    .faq-image-box {
        flex: 100%;
        margin-left: 0;
    }
    .faq-image-box img {
        height: 400px;
    }
    .video-trigger {
        left: 50%;
    }
}
</style>
<script>
document.querySelectorAll(".faq-question").forEach(btn => {
    btn.addEventListener("click", function () {
        document.querySelectorAll(".faq-item").forEach(i => i.classList.remove("active"));
        this.parentElement.classList.add("active");
    });
});
</script>



<style>
    .process-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.process-step {
    width: 220px;
    text-align: center;
}

.process-arrow {
    width: 140px;
    height: 60px;
    flex-shrink: 0;
}

@media (max-width: 992px) {

    .process-row {
        flex-direction: column;
    }

    .process-arrow {
        display: none;
    }
}
</style>



<!-- service style?$_COOKIE -->

<style>
    /* ===== Modern Services Section ===== */
.services-modern-section {
    padding: 50px 0;
    background: linear-gradient(135deg, #083c43, #0e4f57);
    color: #ffffff;
}

.container {
    max-width: 1300px;
    margin: auto;
    padding: 0 20px;
}

/* Heading */
.services-heading {
    text-align: center;
    margin-bottom: 80px;
}

.services-small {
    display: inline-block;
    font-size: 14px;
    letter-spacing: 2px;
    margin-bottom: 20px;
    color: #F7931E;
    font-weight: 600;
}

.services-title {
    font-size: 48px;
    font-weight: 700;
    line-height: 1.2;
}

.services-title span {
    color: #ff5a2c;
}

/* Row Layout */
.services-row {
    display: flex;
    gap: 30px;
    justify-content: center;
    flex-wrap: wrap;
}

/* Card */
/* .service-card {
    flex: 1 1 calc(25% - 30px);
    background: #eaeaea;
    color: #1f2937;
    border-radius: 30px;
    padding: 40px 30px;
    text-align: center;
    transition: 0.3s ease;
}

.service-card:hover {
    transform: translateY(-10px);
} */

/* Active Middle Card */
.service-card.active {
    background: #ff5a2c;
    color: #ffffff;
}

.service-card h3 {
    font-size: 20px;
    margin-bottom: 15px;
    font-weight: 700;
}
.service-card h3.active {
  color:#fff;
}
.service-card p {
    font-size: 14px;
    margin-bottom: 25px;
    line-height: 1.6;
}

/* Icon Circle */
.service-icon {
    width: 80px;
    height: 80px;
    background: #d9d9d9;
    border-radius: 50%;
    margin: 0 auto 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.service-card.active .service-icon {
    background: #ffffff;
}

.white-icon {
    color: #ff5a2c;
}

/* Read More */
.read-more {
    text-decoration: none;
    font-weight: 600;
    color: #ff5a2c;
}

.service-card.active .white-link {
    color: #ffffff;
}

/* Card Base */
.service-card {
    position: relative;
    overflow: hidden;
    flex: 1 1 calc(25% - 30px);
    background: #eaeaea;
    color: #1f2937;
    border-radius: 30px;
    padding: 40px 30px;
    text-align: center;
    transition: color 0.4s ease;
    z-index: 1;
}

/* Orange Fill Layer */
.service-card::before {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 0%;
    background: #ff5a2c;
    transition: height 0.5s ease;
    z-index: -1;
}

/* Hover Effect */
.service-card:hover::before {
    height: 100%;
}

.service-card:hover {
    color: #ffffff;
}

/* Make links white on hover */
.service-card:hover .read-more {
    color: #ffffff;
}

/* Icon background change */
.service-card:hover .service-icon {
    background: #ffffff;
    color: #ff5a2c;
}



/* Responsive */
@media (max-width: 992px) {
    .service-card {
        flex: 1 1 calc(50% - 30px);
    }

    .services-title {
        font-size: 36px;
    }
}

@media (max-width: 576px) {
    .service-card {
        flex: 1 1 100%;
    }

    .services-title {
        font-size: 28px;
    }
}
</style>
 

    @endsection @push('script')
    <script src="{{ asset('public/frontEnd/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('public/frontEnd/js/jquery.syotimer.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $(".main_slider").owlCarousel({
                items: 1,
                loop: true,
                dots: false,
                autoplay: true,
                nav: true,
                autoplayHoverPause: true,
                margin: 0,
                mouseDrag: true,
                smartSpeed: 8000,
                autoplayTimeout: 3000,
                animateOut: "fadeOutRight",
                animateIn: "slideInLeft",

                navText: ["<i class='fa-solid fa-angle-left'></i>",
                    "<i class='fa-solid fa-angle-right'></i>"
                ],
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".hotdeals-slider").owlCarousel({
                margin: 15,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 3,
                        nav: true,
                    },
                    600: {
                        items: 3,
                        nav: false,
                    },
                    1000: {
                        items: 6,
                        nav: true,
                        loop: false,
                    },
                },
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".category-slider").owlCarousel({
                margin: 15,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 5,
                        nav: true,
                    },
                    600: {
                        items: 3,
                        nav: false,
                    },
                    1000: {
                        items: 8,
                        nav: true,
                        loop: false,
                    },
                },
            });

            $(".product_slider").owlCarousel({
                margin: 15,
                items: 6,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 2,
                        nav: false,
                    },
                    600: {
                        items: 5,
                        nav: false,
                    },
                    1000: {
                        items: 6,
                        nav: false,
                    },
                },
            });

            $(".flash_sale_slider").owlCarousel({
                margin: 8,
                items: 6,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 3,
                        nav: false,
                    },
                    600: {
                        items: 6,
                        nav: false,
                    },
                    1000: {
                        items: 7,
                        nav: false,
                    },
                },
            });

            $(".category-sliger").owlCarousel({
                margin: 8,
                items: 6,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 3,
                        nav: false,
                    },
                    600: {
                        items: 6,
                        nav: false,
                    },
                    1000: {
                        items: 7,
                        nav: false,
                    },
                },
            });
            $(".customer-review").owlCarousel({
                margin: 8,
                items: 6,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 2,
                        nav: false,
                    },
                    600: {
                        items: 3,
                        nav: false,
                    },
                    1000: {
                        items: 5,
                        nav: false,
                    },
                },
            });
        });
    </script>

    <script>
        $("#simple_timer").syotimer({
            date: new Date(
                "{{ $generalsetting->hot_deal_end_date }}T23:59:59"), // November is month 10 (0-indexed)
            layout: "hms", // Hours, minutes, seconds
            doubleNumbers: false, // No leading zeros
            effectType: "opacity", // Opacity effect when changing numbers
            periodUnit: "d", // Period unit set to days
            periodic: false // Countdown only, no reset
        });
        $("#flash_sale_timer").syotimer({
            date: new Date(
                "{{ $generalsetting->flash_sale_end_date }}T23:59:59"), // Use the date from your Laravel model
            layout: "hms", // Hours, minutes, seconds
            doubleNumbers: false, // No leading zeros
            effectType: "opacity", // Opacity effect when changing numbers
            periodUnit: "d", // Period unit set to days
            periodic: false, // Countdown only, no reset
        });
    </script>
    <style>
        .banner-image {
            width: 100%;
            height: 220px;
            /* তুমি height change করতে পারো যেমন 250px, 300px ইত্যাদি */
            /* object-fit: cover; */
            object-fit: contain;
            /* পুরো image height অনুযায়ী crop হয়ে nicely fit হবে */
            border-radius: 0px;
            /* চাইলে corner একটু round করতে পারো */
        }
    </style>
@endpush
