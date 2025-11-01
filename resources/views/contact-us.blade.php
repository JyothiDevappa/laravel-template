@extends('layout.app')
@section('content')

<div class="wrapper">

    <!--Banner Section ======================-->
    <section class="section-banner banner-style-1 position-relative parallax" data-bs-theme="dark">		
        <div class="container">
            <div class="banner-wrapper d-flex flex-column gap-10 gap-md-3 gap-lg-30">
                <h3 class="banner-heading mb-0">Contact Us</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}" class="text-decoration-none link-hover-animation-1">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </section>
    <!--Banner Section ======================-->

    <!--Contact Section ======================-->
    <section class="section-contact pt-5 pt-lg-80 pt-xxl-100 pb-60 pb-lg-100 pb-xxl-120">
        <div class="container">
            <div class="row align-items-center justify-content-between gx-30 gy-60 gy-lg-0">

                <div class="col-lg-4 col-xxl-3">
                    <ul class="contact-details-lists list-unstyled mb-0 d-flex flex-column">
                        <li class="d-flex gap-20 align-items-center">
                            <span class="contact-icon location-icon">											
                                <svg width="24" height="24"><use xlink:href="#location-icon"></use></svg> 
                            </span>	
                            <span class="d-flex flex-column gap-2">
                                <span class="contact-title fs-5 fw-semibold">Office Address</span>
                                <span><a href="#map" class="text-decoration-none link-hover-animation-2">265 New Ave, Califonia City-1001, USA.</a></span>
                            </span>	
                        </li>
                        <li class="d-flex gap-20 align-items-center">
                            <span class="contact-icon mail-icon">											
                                <svg width="20" height="20"><use xlink:href="#mail-icon"></use></svg> 
                            </span>		
                            <span class="d-flex flex-column gap-2">
                                <span class="contact-title fs-5 fw-semibold">Send Message</span>
                                <span><a href="mailto:info@logistics.com" class="text-decoration-none link-hover-animation-2">info@logistics.com</a></span>
                            </span>
                        </li>								
                        <li class="d-flex gap-20 align-items-center">
                            <span class="contact-icon phone-icon">											
                                <svg width="20" height="20"><use xlink:href="#phone-icon"></use></svg> 
                            </span>
                            <span class="d-flex flex-column gap-2">
                                <span class="contact-title fs-5 fw-semibold">Call Us</span>
                                <span><a href="tel:(+0123)234556789" class="text-decoration-none link-hover-animation-2">(+0123) 2345 56789</a></span>
                            </span>									
                        </li>											
                    </ul>
                </div>

                <div class="col-lg-7 col-xxl-8">
                    <div class="submit-form-wrapper bg-custom-light wow fadeIn" data-wow-duration="1.7s">
                        <h3 class="mb-40 text-lg-center">Get In Touch</h3>

                        <form action="{{ route('contact.submit') }}" method="POST" id="contactForm" class="submit-form row g-30">
                            @csrf
                            <div class="col-md-6">										
                                <input type="text" class="form-control" id="InputName1" name="name" placeholder="Your Name" required>
                            </div>					
                            <div class="col-md-6">
                                <input type="email" class="form-control" id="InputEmail1" name="email" placeholder="Your Email" required>
                            </div>		
                            <div class="col-md-6">
                                <input type="text" class="form-control" id="InputNumber1" name="phone" placeholder="Phone Number" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" id="InputCity1" name="city" placeholder="City">
                            </div>
                            <div class="col-12">
                                <textarea class="form-control" id="InputMessage1" name="message" placeholder="Your Message" rows="3" required></textarea>
                            </div>		
                            <div class="col-12">									
                                <button type="submit" class="btn btn-primary w-100">Submit Now</button>																	
                            </div>	
                            <div class="response py-1"></div>											  
                        </form>

                        @if(session('success'))
                            <div class="alert alert-success mt-3">
                                {{ session('success') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Contact Section ======================-->

    

  

    <script>
        var logisticsLocations = [
            {
                'markerPoint' : [31.000000, -100.000000],
                'title': 'Logistics USA',
                'subtitle': 'Logistics Inc.',
                'address': '265 New Ave, Califonia City-1001, USA.'
            },        
        ];
    </script>
    
    <script src="assets/js/jquery-3.7.0.min.js"></script>	
    <script src="assets/js/bootstrap.bundle.min.js"></script>	
    <script src="assets/js/swiper-bundle.min.js"></script>	
    <script src="assets/js/jquery.magnific-popup.min.js"></script>		
    <script src="assets/js/wow.min.js"></script>	
    <script src="assets/js/animate.js"></script>					
    <script src="assets/js/leaflet.js"></script>
    <script src="assets/js/leaflet-routing-machine.min.js"></script>
    <script src="assets/js/leaflet-scripts.js"></script>
    <script src="assets/js/jquery.progressScroll.min.js"></script>	
    <script src="assets/js/odometer.js"></script>	
    <!-- <script src="assets/js/script.js"></script>	 -->

</div>

@endsection
