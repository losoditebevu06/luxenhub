<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuxenHub - Interior Design & Home Transformation Services</title>
    <meta name="description" content="Transform your living spaces with LuxenHub's expert interior design services. From modern makeovers to classic renovations, we create beautiful homes that reflect your style. Click here to continue exploring our comprehensive design solutions.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        .nav-container-x7k9 {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-wrapper-m4j2 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-brand-q8w5 {
            font-size: 2rem;
            font-weight: bold;
            color: #ecf0f1;
            text-decoration: none;
        }

        .nav-menu-p3r7 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-z9x1 {
            color: #ecf0f1;
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 500;
        }

        .nav-link-z9x1:hover {
            color: #3498db;
        }

        .hero-section-b6n8 {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg') center/cover;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .hero-content-d5t3 {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-k2m9 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-subtitle-v7l4 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-h8j6 {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-weight: bold;
        }

        .cta-button-h8j6:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }

        .services-grid-f9r2 {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .service-card-a3s8 {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            border-left: 4px solid #3498db;
        }

        .service-card-a3s8:hover {
            transform: translateY(-5px);
        }

        .service-icon-w6y4 {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #3498db;
        }

        .service-title-n1q7 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .service-desc-u9i5 {
            color: #7f8c8d;
            line-height: 1.8;
        }

        .about-section-x4c6 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 0;
            margin: 4rem 0;
        }

        .about-container-j7k3 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-text-m8p1 {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about-title-r5v9 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
        }

        .history-timeline-s2d7 {
            max-width: 1000px;
            margin: 4rem auto;
            padding: 0 2rem;
        }

        .timeline-item-g4h8 {
            display: flex;
            margin-bottom: 3rem;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }

        .timeline-year-l6n2 {
            background: #34495e;
            color: white;
            padding: 2rem;
            font-size: 1.5rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 120px;
        }

        .timeline-content-t9b4 {
            padding: 2rem;
            flex: 1;
        }

        .timeline-title-e3f7 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .reviews-section-y8k5 {
            background: #ecf0f1;
            padding: 4rem 0;
        }

        .reviews-container-p7m3 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .reviews-title-q1w6 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .reviews-grid-z5x9 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .review-card-c8v2 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            position: relative;
        }

        .review-stars-i4j7 {
            color: #f39c12;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .review-text-o6l1 {
            font-style: italic;
            margin-bottom: 1.5rem;
            color: #555;
            line-height: 1.7;
        }

        .reviewer-info-a9s4 {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .reviewer-avatar-n3h6 {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(45deg, #3498db, #2980b9);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .reviewer-name-d7k8 {
            font-weight: bold;
            color: #2c3e50;
        }

        .process-section-f2r5 {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
        }

        .process-title-b9x3 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .process-steps-v4m7 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .process-step-h1q8 {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            position: relative;
        }

        .step-number-k6y2 {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .step-title-u8i3 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .gallery-section-w5t7 {
            background: #2c3e50;
            color: white;
            padding: 4rem 0;
        }

        .gallery-container-l3n9 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .gallery-title-j8p4 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
        }

        .gallery-grid-r6d1 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .gallery-item-s9f5 {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            transition: transform 0.3s ease;
        }

        .gallery-item-s9f5:hover {
            transform: scale(1.05);
        }

        .gallery-img-x2c8 {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .footer-section-m7v6 {
            background: #1a252f;
            color: #ecf0f1;
            padding: 3rem 0 1rem;
        }

        .footer-container-q4j9 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section-title-e7k2 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #3498db;
        }

        .footer-link-p8n5 {
            color: #bdc3c7;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }

        .footer-link-p8n5:hover {
            color: #3498db;
        }

        .phone-link-z1w4 {
            color: #e74c3c;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .copyright-bar-i5u7 {
            background: #16202b;
            text-align: center;
            padding: 1rem;
            margin-top: 2rem;
            color: #7f8c8d;
        }

        .modal-overlay-a6h3 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-b9k7 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal-close-x4m2 {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
        }

        .continue-btn-y3l8 {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            margin: 1rem 0;
            transition: transform 0.3s ease;
        }

        .continue-btn-y3l8:hover {
            transform: translateY(-2px);
        }

        .expertise-section-c5n1 {
            background: white;
            padding: 4rem 0;
        }

        .expertise-container-f8r4 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .expertise-title-g2j6 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .expertise-grid-h9p3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .expertise-card-k7s9 {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .expertise-icon-l4w8 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .expertise-name-m1x5 {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .nav-menu-p3r7 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-k2m9 {
                font-size: 2.5rem;
            }
            
            .about-container-j7k3 {
                grid-template-columns: 1fr;
            }
            
            .timeline-item-g4h8 {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <nav class="nav-container-x7k9">
        <div class="nav-wrapper-m4j2">
            <a href="#home" class="logo-brand-q8w5">LuxenHub</a>
            <ul class="nav-menu-p3r7">
                <li><a href="#services" class="nav-link-z9x1">Services</a></li>
                <li><a href="#about" class="nav-link-z9x1">About</a></li>
                <li><a href="#history" class="nav-link-z9x1">History</a></li>
                <li><a href="#process" class="nav-link-z9x1">Process</a></li>
                <li><a href="#expertise" class="nav-link-z9x1">Expertise</a></li>
                <li><a href="#reviews" class="nav-link-z9x1">Reviews</a></li>
                <li><a href="#gallery" class="nav-link-z9x1">Gallery</a></li>
                <li><a href="#contact" class="nav-link-z9x1">Contact</a></li>
            </ul>
        </div>
    </nav>

    <section id="home" class="hero-section-b6n8">
        <div class="hero-content-d5t3">
            <h1 class="hero-title-k2m9">Transform Your Living Space</h1>
            <p class="hero-subtitle-v7l4">Creating beautiful, functional interiors that reflect your unique style and personality</p>
            <button class="cta-button-h8j6 continue-btn-y3l8" onclick="scrollToSection('services')">Click Here to Continue</button>
        </div>
    </section>

    <section id="services" class="services-grid-f9r2">
        <div class="service-card-a3s8">
            <div class="service-icon-w6y4">🏠</div>
            <h3 class="service-title-n1q7">Residential Makeovers</h3>
            <p class="service-desc-u9i5">Complete home transformations that breathe new life into your living spaces. From concept to completion, we handle every detail of your residential renovation project with care and precision.</p>
        </div>
        
        <div class="service-card-a3s8">
            <div class="service-icon-w6y4">🏢</div>
            <h3 class="service-title-n1q7">Commercial Spaces</h3>
            <p class="service-desc-u9i5">Professional office and retail space design that enhances productivity and customer experience. We create environments that reflect your brand identity while maximizing functionality.</p>
        </div>
        
        <div class="service-card-a3s8">
            <div class="service-icon-w6y4">🎨</div>
            <h3 class="service-title-n1q7">Color Consultation</h3>
            <p class="service-desc-u9i5">Expert color selection and coordination services to create harmonious and visually appealing spaces. Our color specialists help you choose palettes that enhance mood and atmosphere.</p>
        </div>
        
        <div class="service-card-a3s8">
            <div class="service-icon-w6y4">🪑</div>
            <h3 class="service-title-n1q7">Furniture Selection</h3>
            <p class="service-desc-u9i5">Curated furniture recommendations that perfectly complement your space and lifestyle. We source pieces that combine style, comfort, and durability for long-lasting satisfaction.</p>
        </div>
        
        <div class="service-card-a3s8">
            <div class="service-icon-w6y4">💡</div>
            <h3 class="service-title-n1q7">Lighting Design</h3>
            <p class="service-desc-u9i5">Strategic lighting solutions that enhance ambiance and functionality. From natural light optimization to custom fixture selection, we illuminate your space beautifully.</p>
        </div>
        
        <div class="service-card-a3s8">
            <div class="service-icon-w6y4">📐</div>
            <h3 class="service-title-n1q7">Space Planning</h3>
            <p class="service-desc-u9i5">Intelligent layout design that maximizes your available space while maintaining flow and functionality. We create efficient arrangements that work for your lifestyle.</p>
        </div>
    </section>

    <section id="about" class="about-section-x4c6">
        <div class="about-container-j7k3">
            <div>
                <h2 class="about-title-r5v9">Our Vision</h2>
                <p class="about-text-m8p1">At LuxenHub, we believe that every space has the potential to become extraordinary. Our team of experienced designers works closely with clients to understand their vision and bring it to life through thoughtful design solutions.</p>
                <br>
                <p class="about-text-m8p1">We specialize in creating environments that are not only beautiful but also functional and sustainable. Our approach combines creativity with practicality, ensuring that every project exceeds expectations.</p>
                <br>
                <button class="continue-btn-y3l8" onclick="scrollToSection('history')">Click Here to Continue</button>
            </div>
            <div>
                <img src="https://images.pexels.com/photos/1571468/pexels-photo-1571468.jpeg" alt="Interior Design Team" style="width: 100%; border-radius: 10px;">
            </div>
        </div>
    </section>

    <section id="history" class="history-timeline-s2d7">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #2c3e50;">Our Journey</h2>
        
        <div class="timeline-item-g4h8">
            <div class="timeline-year-l6n2">2018</div>
            <div class="timeline-content-t9b4">
                <h3 class="timeline-title-e3f7">Foundation & First Steps</h3>
                <p>LuxenHub was founded with a simple mission: to make beautiful interior design accessible to everyone. Starting with a small team of passionate designers, we completed our first 25 residential projects in the greater metropolitan area.</p>
            </div>
        </div>
        
        <div class="timeline-item-g4h8">
            <div class="timeline-year-l6n2">2019</div>
            <div class="timeline-content-t9b4">
                <h3 class="timeline-title-e3f7">Expansion & Recognition</h3>
                <p>Our innovative approach to sustainable design earned us the Regional Design Excellence Award. We expanded our services to include commercial spaces and established partnerships with local furniture manufacturers and artisans.</p>
            </div>
        </div>
        
        <div class="timeline-item-g4h8">
            <div class="timeline-year-l6n2">2020</div>
            <div class="timeline-content-t9b4">
                <h3 class="timeline-title-e3f7">Digital Innovation</h3>
                <p>Adapting to changing times, we launched our virtual consultation services and 3D visualization platform. This allowed us to continue serving clients safely while providing immersive design experiences from the comfort of their homes.</p>
            </div>
        </div>
        
        <div class="timeline-item-g4h8">
            <div class="timeline-year-l6n2">2021</div>
            <div class="timeline-content-t9b4">
                <h3 class="timeline-title-e3f7">Sustainable Focus</h3>
                <p>We became certified in green building practices and launched our eco-friendly design program. Our commitment to sustainability led to partnerships with environmentally conscious suppliers and the development of our signature recycled material collection.</p>
            </div>
        </div>
        
        <div class="timeline-item-g4h8">
            <div class="timeline-year-l6n2">2023</div>
            <div class="timeline-content-t9b4">
                <h3 class="timeline-title-e3f7">Community Impact</h3>
                <p>Celebrating five years of transforming spaces, we launched our community outreach program, providing pro-bono design services to local nonprofits and community centers. We've now completed over 500 successful projects across residential and commercial sectors.</p>
            </div>
        </div>
    </section>

    <section id="process" class="process-section-f2r5">
        <h2 class="process-title-b9x3">Our Design Process</h2>
        <div class="process-steps-v4m7">
            <div class="process-step-h1q8">
                <div class="step-number-k6y2">1</div>
                <h3 class="step-title-u8i3">Initial Consultation</h3>
                <p>We begin with an in-depth discussion about your vision, lifestyle, and budget. This helps us understand your unique needs and preferences.</p>
            </div>
            
            <div class="process-step-h1q8">
                <div class="step-number-k6y2">2</div>
                <h3 class="step-title-u8i3">Space Assessment</h3>
                <p>Our team conducts a thorough evaluation of your space, taking measurements and noting architectural features and potential challenges.</p>
            </div>
            
            <div class="process-step-h1q8">
                <div class="step-number-k6y2">3</div>
                <h3 class="step-title-u8i3">Design Development</h3>
                <p>We create detailed design concepts, including floor plans, color schemes, and 3D visualizations to help you envision the final result.</p>
            </div>
            
            <div class="process-step-h1q8">
                <div class="step-number-k6y2">4</div>
                <h3 class="step-title-u8i3">Implementation</h3>
                <p>Once approved, we coordinate all aspects of the project, from sourcing materials to managing contractors, ensuring seamless execution.</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem;">
            <button class="continue-btn-y3l8" onclick="scrollToSection('expertise')">Click Here to Continue</button>
        </div>
    </section>

    <section id="expertise" class="expertise-section-c5n1">
        <div class="expertise-container-f8r4">
            <h2 class="expertise-title-g2j6">Areas of Expertise</h2>
            <div class="expertise-grid-h9p3">
                <div class="expertise-card-k7s9">
                    <div class="expertise-icon-l4w8">🛏️</div>
                    <h3 class="expertise-name-m1x5">Bedroom Design</h3>
                    <p>Creating peaceful retreats that promote rest and relaxation while reflecting personal style.</p>
                </div>
                
                <div class="expertise-card-k7s9">
                    <div class="expertise-icon-l4w8">🍽️</div>
                    <h3 class="expertise-name-m1x5">Kitchen & Dining</h3>
                    <p>Functional and beautiful spaces for cooking, dining, and entertaining family and friends.</p>
                </div>
                
                <div class="expertise-card-k7s9">
                    <div class="expertise-icon-l4w8">🛋️</div>
                    <h3 class="expertise-name-m1x5">Living Areas</h3>
                    <p>Comfortable and inviting spaces that serve as the heart of your home for daily activities.</p>
                </div>
                
                <div class="expertise-card-k7s9">
                    <div class="expertise-icon-l4w8">🚿</div>
                    <h3 class="expertise-name-m1x5">Bathroom Renovation</h3>
                    <p>Spa-like sanctuaries that combine functionality with relaxation and modern convenience.</p>
                </div>
                
                <div class="expertise-card-k7s9">
                    <div class="expertise-icon-l4w8">💼</div>
                    <h3 class="expertise-name-m1x5">Home Offices</h3>
                    <p>Productive workspaces that inspire creativity while maintaining work-life balance.</p>
                </div>
                
                <div class="expertise-card-k7s9">
                    <div class="expertise-icon-l4w8">🌿</div>
                    <h3 class="expertise-name-m1x5">Outdoor Spaces</h3>
                    <p>Extending your living area outdoors with thoughtful landscaping and furniture selection.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews-section-y8k5">
        <div class="reviews-container-p7m3">
            <h2 class="reviews-title-q1w6">What Our Clients Say</h2>
            <div class="reviews-grid-z5x9">
                <div class="review-card-c8v2">
                    <div class="review-stars-i4j7">★★★★★</div>
                    <p class="review-text-o6l1">"The team at LuxenHub completely transformed our living room. They listened to our needs and created a space that's both beautiful and functional. We couldn't be happier with the results!"</p>
                    <div class="reviewer-info-a9s4">
                        <div class="reviewer-avatar-n3h6">SM</div>
                        <div>
                            <div class="reviewer-name-d7k8">Sarah Mitchell</div>
                            <div>Homeowner, Downtown District</div>
                        </div>
                    </div>
                </div>
                
                <div class="review-card-c8v2">
                    <div class="review-stars-i4j7">★★★★★</div>
                    <p class="review-text-o6l1">"Professional, creative, and attentive to detail. LuxenHub redesigned our office space and the productivity improvement has been remarkable. Highly recommended for commercial projects."</p>
                    <div class="reviewer-info-a9s4">
                        <div class="reviewer-avatar-n3h6">MJ</div>
                        <div>
                            <div class="reviewer-name-d7k8">Michael Johnson</div>
<div>Business Owner, Tech Solutions Inc.</div>
</div>
</div>
</div>
            <div class="review-card-c8v2">
                <div class="review-stars-i4j7">★★★★★</div>
                <p class="review-text-o6l1">"From the initial consultation to the final reveal, everything was handled with utmost professionalism. Our kitchen renovation exceeded all expectations and the attention to sustainable materials was impressive."</p>
                <div class="reviewer-info-a9s4">
                    <div class="reviewer-avatar-n3h6">ER</div>
                    <div>
                        <div class="reviewer-name-d7k8">Emily Rodriguez</div>
                        <div>Homeowner, Riverside Community</div>
                    </div>
                </div>
            </div>
            
            <div class="review-card-c8v2">
                <div class="review-stars-i4j7">★★★★★</div>
                <p class="review-text-o6l1">"The virtual consultation process was seamless and the 3D visualizations helped us make confident decisions. The final result perfectly captured our vision for a modern yet cozy family home."</p>
                <div class="reviewer-info-a9s4">
                    <div class="reviewer-avatar-n3h6">DT</div>
                    <div>
                        <div class="reviewer-name-d7k8">David Thompson</div>
                        <div>Homeowner, Suburban Heights</div>
                    </div>
                </div>
            </div>
            
            <div class="review-card-c8v2">
                <div class="review-stars-i4j7">★★★★★</div>
                <p class="review-text-o6l1">"Working with LuxenHub was a dream come true. They transformed our small apartment into a spacious-feeling haven. Their space planning expertise is truly remarkable."</p>
                <div class="reviewer-info-a9s4">
                    <div class="reviewer-avatar-n3h6">AL</div>
                    <div>
                        <div class="reviewer-name-d7k8">Amanda Lee</div>
                        <div>Apartment Resident, City Center</div>
                    </div>
                </div>
            </div>
            
            <div class="review-card-c8v2">
                <div class="review-stars-i4j7">★★★★★</div>
                <p class="review-text-o6l1">"The team's commitment to eco-friendly design aligned perfectly with our values. They created a beautiful, sustainable home environment that we're proud to show off to friends and family."</p>
                <div class="reviewer-info-a9s4">
                    <div class="reviewer-avatar-n3h6">JW</div>
                    <div>
                        <div class="reviewer-name-d7k8">Jennifer Wilson</div>
                        <div>Homeowner, Green Valley</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="gallery" class="gallery-section-w5t7">
    <div class="gallery-container-l3n9">
        <h2 class="gallery-title-j8p4">Recent Projects</h2>
        <div class="gallery-grid-r6d1">
            <div class="gallery-item-s9f5">
                <img src="https://images.pexels.com/photos/1571453/pexels-photo-1571453.jpeg" alt="Modern Living Room Design" class="gallery-img-x2c8">
            </div>
            <div class="gallery-item-s9f5">
                <img src="https://images.pexels.com/photos/1643383/pexels-photo-1643383.jpeg" alt="Contemporary Kitchen" class="gallery-img-x2c8">
            </div>
            <div class="gallery-item-s9f5">
                <img src="https://images.pexels.com/photos/1571467/pexels-photo-1571467.jpeg" alt="Elegant Bedroom" class="gallery-img-x2c8">
            </div>
            <div class="gallery-item-s9f5">
                <img src="https://images.pexels.com/photos/1571463/pexels-photo-1571463.jpeg" alt="Stylish Dining Area" class="gallery-img-x2c8">
            </div>
            <div class="gallery-item-s9f5">
                <img src="https://images.pexels.com/photos/1648776/pexels-photo-1648776.jpeg" alt="Modern Bathroom" class="gallery-img-x2c8">
            </div>
            <div class="gallery-item-s9f5">
                <img src="https://images.pexels.com/photos/1571458/pexels-photo-1571458.jpeg" alt="Home Office Space" class="gallery-img-x2c8">
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem;">
            <button class="continue-btn-y3l8" onclick="scrollToSection('contact')">Click Here to Continue</button>
        </div>
    </div>
</section>

<footer id="contact" class="footer-section-m7v6">
    <div class="footer-container-q4j9">
        <div>
            <h3 class="footer-section-title-e7k2">Contact Information</h3>
            <p style="margin-bottom: 1rem;">Ready to transform your space? Get in touch with our design experts today.</p>
            <p style="margin-bottom: 0.5rem;"><strong>Phone:</strong> <a href="tel:+15551234567" class="phone-link-z1w4">+1 (555) 123-4567</a></p>
            <p style="margin-bottom: 0.5rem;"><strong>Email:</strong> <a href="mailto:info@luxenhub.com" class="footer-link-p8n5">info@luxenhub.com</a></p>
            <p style="margin-bottom: 0.5rem;"><strong>Address:</strong> 2847 Design Boulevard, Creative District, NY 10001</p>
            <p><strong>Hours:</strong> Monday - Friday: 9:00 AM - 6:00 PM</p>
        </div>
        
        <div>
            <h3 class="footer-section-title-e7k2">Our Services</h3>
            <a href="#services" class="footer-link-p8n5">Residential Design</a>
            <a href="#services" class="footer-link-p8n5">Commercial Spaces</a>
            <a href="#services" class="footer-link-p8n5">Color Consultation</a>
            <a href="#services" class="footer-link-p8n5">Furniture Selection</a>
            <a href="#services" class="footer-link-p8n5">Lighting Design</a>
            <a href="#services" class="footer-link-p8n5">Space Planning</a>
        </div>
        
        <div>
            <h3 class="footer-section-title-e7k2">Company</h3>
            <a href="#about" class="footer-link-p8n5">About Us</a>
            <a href="#history" class="footer-link-p8n5">Our History</a>
            <a href="#process" class="footer-link-p8n5">Design Process</a>
            <a href="#reviews" class="footer-link-p8n5">Client Reviews</a>
            <a href="#gallery" class="footer-link-p8n5">Portfolio</a>
            <a href="javascript:void(0)" onclick="openModal('careers')" class="footer-link-p8n5">Careers</a>
        </div>
        
        <div>
            <h3 class="footer-section-title-e7k2">Legal & Support</h3>
            <a href="javascript:void(0)" onclick="openModal('privacy')" class="footer-link-p8n5">Privacy Policy</a>
            <a href="javascript:void(0)" onclick="openModal('terms')" class="footer-link-p8n5">Terms of Service</a>
            <a href="javascript:void(0)" onclick="openModal('faq')" class="footer-link-p8n5">FAQ</a>
            <a href="javascript:void(0)" onclick="openModal('support')" class="footer-link-p8n5">Customer Support</a>
            <a href="javascript:void(0)" onclick="openModal('warranty')" class="footer-link-p8n5">Warranty Information</a>
        </div>
    </div>
    
    <div class="copyright-bar-i5u7">
        <p>© 2024 LuxenHub Interior Design. All rights reserved. | Transforming spaces, enhancing lives.</p>
    </div>
</footer>

<!-- Modal Overlay -->
<div id="modalOverlay" class="modal-overlay-a6h3">
    <div class="modal-content-b9k7">
        <span class="modal-close-x4m2" onclick="closeModal()">×</span>
        <div id="modalBody"></div>
    </div>
</div>

<script>
    function scrollToSection(sectionId) {
        document.getElementById(sectionId).scrollIntoView({
            behavior: 'smooth'
        });
    }

    function openModal(type) {
        const modal = document.getElementById('modalOverlay');
        const modalBody = document.getElementById('modalBody');
        
        let content = '';
        
        switch(type) {
            case 'privacy':
                content = `
                    <h2>Privacy Policy</h2>
                    <p><strong>Effective Date:</strong> January 1, 2024</p>
                    <h3>Information We Collect</h3>
                    <p>LuxenHub collects information you provide directly to us, such as when you create an account, request a consultation, or contact us for support. This may include your name, email address, phone number, and project details.</p>
                    <h3>How We Use Your Information</h3>
                    <p>We use the information we collect to provide, maintain, and improve our services, process transactions, send you technical notices and support messages, and communicate with you about products, services, and promotional offers.</p>
                    <h3>Information Sharing</h3>
                    <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy. We may share your information with trusted partners who assist us in operating our website and conducting our business.</p>
                    <h3>Data Security</h3>
                    <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
                    <h3>Contact Us</h3>
                    <p>If you have any questions about this Privacy Policy, please contact us at privacy@luxenhub.com or call us at (555) 123-4567.</p>
                `;
                break;
            case 'terms':
                content = `
                    <h2>Terms of Service</h2>
                    <p><strong>Effective Date:</strong> January 1, 2024</p>
                    <h3>Acceptance of Terms</h3>
                    <p>By accessing and using LuxenHub's services, you accept and agree to be bound by the terms and provision of this agreement.</p>
                    <h3>Service Description</h3>
                    <p>LuxenHub provides interior design consultation, space planning, and related services. All services are subject to availability and our professional standards.</p>
                    <h3>Client Responsibilities</h3>
                    <p>Clients are responsible for providing accurate information about their space, budget, and requirements. Clients must also ensure access to the property for consultations and implementation phases.</p>
                    <h3>Payment Terms</h3>
                    <p>Payment schedules and terms will be outlined in individual service agreements. Generally, a deposit is required to begin work, with remaining payments due according to project milestones.</p>
                    <h3>Intellectual Property</h3>
                    <p>All design concepts, plans, and materials created by LuxenHub remain our intellectual property until full payment is received. Clients receive usage rights upon completion of payment.</p>
                    <h3>Limitation of Liability</h3>
                    <p>LuxenHub's liability is limited to the amount paid for services. We are not responsible for delays caused by factors beyond our control, including but not limited to supplier delays or permit issues.</p>
                    <h3>Modification of Terms</h3>
                    <p>We reserve the right to modify these terms at any time. Changes will be effective immediately upon posting on our website.</p>
                `;
                break;
            case 'faq':
                content = `
                    <h2>Frequently Asked Questions</h2>
                    <h3>How long does a typical project take?</h3>
                    <p>Project timelines vary depending on scope and complexity. A single room makeover typically takes 4-6 weeks, while whole-home renovations can take 3-6 months. We provide detailed timelines during the consultation phase.</p>
                    <h3>Do you work within specific budgets?</h3>
                    <p>Absolutely! We work with a wide range of budgets and will discuss your financial parameters during the initial consultation to ensure our recommendations align with your investment level.</p>
                    <h3>Can I see examples of your previous work?</h3>
                    <p>Yes, please visit our gallery section above or contact us to schedule a portfolio review meeting where we can show you projects similar to what you have in mind.</p>
                    <h3>Do you handle permits and contractor coordination?</h3>
                    <p>Yes, we manage all aspects of the project including obtaining necessary permits and coordinating with trusted contractors and suppliers in our network.</p>
                    <h3>What if I'm not satisfied with the design?</h3>
                    <p>Client satisfaction is our priority. We include revision rounds in our process and work closely with you to ensure the final design meets your expectations.</p>
                    <h3>Do you offer virtual consultations?</h3>
                    <p>Yes, we offer comprehensive virtual consultation services including video calls, 3D visualizations, and digital design presentations for clients who prefer remote collaboration.</p>
                `;
                break;
            case 'support':
                content = `
                    <h2>Customer Support</h2>
                    <h3>Contact Methods</h3>
                    <p><strong>Phone Support:</strong> <a href="tel:+15551234567">(555) 123-4567</a><br>
                    Available Monday-Friday, 9:00 AM - 6:00 PM EST</p>
                    <p><strong>Email Support:</strong> support@luxenhub.com<br>
                    We respond to all emails within 24 hours during business days.</p>
                    <p><strong>Emergency Contact:</strong> For urgent project-related issues, call our emergency line at (555) 123-4568.</p>
                    <h3>What We Can Help With</h3>
                    <ul>
                        <li>Project status updates and timelines</li>
                        <li>Design questions and clarifications</li>
                        <li>Scheduling consultations and meetings</li>
                        <li>Technical support for virtual services</li>
                        <li>Billing and payment inquiries</li>
                        <li>General information about our services</li>
                    </ul>
                    <h3>Response Times</h3>
                    <p>Phone calls are answered during business hours. Email responses are provided within 24 hours. For complex technical questions, we may need up to 48 hours to provide a comprehensive response.</p>
                `;
                break;
            case 'careers':
                content = `
                    <h2>Career Opportunities</h2>
                    <h3>Join Our Team</h3>
                    <p>LuxenHub is always looking for talented, passionate individuals to join our growing team. We offer competitive compensation, professional development opportunities, and a collaborative work environment.</p>
                    <h3>Current Openings</h3>
                    <p><strong>Senior Interior Designer</strong><br>
                    Full-time position requiring 5+ years of experience in residential and commercial design. Portfolio review required.</p>
                    <p><strong>Project Coordinator</strong><br>
                    Organize and manage multiple design projects simultaneously. Strong communication and organizational skills essential.</p>
                    <p><strong>3D Visualization Specialist</strong><br>
                    Create stunning 3D renderings and virtual walkthroughs. Proficiency in industry-standard software required.</p>
                    <h3>Benefits</h3>
                    <ul>
                        <li>Competitive salary and performance bonuses</li>
                        <li>Health, dental, and vision insurance</li>
                        <li>Professional development and training opportunities</li>
                        <li>Flexible work arrangements</li>
                        <li>Employee discount on design services</li>
                    </ul>
                    <h3>How to Apply</h3>
                    <p>Send your resume, portfolio, and cover letter to careers@luxenhub.com. Please specify the position you're applying for in the subject line.</p>
                `;
                break;
            case 'warranty':
                content = `
                    <h2>Warranty Information</h2>
                    <h3>Design Services Warranty</h3>
                    <p>LuxenHub stands behind the quality of our design work. We offer a 90-day satisfaction guarantee on all design services, during which we will address any concerns or make reasonable adjustments at no additional cost.</p>
                    <h3>Installation Warranty</h3>
                    <p>All installation work performed by our certified contractors comes with a one-year warranty covering workmanship defects. This warranty does not cover normal wear and tear or damage caused by misuse.</p>
                    <h3>Product Warranties</h3>
                    <p>Furniture, fixtures, and materials are covered by their respective manufacturer warranties. We will assist in coordinating warranty claims and replacements as needed.</p>
                    <h3>What's Covered</h3>
                    <ul>
                        <li>Design revisions within the satisfaction period</li>
                        <li>Installation defects and workmanship issues</li>
                        <li>Coordination of manufacturer warranty claims</li>
                        <li>Replacement of defective materials</li>
                    </ul>
                    <h3>What's Not Covered</h3>
                    <ul>
                        <li>Normal wear and tear</li>
                        <li>Damage caused by accidents or misuse</li>
                        <li>Changes in client preferences after project completion</li>
                        <li>Issues arising from client-supplied materials</li>
                    </ul>
                    <h3>Warranty Claims</h3>
                    <p>To file a warranty claim, contact us at warranty@luxenhub.com or call (555) 123-4567. Please provide photos and a detailed description of the issue.</p>
                `;
                break;
        }
        
        modalBody.innerHTML = content;
        modal.style.display = 'block';
    }

    function closeModal() {
        document.getElementById('modalOverlay').style.display = 'none';
    }

    // Close modal when clicking outside of it
    window.onclick = function(event) {
        const modal = document.getElementById('modalOverlay');
        if (event.target === modal) {
            closeModal();
        }
    }

    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    // Add some interactive elements
    document.addEventListener('DOMContentLoaded', function() {
        // Add hover effects to service cards
        const serviceCards = document.querySelectorAll('.service-card-a3s8');
        serviceCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Add click tracking for continue buttons
        const continueButtons = document.querySelectorAll('.continue-btn-y3l8');
        continueButtons.forEach(button => {
            button.addEventListener('click', function() {
                // This would typically send analytics data
                console.log('Continue button clicked');
            });
        });
    });
</script>
</body> 
</html>
