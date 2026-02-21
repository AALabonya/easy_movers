
<?php $__env->startSection('title', 'Services'); ?>
<?php $__env->startSection('content'); ?>

<style>
    /* Services Hero Section Styling */
.hero {
    position: relative;
    width: 100%;
    height: 400px; /* Adjust height as needed */
    background-image: url('https://i.ibb.co.com/b5hN2KcQ/service.jpg'); /* Replace with your actual image path */
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #ffffff;
    font-family: 'Inter', sans-serif;
}

/* Dark Gradient Overlay */
.hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    /* Gradient from subtle dark at top to deep teal/black at bottom */
    background: linear-gradient(to bottom, rgba(0, 0, 0, 0.3) 0%, rgba(7, 26, 33, 0.95) 100%);
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-title {
    font-size: 64px;
    font-weight: 700;
    margin-bottom: 12px;
    letter-spacing: -1.5px;
    text-transform: capitalize;
}

.hero-breadcrumb {
    font-size: 15px;
    font-weight: 400;
    letter-spacing: 0.5px;
}

.hero-breadcrumb a {
    color: #ffffff;
    text-decoration: none;
    transition: color 0.3s ease;
    opacity: 0.9;
}

.hero-breadcrumb a:hover {
    color: #F7931E; /* Your signature orange */
}

.hero-breadcrumb .separator {
    margin: 0 10px;
    opacity: 0.5;
}

.hero-breadcrumb .current {
    opacity: 0.6;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .hero {
        height: 300px;
    }
    .hero-title {
        font-size: 42px;
    }
}
</style>
<section class="hero">
    <div class="hero-content">
        <div class="container">
            <h1 class="hero-title">Complete Moving Solutions Services</h1>
            <nav class="hero-breadcrumb">
                <a href="<?php echo e(route('home')); ?>">Home</a>
                <span class="separator">/</span>
                <span class="current">Services</span>
            </nav>
        </div>
    </div>
</section>


<section class="services-section">
    <div class="container">

        <?php
            $services = [
                [
                    'image' => 'public/frontEnd/images/moving5.jpg',
                    'title' => 'Home Relocation',
                    'desc'  => "Whether you're moving across Doha...",
                    'features' => [
                        'Full home packing & unpacking',
                        'Furniture disassembly & reassembly',
                        'Fragile item handling',
                        'Same-day moves available'
                    ]
                ],
                [
                    'image' => 'public/frontEnd/images/office.jpg',
                    'title' => 'Office Shifting',
                    'desc'  => "Minimize business downtime...",
                    'features' => [
                        'Weekend & after-hours moves',
                        'IT equipment handling',
                        'Secure document transport',
                        'Space planning support'
                    ]
                ],
                [
                    'image' => 'public/frontEnd/images/furniture.jpg',
                    'title' => 'Furniture Moving',
                    'desc'  => "From heavy wardrobes to delicate antiques...",
                    'features' => [
                        'Protective wrapping',
                        'Heavy item specialists',
                        'Antique & art handling',
                        'Assembly included'
                    ]
                ],
            ];
        ?>

        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="row service-row <?php echo e($index % 2 != 0 ? 'flex-row-reverse' : ''); ?>">

            <!-- Text Side -->
            <div class="col-lg-6 service-text">
                <div class="icon-box">🏠</div>
                <h2><?php echo e($service['title']); ?></h2>
                <p><?php echo e($service['desc']); ?></p>

                <ul>
                    <?php $__currentLoopData = $service['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>✔ <?php echo e($feature); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

                <a href="<?php echo e(route('contact')); ?>" class="quote-btn">Get a Quote</a>
            </div>

            <!-- Image Side -->
            <div class="col-lg-6 service-img">
                <img src="<?php echo e(asset($service['image'])); ?>" alt="<?php echo e($service['title']); ?>">
            </div>

        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
</section>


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

        <!-- Button -->
        <div class="services-btn">
            <a href="<?php echo e(url('/services')); ?>" class="btn-outline">
                View All Services
            </a>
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

<style>
    /* Hero */
.services-hero{
    padding:100px 0;
    background:#0f172a;
    text-align:center;
    color:white;
}

.section-label{
    display:inline-block;
    background:linear-gradient(90deg,#f7931e,#ffb347);
    padding:6px 18px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
    margin-bottom:15px;
    color:#000;
}

.hero-title{
    font-size:42px;
    font-weight:700;
    margin-bottom:15px;
}

.hero-subtitle{
    max-width:600px;
    margin:auto;
    color:#d1d5db;
}

/* Services Section */
.services-section{
    padding:100px 0;
}

.service-row{
    align-items:center;
    margin-bottom:80px;
}

.service-text h2{
    font-size:28px;
    font-weight:700;
    margin-bottom:15px;
}

.service-text p{
    color:#555;
    margin-bottom:20px;
}

.service-text ul{
    list-style:none;
    padding:0;
    margin-bottom:25px;
}

.service-text ul li{
    margin-bottom:8px;
    font-size:14px;
    color:#333;
}

/* Icon */
.icon-box{
    width:60px;
    height:60px;
    background:linear-gradient(90deg,#f7931e,#ffb347);
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    margin-bottom:15px;
    font-size:26px;
}

/* Image */
.service-img img{
    width:100%;
    height:350px;
    object-fit:cover;
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0,0,0,0.1);
}

/* Button */
.quote-btn{
    display:inline-block;
    padding:12px 25px;
    background:linear-gradient(90deg,#f7931e,#ffb347);
    color:#000;
    font-weight:600;
    border-radius:10px;
    text-decoration:none;
    transition:0.3s;
}

.quote-btn:hover{
    transform:translateY(-3px);
}

/* Responsive */
@media(max-width:991px){
    .service-row{
        flex-direction:column !important;
        text-align:center;
    }

    .service-img img{
        height:280px;
        margin-top:30px;
    }
}
</style>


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
<style>
    /* Services List Styling */
.gradient-gold {
    background: linear-gradient(135deg, #F7931E 0%, #FFB35C 100%);
}

.text-gold {
    color: #F7931E;
}

.service-card-image-wrapper {
    position: relative;
    transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.service-card-image-wrapper::before {
    content: '';
    position: absolute;
    inset: -15px;
    background: rgba(247, 147, 30, 0.05);
    border-radius: 40px;
    transform: rotate(-2deg);
    z-index: 0;
    transition: transform 0.5s ease;
}

.service-card-image-wrapper:hover::before {
    transform: rotate(0deg);
}

.service-card-image-wrapper img {
    position: relative;
    z-index: 1;
    width: 100%;
    height: 450px;
    object-fit: cover;
    border-radius: 32px;
    box-shadow: 0 30px 60px rgba(0,0,0,0.12);
}

/* Animation for scroll */
.reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s ease-out;
}

.reveal.active {
    opacity: 1;
    transform: translateY(0);
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontEnd.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\alhibra_commerce\resources\views/frontEnd/layouts/pages/service.blade.php ENDPATH**/ ?>