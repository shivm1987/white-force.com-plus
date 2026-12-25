{{-- =====================================================================
     PRICING PLANS POPUP  —  op-/fac- design system
     Usage: load via AJAX into #modal-section + $('#rightModal').modal('show')
     or @include this file directly inside any modal wrapper.
     Buttons pass a data-plan value you can capture in your own JS/route.
===================================================================== --}}

<style>
    .pp-modal {
        --op-primary: #3F3EED;
        --op-primary-2: #6b6bff;
        --op-teal: #33B89F;
        --op-amber: #F6A609;
        --op-navy: #083A5E;
        --pp-card: #ffffff;
        --pp-card-2: #F7F7FF;
        --pp-text: #083A5E;
        --pp-body: #5A6574;
        --pp-border: #E8E8FA;
        --pp-shadow: 0 20px 50px -26px rgba(8, 58, 94, .4);
    }

    html[data-theme="dark"] .pp-modal {

        --pp-card: #151A24;
        --pp-card-2: #1b2230;
        --pp-text: #e8edf7;
        --pp-body: #9aa6bb;
        --pp-border: #262c3c;
        --pp-shadow: 0 20px 50px -26px rgba(0, 0, 0, .7);
    }

    .pp-modal,
    .pp-modal * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    .pp-modal h1,
    .pp-modal h2,
    .pp-modal h3,
    .pp-modal h4,
    .pp-modal h5,
    .pp-modal h6 {
        font-family: "Space Grotesk", sans-serif !important;
        color: var(--pp-text);
        margin: 0;
    }

    /* ---------- header ---------- */
    .pp-header {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 14px;
        padding: 15px 30px;
        background: radial-gradient(120% 170% at 0% 0%, #5b5bff 0%, transparent 48%), linear-gradient(115deg, #221fc4 0%, #3F3EED 55%, #6a6aff 100%);
    }

    .pp-header::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, .09) 1px, transparent 1px);
        background-size: 16px 16px;
        opacity: .6;
        mix-blend-mode: overlay;
        pointer-events: none;
    }

    .pp-header-l {
        position: relative;
        z-index: 2;
    }

    .pp-header-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .32);
        color: #fff;
        padding: 5px 14px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 10px;
    }

    .pp-header h3 {
        color: #fff !important;
        font-size: 22px;
        margin-bottom: 5px;
    }

    .pp-header p {
        color: rgba(255, 255, 255, .85);
        font-size: 13px;
        margin: 0;
    }

    .pp-close {
        position: absolute;
        z-index: 2;
        top: 13%;
        right: 3%;
        width: 35px;
        height: 35px;
        border-radius: 12px;
        flex-shrink: 0;
        border: 1px solid rgba(255, 255, 255, .4);
        background: rgba(255, 255, 255, .16);
        color: #fff;
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: .3s;
        backdrop-filter: blur(8px);
        font-size: 14px;
    }

    .pp-close:hover {
        background: #ef4444;
        border-color: #ef4444;
        transform: rotate(90deg);
    }

    /* ---------- body ---------- */
    .pp-body {
        background: var(--pp-card-2);
        padding: 55px 30px 17px;
    }

    /* billing toggle */
    .pp-billing-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        margin-bottom: 7px;
    }

    .pp-billing-toggle span {
        font-size: 13.5px;
        font-weight: 500;
        color: #c9d3df;
        cursor: pointer;
        transition: .2s;
    }

    .pp-billing-toggle span.active {
        color: var(--pp-text);
    }

    .pp-switch {
        position: relative;
        width: 52px;
        height: 28px;
        border-radius: 20px;
        background: var(--pp-border);
        cursor: pointer;
        transition: .25s;
        flex-shrink: 0;
    }

    .pp-switch::after {
        content: "";
        position: absolute;
        top: 3px;
        left: 3px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 3px 8px rgba(0, 0, 0, .2);
        transition: .25s;
    }

    .pp-switch.on {
        background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
    }

    .pp-switch.on::after {
        transform: translateX(24px);
    }

    .pp-save-chip {
        font-size: 10.5px;
        font-weight: 700;
        color: var(--op-teal);
        background: rgb(31 29 189 / 60%);
        padding: 4px 13px;
        border-radius: 20px;
        margin-left: 7px;
    }

    /* ---------- plan cards ---------- */
    .pp-plans {
        /* display: grid; */
        grid-template-columns: repeat(3, 1fr);
        gap: 4%;
        align-items: stretch;
        width: 100%;
        margin: 0 auto;
    }

    .pp-plan {
        position: relative;
        display: flex;
        flex-direction: column;
        background: var(--pp-card);
        border: 1.5px solid var(--pp-border);
        border-radius: 20px;
        padding: 26px 24px;
        box-shadow: var(--pp-shadow);
        transition: .3s;
    }

    .pp-plan:hover {
        transform: translateY(-5px);
    }

    .pp-plan.featured {
        border-color: var(--op-primary);
        box-shadow: 0 30px 60px -24px rgba(63, 62, 237, .45);
        transform: scale(1.03);
    }

    .pp-plan.featured:hover {
        transform: scale(1.03) translateY(-5px);
    }

    .pp-plan-badge {
        position: absolute;
        top: -13px;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .3px;
        text-transform: uppercase;
        padding: 5px 16px;
        border-radius: 20px;
        box-shadow: 0 10px 20px -8px rgba(63, 62, 237, .7);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .pp-plan-ic {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        color: #fff;
        margin-bottom: 14px;
    }

    .pp-plan-name {
        font-size: 17px;
        margin-bottom: 4px;
    }

    .pp-plan-desc {
        font-size: 12px;
        color: var(--pp-body);
        margin-bottom: 18px;
        min-height: 32px;
    }

    .pp-price-row {
        display: flex;
        align-items: baseline;
        gap: 5px;
        margin-bottom: 4px;
    }

    .pp-price {
        font-size: 34px;
        font-weight: 700;
        color: var(--pp-text);
        font-family: "Space Grotesk", sans-serif;
    }

    .pp-price-period {
        font-size: 12.5px;
        color: var(--pp-body);
        font-weight: 500;
    }

    .pp-price-note {
        font-size: 11.5px;
        color: var(--pp-body);
        margin-bottom: 20px;
    }

    .pp-features {
        list-style: none;
        padding: 0;
        margin: 0 0 22px;
        flex: 1;
    }

    .pp-features li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        font-size: 12.5px;
        color: var(--pp-body);
        padding: 7px 0;
        border-bottom: 1px dashed var(--pp-border);
    }

    .pp-features li:last-child {
        border-bottom: none;
    }

    .pp-features li i {
        width: 18px;
        height: 18px;
        border-radius: 6px;
        flex-shrink: 0;
        margin-top: 1px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 9px;
        color: #fff;
    }

    .pp-features li.yes i {
        background: var(--op-teal);
    }

    .pp-features li.no {
        opacity: .5;
    }

    .pp-features li.no i {
        background: var(--pp-border);
        color: var(--pp-body);
    }

    .pp-features li b {
        color: var(--pp-text);
    }

    .pp-plan-btn {
        width: 100%;
        height: 46px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 13.5px;
        cursor: pointer;
        transition: .25s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1.5px solid var(--op-primary);
        background: transparent;
        color: var(--op-primary);
        transition: all 500ms ease-in-out;
    }

    html[data-theme="dark"] .pp-plan-btn {

        color: white;
    }

    .pp-plan:hover .pp-plan-btn {
        background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
        color: white;
        transition: all 500ms ease-in-out
    }

    .pp-plan-btn.solid {
        border: none;
        color: #fff;
        background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
        box-shadow: 0 14px 26px -14px rgba(63, 62, 237, .8);
    }

    .pp-plan-btn.solid:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 32px -14px rgba(63, 62, 237, .85);
    }

    /* ---------- footer note ---------- */
    .pp-footnote {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 26px;
        font-size: 12px;
        color: var(--pp-body);
    }

    .pp-footnote i {
        color: var(--op-teal);
    }

    .pp-footnote a {
        color: var(--op-primary);
        font-weight: 600;
        text-decoration: none;
    }

    .pp-footnote a:hover {
        text-decoration: underline;
    }

    @media (max-width: 991px) {
        .pp-plans {
            grid-template-columns: 1fr;
        }

        .pp-plan.featured {
            transform: none;
        }

        .pp-plan.featured:hover {
            transform: translateY(-5px);
        }
    }

    @media (max-width: 575px) {

        .pp-header,
        .pp-body {
            padding-left: 20px;
            padding-right: 20px;
        }
    }

    .modal-dialog {
        min-width: 80% !important;
    }

    .modal.right.fade .modal-dialog {
        /* right: 0; */
        left: 50% !important;
        -webkit-transition: opacity 0.3s linear, right 0.3s ease-out;
        -moz-transition: opacity 0.3s linear, right 0.3s ease-out;
        -o-transition: opacity 0.3s linear, right 0.3s ease-out;
        transition: opacity 0.3s linear, right 0.3s ease-out;
        top: 50%;
        transform: translate(-50%, -50%);
    }

    .modal.right .modal-content {
        height: 97%;
        overflow-y: auto;
        width: 100%;
        border-radius: 23px;
    }

    .firstIconBox {
        display: flex;
        align-items: center;
        justify-content: space-around;
    }

    .headPara {
        width: calc(100% - 46px);
        margin-left: 12px;
    }
</style>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<div class="pp-modal">
    {{-- ============ HEADER ============ --}}
    <div class="pp-header">
        <div class="pp-header-l">
            <span class="pp-header-badge"><i class="fa-solid fa-crown"></i> Premium Feature</span>
            <h3>Upgrade to Unlock This Feature</h3>
            <p>Choose the plan that fits your team — cancel anytime.</p>
        </div>
        <button type="button" class="pp-close" data-bs-dismiss="modal" data-dismiss="modal" title="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>
        {{-- billing toggle --}}
        <div class="pp-billing-toggle">
            <span class="active" id="ppMonthlyLbl" onclick="ppSetBilling('monthly')">Monthly</span>
            <div class="pp-switch" id="ppSwitch" onclick="ppToggleBilling()"></div>
            <span id="ppYearlyLbl" onclick="ppSetBilling('yearly')">Yearly <span class="pp-save-chip">Save
                    20%</span></span>
        </div>
    </div>

    {{-- ============ BODY ============ --}}
    <div class="pp-body">

        <div class="pp-plans">
            <form action="{{ url('/razorpay/create-order') }}" method="post" enctype="multipart/form-data">@csrf
                <div class="row">
                    {{-- ===== STARTER ===== --}}
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="pp-plan">
                                <div class="firstIconBox">
                                    <div class="pp-plan-ic" style="background:linear-gradient(135deg,#33B89F,#3fd6b9);">
                                        <i class="fa-solid fa-seedling"></i>
                                    </div>
                                    <div class="headPara">
                                        <h4 class="pp-plan-name">Starter</h4>
                                        <p class="pp-plan-desc">For small teams getting started with essential hiring
                                            tools.
                                        </p>
                                    </div>
                                </div>

                                <div class="pp-price-row">
                                    <span class="pp-price ppm-price">₹1,999</span>
                                    <span class="pp-price-period">/ month</span>
                                </div>
                                <div class="pp-price-note">Billed monthly, cancel anytime.</div>

                                <ul class="pp-features">
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>Up to <b>500</b> candidate
                                            profiles</span>
                                    </li>
                                    <li class="yes"><i class="fa-solid fa-check"></i><span><b>3</b> active job
                                            postings</span>
                                    </li>
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>Basic email support</span>
                                    </li>
                                    <li class="no"><i class="fa-solid fa-xmark"></i><span>Bulk WhatsApp &amp;
                                            email</span>
                                    </li>
                                    <li class="no"><i class="fa-solid fa-xmark"></i><span>AI resume matching</span>
                                    </li>
                                </ul>
                                <button type="button" class="pp-plan-btn" data-plan="starter" data-amount="1999"
                                    onclick="ppSelectPlan(this)">
                                    Choose Starter
                                </button>
                            </div>
                        </div>

                        {{-- ===== PROFESSIONAL (featured) ===== --}}
                        <div class="col-sm-4">
                            <div class="pp-plan featured">
                                <span class="pp-plan-badge"><i class="fa-solid fa-star"></i> Most Popular</span>
                                <div class="firstIconBox">
                                    <div class="pp-plan-ic" style="background:linear-gradient(135deg,#3F3EED,#6b6bff);">
                                        <i class="fa-solid fa-rocket"></i>
                                    </div>
                                    <div class="headPara">
                                        <h4 class="pp-plan-name">Professional</h4>
                                        <p class="pp-plan-desc">For growing agencies that need automation and scale.</p>
                                    </div>
                                </div>
                                <div class="pp-price-row">
                                    <span class="pp-price ppm-price">₹4,999</span>
                                    <span class="pp-price-period">/ month</span>
                                </div>
                                <div class="pp-price-note">Billed monthly, cancel anytime.</div>

                                <ul class="pp-features">
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>Up to <b>10,000</b>
                                            candidate
                                            profiles</span></li>
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>Unlimited active job
                                            postings</span>
                                    </li>
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>Bulk WhatsApp &amp; email
                                            outreach</span>
                                    </li>
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>AI resume matching &amp;
                                            screening</span>
                                    </li>
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>Priority chat
                                            support</span>
                                    </li>
                                </ul>
                                <button type="submit" class="pp-plan-btn solid" data-plan="professional"
                                    data-amount="4999" onclick="ppSelectPlan(this)">
                                    Choose Professional
                                </button>
                            </div>
                        </div>
                        {{-- ===== ENTERPRISE ===== --}}
                        <div class="col-sm-4">
                            <div class="pp-plan">
                                <div class="firstIconBox">
                                    <div class="pp-plan-ic" style="background:linear-gradient(135deg,#7c3aed,#a970ff);">
                                        <i class="fa-solid fa-building"></i>
                                    </div>
                                    <div class="headPara">
                                        <h4 class="pp-plan-name">Enterprise</h4>
                                        <p class="pp-plan-desc">For large organizations with custom, high-volume needs.
                                        </p>
                                    </div>
                                </div>
                                <div class="pp-price-row">
                                    <span class="pp-price">Custom</span>
                                </div>
                                <div class="pp-price-note">Tailored to your organization's scale.</div>

                                <ul class="pp-features">
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>Unlimited candidate
                                            database
                                            access</span>
                                    </li>
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>Dedicated account
                                            manager</span>
                                    </li>
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>Custom integrations
                                            &amp;
                                            API
                                            access</span></li>
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>WIRA AI + Tender IQ full
                                            suite</span>
                                    </li>
                                    <li class="yes"><i class="fa-solid fa-check"></i><span>24/7 priority support
                                            &amp;
                                            SLA</span>
                                    </li>
                                </ul>
                                <input type="hidden" name="amount" id="amount">
                                <input type="hidden" name="plan_name" id="plan_name">

                                <button type="submit" class="pp-plan-btn" data-plan="enterprise" data-amount="1"
                                    onclick="ppSelectPlan(this)">
                                    Contact Sales
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="pp-footnote">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Secure payments &middot; No setup fees &middot; <a href="{{ url('contact-us') }}">Talk to us</a> for
                a custom quote</span>
        </div>
    </div>
</div>

<script>
    // ---------- billing toggle (monthly / yearly) ----------
    let ppBilling = 'monthly';
    const ppMonthlyPrices = {
        starter: 1999,
        professional: 4999
    };
    const ppYearlyPrices = {
        starter: 1599,
        professional: 3999
    }; // ~20% off, shown per-month

    function ppSetBilling(mode) {
        ppBilling = mode;
        document.getElementById('ppSwitch').classList.toggle('on', mode === 'yearly');
        document.getElementById('ppMonthlyLbl').classList.toggle('active', mode === 'monthly');
        document.getElementById('ppYearlyLbl').classList.toggle('active', mode === 'yearly');
        ppUpdatePrices();
    }

    function ppToggleBilling() {
        ppSetBilling(ppBilling === 'monthly' ? 'yearly' : 'monthly');
    }

    function ppUpdatePrices() {
        const prices = ppBilling === 'monthly' ? ppMonthlyPrices : ppYearlyPrices;
        const plans = document.querySelectorAll('.pp-plan');
        plans.forEach(function(plan) {
            const btn = plan.querySelector('[data-plan]');
            if (!btn) return;
            const key = btn.dataset.plan;
            if (!prices[key]) return; // enterprise stays "Custom"
            const priceEl = plan.querySelector('.ppm-price');
            if (priceEl) priceEl.textContent = '₹' + prices[key].toLocaleString('en-IN');
        });
    }

    // ---------- plan selection ----------
    function ppSelectPlan(btn) {
        const plan = btn.dataset.plan;
        console.log('Selected plan:', plan, 'billing:', ppBilling);

        btn.disabled = true;
        const originalText = btn.innerText;
        btn.innerText = 'Please wait...';

        fetch("{{ url('/razorpay/create-order') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    plan_name: plan,
                    billing: ppBilling
                })
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerText = originalText;

                if (!data.order_id) {
                    alert(data.message || 'Something went wrong, try again.');
                    return;
                }

                const options = {
                    key: data.key,
                    amount: data.amount,
                    currency: data.currency,
                    order_id: data.order_id,
                    name: 'White Force Plus',
                    description: plan.charAt(0).toUpperCase() + plan.slice(1) + ' Plan Subscription',
                    handler: function(response) {
                        fetch("{{ route('razorpay.payment-store') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify(response)
                            })
                            .then(res => res.json())
                            .then(result => {
                                window.location.href = result.redirect_url ||
                                    "{{ url('/partner/dashboard') }}";
                            })
                            .catch(() => alert('Payment done, but verification failed. Contact support.'));
                    },
                    prefill: {
                        name: "{{ Auth::user()->name }}",
                        email: "{{ Auth::user()->email }}",
                        contact: "{{ Auth::user()->phone }}"
                    },
                    theme: {
                        color: '#3F3EED'
                    },
                    modal: {
                        ondismiss: function() {
                            console.log('Checkout closed by user');
                        }
                    }
                };

                new Razorpay(options).open();
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerText = originalText;
                console.error(err);
                alert('Order creation failed.');
            });
    }
</script>
