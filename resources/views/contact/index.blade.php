@extends('layouts.front')
@section('content')
    <!-- start section -->
    <section class="top-space-margin half-section bg-gradient-very-light-gray">
        <div class="container">
            <div class="row align-items-center justify-content-center"
                data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <div class="col-12 col-xl-8 col-lg-10 text-center position-relative page-title-extra-large">
                    <h1 class="alt-font fw-600 text-dark-gray mb-10px">Contact</h1>
                </div>
                <div class="col-12 breadcrumb breadcrumb-style-01 d-flex justify-content-center">
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li>Contact</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->
    @if (session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif
    <!-- start section -->
    <section class="pt-0 position-relative overflow-hidden">
        <div class="container">
            <div class="row">
                <div class="col-xxl-5 col-xl-6 col-lg-6 md-mb-8 text-center text-sm-start"
                    data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="alt-font text-dark-gray mb-15px fs-20"><span class="text-highlight">Feel free to get in
                            touch!<span class="bg-base-color h-8px bottom-0px"></span></span></div>
                    <h2 class="alt-font text-dark-gray fw-400 ls-minus-1px">Visit us at our <span class="fw-600">locations
                            across South Africa.</span></h2>
                    <div class="fs-22 fw-700 text-dark-gray mb-10px">Johannesburg</div>
                    <div class="row row-cols-1 row-cols-sm-2 mb-10">
                        <div class="col last-paragraph-no-margin xs-mb-20px">
                            <span class="fs-18 fw-600 d-block text-dark-gray">C2C - SA</span>
                            <p class="w-95 xl-w-100">Sandton City, 5th Street,<br>Sandton, Johannesburg, 2196</p>
                        </div>
                        <div class="col">
                            <span class="fs-18 fw-600 d-block text-dark-gray">Get in touch</span>
                            <a href="tel:+27112345678">+27 11 234 5678</a><br>
                            <a href="mailto:info@c2c.co.za"
                                class="text-decoration-line-bottom text-dark-gray">info@c2c.co.za</a>
                        </div>
                    </div>
                    <div class="fs-22 fw-700 text-dark-gray mb-10px">Cape Town</div>
                    <div class="row row-cols-1 row-cols-sm-2">
                        <div class="col last-paragraph-no-margin xs-mb-20px">
                            <span class="fs-18 fw-600 d-block text-dark-gray">C2C - SA</span>
                            <p class="w-95 xl-w-100">V&A Waterfront, Dock Road,<br>Victoria & Alfred, Cape Town, 8001</p>
                        </div>
                        <div class="col">
                            <span class="fs-18 fw-600 d-block text-dark-gray">Get in touch</span>
                            <a href="tel:+27213456789">+27 21 345 6789</a><br>
                            <a href="mailto:info@c2c.co.za"
                                class="text-decoration-line-bottom text-dark-gray">info@c2c.co.za</a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-6 offset-xxl-1 col-lg-6">
                    <div class="outside-box-right-30 position-relative"
                        data-anime='{ "el": "childs", "translateX": [30, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <img src="https://www.southafrica.to/provinces/images/south-africa-map-provinces-area.png"
                            alt="" />

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->
    <!-- start section -->
    <section class="h-600px md-h-500px sm-h-400px section-dark" data-parallax-background-ratio="0.5"
        style="background-image: url('{{ asset('drip.jpeg') }}');"></section>
    <!-- end section -->
    <!-- start section -->
    <section class="position-relative sm-pt-20px">
        <div class="container overlap-section overlap-section-three-fourth">
            <div class="row row-cols-md-1 justify-content-center">
                <div class="col-xl-10"
                    data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 500, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="bg-white pt-8 pb-8 box-shadow-double-large ps-10 pe-10 border-radius-6px sm-pe-5 sm-ps-5">
                        <div class="row mb-2">
                            <div class="col-10">
                                <h2 class="alt-font text-dark-gray ls-minus-2px">How we can <span
                                        class="text-highlight fw-600">help<span
                                            class="bg-base-color h-5px bottom-2px"></span></span> you?</h2>
                            </div>
                            <div class="col-2 text-end">
                                <i class="bi bi-send icon-large text-dark-gray animation-float"></i>
                            </div>
                        </div>
                        @if (session('success'))
                            <div class="alert alert-success mb-4">{{ session('success') }}</div>
                        @endif
                        <!-- start contact form -->
                        <form action="{{ route('contact.send') }}" method="post" class="contact-form-style-03">
                            @csrf
                            <div class="row justify-content-center">
                                <div class="col-md-6 sm-mb-30px">
                                    <label for="name" class="form-label fw-600 text-dark-gray mb-0">Enter your
                                        name*</label>
                                    <div class="position-relative form-group mb-25px">
                                        <span class="form-icon"><i class="bi bi-emoji-smile"></i></span>
                                        <input
                                            class="ps-0 border-radius-0px border-color-extra-medium-gray bg-transparent form-control required @error('name') is-invalid @enderror"
                                            id="name" type="text" name="name" value="{{ old('name') }}"
                                            placeholder="What's your good name?" />
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 sm-mb-30px">
                                    <label for="email" class="form-label fw-600 text-dark-gray mb-0">Email
                                        address*</label>
                                    <div class="position-relative form-group mb-25px">
                                        <span class="form-icon"><i class="bi bi-envelope"></i></span>
                                        <input
                                            class="ps-0 border-radius-0px border-color-extra-medium-gray bg-transparent form-control required @error('email') is-invalid @enderror"
                                            id="email" type="email" name="email" value="{{ old('email') }}"
                                            placeholder="Enter your email address" />
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 sm-mb-30px">
                                    <label for="phone" class="form-label fw-600 text-dark-gray mb-0">Phone
                                        number*</label>
                                    <div class="position-relative form-group mb-25px">
                                        <span class="form-icon"><i class="bi bi-telephone"></i></span>
                                        <input
                                            class="ps-0 border-radius-0px border-color-extra-medium-gray bg-transparent form-control required @error('phone') is-invalid @enderror"
                                            id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                                            placeholder="Enter your phone number" />
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 sm-mb-30px">
                                    <label for="subject" class="form-label fw-600 text-dark-gray mb-0">Subject</label>
                                    <div class="position-relative form-group mb-25px">
                                        <span class="form-icon"><i class="bi bi-journals"></i></span>
                                        <input
                                            class="ps-0 border-radius-0px border-color-extra-medium-gray bg-transparent form-control @error('subject') is-invalid @enderror"
                                            id="subject" type="text" name="subject" value="{{ old('subject') }}"
                                            placeholder="How can we help you?" />
                                        @error('subject')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12 mb-4">
                                    <label for="message" class="form-label fw-600 text-dark-gray mb-0">Your
                                        message</label>
                                    <div class="position-relative form-group form-textarea mb-0">
                                        <textarea
                                            class="ps-0 border-radius-0px border-color-extra-medium-gray bg-transparent form-control @error('message') is-invalid @enderror"
                                            name="message" placeholder="Describe about your project" rows="4">{{ old('message') }}</textarea>
                                        <span class="form-icon"><i class="bi bi-chat-square-dots"></i></span>
                                        @error('message')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-0 fs-14 lh-24 text-center text-md-start">We are committed to protecting
                                        your privacy. We will never collect information about you without your explicit
                                        consent.</p>
                                </div>
                                <div class="col-md-6 text-center text-md-end sm-mt-25px">
                                    <button
                                        class="btn btn-very-small btn-dark-gray btn-box-shadow btn-round-edge text-transform-none primary-font"
                                        type="submit">Send message</button>
                                </div>
                            </div>
                        </form>
                        <!-- end contact form -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->
@endsection
