
<?php $__env->startSection('title'); ?>
<title>Page</title>
<?php $__env->startSection('content'); ?>

<section class="comn_sec">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="cmn_menu">
                    <ul>
                        <?php $__currentLoopData = $cmnmenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <a href="<?php echo e(route('page',$value->slug)); ?>"><?php echo e($value->name); ?></a>
                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <a href="<?php echo e(route('contact')); ?>">Contact Us</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>



    <!-- ===== Hero Section ===== -->
<section class="services-hero">
    <div class="container text-center">
        <span class="hero-label">Our Services</span>
        <h1 class="hero-title">Complete Moving Solutions</h1>
        <p class="hero-subtitle">
            Professional, reliable, and comprehensive moving services tailored to your needs across Qatar and beyond.
        </p>
    </div>
</section>



<!-- ===== Services List ===== -->
<section class="services-section">
    <div class="container">

        <!-- Service 1 -->
        <div class="service-row">
            <div class="service-content">
                <div class="service-icon">🏠</div>
                <h2>Home Relocation</h2>
                <p>Whether you're moving across Doha...</p>

                <ul>
                    <li>✔ Full home packing & unpacking</li>
                    <li>✔ Furniture disassembly & reassembly</li>
                    <li>✔ Fragile item handling</li>
                    <li>✔ Same-day moves available</li>
                </ul>

                <a href="" class="btn-gold">Get a Quote</a>
            </div>

            <div class="service-image">
                <img src="<?php echo e(asset('frontEnd/images/moving5.jpg')); ?>" alt="Home Relocation">
            </div>
        </div>



        <!-- Service 2 (Reverse Layout) -->
        <div class="service-row reverse">
            <div class="service-content">
                <div class="service-icon">🏢</div>
                <h2>Office Shifting</h2>
                <p>Minimize business downtime...</p>

                <ul>
                    <li>✔ Weekend & after-hours moves</li>
                    <li>✔ IT equipment handling</li>
                    <li>✔ Secure document transport</li>
                    <li>✔ Space planning support</li>
                </ul>

                <a href="<?php echo e(url('/contact')); ?>" class="btn-gold">Get a Quote</a>
            </div>

            <div class="service-image">
                <img src="" alt="Office Shifting">
            </div>
        </div>



        <!-- Service 3 -->
        <div class="service-row">
            <div class="service-content">
                <div class="service-icon">🛋</div>
                <h2>Furniture Moving</h2>
                <p>From heavy wardrobes to delicate antiques...</p>

                <ul>
                    <li>✔ Protective wrapping</li>
                    <li>✔ Heavy item specialists</li>
                    <li>✔ Antique & art handling</li>
                    <li>✔ Assembly included</li>
                </ul>

                <a href="<?php echo e(url('/contact')); ?>" class="btn-gold">Get a Quote</a>
            </div>

            <div class="service-image">
                <img src="<?php echo e(asset('frontEnd/images/furniture.jpg')); ?>" alt="Furniture Moving">
            </div>
        </div>


        <!-- Add other services same pattern -->

    </div>
</section>
<style>
    /* ===== Hero Section ===== */
.services-hero {
    padding: 100px 0;
    background: linear-gradient(135deg, #0b1c2d, #132a44);
    text-align: center;
    color: #fff;
}

.hero-label {
    font-size: 14px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: #e8c76a;
    display: block;
    margin-bottom: 10px;
}

.hero-title {
    font-size: 42px;
    font-weight: bold;
    margin-bottom: 20px;
}

.hero-subtitle {
    max-width: 700px;
    margin: 0 auto;
    font-size: 18px;
    opacity: 0.8;
}


/* ===== Services Section ===== */
.services-section {
    padding: 80px 0;
    background: #f9f9f9;
}

.container {
    max-width: 1200px;
    margin: auto;
    padding: 0 20px;
}

/* Service Row Layout */
.service-row {
    display: flex;
    align-items: center;
    gap: 60px;
    margin-bottom: 80px;
}

.service-row.reverse {
    flex-direction: row-reverse;
}

/* Content */
.service-content {
    flex: 1;
}

.service-content h2 {
    font-size: 30px;
    margin-bottom: 15px;
}

.service-content p {
    margin-bottom: 20px;
    color: #555;
}

.service-content ul {
    margin-bottom: 20px;
    padding-left: 0;
    list-style: none;
}

.service-content ul li {
    margin-bottom: 10px;
    font-size: 15px;
}

.service-icon {
    width: 55px;
    height: 55px;
    background: linear-gradient(90deg, #c9a227, #e8c76a);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 24px;
    margin-bottom: 15px;
}

/* Image */
.service-image {
    flex: 1;
}

.service-image img {
    width: 100%;
    height: 350px;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Button */
.btn-gold {
    background: #c9a227;
    color: #fff;
    padding: 12px 25px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 600;
}

/* Responsive */
@media (max-width: 992px) {
    .service-row {
        flex-direction: column;
        gap: 30px;
    }

    .service-row.reverse {
        flex-direction: column;
    }

    .hero-title {
        font-size: 30px;
    }
}
</style>


</section>
<section class="createpage-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="page-content">
                    <div class="page-title mb-2">
                        <h5><?php echo e($page->title); ?></h5>
                    </div>
                    <div class="page-description">
                        <?php echo $page->description; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontEnd.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\alhibra_commerce\resources\views/frontEnd/layouts/pages/page.blade.php ENDPATH**/ ?>