

@extends('layout.app')
@section('content')


<div class="wrapper">

    <!-- Login Section ======================-->
    <section class="section-register section-login pb-60 pb-lg-90">			
        <div class="container">
            <div class="row g-40">
                <div class="col-xl-5 col-xxl-6">
                    <div class="register-image-wrapper border-10 h-100">
                        <img src="{{ asset('assets/images/support-image-2.jpg') }}" class="img-fluid object-fit-cover h-100" alt="support-image">							
                    </div>
                </div>

                <div class="col-xl-7 col-xxl-6">
                    <div class="register-form-wrap h-100 d-flex flex-column justify-content-center">

                        {{-- ✅ REPLACE this form --}}
                        <form action="{{ route('login.store') }}" method="POST" class="contact-form row g-20">
                            @csrf

                            <div class="col-12">
                                <div class="register-title mb-2">
                                    <h3>Welcome back to Logistip</h3>
                                    <p class="mb-0">Crafting Logistip Designing and Masterpieces Interior Wonders, Join us on a journey marked by accolades and distinctions as we carve our path in the world of design.</p>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="position-relative">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control form-control-lg" name="email" id="email" placeholder="Email" required>
                                    <span class="form-icon form-email-icon">											
                                        <i class="fa-thin fa-envelope"></i>  
                                    </span>
                                </div>											
                            </div>

                            <div class="col-lg-6">
                                <div class="position-relative">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control form-control-lg" name="password" id="password" placeholder="Password" required>
                                    <span class="form-icon form-email-icon">											
                                        <i class="fa-thin fa-key"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">Remember Me</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div>
                                    <button type="submit" class="btn btn-primary w-100">Login</button>
                                </div>								
                            </div>

                            <p class="text-center mb-0 opacity-50">
                                <a class="text-decoration-underline" href="#">Lost Password?</a>
                            </p>
                            <p class="create-account text-center mb-0">
                                Don't have an account? 
                                <a class="text-decoration-underline" href="{{ route('register') }}">SignUp</a>
                            </p>

                            {{-- ✅ Message area --}}
                            @if(session('error'))
                                <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                            @endif
                        </form>

                    </div>
                </div>
            </div>
        </div>				
    </section>
    <!-- Login Section ======================-->

</div>

<script src="{{ asset('assets/js/jquery-3.7.0.min.js') }}"></script>	
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>	
<script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>	
<script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>		
<script src="{{ asset('assets/js/wow.min.js') }}"></script>	
<script src="{{ asset('assets/js/animate.js') }}"></script>					
<script src="{{ asset('assets/js/leaflet.js') }}"></script>
<script src="{{ asset('assets/js/leaflet-routing-machine.min.js') }}"></script>
<script src="{{ asset('assets/js/leaflet-scripts.js') }}"></script>
<script src="{{ asset('assets/js/jquery.progressScroll.min.js') }}"></script>	
<script src="{{ asset('assets/js/odometer.js') }}"></script>	
<script src="{{ asset('assets/js/script.js') }}"></script>	

@endsection
