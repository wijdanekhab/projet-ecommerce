@extends('layouts.pagePrincipale')
@section('content')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">

<!-- HERO -->
<div class="contact-hero">
    <h1>Contacts</h1>
</div>

<!-- CONTENT -->
<div class="contact-container">

    <!-- LEFT INFO -->
    <div class="contact-info">
        <h2>
            We are always ready <br>
            to help you and <br>
            answer your questions
        </h2>

        <p>
            Feel free to contact us anytime. Our team is always available to help you
            with your orders, questions, or suggestions.
        </p>

        <div class="info-grid">
            <div class="info-box">
                <h6>Call Center</h6>
                <p>(+212) 6 00 00 00 00</p>
            </div>

            <div class="info-box">
                <h6>Our Location</h6>
                <p>Casablanca, Morocco</p>
            </div>

            <div class="info-box">
                <h6>Email</h6>
                <p>myproduct@gmail.com</p>
            </div>

            <div class="info-box">
                <h6>Social Network</h6>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT FORM -->
    <div class="contact-form">
        <h3>Get in Touch</h3>

        <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Full name">
            <input type="email" name="email" placeholder="Email address">
            <input type="text" name="subject" placeholder="Subject">
            <textarea name="message" placeholder="Your message"></textarea>

            <button type="submit">Send Message</button>
        </form>
    </div>

</div>
@endsection
