// The browser only helps. The SERVER counts failures and decides the lock (php/inc/web.php, record_failure).
const validateAll = bindRules({
  username: (v) => v ? "" : "Username is required.",
  password: (v) => v ? "" : "Password is required.",
  captcha: (v) => v ? "" : "Please enter the characters shown."
});
bindCaptcha();
applyFlash();
byId("show-pw").addEventListener("change", (e) => { byId("password").type = e.target.checked ? "text" : "password"; });

// "Forgot Password?" link: shown after the seeded number of failures (the server tells us)
if (FLASH.forgot === true) sessionStorage.setItem("cs_forgot", "1");
if (FLASH.forgot === false) sessionStorage.removeItem("cs_forgot");
if (sessionStorage.getItem("cs_forgot")) byId("forgot").hidden = false;

// Lockout countdown. Seconds come from the server; sessionStorage only keeps the display alive after a reload.
const lockLinks = () => [byId("register-link"), ...document.querySelectorAll('.site-header nav a[href="register"]')];
function setLocked(on) {
  byId("login-btn").disabled = on;
  lockLinks().forEach((a) => {
    a.classList.toggle("is-disabled", on);
    if (on) a.setAttribute("aria-disabled", "true"); else a.removeAttribute("aria-disabled");
  });
}
lockLinks().forEach((a) => a.addEventListener("click", (e) => { if (a.classList.contains("is-disabled")) e.preventDefault(); }));

function startCountdown(until) {
  setLocked(true);
  const tick = () => {
    const left = Math.ceil((until - Date.now()) / 1000);
    if (left <= 0) {
      clearInterval(timer);
      sessionStorage.removeItem("cs_lock");
      setLocked(false);
      byId("countdown").textContent = "";
      return;
    }
    byId("countdown").textContent = `Too many attempts. Try again in ${left} seconds.`;
  };
  const timer = setInterval(tick, 250);
  tick();
}
if (FLASH.lock > 0) sessionStorage.setItem("cs_lock", String(Date.now() + FLASH.lock * 1000));
const lockUntil = Number(sessionStorage.getItem("cs_lock") || 0);
if (lockUntil > Date.now()) startCountdown(lockUntil);

byId("login-form").addEventListener("submit", (e) => {
  if (byId("login-btn").disabled || !validateAll()) e.preventDefault();
});
