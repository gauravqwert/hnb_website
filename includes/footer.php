<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="footer-brand">
                    <img src="./assets/images/logo.png" alt="H&B Education Logo" style="width: 100%; height: 100px;">
                </div>
                <p class="mt-3">Securing Your Dream With Complete Development. We provide industry-ready training with 100% placement assistance.</p>
                <div class="footer-contact">
                    <p><i class="fas fa-phone-alt"></i> +91 97370 40893</p>
                    <p><i class="fas fa-envelope"></i> hr@hnbinfo.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> 302, Kailash Sagar Complex, Above SBI Bank, Nr.GH-5 Circle, Sector 17-22 Road, Gandhinagar</p>
                </div>
                <div class="footer-social">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6 mb-4">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                    <li><a href="courses.php"><i class="fas fa-chevron-right"></i> Courses</a></li>
                    <li><a href="trainers.php"><i class="fas fa-chevron-right"></i> Trainers</a></li>
                    <li><a href="reviews.php"><i class="fas fa-chevron-right"></i> Reviews</a></li>
                    <li><a href="placement.php"><i class="fas fa-chevron-right"></i> Placement</a></li>
                </ul>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Our Branches</h5>
                <ul>
                    <li><i class="fas fa-map-pin text-primary"></i> Maninagar</li>
                    <li><i class="fas fa-map-pin text-primary"></i> Gandhinagar</li>
                    <li><i class="fas fa-map-pin text-primary"></i> Bopal</li>
                    <li><i class="fas fa-map-pin text-primary"></i> Nikol</li>
                    <li><i class="fas fa-map-pin text-primary"></i> Kudsan</li>
                    <li><i class="fas fa-map-pin text-primary"></i> Mehsana</li>
                    <li><i class="fas fa-map-pin text-primary"></i> Gurukul</li>
                </ul>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Newsletter</h5>
                <p>Subscribe to get updates on new courses and offers.</p>
                <div class="footer-newsletter">
                    <form id="newsletterForm" method="POST">
                        <div class="newsletter-input">
                            <input type="email" placeholder="Your Email Address" required>
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </form>
                </div>
                <div class="mt-4">
                    <h5>Working Hours</h5>
                    <p><i class="fas fa-clock"></i> Mon-Sat: 9:00 AM - 7:00 PM</p>
                    <p><i class="fas fa-calendar-alt"></i> Sunday: 9:00 AM  - 04:00 PM</p>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 2026 H&B Computer Education. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>Designed with <i class="fas fa-heart text-danger"></i> by H&B Team</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if(window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Initialize Swipers if elements exist
    const heroSlider = document.querySelector('.hero-slider');
    if(heroSlider) {
        new Swiper('.hero-slider', {
            loop: true,
            autoplay: { delay: 5000 },
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }
        });
    }
    
    const testimonialSlider = document.querySelector('.testimonial-swiper');
    if(testimonialSlider) {
        new Swiper('.testimonial-swiper', {
            loop: true,
            autoplay: { delay: 4000 },
            slidesPerView: 1,
            spaceBetween: 30,
            pagination: { el: '.swiper-pagination', clickable: true },
            breakpoints: { 768: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
        });
    }
    
    // Counter animation
    const counters = document.querySelectorAll('.stat-number');
    if(counters.length > 0) {
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            let count = 0;
            const increment = target / 100;
            const updateCount = () => {
                if(count < target) {
                    count += increment;
                    counter.innerText = Math.ceil(count);
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });
    }
    
    // Newsletter form submission
    const newsletterForm = document.getElementById('newsletterForm');
    if(newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            if(email) {
                alert('Thank you for subscribing!');
                this.reset();
            }
        });
    }
</script>
</body>
</html>