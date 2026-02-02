<!DOCTYPE html>
<html>
<head>
    <title>Paiement</title>
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
<h2>Payer avec Stripe</h2>

<form id="payment-form" action="/checkout" method="POST">
    @csrf

    <div id="card-element"></div>
    <input type="hidden" name="paymentMethod" id="paymentMethod">
    <button type="submit">Payer</button>
</form>

<script>
    const stripe = Stripe("{{ env('STRIPE_KEY') }}");

    const elements = stripe.elements();
    const cardElement = elements.create("card");
    cardElement.mount("#card-element");

    const form = document.getElementById("payment-form");

    form.addEventListener("submit", async (event) => {
        event.preventDefault();

        const {setupIntent, error} = await stripe.confirmCardSetup(
            "{{ $intent->client_secret }}",
            {
                payment_method: {
                    card: cardElement,
                }
            }
        );

        if (error) {
            alert(error.message);
            return;
        }

        document.getElementById("paymentMethod").value = setupIntent.payment_method;
        form.submit();
    });
</script>

</body>
</html>
