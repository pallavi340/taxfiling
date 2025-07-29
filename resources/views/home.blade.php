@extends('parent')
@section('title', 'Home')
   

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="particles" id="particles-js"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content" data-aos="fade-right" data-aos-duration="1000">
                    <h1 class="hero-title">Professional Tax Solutions <span class="text-warning">Made Simple</span></h1>
                    <p class="hero-subtitle">Streamline your tax filing process with our expert services and cutting-edge technology built on taxation.</p>
                    <div>
                        <a href="" class="btn btn-primary me-3">Make Appoinmen t</a>
                        <a href="#contact" class="btn btn-outline-light">Partner with Us</a>
                    </div>
                    <div class="d-flex align-items-center mt-4">
                        <div class="d-flex">
                            <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Client" class="rounded-circle border border-3 border-white" width="40">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Client" class="rounded-circle border border-3 border-white ms-n2" width="40">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Client" class="rounded-circle border border-3 border-white ms-n2" width="40">
                        </div>
                        <div class="ms-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-star text-warning me-1"></i>
                                <i class="fas fa-star text-warning me-1"></i>
                                <i class="fas fa-star text-warning me-1"></i>
                                <i class="fas fa-star text-warning me-1"></i>
                                <i class="fas fa-star text-warning me-1"></i>
                            </div>
                            <small class="text-white-50">Trusted by 1000+ clients</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block" data-aos="fade-left" data-aos-duration="1000">
                    <img src="https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Tax Illustration" class="img-fluid animate-float">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5" id="services">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Our <span class="text-primary">Services</span></h2>
                <p class="lead">Comprehensive tax solutions tailored to your needs</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <h3>Tax Preparation</h3>
                        <p>Professional tax preparation services for individuals and businesses, ensuring maximum deductions and compliance with all regulations.</p>
                        <a href="#" class="text-primary text-decoration-none mt-3 d-inline-block">Learn more <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Tax Planning</h3>
                        <p>Strategic tax planning to minimize your tax liability and maximize your financial growth throughout the year with our expert advisors.</p>
                        <a href="#" class="text-primary text-decoration-none mt-3 d-inline-block">Learn more <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <h3>Audit Support</h3>
                        <p>Expert representation and support if you're facing an IRS audit or tax-related legal issues with our experienced team.</p>
                        <a href="#" class="text-primary text-decoration-none mt-3 d-inline-block">Learn more <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h3>Business Tax</h3>
                        <p>Comprehensive tax solutions for businesses of all sizes, from startups to corporations, ensuring compliance and optimization.</p>
                        <a href="#" class="text-primary text-decoration-none mt-3 d-inline-block">Learn more <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-retweet"></i>
                        </div>
                        <h3>Tax Resolution</h3>
                        <p>Help with tax debt resolution, penalty abatement, and installment agreements to get you back on track with the IRS.</p>
                        <a href="#" class="text-primary text-decoration-none mt-3 d-inline-block">Learn more <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <h3>Cloud Accounting</h3>
                        <p>Modern cloud-based accounting solutions integrated with our tax services for seamless financial management.</p>
                        <a href="#" class="text-primary text-decoration-none mt-3 d-inline-block">Learn more <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-container">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-5 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item">
                        <div class="stat-number counter" data-count="1500">0</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-5 mb-md-0" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <div class="stat-number counter" data-count="24">0</div>
                        <div class="stat-label">Experts Team</div>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <div class="stat-number counter" data-count="98">0</div>
                        <div class="stat-label">Success Rate</div>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-item">
                        <div class="stat-number counter" data-count="500">0</div>
                        <div class="stat-label">Cases Solved</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 info-cards-section">
        <div class="container">
            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-3 col-6">
                    <div class="image-card animate__animated" data-animation="fadeInUp">
                        <div class="card-image" style="background-image: url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');">
                            <div class="image-overlay" style="background-color: rgba(26, 115, 232, 0.85);"></div>
                        </div>
                        <div class="card-content">
                            <div class="card-icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <h6>Requirements</h6>
                            <small>For Registration</small>
                            <div class="hover-content">
                                <p>Everything you need to register your business</p>
                                <a href="#" class="btn-explore">Explore <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-3 col-6">
                    <div class="image-card animate__animated" data-animation="fadeInUp" data-animation-delay="0.1s">
                        <div class="card-image" style="background-image: url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');">
                            <div class="image-overlay" style="background-color: rgba(22, 163, 74, 0.85);"></div>
                        </div>
                        <div class="card-content">
                            <div class="card-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h6>Mandatory</h6>
                            <small>Compliances</small>
                            <div class="hover-content">
                                <p>Essential filings for your business compliance</p>
                                <a href="#" class="btn-explore">Explore <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-3 col-6">
                    <div class="image-card animate__animated" data-animation="fadeInUp" data-animation-delay="0.2s">
                        <div class="card-image" style="background-image: url('https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');">
                            <div class="image-overlay" style="background-color: rgba(220, 38, 38, 0.85);"></div>
                        </div>
                        <div class="card-content">
                            <div class="card-icon">
                                <i class="fas fa-file-upload"></i>
                            </div>
                            <h6>Documents</h6>
                            <small>Required</small>
                            <div class="hover-content">
                                <p>Complete checklist of required documents</p>
                                <a href="#" class="btn-explore">Explore <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-3 col-6">
                    <div class="image-card animate__animated" data-animation="fadeInUp" data-animation-delay="0.3s">
                        <div class="card-image" style="background-image: url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');">
                            <div class="image-overlay" style="background-color: rgba(234, 88, 12, 0.85);"></div>
                        </div>
                        <div class="card-content">
                            <div class="card-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h6>Time & Cost</h6>
                            <small>For Incorporation</small>
                            <div class="hover-content">
                                <p>Transparent pricing and timeline</p>
                                <a href="#" class="btn-explore">Explore <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Image Cards Styling */
        .info-cards-section {
            background-color: #f8fafc;
            position: relative;
            overflow: hidden;
        }

        .image-card {
            height: 280px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .image-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .card-image {
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            position: relative;
            transition: transform 0.8s ease;
        }

        .image-card:hover .card-image {
            transform: scale(1.1);
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            mix-blend-mode: multiply;
            transition: all 0.5s ease;
        }

        .image-card:hover .image-overlay {
            opacity: 0.9;
        }

        .card-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 20px;
            text-align: center;
            z-index: 2;
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .image-card:hover .card-icon {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .image-card h6 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 5px;
            transition: all 0.3s ease;
        }

        .image-card small {
            font-size: 0.85rem;
            opacity: 0.9;
            display: block;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .hover-content {
            position: absolute;
            bottom: -50px;
            left: 0;
            width: 100%;
            padding: 20px;
            opacity: 0;
            transition: all 0.5s ease;
        }

        .image-card:hover .hover-content {
            bottom: 20px;
            opacity: 1;
        }

        .image-card:hover h6,
        .image-card:hover small {
            transform: translateY(-20px);
        }

        .hover-content p {
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .btn-explore {
            color: white;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            padding-bottom: 3px;
            transition: all 0.3s ease;
        }

        .btn-explore:hover {
            border-bottom-color: white;
        }

        .btn-explore i {
            margin-left: 5px;
            transition: transform 0.3s ease;
        }

        .btn-explore:hover i {
            transform: translateX(3px);
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .image-card {
                height: 220px;
            }

            .card-content {
                padding: 15px;
            }

            .card-icon {
                width: 50px;
                height: 50px;
                font-size: 1.25rem;
            }

            .image-card h6 {
                font-size: 1.1rem;
            }
        }
    </style>

    <script>
        // Animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.image-card');

            const animateCards = function() {
                cards.forEach(card => {
                    const cardPosition = card.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;

                    if (cardPosition < windowHeight - 100) {
                        const animation = card.getAttribute('data-animation');
                        const delay = card.getAttribute('data-animation-delay') || '0s';

                        card.style.animationDelay = delay;
                        card.classList.add('animate__' + animation);
                    }
                });
            };

            // Run once on load
            animateCards();

            // Run on scroll
            window.addEventListener('scroll', animateCards);
        });
    </script>

    <!-- About Section -->
    <section class="about-section" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="About Us" class="img-fluid rounded shadow-lg">
                        <div class="position-absolute bottom-0 start-0 bg-primary text-white p-3 m-3 rounded shadow" data-aos="fade-up" data-aos-delay="300">
                            <h4 class="mb-0">12+ Years</h4>
                            <p class="mb-0">Of Experience</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h2 class="section-title">About <span class="text-primary">TaxFilingHub</span></h2>
                    <p>TaxFilingHub is a modern tax solution provider built on Laravel 12, offering secure and efficient tax services through our cutting-edge web platform. Our system leverages the latest web technologies to provide a seamless user experience.</p>
                    <p>Our team of certified tax professionals combines years of experience with innovative technology to deliver accurate and timely tax services. We stay ahead of the curve with continuous updates to our platform.</p>
                    <div class="mt-4">
                        <div class="d-flex align-items-center mb-3" data-aos="fade-up" data-aos-delay="100">
                            <div class="bg-primary text-white rounded-circle p-2 me-3">
                                <i class="fas fa-check"></i>
                            </div>
                            <span>Laravel 12 powered secure platform with real-time processing</span>
                        </div>
                        <div class="d-flex align-items-center mb-3" data-aos="fade-up" data-aos-delay="200">
                            <div class="bg-primary text-white rounded-circle p-2 me-3">
                                <i class="fas fa-check"></i>
                            </div>
                            <span>AI-enhanced tax calculation engine for maximum accuracy</span>
                        </div>
                        <div class="d-flex align-items-center mb-3" data-aos="fade-up" data-aos-delay="300">
                            <div class="bg-primary text-white rounded-circle p-2 me-3">
                                <i class="fas fa-check"></i>
                            </div>
                            <span>Automated document processing with machine learning</span>
                        </div>
                        <div class="d-flex align-items-center" data-aos="fade-up" data-aos-delay="400">
                            <div class="bg-primary text-white rounded-circle p-2 me-3">
                                <i class="fas fa-check"></i>
                            </div>
                            <span>Military-grade encryption for all your financial data</span>
                        </div>
                    </div>
                    <div class="mt-4" data-aos="fade-up" data-aos-delay="500">
                        <a href="#" class="btn btn-primary me-2">Learn More</a>
                        <a href="#contact" class="btn btn-outline-primary">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="testimonial-section" id="testimonials">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">What Our <span class="text-primary">Clients Say</span></h2>
                <p class="lead">Trusted by businesses and individuals nationwide</p>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="owl-carousel owl-theme">
                        <div class="item" data-aos="fade-up" data-aos-delay="100">
                            <div class="testimonial-card">
                                <p class="testimonial-text">TaxFilingHub saved me thousands on my tax bill with their expert planning. Their Laravel platform made document submission so easy and secure. Highly recommend their services!</p>
                                <div class="testimonial-author">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah Johnson">
                                    <div class="author-info">
                                        <h5>Sarah Johnson</h5>
                                        <p>Small Business Owner</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item" data-aos="fade-up" data-aos-delay="200">
                            <div class="testimonial-card">
                                <p class="testimonial-text">As a freelancer, taxes were always stressful. TaxFilingHub simplified everything and found deductions I didn't know existed. Their online portal is incredibly user-friendly.</p>
                                <div class="testimonial-author">
                                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Michael Chen">
                                    <div class="author-info">
                                        <h5>Michael Chen</h5>
                                        <p>Freelance Designer</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item" data-aos="fade-up" data-aos-delay="300">
                            <div class="testimonial-card">
                                <p class="testimonial-text">When I got audited, I panicked. TaxFilingHub handled everything professionally and resolved the issue quickly. Their expertise gave me peace of mind during a stressful time.</p>
                                <div class="testimonial-author">
                                    <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emily Rodriguez">
                                    <div class="author-info">
                                        <h5>Emily Rodriguez</h5>
                                        <p>Marketing Director</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item" data-aos="fade-up" data-aos-delay="400">
                            <div class="testimonial-card">
                                <p class="testimonial-text">The tax planning session was worth every penny. They projected my tax liability for the next 3 years and set up strategies to minimize it. The Laravel dashboard makes tracking everything simple.</p>
                                <div class="testimonial-author">
                                    <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="David Wilson">
                                    <div class="author-info">
                                        <h5>David Wilson</h5>
                                        <p>Real Estate Investor</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="contact-form hover-3d" data-aos="zoom-in">
                        <div class="row">
                            <div class="col-lg-6">
                                <h2 class="mb-4">Get In Touch</h2>
                                <p class="mb-4">Have questions about our services or need tax advice? Fill out the form and our experts will get back to you within 24 hours.</p>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary text-white rounded-circle p-2 me-3">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Call Us</h5>
                                        <p class="mb-0">(123) 456-7890</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary text-white rounded-circle p-2 me-3">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Email Us</h5>
                                        <p class="mb-0">info@taxfilinghub.com</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle p-2 me-3">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Visit Us</h5>
                                        <p class="mb-0">123 Tax Street, Financial City</p>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <h5>Follow Us</h5>
                                    <div class="social-icons">
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <form action="" method="POST" class="mt-4 mt-lg-0">
                                    @csrf
                                    <div class="floating-label">
                                        <input type="text" name="name" id="name" class="form-control" placeholder=" " required>
                                        <label for="name">Your Name</label>
                                    </div>
                                    <div class="floating-label">
                                        <input type="email" name="email" id="email" class="form-control" placeholder=" " required>
                                        <label for="email">Your Email</label>
                                    </div>
                                    <div class="floating-label">
                                        <input type="tel" name="phone" id="phone" class="form-control" placeholder=" ">
                                        <label for="phone">Phone Number</label>
                                    </div>
                                    <div class="floating-label">
                                        <select name="service" id="service" class="form-control" required>
                                            <option value="" disabled selected></option>
                                            <option value="Tax Preparation">Tax Preparation</option>
                                            <option value="Tax Planning">Tax Planning</option>
                                            <option value="Audit Support">Audit Support</option>
                                            <option value="Business Tax">Business Tax</option>
                                            <option value="Other">Other</option>
                                        </select>
                                        <label for="service">Service Needed</label>
                                    </div>
                                    <div class="floating-label">
                                        <textarea name="message" id="message" class="form-control" placeholder=" "></textarea>
                                        <label for="message">Your Message</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 py-3">
                                        <span class="submit-text">Send Message</span>
                                        <span class="loading d-none">
                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            Sending...
                                        </span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

 

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top"><i class="fas fa-arrow-up"></i></a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS (Animate On Scroll) -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Owl Carousel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Back to top button
        const backToTopButton = document.querySelector('.back-to-top');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTopButton.classList.add('active');
            } else {
                backToTopButton.classList.remove('active');
            }
        });

        backToTopButton.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 70,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Counter animation
        const counters = document.querySelectorAll('.counter');
        const speed = 200;

        function animateCounters() {
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-count');
                const count = +counter.innerText;
                const increment = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(animateCounters, 1);
                } else {
                    counter.innerText = target;
                }
            });
        }

        // Start counters when they come into view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.5
        });

        counters.forEach(counter => {
            observer.observe(counter);
        });

        // Testimonial carousel
        $(document).ready(function() {
            $(".owl-carousel").owlCarousel({
                items: 1,
                loop: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                margin: 30,
                responsive: {
                    768: {
                        items: 2
                    },
                    992: {
                        items: 3
                    }
                }
            });
        });

        // Form submission animation
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const button = this.querySelector('button[type="submit"]');
                if (button) {
                    const submitText = button.querySelector('.submit-text');
                    const loading = button.querySelector('.loading');

                    if (submitText) submitText.classList.add('d-none');
                    if (loading) loading.classList.remove('d-none');
                }
            });
        });

        // Create particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles-js');
            if (!particlesContainer) return;

            const particleCount = 30;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');

                // Random size between 2px and 6px
                const size = Math.random() * 4 + 2;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;

                // Random position
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.bottom = `-${size}px`;

                // Random animation duration between 10s and 20s
                const duration = Math.random() * 10 + 10;
                particle.style.animationDuration = `${duration}s`;

                // Random delay
                particle.style.animationDelay = `${Math.random() * 5}s`;

                particlesContainer.appendChild(particle);
            }
        }

        // Initialize particles when DOM is loaded
        document.addEventListener('DOMContentLoaded', createParticles);
    </script>
