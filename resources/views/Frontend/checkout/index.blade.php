@extends('frontend.master')

@section("title", "Orders")

@section('css')
    <link rel="stylesheet" href="{{ asset('styles/checkout.css') }}">
@endsection

@section('content')
    <div class="checkout-header">
        <h1 class="checkout-title">Checkout</h1>
    </div>

    <div class="checkout-layout">
        <!-- ===== LEFT: FORM ===== -->
        <div class="form-side">
            <!-- CONTACT -->
            <div class="section-title">Contact Information</div>
            <div class="box">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" id="fname" placeholder="John" oninput="liveValidate(this)">
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" id="lname" placeholder="Doe" oninput="liveValidate(this)">
                    </div>
                    <div class="form-group full">
                        <label>Email Address</label>
                        <input type="email" id="email" placeholder="john@example.com" oninput="validateEmail(this)">
                        <div class="field-error" id="email-err">Please enter a valid email</div>
                    </div>
                    <div class="form-group full">
                        <label>Phone Number</label>
                        <input type="tel" id="phone" placeholder="+1 (555) 000-0000" oninput="liveValidate(this)">
                    </div>
                </div>
            </div>

            <!-- PAYMENT -->
            <div class="section-title">Payment Method</div>
            <div class="box">
                <div class="pay-tabs">
                    <div class="pay-tab active" onclick="switchPayTab('card', this)">
                        <span class="tab-icon">💳</span>Card
                    </div>
                    <div class="pay-tab" onclick="switchPayTab('wallet', this)">
                        <span class="tab-icon">📱</span>Wallet
                    </div>
                    <div class="pay-tab" onclick="switchPayTab('cod', this)">
                        <span class="tab-icon">💵</span>Cash
                    </div>
                </div>

                <!-- CARD -->
                <div class="pay-panel active" id="pp-card" data-method="card">
                    <div class="card-visual">
                        <div class="cv-chip"></div>
                        <div class="cv-number" id="cv-num">•••• •••• •••• ••••</div>
                        <div class="cv-bottom">
                            <div>
                                <div class="cv-label">CARD HOLDER</div>
                                <div class="cv-val" id="cv-name">FULL NAME</div>
                            </div>
                            <div style="text-align:right">
                                <div class="cv-label">EXPIRES</div>
                                <div class="cv-val" id="cv-exp">MM/YY</div>
                            </div>
                        </div>
                        <div class="cv-brand" id="cv-brand">VISA</div>
                    </div>
                </div>

                <!-- WALLET -->
                <div class="pay-panel" id="pp-wallet" data-method="wallet">
                    <div class="wallet-opts">
                        <div class="wallet-opt" onclick="walletSelect(this)">
                            <div class="w-icon">🍎</div>
                            <div class="w-name">Apple Pay</div>
                            <div class="w-sub">Face / Touch ID</div>
                        </div>
                        <div class="wallet-opt" onclick="walletSelect(this)">
                            <div class="w-icon">🔵</div>
                            <div class="w-name">Google Pay</div>
                            <div class="w-sub">One-tap checkout</div>
                        </div>
                        <div class="wallet-opt" onclick="walletSelect(this)">
                            <div class="w-icon">🟡</div>
                            <div class="w-name">PayPal</div>
                            <div class="w-sub">Pay securely</div>
                        </div>
                        <div class="wallet-opt" onclick="walletSelect(this)">
                            <div class="w-icon">🔶</div>
                            <div class="w-name">Klarna</div>
                            <div class="w-sub">Buy now, pay later</div>
                        </div>
                    </div>
                </div>

                <!-- COD -->
                <div class="pay-panel" id="pp-cod" data-method="cod">
                    <div class="cod-box">
                        <div class="cod-icon">💵</div>
                        <h3>Cash on Delivery</h3>
                        <p>Your order arrives in 3–5 business days.<br>Pay the courier when you receive it.</p>
                        <span class="cod-note">⚠️ Additional handling fee: <strong>+$4.99</strong></span>
                    </div>
                </div>
            </div>

            <!-- SUBMIT -->
            <button class="submit-btn" id="submitBtn" onclick="placeOrder()">
                <div class="spin" id="submitSpin"></div>
                <span id="submitText">Place Order — <span id="submitAmount">${{ $cartTotal }}</span></span>
                <span id="submitLock">🔐</span>
            </button>
            <div class="secure-note">🔒 Encrypted & secure — PCI DSS compliant</div>

        </div>

        <!-- ===== RIGHT: ORDER SUMMARY ===== -->
        <div class="order-side">

            <!-- ITEMS -->
            <div class="cart-items">
                <div class="cart-header">
                    Your Cart
                    <span style="background:var(--dark);color:white;padding:2px 8px;border-radius:20px;font-size:10px"
                        id="itemCount">{{ $cartProductsCount }}</span>
                </div>
                @foreach ($carts as $c)
                    <div class="cart-item">
                        <div class="item-img">{!! $c->product->checkImage() !!}<div class="item-qty-badge">{{ $c->quantity }}</div>
                        </div>
                        <div class="item-info">
                            <div class="item-name">{{ $c->product->name }}</div>
                        </div>
                        <div class="item-price">{{ $c->product->new_price() }}</div>
                    </div>
                @endforeach

            </div>

            <!-- COUPON -->
            <!-- <div class="coupon-box">
                        <div class="coupon-row">
                            <input type="text" class="coupon-input" id="couponInput" placeholder="PROMO CODE"
                                onkeydown="if(event.key==='Enter') applyCoupon()">
                            <button class="coupon-btn" id="couponBtn" onclick="applyCoupon()">Apply</button>
                        </div>
                        <div class="coupon-msg" id="couponMsg"></div>
                    </div> -->

            <!-- TOTALS -->
            <div class="totals-box">
                <!-- <div class="total-row">
                    <span class="t-label">Subtotal</span>
                    <span class="t-val" id="subtotalVal">$99.00</span>
                </div>
                <div class="total-row discount" id="discountRow" style="display:none">
                    <span class="t-label">Discount</span>
                    <span class="t-val" id="discountVal">−$0.00</span>
                </div>
                <div class="total-row free-ship">
                    <span class="t-label">Shipping</span>
                    <span class="t-val" id="shippingVal">Free 🎉</span>
                </div>
                <div class="total-row">
                    <span class="t-label">Tax (8%)</span>
                    <span class="t-val" id="taxVal">$7.92</span>
                </div> -->
                <div class="total-row grand">
                    <span>Total</span>
                    <span id="grandTotal">${{ $cartTotal }}</span>
                </div>
            </div>

            <!-- TRUST -->
            <div class="trust-box">
                <div class="trust-badge">
                    <div class="t-icon">🔒</div>Secure Pay
                </div>
                <div class="trust-badge">
                    <div class="t-icon">↩️</div>30-day Returns
                </div>
                <div class="trust-badge">
                    <div class="t-icon">🚚</div>Fast Delivery
                </div>
            </div>

        </div>

    </div>

    <!-- SUCCESS -->
    <div class="success-screen" id="successScreen">
        <div class="success-anim">✓</div>
        <div class="success-title">Order Confirmed! 🎉</div>
        <div class="success-sub">Thanks for your order. A confirmation email is on its way and we'll start packing right
            away.</div>
        <div class="order-ref">
            Order Number
            <strong id="orderRef">#NV-000000</strong>
        </div>
        <button class="back-btn" onclick="window.location.replace('{{ route('home') }}')">
            Back to Store
        </button>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/orders.js') }}"></script>
@endsection
