const items = {
    1: { qty: 1, price: 49 },
    2: { qty: 2, price: 18 },
    3: { qty: 1, price: 14 },
};
let discount = 0,
    shippingCost = 0;

function calcTotals() {
    let sub = 0;
    Object.values(items).forEach((i) => {
        sub += i.qty * i.price;
    });
    const discAmt = sub * discount;
    const afterDisc = sub - discAmt;
    const tax = afterDisc * 0.08;
    const grand = afterDisc + shippingCost + tax;

    document.getElementById("subtotalVal").textContent = "$" + sub.toFixed(2);
    document.getElementById("taxVal").textContent = "$" + tax.toFixed(2);
    document.getElementById("grandTotal").textContent = "$" + grand.toFixed(2);
    document.getElementById("submitAmount").textContent =
        "$" + grand.toFixed(2);
    if (discount > 0) {
        document.getElementById("discountRow").style.display = "flex";
        document.getElementById("discountVal").textContent =
            "−$" + discAmt.toFixed(2);
    }
    const total = Object.values(items).reduce((a, b) => a + b.qty, 0);
    document.getElementById("itemCount").textContent = total;
}

function changeQty(id, d) {
    if (items[id].qty + d < 1) return;
    items[id].qty += d;
    document.getElementById("qty-" + id).textContent = items[id].qty;
    document.getElementById("qb-" + id).textContent = items[id].qty;
    document.getElementById("price-" + id).textContent =
        "$" + (items[id].qty * items[id].price).toFixed(2);
    calcTotals();
}

function removeItem(id) {
    const el = document.querySelector(`[data-id="${id}"]`);
    el.style.opacity = "0";
    el.style.transform = "translateX(-10px)";
    setTimeout(() => {
        el.remove();
        items[id].qty = 0;
        calcTotals();
    }, 280);
}

const coupons = { SAVE10: 0.1, NOVA20: 0.2, VIP30: 0.3 };

function applyCoupon() {
    const code = document
        .getElementById("couponInput")
        .value.trim()
        .toUpperCase();
    const msg = document.getElementById("couponMsg");
    const btn = document.getElementById("couponBtn");
    if (coupons[code]) {
        discount = coupons[code];
        msg.className = "coupon-msg ok";
        msg.textContent = `✓ ${discount * 100}% discount applied`;
        btn.textContent = "✓ Applied";
        btn.className = "coupon-btn applied";
        document.getElementById("couponInput").className =
            "coupon-input applied";
        calcTotals();
    } else {
        msg.className = "coupon-msg fail";
        msg.textContent = "✗ Invalid code. Try: SAVE10, NOVA20, VIP30";
    }
}

function updateShipping() {
    const c = document.getElementById("country").value;
    shippingCost = c === "us" || c === "ca" ? 0 : 12.99;
    document.getElementById("shippingVal").textContent =
        shippingCost === 0 ? "Free 🎉" : "$" + shippingCost.toFixed(2);
    calcTotals();
}

function fmtCard(input) {
    let v = input.value.replace(/\D/g, "").substring(0, 16);
    input.value = v.replace(/(.{4})/g, "$1 ").trim();
    let pad = v.padEnd(16, "•");
    document.getElementById("cv-num").textContent = pad
        .replace(/(.{4})/g, "$1 ")
        .trim();
    const b = document.getElementById("cv-brand");
    b.textContent =
        v[0] === "4"
            ? "VISA"
            : v[0] === "5" || v[0] === "2"
              ? "MC"
              : v[0] === "3"
                ? "AMEX"
                : "CARD";
}

function fmtName(i) {
    document.getElementById("cv-name").textContent =
        i.value.toUpperCase() || "FULL NAME";
}

function fmtExp(input) {
    let v = input.value.replace(/\D/g, "").substring(0, 4);
    if (v.length >= 2) v = v.substring(0, 2) + "/" + v.substring(2);
    input.value = v;
    document.getElementById("cv-exp").textContent = v || "MM/YY";
}

function switchPayTab(id, el) {
    document
        .querySelectorAll(".pay-tab")
        .forEach((t) => t.classList.remove("active"));
    document
        .querySelectorAll(".pay-panel")
        .forEach((p) => p.classList.remove("active"));
    el.classList.add("active");
    document.getElementById("pp-" + id).classList.add("active");
}

function walletSelect(el) {
    document
        .querySelectorAll(".wallet-opt")
        .forEach((w) => w.classList.remove("selected"));
    el.classList.add("selected");
}

function liveValidate(input) {
    if (input.value.trim().length > 1) {
        input.classList.add("valid");
        input.classList.remove("has-error");
    }
}

function validateEmail(input) {
    const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value);
    input.classList.toggle("valid", ok);
    input.classList.toggle("has-error", !ok && input.value.length > 3);
    document
        .getElementById("email-err")
        .classList.toggle("show", !ok && input.value.length > 3);
}


function placeOrder() {
    const btn = document.getElementById("submitBtn");
    btn.classList.add("processing");
    document.getElementById("submitSpin").style.display = "block";
    document.getElementById("submitLock").style.display = "none";
    setTimeout(() => {
        btn.classList.remove("processing");
        document.getElementById("submitSpin").style.display = "none";
        document.getElementById("submitLock").style.display = "";
        document.getElementById("orderRef").textContent =
            "#NV-" + Math.floor(Math.random() * 900000 + 100000);
        document.getElementById("successScreen").classList.add("show");
    }, 2400);
}

calcTotals();
