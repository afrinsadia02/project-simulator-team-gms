
function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidName(name) {
  const n = name.trim();
  if (!n) return false;

  return /^[A-Za-z][A-Za-z.\-\s]*$/.test(n);
}

function showFieldError(inputEl, msg) {
  if (!inputEl) return;

  inputEl.classList.add("input-error");

  let err = inputEl.parentElement.querySelector(".field-error");
  if (!err) {
    err = document.createElement("div");
    err.className = "field-error";
    inputEl.parentElement.appendChild(err);
  }
  err.textContent = msg;
}

function clearFieldError(inputEl) {
  if (!inputEl) return;

  inputEl.classList.remove("input-error");
  const err = inputEl.parentElement.querySelector(".field-error");
  if (err) err.remove();
}

function clearAllErrors(form) {
  form.querySelectorAll(".input-error").forEach(el => el.classList.remove("input-error"));
  form.querySelectorAll(".field-error").forEach(el => el.remove());
}


function initLoginValidation() {
  const form = document.getElementById("loginForm");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    clearAllErrors(form);

    const email = form.querySelector('input[name="email"]');
    const password = form.querySelector('input[name="password"]');

    let ok = true;

    if (!email.value.trim()) {
      ok = false;
      showFieldError(email, "Email is required.");
    } else if (!isValidEmail(email.value.trim())) {
      ok = false;
      showFieldError(email, "Enter a valid email.");
    }

    if (!password.value.trim()) {
      ok = false;
      showFieldError(password, "Password is required.");
    } else if (password.value.trim().length < 6) {
      ok = false;
      showFieldError(password, "Password must be at least 6 characters.");
    }

    if (!ok) e.preventDefault();
  });
}


function initSignupValidation() {
  const form = document.getElementById("signupForm");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    clearAllErrors(form);

    const name = form.querySelector('input[name="name"]');
    const email = form.querySelector('input[name="email"]');
    const password = form.querySelector('input[name="password"]');
    const confirmPassword = form.querySelector('input[name="confirm_password"]');

    let ok = true;

    if (!name.value.trim()) {
      ok = false;
      showFieldError(name, "Name is required.");
    } else if (!isValidName(name.value)) {
      ok = false;
      showFieldError(
        name,
        "Name must start with a letter and can contain only letters, dot (.), dash (-) and spaces."
      );
    }

    if (!email.value.trim()) {
      ok = false;
      showFieldError(email, "Email is required.");
    } else if (!isValidEmail(email.value.trim())) {
      ok = false;
      showFieldError(email, "Enter a valid email.");
    }

    if (!password.value.trim()) {
      ok = false;
      showFieldError(password, "Password is required.");
    } else if (password.value.trim().length < 6) {
      ok = false;
      showFieldError(password, "Password must be at least 6 characters.");
    }

    if (!confirmPassword.value.trim()) {
      ok = false;
      showFieldError(confirmPassword, "Confirm password is required.");
    } else if (confirmPassword.value.trim() !== password.value.trim()) {
      ok = false;
      showFieldError(confirmPassword, "Passwords do not match.");
    }

    if (!ok) e.preventDefault();
  });
}


function initCartQtyValidation() {
  document.querySelectorAll(".qty-input").forEach(input => {
    input.addEventListener("input", () => {
      input.value = input.value.replace(/[^\d]/g, "");
      if (input.value === "") input.value = "1";
    });
  });
}


function initAjaxCartUpdate() {
  const cartTable = document.getElementById("cartTable");
  if (!cartTable) return;

  cartTable.addEventListener("submit", async function (e) {
    const form = e.target;
    if (!form.classList.contains("cart-update-form")) return;

    e.preventDefault();

    const cartId = form.querySelector('input[name="cart_id"]').value;
    const qtyEl = form.querySelector('input[name="qty"]');
    const qty = parseInt(qtyEl.value || "1", 10);

    clearFieldError(qtyEl);

    if (isNaN(qty) || qty <= 0) {
      showFieldError(qtyEl, "Quantity must be a positive number.");
      return;
    }

    const url = form.getAttribute("action");

    try {
      const res = await fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
          action: "ajax_update",
          cart_id: cartId,
          qty: String(qty)
        })
      });

      const data = await res.json();

      if (!data.ok) {
        alert(data.message || "Update failed.");
        return;
      }

      const lineTotalEl = document.getElementById("lineTotal-" + cartId);
      if (lineTotalEl) lineTotalEl.textContent = data.line_total;

      const grandTotalEl = document.getElementById("grandTotal");
      if (grandTotalEl) grandTotalEl.textContent = data.grand_total;

    } catch (err) {
      console.error(err);
      alert("Network error. Please try again.");
    }
  });
}


document.addEventListener("DOMContentLoaded", () => {
  initLoginValidation();
  initSignupValidation();
  initCartQtyValidation();
  initAjaxCartUpdate();
});
