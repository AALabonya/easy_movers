
<?php $__env->startSection('title', 'About Us'); ?>
<?php $__env->startSection('content'); ?>

<?php $__env->startSection('content'); ?>


<style>
    /* --- Global Variables & Base --- */
:root {
    --moving-orange: #F7931E;
    --moving-dark: #071A21;
    --moving-slate: #0f172a;
    --moving-text: #64748b;
}

.moving-section {
    padding: 100px 0;
    font-family: 'Inter', sans-serif;
    overflow: hidden;
}

.moving-container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
}

.moving-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: start;
}

/* --- Typography --- */
.moving-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--moving-orange);
    font-weight: 700;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 16px;
}

.moving-title {
    font-size: 48px;
    font-weight: 800;
    line-height: 1.1;
    color: var(--moving-slate);
    margin-bottom: 24px;
}

.moving-title span {
    color: var(--moving-orange);
}

.moving-desc {
    color: var(--moving-text);
    line-height: 1.7;
    font-size: 16px;
    margin-bottom: 40px;
}

/* --- Section 1: About Us --- */
.about-image-main {
    width: 100%;
    border-radius: 40px;
    box-shadow: 0 30px 60px rgba(0,0,0,0.1);
}

.about-quote {
    margin-top: 40px;
    padding-left: 20px;
    border-left: 4px solid var(--moving-orange);
}

.about-quote p {
    font-size: 20px;
    font-style: italic;
    font-weight: 500;
    color: var(--moving-slate);
    line-height: 1.5;
}

.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 40px;
}

.stat-item h3 {
    font-size: 36px;
    font-weight: 800;
    color: var(--moving-slate);
}

.stat-item h3 span {
    color: var(--moving-orange);
}

.btn-orange {
    background: var(--moving-orange);
    color: white;
    padding: 18px 35px;
    border-radius: 16px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 15px 30px rgba(247, 147, 30, 0.2);
    transition: 0.3s;
}

.btn-orange:hover {
    background: #e67e00;
    transform: translateY(-3px);
}

/* --- Section 2: Dark Mission --- */
.section-dark {
    background: #083c43;
    color: white;
}

.section-dark .moving-title { color: white; }
.section-dark .moving-desc { color: #94a3b8; }

.mission-images {
    display: flex;
    gap: 24px;
    align-items: flex-end;
}

.mission-img-left { width: 50%; }
.mission-img-right { width: 50%; }

.mission-img-left img { border-radius: 30px; margin-bottom: 24px; width: 100%; }
.mission-img-right img { border-radius: 30px; width: 100%; }

.mission-badge {
    background: var(--moving-orange);
    padding: 30px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 18px;
}

.mission-item {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
}

.mission-icon {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--moving-orange);
    flex-shrink: 0;
}

/* --- Section 3: Excellence Collage --- */
.section-light { background: #f8fafc; }

.excellence-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.excellence-item {
    background: white;
    padding: 24px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.02);
    border: 1px solid #f1f5f9;
}

.check-icon {
    width: 48px;
    height: 48px;
    background: #fff7ed;
    color: var(--moving-orange);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.collage-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    position: relative;
}

.collage-img {
    border-radius: 30px;
    width: 100%;
    object-fit: cover;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.floating-truck-badge {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 100px;
    height: 100px;
    background: var(--moving-dark);
    border: 5px solid white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--moving-orange);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

/* --- Responsive --- */
@media (max-width: 992px) {
    .moving-grid { grid-template-columns: 1fr; gap: 40px; }
    .moving-title { font-size: 36px; }
    .mission-images { flex-direction: column; }
    .mission-img-left, .mission-img-right { width: 100%; }
}
</style>
<!-- SECTION 1: ABOUT US -->
<section class="moving-section">
    <div class="moving-container">
        <div class="moving-grid">
            <!-- Left -->
            <div>
                <img src="<?php echo e(asset('public/frontEnd/images/about.jpg')); ?>" class="about-image-main" alt="About Us">
                <div class="about-quote">
                    <p>"Moving isn't just about transporting items, it's about embracing change and starting fresh. We're dedicated to ensuring your journey is seamless."</p>
                    <div style="margin-top: 20px;">
                        <strong style="display: block; color: #0f172a;">Savannah Nguyen</strong>
                        <small style="color: #64748b; text-transform: uppercase; letter-spacing: 1px;">CEO Website</small>
                    </div>
                </div>
            </div>
            <!-- Right -->
            <div>
                <div class="moving-label"><i class="fas fa-truck"></i> About Us</div>
                <h2 class="moving-title">Setting new standards in the <span>moving industry</span></h2>
                <p class="moving-desc">Redefining the moving experience with unmatched professionalism, reliability, and care. We combine innovative solutions to set new benchmarks.</p>
                
                <div class="stats-grid">
                    <div class="stat-item">
                        <h3>92<span>%</span></h3>
                        <p>Our customer satisfaction rate stands at impressive</p>
                    </div>
                    <div class="stat-item">
                        <h3>1082<span>+</span></h3>
                        <p>Helping families and businesses to their new destinations</p>
                    </div>
                </div>
                
                <a href="#" class="btn-orange">More About Us <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 2: OUR APPROACH (DARK) -->
<section class="moving-section section-dark">
    <div class="moving-container">
        <div class="moving-grid">
            <!-- Left -->
            <div class="mission-images">
                <div class="mission-img-left">
                    <img src="<?php echo e(asset('public/frontEnd/images/about2.jpg')); ?>" alt="Mission">
                    <div class="mission-badge">Trusted By 3500+ Clients For Reliable Moves.</div>
                </div>
                <div class="mission-img-right">
                    <img src="<?php echo e(asset('public/frontEnd/images/about3.jpg')); ?>" alt="Mission">
                </div>
            </div>
            <!-- Right -->
            <div>
                <div class="moving-label"><i class="fas fa-bullseye"></i> Our Approach</div>
                <h2 class="moving-title">Discover the heart of <span>our mission</span></h2>
                <p class="moving-desc">Our mission is rooted in providing seamless, stress-free moving experiences tailored to your unique needs.</p>
                
                <div class="mission-item">
                    <div class="mission-icon"><i class="fas fa-crosshairs fa-lg"></i></div>
                    <div>
                        <h4 style="font-size: 20px; margin-bottom: 8px;">Our Mission</h4>
                        <p style="color: #94a3b8; font-size: 14px;">Providing hassle-free, customized moving services with a focus on care.</p>
                    </div>
                </div>
                <div class="mission-item">
                    <div class="mission-icon"><i class="fas fa-users fa-lg"></i></div>
                    <div>
                        <h4 style="font-size: 20px; margin-bottom: 8px;">Our Vision</h4>
                        <p style="color: #94a3b8; font-size: 14px;">Redefining the experience by prioritizing customer satisfaction.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3: EXCELLENCE (LIGHT) -->
<section class="moving-section section-light">
    <div class="moving-container">
        <div class="moving-grid">
            <!-- Left -->
            <div>
                <div class="moving-label"><i class="fas fa-award"></i> Who We Are</div>
                <h2 class="moving-title">Redefining Relocation <span>Excellence</span></h2>
                <p class="moving-desc">We specialize in delivering seamless moving solutions, tailored to meet your needs and designed to exceed expectations.</p>
                
                <div class="excellence-list">
                    <div class="excellence-item">
                        <div class="check-icon"><i class="fas fa-check"></i></div>
                        <p style="font-weight: 600;">We simplify your move with seamless, efficient services.</p>
                    </div>
                    <div class="excellence-item">
                        <div class="check-icon"><i class="fas fa-check"></i></div>
                        <p style="font-weight: 600;">From careful packing to secure delivery, we handle all needs.</p>
                    </div>
                </div>
            </div>
            <!-- Right -->
            <div class="collage-grid">
                <div style="padding-top: 40px;">
                    <img src="<?php echo e(asset('public/frontEnd/images/about7.jpg')); ?>" class="collage-img" style="height: 300px; margin-bottom: 20px;">
                    <img src="<?php echo e(asset('public/frontEnd/images/about5.jpg')); ?>" class="collage-img" style="height: 400px;">
                </div>
                <div>
                    <img src="<?php echo e(asset('public/frontEnd/images/moving-5.jpg')); ?>" class="collage-img" style="height: 400px; margin-bottom: 20px;">
                    <img src="<?php echo e(asset('public/frontEnd/images/about6.jpg')); ?>" class="collage-img" style="height: 300px;">
                </div>
                <div class="floating-truck-badge">
                    <i class="fas fa-truck fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontEnd.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\alhibra_commerce\resources\views/frontEnd/layouts/pages/about.blade.php ENDPATH**/ ?>