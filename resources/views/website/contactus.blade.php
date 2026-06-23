@extends('website.master')

@section('content')

<!-- Contact Header -->
<section class="py-5 bg-light" style="margin-top:120px;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-primary">Keep In Touch with Us</h1>
        <p class="lead text-muted">
            We'd love to hear from you. Reach out to us for any inquiries, orders, or support.
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">

        <div class="row g-5">

            <!-- Contact Form -->
            <div class="col-lg-8">

                <h2 class="fw-bold mb-4">Send A Message</h2>

                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('insertcontact') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Your Name</label>
                        <input type="text"
                            name="name"
                            class="form-control py-3"
                            placeholder="Enter your name"
                            value="{{ old('name') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Your Email</label>
                        <input type="email"
                            name="email"
                            class="form-control py-3"
                            placeholder="Enter your email"
                            value="{{ old('email') }}">
                    </div>

                   

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Your Message</label>
                        <textarea
                            name="message"
                            rows="8"
                            class="form-control"
                            placeholder="Write your message here...">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary px-5 py-3">
                        Send Message
                    </button>

                </form>

            </div>

            <!-- Contact Information -->
            <div class="col-lg-4">

                <!-- Email & Phone -->
                <div class="mb-5 text-center text-lg-start">
                    <img src="{{ asset('front_end/img/con1.webp') }}"
                        alt="Email"
                        style="width:80px;"
                        class="mb-3">

                    <p class="mb-1 fs-5">
                        kiran.mahamuni@saisuppliers.com
                    </p>

                    <h3 class="fw-bold">
                        +91 92264 39223
                    </h3>
                </div>

                <!-- Address -->
                <div class="mb-5 text-center text-lg-start">
                    <img src="{{ asset('front_end/img/con2.webp') }}"
                        alt="Location"
                        style="width:80px;"
                        class="mb-3">

                    <p class="fs-4 lh-lg mb-0">
                        265 Kasba Peth,<br>
                        Shankar Market Road,<br>
                        Phaltan, Dist. Satara –<br>
                        415523
                    </p>
                </div>

                <!-- Social Media -->
                <div class="text-center text-lg-start">
                    <img src="{{ asset('front_end/img/con3.webp') }}"
                        alt="Social"
                        style="width:80px;"
                        class="mb-3">

                    <h3 class="mb-4">
                        Find on social media
                    </h3>

                    <div class="d-flex gap-2 justify-content-center justify-content-lg-start">

                        <a href="#" class="btn btn-primary rounded-circle">
                            <i class="fab fa-facebook-f"></i>
                        </a>

                        <a href="#" class="btn btn-info rounded-circle text-white">
                            <i class="fab fa-twitter"></i>
                        </a>

                        <a href="#" class="btn btn-danger rounded-circle">
                            <i class="fab fa-instagram"></i>
                        </a>

                        <a href="#" class="btn btn-dark rounded-circle">
                            <i class="fab fa-linkedin-in"></i>
                        </a>

                    </div>
                </div>

            </div>

            

        </div>

    </div>
</section>

<!-- Google Map -->
<section class="pb-5">
    <div class="container">
        <div class="rounded overflow-hidden shadow">
            <iframe
                src="https://maps.google.com/maps?q=Phaltan&t=&z=13&ie=UTF8&iwloc=&output=embed"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen
                loading="lazy">
            </iframe>
        </div>
    </div>
</section>

@endsection