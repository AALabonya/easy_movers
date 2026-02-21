
<?php $__env->startSection('title', 'Customer Account'); ?>
<?php $__env->startSection('content'); ?>

<style>
    .okass{
        margin-top:100px;
    }
</style>
 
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
            <h1 class="hero-title">Get in Touch</h1>
            <nav class="hero-breadcrumb">
                <a href="<?php echo e(route('home')); ?>">Home</a>
                <span class="separator">/</span>
                <span class="current">Contact Us</span>
            </nav>
        </div>
    </div>
</section>

    <section class="">
            <!-- <div class="row justify-content-center">
                <div class="col-sm-12">

                </div>
                <div class="col-sm-10">
                    <div class="contact-form">
                        <h5 class="account-title">অথবা </h5>
                        <form action="<?php echo e(route('contactSubmit')); ?>" method="post" class="row"
                            enctype="multipart/form-data" data-parsley-validate="">
                            <?php echo csrf_field(); ?>


                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label for="name">সম্পূর্ণ নাম *</label>
                                    <input type="text" id="name"
                                        class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="name"
                                        value="<?php echo e(old('name')); ?>" required>
                                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="invalid-feedback" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                        </span>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                      
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label for="phone">মোবাইল নাম্বার *</label>
                                    <input type="number" id="phone"
                                        class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="phone"
                                        value="<?php echo e(old('phone')); ?>" required>
                                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="invalid-feedback" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                        </span>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                   
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <label for="email">ইমেইল *</label>
                                    <input type="email" id="email"
                                        class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="email"
                                        value="<?php echo e(old('email')); ?>" required>
                                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="invalid-feedback" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                        </span>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                     
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <label for="subject">বিষয় *</label>
                                    <input type="text" id="subject"
                                        class="form-control <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="subject"
                                        value="<?php echo e(old('subject')); ?>" required>

                                </div>
                            </div>
             
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <label for="message">মেসেজ লিখুন *</label>
                                    <textarea type="text" id="message" class="form-control <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="message"
                                        value="<?php echo e(old('message')); ?>" required></textarea>
                                    <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="invalid-feedback" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                        </span>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
               
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <button type="submit" class="submit-btn">মেসেজ পাঠান</button>
                                </div>
                            </div>
                       
                        </form>
                    </div>
                </div>
            </div> -->


        </div>
    </section>


<!-- CONTACT SECTION -->
<section class="contact-section">
    <div class="container">
        <div class="contact-row">

            <!-- LEFT INFO -->
            <div class="contact-info">

                <h2>Contact Information</h2>
                <p>Reach out to us through any of the channels below. Our team is always ready to assist.</p>

                <div class="info-item">
                    <div class="icon-box">📞</div>
                    <div>
                        <span>Phone</span>
                        <a href="tel:+97455044134">+974 5504 4134</a>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-box">📧</div>
                    <div>
                        <span>Email</span>
                        <a href="mailto:qatareasymovers.info@gmail.com">qatareasymovers.info@gmail.com</a>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-box">📍</div>
                    <div>
                        <span>Address</span>
                        <p>Qatar Doha Najma, Doha, Qatar</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-box">⏰</div>
                    <div>
                        <span>Working Hours</span>
                        <p>24/7 Available</p>
                    </div>
                </div>

                <!-- WhatsApp -->
                <a href="https://wa.me/97455044134" target="_blank" class="whatsapp-box">
                    💬 Chat on WhatsApp <br>
                    <small>Get instant replies</small>
                </a>

            </div>


            <!-- RIGHT FORM -->
            <div class="contact-form">
                <div class="form-card">
                    <h3>Request a Free Quote</h3>
                    <p>Fill in your details and we'll get back to you within 30 minutes.</p>

                    <form action="<?php echo e(route('contactSubmit')); ?>" method="POST" class="row">
            <?php echo csrf_field(); ?>
                          <input type="text" id="name"
                        class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        name="name" value="<?php echo e(old('name')); ?>"  placeholder="Name" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-text"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                     <input type="tel" id="phone"
                        class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        name="phone" value="<?php echo e(old('phone')); ?>" placeholder="Phone Number" required>
                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-text"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        
 <input type="email" id="email"
                        class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        name="email" value="<?php echo e(old('email')); ?>" placeholder="Email Address" required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-text"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                       

                       <input type="text" id="subject"
                        class="form-control"
                        name="subject" value="<?php echo e(old('subject')); ?>" placeholder="Subject" required>

                        <textarea id="message"
                        class="form-control <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        name="message" rows="5" placeholder="Note" required><?php echo e(old('message')); ?></textarea>
                    <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-text"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        <button type="submit" class="submit-btn" style="background:#F7931E !important; color:#fff;">
                            Get Free Quote
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- GOOGLE MAP -->
<section id="map" class="map-section">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7216.069602808726!2d51.53829061239515!3d25.26941471251768!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e45c563d47a7145%3A0x6dea5351918198c7!2sNajma%2C%20Doha%2C%20Qatar!5e0!3m2!1sen!2sbd!4v1771425945773!5m2!1sen!2sbd"
        allowfullscreen=""
        loading="lazy">
    </iframe>
</section>

<style>

.container {
    max-width: 1200px;
    margin: auto;
    padding: 0 20px;
}

/* HERO */
.contact-hero {
    padding: 100px 0;
    background: #083c43; /* Your brand dark */
    color: #fff;
    text-align: center;
}

.section-label {
    color: #F7931E;
    font-size: 13px;
    letter-spacing: 2px;
    font-weight: 600;
}

.hero-title {
    font-size: 48px;
    margin: 15px 0;
}

.hero-subtitle {
    max-width: 650px;
    margin: auto;
    color: #ccc;
}

/* CONTACT */
.contact-section {
    padding: 100px 0;
    background: #f9f9f9;
}

.contact-row {
    display: flex;
    gap: 60px;
    flex-wrap: wrap;
}

.contact-info {
    flex: 1;
}

.contact-info h2 {
    margin-bottom: 15px;
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-top: 20px;
}

.icon-box {
    width: 40px;
    height: 40px;
    background: #F7931E;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 18px;
}

.info-item span {
    font-size: 13px;
    color: #888;
}

.info-item a {
    display: block;
    font-weight: 600;
    color: #111;
    text-decoration: none;
}

.whatsapp-box {
    display: block;
    margin-top: 30px;
    padding: 15px;
    background: #e9fff1;
    border: 1px solid #25D366;
    border-radius: 10px;
    text-decoration: none;
    color: #111;
}

/* FORM */
.contact-form {
    flex: 1.3;
}

.form-card {
    background: #fff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.05);
}

.form-card input,
.form-card textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.form-row {
    display: flex;
    gap: 15px;
}

.submit-btn {
    background: #ff5a2c;
    color: #fff;
    border: none;
    padding: 14px;
    width: 100%;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.submit-btn:hover {
    background: #071A21;
}

/* MAP */
.map-section {
    height: 450px;
}

.map-section iframe {
    width: 100%;
    height: 100%;
    border: 0;
}

/* Responsive */
@media(max-width: 992px){
    .contact-row {
        flex-direction: column;
    }

    .form-row {
        flex-direction: column;
    }
}

</style>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script src="<?php echo e(asset('public/frontEnd/')); ?>/js/parsley.min.js"></script>
    <script src="<?php echo e(asset('public/frontEnd/')); ?>/js/form-validation.init.js"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontEnd.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\alhibra_commerce\resources\views/frontEnd/layouts/pages/contact.blade.php ENDPATH**/ ?>