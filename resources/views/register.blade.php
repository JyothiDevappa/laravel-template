@extends('layout.app')
@section('content')

<div class="wrapper">

    <!--register Section ======================-->
    <section class="section-register pb-60 pb-lg-90">			
        <div class="container">
            <div class="row g-40">
                <div class="col-xl-5 col-xxl-6">
                    <div class="register-image-wrapper border-10 h-100">
                        <img src="{{ asset('assets/images/about-image-3.jpg') }}" class="img-fluid object-fit-cover h-100" alt="register-image">							
                    </div>
                </div>

                <div class="col-xl-7 col-xxl-6">
                    <div class="register-form-wrap h-100 d-flex flex-column justify-content-center">

                        <form action="{{ route('register.store') }}" method="POST" class="contact-form row g-20">
                            @csrf
                            <div class="col-12">
                                <div class="register-title mb-2">
                                    <h3>Create an account</h3>
                                    <p class="mb-0">Crafting Logistip Designing and Masterpieces Interior Wonders, Join us on a journey marked by accolades and distinctions as we carve our path in the world of design.</p>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="position-relative">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control form-control-lg" name="name" id="name" placeholder="Full Name" required>
                                    <span class="form-icon form-name-icon">											
                                        <i class="fa-thin fa-user"></i> 
                                    </span>
                                </div>											
                            </div>

                            <div class="col-lg-6">
                                <div class="position-relative">
                                    <label for="email" class="form-label">Email</label>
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

                            <div class="col-lg-6">
                                <div class="position-relative">
                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control form-control-lg" name="password_confirmation" id="password_confirmation" placeholder="Confirm Password" required>
                                    <span class="form-icon form-email-icon">
                                        <i class="fa-thin fa-key"></i>  
                                    </span>
                                </div>											
                            </div>

                            <div class="col-12">
                                <div>
                                    <button type="submit" class="btn btn-primary w-100">Register</button>
                                </div>								
                            </div>	
<div class="text-center my-2">OR</div>

                            <!--  Google Login Button -->
                            <div class="col-12 mt-3">
                                <a href="{{ route('google.login') }}" class="btn btn-light w-100 border d-flex align-items-center justify-content-center gap-2">
                                    <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google logo" width="22" height="22">
                                    Continue with Google
                                </a>
                            </div>
                            <!-- END Google Button -->

                            <p class="create-account text-center mb-0 mt-30">
                                Already have an account? 
                                <a class="text-decoration-underline" href="{{ route('login') }}">SignIn</a>
                            </p>

                            {{-- ✅ success / error message display --}}
                            @if(session('success'))
                                <div class="alert alert-success mt-3">{{ session('success') }}</div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger mt-3">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                        </form>
                        {{--  END FORM --}}

                    </div>
                </div>
            </div>
        </div>				
    </section>
    <!--register Section ======================-->

</div>

<script src="{{ asset('assets/js/jquery-3.7.0.min.js') }}"></script>	
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>	
<script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>	
<script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>		
<script src="{{ asset('assets/js/wow.min.js') }}"></script>	
<script src="{{ asset('assets/js/animate.js') }}"></script>					
<script src="{{ asset('assets/js/jquery.progressScroll.min.js') }}"></script>	
<script src="{{ asset('assets/js/odometer.js') }}"></script>	
<script src="{{ asset('assets/js/script.js') }}"></script>	

@endsection
