const code = byId("code");
code.addEventListener("input", () => { code.value = code.value.replace(/\D/g, "").slice(0, 6); });
byId("otp-form").addEventListener("submit", (e) => {
  const msg = /^\d{6}$/.test(code.value) ? "" : "Enter the 6-digit code.";
  setError(code, msg);
  if (msg) e.preventDefault();
});
applyFlash();

// Resend OTP: 60-second cooldown with a visible countdown (the server enforces it too)
const resendForm = document.querySelector(".otp-resend");
const resendBtn = byId("resend-btn");
let left = parseInt(resendForm.dataset.wait || "0", 10);
const until = Date.now() + left * 1000;
function tick() {
  const s = Math.ceil((until - Date.now()) / 1000);
  if (s > 0) { resendBtn.disabled = true; resendBtn.textContent = `Resend OTP (wait ${s}s)`; }
  else { resendBtn.disabled = false; resendBtn.textContent = "Resend OTP"; clearInterval(timer); }
}
const timer = setInterval(tick, 250);
tick();
