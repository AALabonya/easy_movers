<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />

    <title><?php echo $__env->yieldContent('title'); ?> - <?php echo e($generalsetting->name); ?></title>

    <!-- App favicon -->

    <link rel="shortcut icon" href="<?php echo e(asset($generalsetting->favicon)); ?>" alt="<?php echo e($generalsetting->name); ?> Favicon" />
    <meta name="author" content="Creative Design" />
    <link rel="canonical" href="https://creativedesign.com.bd" />
    <?php echo $__env->yieldPushContent('seo'); ?>
    <?php echo $__env->yieldPushContent('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/bootstrap.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/animate.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/all.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/owl.carousel.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/owl.theme.default.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/mobile-menu.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/select2.min.css')); ?>" />
    <!-- toastr css -->
    <link rel="stylesheet" href="<?php echo e(asset('public/backEnd/')); ?>/assets/css/toastr.min.css" />

    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/wsit-menu.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/style.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/responsive.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/main.css')); ?>" />

    <meta name="facebook-domain-verification" content="<?php echo e($generalsetting->facebook_verification); ?>" />
    <meta name="google-site-verification" content="<?php echo e($generalsetting->google_verification); ?>" />





    <?php $__currentLoopData = $pixels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pixel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <!-- Facebook Pixel Code -->
    <script>
    !(function(f, b, e, v, n, t, s) {
        if (f.fbq) return;
        n = f.fbq = function() {
            n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
        };
        if (!f._fbq) f._fbq = n;
        n.push = n;
        n.loaded = !0;
        n.version = "2.0";
        n.queue = [];
        t = b.createElement(e);
        t.async = !0;
        t.src = v;
        s = b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t, s);
    })(window, document, "script", "https://connect.facebook.net/en_US/fbevents.js");
    fbq("init", "<?php echo e($pixel->code); ?>");
    fbq("track", "PageView");
    </script>
    <noscript>
        <img height="1" width="1" style="display: none;"
            src="https://www.facebook.com/tr?id=<?php echo e($pixel->code); ?>&ev=PageView&noscript=1" />
    </noscript>
    <!-- End Facebook Pixel Code -->
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php $__currentLoopData = $gtm_code; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gtm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <!-- Google tag (gtag.js) -->
    <script>
    (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
            'gtm.start': new Date().getTime(),
            event: 'gtm.js'
        });
        var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src =
            'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-<?php echo e($gtm->code); ?>');
    </script>
    <!-- End Google Tag Manager -->
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <style>
    /* .whatsapp-float {
        position: fixed;
        bottom: 20px;
   
        left: 20px;
  
        z-index: 1000;
        background-color: #25D366;
        color: white;
        border-radius: 50%;
        padding: 15px;
        font-size: 24px;
   
        box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
    } */
/* 
    .whatsapp-float:hover {
        color: white;
        box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
    } */

    /* Hide the .whatsapp-float element on mobile devices */
    /* @media (max-width: 768px) {
        .whatsapp-float {
            display: none;
        }
    } */

    .stock-out-overlay {
        position: absolute;
        top: 50%;
        left: 0;
        transform: translateY(-50%);
        width: 100%;
        background-color: white;
        color: black;
        font-size: 1em;
        opacity: 0.8;
        font-weight: bold;
        text-align: center;
        padding: 10px 0;
        overflow: hidden;
        white-space: nowrap;
    }

    /* Facebook icon */
    .social_list .fa-facebook-f {
        padding: 5px 8px;
        color: white;
        background-color: #3b5998;

    }

    .social_list .fa-facebook-f:hover {
        background-color: #2d4373;
        /* Darker Facebook blue on hover */
    }

    /* Twitter icon */
    .social_list .fa-twitter {
        padding: 5px 8px;
        color: white;
        background-color: #1da1f2;
        /* Twitter blue */
    }

    .social_list .fa-twitter:hover {
        padding: 5px 8px;
        color: white;
        background-color: #0c85d0;
        /* Darker Twitter blue on hover */
    }

    /* Instagram icon */
    .social_list .fa-instagram {
        padding: 5px 8px;
        color: white;
        background-color: #e4405f;
        /* Instagram pink */
    }

    .social_list .fa-instagram:hover {
        padding: 5px 8px;
        color: white;
        background-color: #bc2a8d;
        /* Darker Instagram purple-pink on hover */
    }

    /* LinkedIn icon */
    .social_list .fa-linkedin {
        padding: 5px 8px;
        color: white;
        background-color: #0077b5;
        /* LinkedIn blue */
    }

    .social_list .fa-linkedin:hover {
        background-color: #005983;
        /* Darker LinkedIn blue on hover */
    }

    /* WhatsApp icon */
    .social_list .fa-whatsapp {
        padding: 5px 8px;
        color: white;
        background-color: #25d366;
        /* WhatsApp green */
    }

    .social_list .fa-whatsapp:hover {
        background-color: #128c7e;
        /* Darker WhatsApp green on hover */
    }

    /* YouTube icon */
    .social_list .fa-youtube {
        padding: 5px 8px;
        color: white;
        background-color: #ff0000;
        /* YouTube red */
    }

    .social_list .fa-youtube:hover {
        background-color: #cc0000;
        /* Darker YouTube red on hover */
    }
    </style>
    <?php echo $generalsetting->header_code; ?>

</head>

<body class="gotop">

    <?php $subtotal = Cart::instance('shopping')->subtotal(); ?>
    <div class="mobile-menu">
        <div class="mobile-menu-logo">
            <div class="logo-image">
                <img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt="" />
            </div>
            <div class="mobile-menu-close">
                <i class="fa fa-times"></i>
            </div>
        </div>
       
    </div>
    <header id="navbar_top">
        <div class="top_header" style="background-color:#1A1A1A">
            <div class="container d-flex align-items-center">
                <!-- Hotline button on the left side -->
                <a href="tel:<?php echo e($contact->hotline); ?>" class="text-center bg-light px-2 d-none d-sm-block fw-bold fs-4"
                    style="color:#13027D;min-width:270px;">
                    <i class="fa-solid fa-headset"></i> <?php echo e($contact->hotline); ?>

                </a>

                <!-- Marquee headline -->
                <div class="d-flex align-items-center flex-grow-1">
                    <marquee direction="left" scrollamount="5" class="text-light fs-6">
                        <?php echo e($generalsetting->top_headline); ?>

                    </marquee>
                </div>
            </div>
        </div>

        <div class="mobile-header sticky">
            <div class="mobile-logo">
                <div class="menu-bar">
                    <a class="toggle">
                        <i class="fa-solid fa-bars"></i>
                    </a>
                </div>
                <div class="">
                    <!-- <a href="<?php echo e(route('home')); ?>"><img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt="" /></a> -->
                </div>
                <div class="">
                  
                         <a href="<?php echo e(route('home')); ?>"><img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt=""style="width: 105px; !important"  /></a>
                   
                </div>
            </div>
        </div>

    
        <div class="main-header">



            <div class="">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="">
                             
                                <div class="header-list-items">
                                    <nav class="navbar">
                                        <div class="container nav-row">

                                        <!-- Logo -->
                                            <a href="<?php echo e(url('/')); ?>" class="nav-logo">
                                              <div class="logo-image">
                        <img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt="Easy Movers Logo" />
                    </div>
                                            </a>

                                            <!-- Desktop Links -->
                                            <div class="nav-links">
                                                <a href="<?php echo e(url('/')); ?>"
                                                    class="<?php echo e(request()->is('/') ? 'active' : ''); ?>">Home</a>
                                                <a href="<?php echo e(url('/services')); ?>"
                                                    class="<?php echo e(request()->is('services') ? 'active' : ''); ?>">Services</a>
                                                <a href="<?php echo e(url('/about')); ?>"
                                                    class="<?php echo e(request()->is('about') ? 'active' : ''); ?>">About Us</a>
                                                <a href="<?php echo e(url('/contact')); ?>"
                                                    class="<?php echo e(request()->is('contact') ? 'active' : ''); ?>">Contact</a>
                                            </div>

                                            <!-- Right Section -->
                                            <div class="nav-right">

                                                <!-- Phone -->
                                                <a href="tel:+97455044134" class="nav-phone">
                                                    📞 +974 5504 4134
                                                </a>

                                                <!-- Customer Auth -->
                                                <?php if(Auth::guard('customer')->check()): ?>

                                                <a href="<?php echo e(route('customer.account')); ?>" class="btn btn-outline">
                                                    <i class="fa-regular fa-user"></i>
                                                    <?php echo e(\Illuminate\Support\Str::limit(Auth::guard('customer')->user()->name, 14)); ?>

                                                </a>

                                                <form action="<?php echo e(route('customer.logout')); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn btn-ghost">
                                                        Logout
                                                    </button>
                                                </form>

                                                <?php else: ?>

                                                <a href="<?php echo e(route('customer.login')); ?>" class="btn btn-primary">
                                                    <i class="fa-regular fa-user"></i>
                                                    Login
                                                </a>

                                                <?php endif; ?>

                                            </div>

                                            <!-- Mobile Toggle -->
                                            <div class="mobile-toggle" onclick="toggleMenu()">
                                                ☰
                                            </div>

                                        </div>

                                        <!-- Mobile Menu -->
                                        <div class="mobile-menu" id="mobileMenu">

                                            <a href="<?php echo e(url('/')); ?>">Home</a>
                                            <a href="<?php echo e(url('/services')); ?>">Services</a>
                                            <a href="<?php echo e(url('/about')); ?>">About Us</a>
                                            <a href="<?php echo e(url('/contact')); ?>">Contact</a>

                                            <div class="mobile-auth">

                                                <?php if(Auth::guard('customer')->check()): ?>

                                                <a href="<?php echo e(route('customer.account')); ?>" class="btn btn-outline">
                                                    <?php echo e(\Illuminate\Support\Str::limit(Auth::guard('customer')->user()->name, 14)); ?>

                                                </a>

                                                <form action="<?php echo e(route('customer.logout')); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn btn-ghost">
                                                        Logout
                                                    </button>
                                                </form>

                                                <?php else: ?>

                                                <a href="<?php echo e(route('customer.login')); ?>" class="btn btn-primary">
                                                    Login 
                                                </a>

                                                <?php endif; ?>

                                            </div>

                                        </div>
                                    </nav>

                                    <script>
                                    function toggleMenu() {
                                        document.getElementById("mobileMenu").classList.toggle("show");
                                    }
                                    </script>
                                    <style>
                                    /* ===== Navbar Base ===== */
                                    .navbar {
                                        position: fixed;
                                        top: 0;
                                        left: 0;
                                        right: 0;
                                        background: rgba(255, 255, 255, 0.95);
                                        backdrop-filter: blur(10px);
                                        border-bottom: 1px solid #eee;
                                        z-index: 999;
                                    }

                                    .container {
                                        max-width: 1200px;
                                        margin: auto;
                                        padding: 0 20px;
                                    }

                                    /* ===== Flex Row Layout ===== */
                                    .nav-row {
                                        display: flex;
                                        align-items: center;
                                        justify-content: space-between;
                                      
                                    }

                                    /* ===== Logo ===== */
                                    .nav-logo img {
                                        height: 70px;
                                        width: auto;
                                    }

                                    /* ===== Links ===== */
                                    .nav-links {
                                        display: flex;
                                        gap: 30px;
                                    }

                                    .nav-links a {
                                        text-decoration: none;
                                        color: #666;
                                        font-size: 14px;
                                        transition: 0.3s;
                                    }

                                    .nav-links a:hover,
                                    .nav-links a.active {
                                        color: #c9a227;
                                    }

                                    /* ===== Right Side ===== */
                                    .nav-right {
                                        display: flex;
                                        align-items: center;
                                        gap: 15px;
                                    }

                                    .nav-phone {
                                        color: #c9a227;
                                        font-weight: 500;
                                        text-decoration: none;
                                    }

                                    /* ===== Buttons ===== */
                                    .btn {
                                        padding: 7px 14px;
                                        border-radius: 6px;
                                        text-decoration: none;
                                        font-size: 14px;
                                        cursor: pointer;
                                    }

                                    .btn-primary {
                                        background: #c9a227;
                                        color: #fff;
                                        border: none;
                                    }

                                    .btn-outline {
                                        border: 1px solid #c9a227;
                                        color: #c9a227;
                                        background: transparent;
                                    }

                                    .btn-ghost {
                                        background: transparent;
                                        border: none;
                                        color: #555;
                                    }

                                    /* ===== Mobile ===== */
                                    .mobile-toggle {
                                        display: none;
                                        font-size: 24px;
                                        cursor: pointer;
                                    }

                                    .mobile-menu {
                                        display: none;
                                        flex-direction: column;
                                        padding: 20px;
                                        border-top: 1px solid #eee;
                                    }

                                    .mobile-menu a {
                                        padding: 8px 0;
                                        text-decoration: none;
                                        color: #555;
                                    }

                                    .mobile-menu.show {
                                        display: flex;
                                    }

                                    .mobile-auth {
                                        margin-top: 15px;
                                        display: flex;
                                        flex-direction: column;
                                        gap: 10px;
                                    }

                                    /* ===== Responsive ===== */
                                    @media (max-width: 768px) {

                                        .nav-links,
                                        .nav-right {
                                            display: none;
                                        }

                                        .mobile-toggle {
                                            display: block;
                                        }
                                    }
                                    </style>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
        <!-- main-header end -->
    </header>
    <div id="content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>


  

    <script>
    function toggleMenu() {
        document.getElementById("mobileMenu").classList.toggle("show");
    }
    </script>

    <style>
    /* ===== Navbar Base ===== */
    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid #eee;
        z-index: 999;
    }

    .container {
        max-width: 1200px;
        margin: auto;
        padding: 0 20px;
    }

    /* ===== Flex Row Layout ===== */
    .nav-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 70px;
    }

    /* ===== Logo ===== */
    .nav-logo img {
        height: 70px;
        width: auto;
    }

    /* ===== Links ===== */
    .nav-links {
        display: flex;
        gap: 30px;
    }

    .nav-links a {
        text-decoration: none;
        color: #666;
        font-size: 14px;
        transition: 0.3s;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: #c9a227;
    }

    /* ===== Right Side ===== */
    .nav-right {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .nav-phone {
        color: #c9a227;
        font-weight: 500;
        text-decoration: none;
    }

    /* ===== Buttons ===== */
    .btn {
        padding: 7px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        cursor: pointer;
    }

    .btn-primary {
        background: #c9a227;
        color: #fff;
        border: none;
    }

    .btn-outline {
        border: 1px solid #c9a227;
        color: #c9a227;
        background: transparent;
    }

    .btn-ghost {
        background: transparent;
        border: none;
        color: #555;
    }

    /* ===== Mobile ===== */
    .mobile-toggle {
        display: none;
        font-size: 24px;
        cursor: pointer;
    }

    .mobile-menu {
        display: none;
        flex-direction: column;
        padding: 20px;
        border-top: 1px solid #eee;
    }

    .mobile-menu a {
        padding: 8px 0;
        text-decoration: none;
        color: #555;
    }

    .mobile-menu.show {
        display: flex;
    }

    .mobile-auth {
        margin-top: 15px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {

        .nav-links,
        .nav-right {
            display: none;
        }

        .mobile-toggle {
            display: block;
        }
    }
    </style>



    <!-- content end -->
<footer>
    <div class="container">
        

        <div class="footer-grid">
            <!-- About -->
            <div class="footer-col">
                <div class="nav-logo img">
<a href="<?php echo e(route('home')); ?>" class="footer-logo">
                        <img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt="Logo">
                    </a>
                </div>
               
                <p class="footer-about-text">
                    <?php echo e($contact->address); ?>

                </p>
                <div class="footer-hotline-wrap">
                    <a href="tel:<?php echo e($contact->hotline); ?>"><?php echo e($contact->hotline); ?></a>
                </div>
            </div>

            <!-- Links 1 -->
            <div class="footer-col">
                <span class="footer-col-label">Useful link</span>
                <ul class="footer-links">
                    <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                    <li><a href="<?php echo e(route('contact')); ?>">Contact Us</a></li>
                    <li><a href="<?php echo e(route('services')); ?>">Services</a></li>
                    <li><a href="<?php echo e(route('services')); ?>">About Us</a></li>
                </ul>
            </div>

            <!-- Links 2 -->
            <div class="footer-col">
                <span class="footer-col-label">Contact</span>
                <ul class="footer-links">
                    <li><a href="mailto:qatareasymovers.info@gmail.com">Email:
qatareasymovers.info@gmail.com</a></li>
                    <li><a href="#">+974 5504 4134</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Social -->
            <div class="footer-col">
                <span class="footer-col-label">Connect</span>
                <div class="footer-socials">
                    <?php $__currentLoopData = $socialicons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($value->link); ?>"><i class="<?php echo e($value->icon); ?>"></i></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <!-- Bottom -->
       <div class="footer-bottom-minimal">
            
        </div>
    </div>
</footer>

<style>
/* World-Class Footer Styling */
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,600;1,300&family=Inter:wght@300;400;600&display=swap');

footer {
    background-color: #050505; /* Pure Matte Black */
    color: #ffffff;
    font-family: 'Inter', sans-serif;
    padding: 10px 0 10px;
    position: relative;
}

/* Big Brand Statement */
.footer-brand-large {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(40px, 8vw, 120px);
    font-weight: 300;
    line-height: 0.9;
    letter-spacing: -2px;
    margin-bottom: 60px;
    color: rgba(255, 255, 255, 0.9);
}

.footer-brand-large span {
    font-style: italic;
    color: #F7931E;
}

/* Grid Layout */
.footer-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr;
    gap: 40px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding-top: 60px;
}

/* Column Styling */
.footer-col-label {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.2em;
    color: #F7931E;
    font-weight: 600;
    margin-bottom: 30px;
    display: block;
}

.footer-about-text {
    font-size: 16px;
    line-height: 1.7;
    color: rgba(255, 255, 255, 0.5);
    max-width: 320px;
}

.footer-hotline-wrap {
    margin-top: 30px;
}

.footer-hotline-wrap a {
    font-size: 28px;
    font-family: 'Cormorant Garamond', serif;
    color: #fff;
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-hotline-wrap a:hover {
    color: #F7931E;
}

/* Links */
.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: block;   /* ensure vertical */
}

.footer-links li {
    display: block;   /* ekta niche arekta */
    margin-bottom: 8px;
}



.footer-links a {
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    font-size: 15px;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    display: inline-block;
}

.footer-links a:hover {
    color: #fff;
    transform: translateX(8px);
}

/* Social Icons - Minimalist */
.footer-socials {
    display: flex;
    gap: 20px;
    
    margin-top: 20px;
}

.footer-socials a {
    width: 45px;
     background:#F7931E ;
    height: 45px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    transition: all 0.3s ease;
}

.footer-socials a:hover {
    background:#F7931E ;
    color: #000;
    border-color: #fff;
    transform: rotate(15deg) scale(1.1);
}

/* Bottom Bar */
.footer-bottom-minimal {
    margin-top: 100px;
    padding-top: 30px;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    color: rgba(255, 255, 255, 0.3);
}

.footer-bottom-minimal a {
    color: rgba(255, 255, 255, 0.5);
    text-decoration: none;
}

/* Responsive */
@media (max-width: 1024px) {
    .footer-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 640px) {
    .footer-grid {
        grid-template-columns: 1fr;
    }
    .footer-brand-large {
        font-size: 50px;
    }
    .footer-bottom-minimal {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
}
</style>


<!-- Floating Action Button (RIGHT) -->
<div class="fab-wrapper">

    <!-- Call Button -->
    <a href="tel:<?php echo e($contact->phone); ?>" class="fab-btn call-btn">
        <i class="fa fa-phone"></i>
    </a>

    <!-- WhatsApp Button -->
    <a href="https://wa.me/<?php echo e(str_replace(['+', ' ', '-'], '', $contact->whatsapp)); ?>?text=Hello, I would like to inquire about..."
       target="_blank"
       class="fab-btn whatsapp-btn">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

</div>

  <style>
    .fab-actions {
    position: absolute;
    bottom: 75px;
    right: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
    opacity: 0;
    pointer-events: none;
    transform: translateY(10px);
    transition: 0.3s ease;
}

.fab-actions.show {
    opacity: 1;
    pointer-events: auto;
    transform: translateY(0);
}
    /* Floating Wrapper */
/* Floating Wrapper */
.fab-wrapper {
    position: fixed;
    bottom: 25px;
    right: 20px;
    z-index: 999;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

/* Main Small Icon */
.fab-main {
    width: 60px;
    height: 60px;
    background: #6cc090;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    transition: 0.3s ease;
}

/* Each Button */
.fab-btn {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: white;
    text-decoration: none;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    transition: 0.3s ease;
}

/* Call */
.call-btn {
    background: #28a745;
}

/* WhatsApp */
.whatsapp-btn {
    background: #25D366;
}

/* Close */
.close-btn {
    background: #dc3545;
    cursor: pointer;
}
  </style>
<script>
function toggleFab() {
    var actions = document.getElementById("fabActions");
    actions.classList.toggle("show");
}
</script>

    <!-- /. fixed sidebar -->

    <div id="custom-modal"></div>
    <div id="page-overlay"></div>
    <div id="loading">
        <div class="custom-loader"></div>
    </div>

    <script src="<?php echo e(asset('public/frontEnd/js/jquery-3.6.3.min.js')); ?>"></script>
    <script src="<?php echo e(asset('public/frontEnd/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('public/frontEnd/js/owl.carousel.min.js')); ?>"></script>
    <script src="<?php echo e(asset('public/frontEnd/js/mobile-menu.js')); ?>"></script>
    <script src="<?php echo e(asset('public/frontEnd/js/wsit-menu.js')); ?>"></script>
    <script src="<?php echo e(asset('public/frontEnd/js/mobile-menu-init.js')); ?>"></script>
    <script src="<?php echo e(asset('public/frontEnd/js/wow.min.js')); ?>"></script>
    <script>
    new WOW().init();
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <!-- feather icon -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js"></script>
    <script>
    feather.replace();
    </script>
    <script src="<?php echo e(asset('public/backEnd/')); ?>/assets/js/toastr.min.js"></script>
    <?php echo Toastr::message(); ?> <?php echo $__env->yieldPushContent('script'); ?>
    <script>
    $(".quick_view").on("click", function() {
        var id = $(this).data("id");
        $("#loading").show();
        if (id) {
            $.ajax({
                type: "GET",
                data: {
                    id: id
                },
                url: "<?php echo e(route('quickview')); ?>",
                success: function(data) {
                    if (data) {
                        $("#custom-modal").html(data);
                        $("#custom-modal").show();
                        $("#loading").hide();
                        $("#page-overlay").show();
                    }
                },
            });
        }
    });
    </script>
    <!-- quick view end -->
    <!-- cart js start -->
    <script>
    $(".addcartbutton").on("click", function() {
        var id = $(this).data("id");
        var qty = 1;
        if (id) {
            $.ajax({
                cache: "false",
                type: "GET",
                url: "<?php echo e(url('add-to-cart')); ?>/" + id + "/" + qty,
                dataType: "json",
                success: function(data) {
                    if (data) {
                        toastr.success('Success', 'Product add to cart successfully');
                        return cart_count() + mobile_cart();
                    }
                },
            });
        }
    });
    $(".cart_store").on("click", function() {
        var id = $(this).data("id");
        var qty = $(this).parent().find("input").val();
        if (id) {
            $.ajax({
                type: "GET",
                data: {
                    id: id,
                    qty: qty ? qty : 1
                },
                url: "<?php echo e(route('cart.store')); ?>",
                success: function(data) {
                    if (data) {
                        toastr.success('Success', 'Product add to cart succfully');
                        return cart_count() + mobile_cart();
                    }
                },
            });
        }
    });

    $(".cart_remove").on("click", function() {
        var id = $(this).data("id");
        if (id) {
            $.ajax({
                type: "GET",
                data: {
                    id: id
                },
                url: "<?php echo e(route('cart.remove')); ?>",
                success: function(data) {
                    if (data) {
                        $(".cartlist").html(data);
                        return cart_count() + mobile_cart() + cart_summary();
                    }
                },
            });
        }
    });

    $(".cart_increment").on("click", function() {
        var id = $(this).data("id");
        if (id) {
            $.ajax({
                type: "GET",
                data: {
                    id: id
                },
                url: "<?php echo e(route('cart.increment')); ?>",
                success: function(data) {
                    if (data) {
                        $(".cartlist").html(data);
                        return cart_count() + mobile_cart();
                    }
                },
            });
        }
    });

    $(".cart_decrement").on("click", function() {
        var id = $(this).data("id");
        if (id) {
            $.ajax({
                type: "GET",
                data: {
                    id: id
                },
                url: "<?php echo e(route('cart.decrement')); ?>",
                success: function(data) {
                    if (data) {
                        $(".cartlist").html(data);
                        return cart_count() + mobile_cart();
                    }
                },
            });
        }
    });

    function cart_count() {
        $.ajax({
            type: "GET",
            url: "<?php echo e(route('cart.count')); ?>",
            success: function(data) {
                if (data) {
                    $("#cart-qty").html(data);
                } else {
                    $("#cart-qty").empty();
                }
            },
        });
    }

    function mobile_cart() {
        $.ajax({
            type: "GET",
            url: "<?php echo e(route('mobile.cart.count')); ?>",
            success: function(data) {
                if (data) {
                    $(".mobilecart-qty").html(data);
                } else {
                    $(".mobilecart-qty").empty();
                }
            },
        });
    }

    function cart_summary() {
        $.ajax({
            type: "GET",
            url: "<?php echo e(route('shipping.charge')); ?>",
            dataType: "html",
            success: function(response) {
                $(".cart-summary").html(response);
            },
        });
    }
    </script>
    <!-- cart js end -->
    <script>
    $(".search_click").on("keyup change", function() {
        var keyword = $(".search_keyword").val();
        $.ajax({
            type: "GET",
            data: {
                keyword: keyword
            },
            url: "<?php echo e(route('livesearch')); ?>",
            success: function(products) {
                if (products) {
                    $(".search_result").html(products);
                } else {
                    $(".search_result").empty();
                }
            },
        });
    });
    $(".msearch_click").on("keyup change", function() {
        var keyword = $(".msearch_keyword").val();
        $.ajax({
            type: "GET",
            data: {
                keyword: keyword
            },
            url: "<?php echo e(route('livesearch')); ?>",
            success: function(products) {
                if (products) {
                    $("#loading").hide();
                    $(".search_result").html(products);
                } else {
                    $(".search_result").empty();
                }
            },
        });
    });
    </script>
    <!-- search js start -->
    <script></script>
    <script></script>
    <script>
    $(".district").on("change", function() {
        var id = $(this).val();
        $.ajax({
            type: "GET",
            data: {
                id: id
            },
            url: "<?php echo e(route('districts')); ?>",
            success: function(res) {
                if (res) {
                    $(".area").empty();
                    $(".area").append('<option value="">Select..</option>');
                    $.each(res, function(key, value) {
                        $(".area").append('<option value="' + key + '" >' + value +
                            "</option>");
                    });
                } else {
                    $(".area").empty();
                }
            },
        });
    });
    </script>
    <script>
    $(".toggle").on("click", function() {
        $("#page-overlay").show();
        $(".mobile-menu").addClass("active");
    });

    $("#page-overlay").on("click", function() {
        $("#page-overlay").hide();
        $(".mobile-menu").removeClass("active");
        $(".feature-products").removeClass("active");
    });

    $(".mobile-menu-close").on("click", function() {
        $("#page-overlay").hide();
        $(".mobile-menu").removeClass("active");
    });

    $(".mobile-filter-toggle").on("click", function() {
        $("#page-overlay").show();
        $(".feature-products").addClass("active");
    });
    </script>


    <script>
    var menu = new MmenuLight(document.querySelector("#menu"), "all");

    var navigator = menu.navigation({
        selectedClass: "Selected",
        slidingSubmenus: true,
        // theme: 'dark',
        title: "ক্যাটাগরি",
    });

    var drawer = menu.offcanvas({
        // position: 'left'
    });

    //  Open the menu.
    document.querySelector('a[href="#menu"]').addEventListener("click", (evnt) => {
        evnt.preventDefault();
        drawer.open();
    });
    </script>

    <script>
    // document.addEventListener("DOMContentLoaded", function () {
    //     window.addEventListener("scroll", function () {
    //         if (window.scrollY > 200) {
    //             document.getElementById("navbar_top").classList.add("fixed-top");
    //         } else {
    //             document.getElementById("navbar_top").classList.remove("fixed-top");
    //             document.body.style.paddingTop = "0";
    //         }
    //     });
    // });
    /*=== Main Menu Fixed === */
    // document.addEventListener("DOMContentLoaded", function () {
    //     window.addEventListener("scroll", function () {
    //         if (window.scrollY > 0) {
    //             document.getElementById("m_navbar_top").classList.add("fixed-top");
    //             // add padding top to show content behind navbar
    //             navbar_height = document.querySelector(".navbar").offsetHeight;
    //             document.body.style.paddingTop = navbar_height + "px";
    //         } else {
    //             document.getElementById("m_navbar_top").classList.remove("fixed-top");
    //             // remove padding top from body
    //             document.body.style.paddingTop = "0";
    //         }
    //     });
    // });
    /*=== Main Menu Fixed === */

    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $(".scrolltop:hidden").stop(true, true).fadeIn();
        } else {
            $(".scrolltop").stop(true, true).fadeOut();
        }
    });
    $(function() {
        $(".scroll").click(function() {
            $("html,body").animate({
                scrollTop: $(".gotop").offset().top
            }, "1000");
            return false;
        });
    });
    </script>
    <script>
    $(".filter_btn").click(function() {
        $(".filter_sidebar").addClass('active');
        $("body").css("overflow-y", "hidden");
    })
    $(".filter_close").click(function() {
        $(".filter_sidebar").removeClass('active');
        $("body").css("overflow-y", "auto");
    })
    </script>
    <!--search ANIMAtion end-->
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo e($gtm->code); ?>" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
</body>

</html><?php /**PATH C:\laragon\www\alhibra_commerce\resources\views/frontEnd/layouts/master.blade.php ENDPATH**/ ?>