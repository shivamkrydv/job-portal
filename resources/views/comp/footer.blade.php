<footer class="footer-main">
    <div class="container">
        <div class="row">
            <!-- Brand & About -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="footer-brand">
                    <h5 class="footer-logo">
                        <i class="ri-briefcase-4-line"></i> JobPortal
                    </h5>
                    <p class="footer-description">
                        Connecting talented professionals with the best companies worldwide. Your next career move starts here.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-icon-link text-decoration-none">
                            <i class="ri-facebook-fill"></i>
                        </a>
                        <a href="#" class="social-icon-link text-decoration-none">
                            <i class="ri-twitter-x-fill"></i>
                        </a>
                        <a href="#" class="social-icon-link text-decoration-none">
                            <i class="ri-linkedin-fill"></i>
                        </a>
                        <a href="#" class="social-icon-link text-decoration-none">
                            <i class="ri-instagram-line"></i>
                        </a>
                    </div>
                </div>

                <!-- Newsletter Box -->
                
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="footer-heading">Quick Links</h6>
                <ul class="footer-links">
                    <li>
                        <a href="{{ route('jobs.index') }}" class="footer-link">
                            <i class="ri-arrow-right-s-line"></i> Browse Jobs
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('company.index') }}" class="footer-link">
                            <i class="ri-arrow-right-s-line"></i> Companies
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('jobs.create') }}" class="footer-link">
                            <i class="ri-arrow-right-s-line"></i> Post a Job
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard') }}" class="footer-link">
                            <i class="ri-arrow-right-s-line"></i> Dashboard
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Support -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="footer-heading">Support</h6>
                <ul class="footer-links">
                    <li>
                        <a href="{{ route('about.portal') }}" class="footer-link">
                            <i class="ri-arrow-right-s-line"></i> About Us
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-link">
                            <i class="ri-arrow-right-s-line"></i> Terms of Service
                        </a>
                    </li>
                    <li>
                        <a href="#" class="footer-link">
                            <i class="ri-arrow-right-s-line"></i> Privacy Policy
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="footer-link">
                            <i class="ri-arrow-right-s-line"></i> Contact Us
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h6 class="footer-heading">Contact</h6>
                <div class="contact-item">
                    <i class="ri-map-pin-line"></i>
                    <span>123 Tech Park, Bangalore, India</span>
                </div>
                <div class="contact-item">
                    <i class="ri-mail-line"></i>
                    <span>info@jobportal.com</span>
                </div>
                <div class="contact-item">
                    <i class="ri-phone-line"></i>
                    <span>+91 98765 43210</span>
                </div>
                <div class="contact-item">
                    <i class="ri-time-line"></i>
                    <span>Mon - Fri: 9:00 AM - 6:00 PM</span>
                </div>
            </div>
        </div>

        <hr class="footer-divider">

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="footer-copyright">
                        &copy; {{ date('Y') }} JobPortal. All rights reserved. 
                        Designed with <span class="heart-icon">❤️</span> for Developers.
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>