{{--
    Partner Plan Checkout Component
    Drop into resources/views/partner/payment/package_modal.blade.php (or wherever
    the plan buttons live). Wires to PartnerPaymentController::createOrder / verify / failed.
    Adjust the three URLs below to match your actual routes/web.php names.
--}}

<div class="package-modal">
    <div class="plan-card">
        <h3>Starter</h3>
        <p>&#8377;1,999</p>
        <button onclick="initiatePayment('starter')">Choose Starter</button>
    </div>

    <div class="plan-card">
        <h3>Professional</h3>
        <p>&#8377;4,999</p>
        <button onclick="initiatePayment('professional')">Choose Professional</button>
    </div>

    <div class="plan-card">
        <h3>Custom</h3>
        <p>Contact sales</p>
        <button onclick="initiatePayment('custom')">Choose Custom</button>
    </div>
</div>

<style>
    .package-modal {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .plan-card {
        background: #fff;
        padding: 25px;
        width: 220px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .plan-card button {
        background: #ff7529;
        color: #fff;
        border: none;
        padding: 12px 20px;
        width: 100%;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        margin-top: 15px;
    }

    .plan-card button:hover {
        background: #e46720;
    }
</style>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
    // Requires <meta name="csrf-token" content="{{ csrf_token() }}"> in your layout <head>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Adjust these three to your actual route()/URL names
    const CREATE_ORDER_URL = "{{ url('/partner/payment/create-order') }}";
    const VERIFY_URL = "{{ url('/partner/payment/verify') }}";
    const FAILED_URL = "{{ url('/partner/payment/failed') }}";

    async function initiatePayment(plan) {
        try {
            const orderRes = await fetch(CREATE_ORDER_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    plan_name: plan
                }),
            });

            const rawText = await orderRes.text();
            console.log('create-order status:', orderRes.status, 'body:', rawText);

            let order;
            try {
                order = JSON.parse(rawText);
            } catch (parseErr) {
                alert(`Server returned non-JSON (status ${orderRes.status}). Check console.`);
                return;
            }

            if (!orderRes.ok) {
                alert(order.message || 'Could not start payment');
                return;
            }

            const options = {
                key: order.key, // <-- from backend response, never hardcoded
                order_id: order.order_id,
                amount: order.amount,
                currency: order.currency,
                name: 'White Force Plus',
                description: plan.charAt(0).toUpperCase() + plan.slice(1) + ' Plan',
                prefill: {
                    name: "{{ Auth::user()->name }}",
                    email: "{{ Auth::user()->email }}",
                    contact: "{{ Auth::user()->phone }}",
                },
                theme: {
                    color: '#ff7529'
                },
                handler: function(response) {
                    verifyPayment(response);
                },
            };

            const razor = new Razorpay(options);
            razor.open();

            razor.on('payment.failed', function(response) {
                reportFailure(response);
            });

        } catch (err) {
            console.error('Payment init error:', err);
            alert('Something went wrong. Please try again.');
        }
    }

    async function verifyPayment(response) {
        const res = await fetch(VERIFY_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                razorpay_order_id: response.razorpay_order_id,
                razorpay_payment_id: response.razorpay_payment_id,
                razorpay_signature: response.razorpay_signature,
            }),
        });

        const data = await res.json();
        alert(data.status === 'success' ? 'Payment successful!' : 'Verification failed');

        if (data.status === 'success') {
            window.location.href = "/partner/dashboard"; // adjust redirect target
        }
    }

    async function reportFailure(response) {
        await fetch(FAILED_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                order_id: response.error?.metadata?.order_id,
                ...response.error,
            }),
        });

        alert('Payment failed: ' + (response.error?.description || 'Unknown error'));
    }
</script>
