<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @include('partials.head')

        <style>
            .hero {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('{{ asset('images/editorial/savanna-sunset.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 20px 15px;
            position: relative;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 150px;
            background: linear-gradient(to top, var(--beige-bg), transparent);
            pointer-events: none;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 2px 4px 10px rgba(0,0,0,0.5);
        }

        .hero p {
            font-size: 1.25rem;
            max-width: 800px;
            margin-bottom: 30px;
            font-weight: 600;
            color: #fff;
            text-shadow: 1px 2px 5px rgba(0,0,0,0.5);
        }

        .nav-top {
            position: absolute;
            top: 0;
            width: 100%;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
        }

        .logo-img {
            height: 60px;
            width: auto;
        }

        .auth-nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 700;
            padding: 8px 20px;
            border-radius: 25px;
            transition: all 0.3s;
        }

        .btn-login {
            border: 2px solid white;
        }

        .btn-login:hover {
            background: white;
            color: var(--primary-earth);
        }

        .btn-register {
            background: var(--primary-earth);
            border: 2px solid var(--primary-earth);
        }

        .btn-register:hover {
            background: var(--dark-earth);
            border-color: var(--dark-earth);
        }

        .section-title {
            text-align: center;
            margin: 60px 0 40px;
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--dark-earth);
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--primary-earth);
            margin: 10px auto;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            padding: 0 30px 60px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .service-card:hover {
            transform: translateY(-10px);
        }

        .service-image {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .service-content {
            padding: 25px;
        }

        .service-content h3 {
            margin-top: 0;
            color: var(--primary-earth);
            font-weight: 800;
        }

        .destination-card-home {
            height: 400px;
            transition: all 0.5s ease;
            cursor: pointer;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
        }

        .destination-card-home:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(139, 69, 19, 0.2) !important;
        }

        .destination-card-home img {
            transition: all 0.5s ease;
        }

        .destination-card-home:hover img {
            transform: scale(1.1);
        }

        .dest-overlay {
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.2) 60%, transparent 100%);
            transition: all 0.4s ease;
            height: 60%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .destination-card-home:hover .dest-overlay {
            height: 100%;
            background: linear-gradient(to top, rgba(139, 69, 19, 0.9) 0%, rgba(0,0,0,0.4) 100%);
        }

        .dest-overlay p {
            max-height: 0;
            overflow: hidden;
            transition: all 0.4s ease;
            margin-bottom: 0 !important;
        }

        .destination-card-home:hover .dest-overlay p {
            max-height: 100px;
            margin-bottom: 1rem !important;
        }

        .cta-btn {
            display: inline-block;
            margin-top: 30px;
            padding: 15px 40px;
            background: var(--primary-earth);
            color: white;
            text-decoration: none;
            font-weight: 800;
            border-radius: 30px;
            text-transform: uppercase;
            transition: all 0.3s;
        }

        .cta-btn:hover {
            background: var(--dark-earth);
            transform: scale(1.05);
        }

        footer {
            background: var(--dark-earth);
            color: var(--beige-bg);
            padding: 40px 30px;
            text-align: center;
        }

        .footer-logo {
            height: 50px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .hero {
                height: 80vh;
                background-attachment: scroll;
                padding-top: 60px;
            }
            .hero h1 {
                font-size: 2rem !important;
                letter-spacing: 1px;
            }
            .hero p {
                font-size: 1rem !important;
                margin-bottom: 20px;
            }
            .nav-top {
                padding: 15px 20px;
            }
            .logo-img {
                height: 45px;
            }
        }

        @media (max-width: 576px) {
            .hero { padding: 15px 10px; }
            .services-grid { 
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 0 15px 30px; 
            }
            .section-title { margin: 35px 0 25px; font-size: 1.75rem !important; }
            .cta-btn {
                width: 100%;
                text-align: center;
                padding: 12px 25px;
            }
        }
    </style>
</head>
<body>
    @include('partials.header')
    @include('partials.hero')
    @include('partials.discover')
    @include('partials.packages')
    @include('partials.travel-planning-home')
    
    <!-- Responsible travel: no unsupported fundraising figures or stock beneficiary portraits -->
    <section class="py-5" style="background: #3e2723;">
        <div class="container py-4 text-white">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h6 class="text-uppercase fw-bold mb-3" style="color:#deb887;letter-spacing:3px;">Travel with Purpose</h6>
                    <h2 class="display-5 fw-bold mb-3">Responsible travel in Tanzania</h2>
                    <p class="lead opacity-75">We believe that meaningful travel respects the people, cultures and landscapes that make Tanzania special. Ask us about locally guided experiences, community visits and conservation-minded itineraries.</p>
                    <a href="{{ route('impact') }}" class="btn btn-light rounded-pill px-4 py-3 fw-bold">Explore responsible travel <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
                <div class="col-lg-5"><img src="{{ asset('images/editorial/savanna-sunset.jpg') }}" class="w-100 rounded-4" alt="Acacia silhouette in the evening light" loading="lazy"></div>
            </div>
        </div>
    </section>


    @include('partials.styles')
    @include('partials.testimonials')
    @include('partials.blog')
    
    <!-- Professional Quote/CTA Section -->
    <section class="quote-section py-5 position-relative overflow-hidden" style="background: linear-gradient(rgba(62, 39, 35, 0.9), rgba(62, 39, 35, 0.9)), url('{{ asset('images/editorial/wildebeest-herd.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed;">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center text-white">
                    <h6 class="text-uppercase fw-bold mb-3" style="color: #DEB887; letter-spacing: 3px;">Ready for your next big adventure?</h6>
                    <h2 class="display-4 fw-bold mb-4" style="font-family: 'Nunito', sans-serif;">Get a Personalized Safari Quote Today</h2>
                    <p class="lead mb-5 opacity-75 mx-auto" style="max-width: 700px;">Tell us your dreams, and our Tanzania-based experts will craft a custom itinerary that fits your budget and interests perfectly.</p>
                    
                    <div class="d-flex flex-wrap justify-content-center gap-4 animate__animated animate__fadeInUp">
                        <div class="quote-feature-item">
                            <div class="icon-circle mb-3 mx-auto" style="background: rgba(222, 184, 135, 0.2); color: #DEB887; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Personalized Enquiries</h6>
                        </div>
                        <div class="quote-feature-item">
                            <div class="icon-circle mb-3 mx-auto" style="background: rgba(222, 184, 135, 0.2); color: #DEB887; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Custom Routes</h6>
                        </div>
                        <div class="quote-feature-item">
                            <div class="icon-circle mb-3 mx-auto" style="background: rgba(222, 184, 135, 0.2); color: #DEB887; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Clear Quotations</h6>
                        </div>
                    </div>

                    <div class="mt-5 text-center">
                        <button class="btn btn-lg px-5 py-3 rounded-pill fw-bold text-white shadow-lg pulse-animation d-inline-block border-0" style="background-color: #8B4513 !important; font-size: 1.1rem; letter-spacing: 1px; white-space: nowrap; min-width: auto;" data-bs-toggle="modal" data-bs-target="#generalInquiryModal">
                            REQUEST A FREE QUOTE <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.prefooter_cta')
    @include('partials.scripts')
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("input[type=date]", {
                altInput: true,
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
                minDate: "today",
                animate: true
            });
        });
    </script>
</body>
</html>
