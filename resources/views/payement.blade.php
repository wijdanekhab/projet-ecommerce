@extends('layouts.pagePrincipale')
@section('content')
<link rel="stylesheet" href="{{ asset('css/payement.css') }}">
<script src="https://js.stripe.com/v3/"></script>

<div class="all">

    <div class="checkout-left">
        <h2 class="checkout-title">Checkout</h2>
        <div class="payment-methods">
            <img src="/images/visa.jpg" alt="Visa">
            <img src="/images/mastercard.webp" alt="Mastercard">
            <img src="/images/pay.png" alt="Paypal">
        </div>

        <label>Cardholder name</label>
        <input type="text" id="cardholder-name" placeholder="John Doe">

        <label>Card number</label>
        <div id="card-number" class="stripe-input"></div>

        <div class="row">
            <div>
                <label>Expiration date</label>
                <div id="card-expiry" class="stripe-input"></div>
            </div>

            <div>
                <label>CVC</label>
                <div id="card-cvc" class="stripe-input"></div>
            </div>
        </div>

        <button id="pay-btn">Pay now</button>
        <p id="error-message"></p>
    </div>

    <div class="recap-card">
        <div class="recap-header">
            <h3>Items <span>{{$items}} items</span></h3>
             <form action="{{ route('payement.suprimerAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="remove-all">Remove all</button>
                </form>

        </div>

        @foreach($paniers as $prod)
        <div class="recap-item">
            <img src="{{ asset('storage/photos/'.$prod->image) }}" alt="">

            <div class="recap-info">
                <p class="title">{{ $prod->nom }}</p>
                <span>Qty: {{ $prod->quantite }}</span>
            </div>

            <div class="recap-price">
                {{ $prod->prix * $prod->quantite }} DH
            </div>
        </div>
        @endforeach

        <div class="recap-summary">
            <div>
                <span>Subtotal</span>
                <span>{{ $total }} DH</span>
            </div>
            <div>
                <span>Shipping</span>
                <span>FREE</span>
            </div>
            <div class="total">
                <span>Total Price</span>
                <strong>{{ $total }} DH</strong>
            </div>
        </div>
    </div>


</div>  


<script>
const stripe = Stripe("{{ config('services.stripe.key') }}");
const elements = stripe.elements();

const style = {
    base: {
        fontSize: "14px",
        color: "#333",
        "::placeholder": { color: "#aaa" }
    }
};

const cardNumber = elements.create("cardNumber", { style });
const cardExpiry = elements.create("cardExpiry", { style });
const cardCvc = elements.create("cardCvc", { style });

cardNumber.mount("#card-number");
cardExpiry.mount("#card-expiry");
cardCvc.mount("#card-cvc");

const form = document.getElementById("payment-form");
const button = document.getElementById("pay-btn");
const errorEl = document.getElementById("error-message");

form.addEventListener("submit", async (e) => {
    e.preventDefault();

    button.disabled = true;
    button.textContent = "Paiement en cours...";

    const response = await fetch("{{ route('payment.intent') }}");
    const data = await response.json();

    const result = await stripe.confirmCardPayment(data.clientSecret, {
        payment_method: {
            card: cardNumber,
            billing_details: {
                name: document.getElementById("cardholder-name").value
            }
        }
    });

    if (result.error) {
        errorEl.textContent = result.error.message;
        button.disabled = false;
        button.textContent = "Payer {{ $total }} DH";
    } else {
        window.location.href = "{{ route('payment.success') }}";
    }
});
</script>
@endsection
