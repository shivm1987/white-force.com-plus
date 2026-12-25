<!DOCTYPE html>
<html>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.6.8/axios.min.js"></script>
</head>

<body>
    <div class="box">
        <h2>Premium Kundali</h2>
        <div class="image">
            <img style="height: 300px; width: 300px" src="https://astro-buddy.com/assets/images/image%20%282%29.png" />
        </div>
        <button onclick="initiatePayment('premium')">Pay now</button>
    </div>

    <script>
        const name = "{{ $name ?? 'User Name' }}";
        const email = "{{ $email ?? 'user@gmail.com' }}";
        const mobile = "{{ $mobile ?? '9876543210' }}";
        const country = "{{ $country ?? 'CANADA' }}";
        const logo = "https://astro-buddy.com/website/uploads/sites/AstroNewLogo2.png";
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        async function initiatePayment(packName) {
            try {
                const {
                    data: order
                } = await axios.post('{{ route('razorpay.create-order') }}', {
                    pack: packName,
                    name,
                    email,
                    mobile,
                    country,
                }, {
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const options = {
                    key: order.key,
                    amount: order.amount,
                    currency: order.currency,
                    order_id: order.order_id,
                    name: "Astrobuddy.com",
                    description: "Astrobuddy Premium Kundali",
                    image: logo,

                    handler: async function(response) {
                        try {
                            const verifyRes = await axios.post('{{ route('razorpay.verify') }}', response, {
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken
                                },
                            });
                            alert(verifyRes.data.status === 'success' ? 'Payment Successful!' :
                                'Payment Failed!');
                        } catch (err) {
                            console.error(err);
                            alert('Payment verification failed.');
                        }
                    },

                    prefill: {
                        name,
                        email,
                        contact: mobile
                    },
                    notes: {
                        user_country: country
                    },
                    theme: {
                        color: "#ff7529"
                    },
                };

                const razor = new Razorpay(options);
                razor.open();

                razor.on('payment.failed', async function(response) {
                    await axios.post('{{ route('razorpay.failed') }}', {
                        order_id: order.order_id,
                        ...response,
                    }, {
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });
                    alert('Payment Failed!');
                });
            } catch (err) {
                console.error('Error initiating payment:', err);
                alert('Unable to start payment. Please try again.');
            }
        }
    </script>
</body>

</html>
