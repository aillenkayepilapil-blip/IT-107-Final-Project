// Seed values for D1 = 1, D2 = 8 (section 2.2). The server (php/inc/core.php) has the same numbers and is the real judge.
const SEED = { usernameMin: 7, usernameMax: 19, passwordMin: 8, nameMax: 28, forgotAfter: 3, lockSeconds: [16, 32, 64] };
const byId = (id) => document.getElementById(id);
const titleCase = (w) => w.length > 0 && w === w[0].toUpperCase() + w.slice(1).toLowerCase();

// Shows the message directly under the field
function setError(input, msg) {
  const field = input.closest(".field");
  let p = field.querySelector(".error");
  if (!p) { p = document.createElement("p"); p.className = "error"; p.setAttribute("role", "alert"); field.appendChild(p); }
  p.textContent = msg;
  input.classList.toggle("invalid", !!msg);
  field.querySelectorAll(".date-row select").forEach((sel) => sel.classList.toggle("invalid", !!msg));
}

function nameError(v, label, o = {}) {
  if (!v) return o.optional ? "" : `${label} is required.`;
  if (o.roman && /^[IVX]+$/.test(v)) return "";
  if (v !== v.trim()) return "Spaces at the start or end are not allowed.";
  if (/\s{2,}/.test(v)) return "Double space is not allowed.";
  if (/\d/.test(v)) return `Numbers are not allowed in ${label}.`;
  if (/[^A-Za-z ]/.test(v)) return `Special characters are not allowed in ${label}.`;
  if (v.length < 2) return `${label} must be at least 2 characters.`;
  if (v.length > SEED.nameMax) return `${label} must not exceed ${SEED.nameMax} characters.`;
  if (/(.)\1\1/i.test(v)) return "Three consecutive identical letters are not allowed.";
  if (v === v.toUpperCase()) return "Do not use all capital letters.";
  const words = v.split(" ");
  if (words.some((w) => /^[a-z]/.test(w))) return "First letter of your name must be capital.";
  if (!words.every(titleCase)) return "Only the first letter of each word may be capital.";
  return "";
}

function textError(v, label, min, max, digits, title) {
  if (!v) return `${label} is required.`;
  if (v !== v.trim()) return "Spaces at the start or end are not allowed.";
  if (/\s{2,}/.test(v)) return "Double space is not allowed.";
  if (!(digits ? /^[A-Za-z0-9 ]+$/ : /^[A-Za-z ]+$/).test(v)) return `${label} may contain ${digits ? "letters, numbers and spaces" : "letters and spaces"} only.`;
  if (v.length < min) return `${label} must be at least ${min} characters.`;
  if (v.length > max) return `${label} must not exceed ${max} characters.`;
  if (title && !v.split(" ").every(titleCase)) return `${label} must be in Title Case.`;
  return "";
}

function usernameError(v) {
  if (!v) return "Username is required.";
  if (!/^[A-Za-z][A-Za-z0-9]*$/.test(v)) return "Username must start with a letter and use letters and digits only.";
  if (v.length < SEED.usernameMin) return `Username must be at least ${SEED.usernameMin} characters.`;
  if (v.length > SEED.usernameMax) return `Username must not exceed ${SEED.usernameMax} characters.`;
  return "";
}

// Weak: too short or fewer than 3 kinds of characters. Strong: all 4 kinds and (minimum + 4) characters.
function strength(p) {
  const kinds = [/[a-z]/, /[A-Z]/, /\d/, /[^A-Za-z0-9]/].filter((r) => r.test(p)).length;
  if (p.length < SEED.passwordMin || kinds < 3) return "Weak";
  return kinds === 4 && p.length >= SEED.passwordMin + 4 ? "Strong" : "Medium";
}

function passwordError(v) {
  if (!v) return "Password is required.";
  if (v.length < SEED.passwordMin) return `Password must be at least ${SEED.passwordMin} characters.`;
  if (v.length > 64) return "Password must not exceed 64 characters.";
  if (strength(v) === "Weak") return "Password is too weak. Mix upper and lower case letters, numbers and symbols.";
  return "";
}

// The live strength meter (register and change password pages)
function bindMeter() {
  const pw = byId("password");
  if (!pw || !byId("meter")) return;
  pw.addEventListener("input", (e) => {
    const s = e.target.value ? strength(e.target.value) : "";
    byId("meter").className = "meter " + s.toLowerCase();
    byId("meter-label").textContent = "Strength: " + (s || "-");
  });
}

// CAPTCHA is an image made by the server (php/captcha.php). The browser never knows the answer.
function refreshCaptcha() {
  const img = byId("captcha-img");
  if (img) img.src = "php/captcha?t=" + Date.now();
  const c = byId("captcha");
  if (c) c.value = "";
}
function bindCaptcha() {
  const b = byId("captcha-refresh");
  if (b) b.addEventListener("click", refreshCaptcha);
}

// Validate on blur/change; returns a function that checks every field
function bindRules(rules) {
  const run = (id) => {
    const el = byId(id);
    const msg = rules[id](el.type === "checkbox" ? el.checked : el.value);
    setError(el, msg);
    return msg;
  };
  Object.keys(rules).forEach((id) => {
    const el = byId(id);
    const evt = el.tagName === "SELECT" || el.type === "checkbox" ? "change" : "blur";
    el.addEventListener(evt, () => run(id));
  });
  return () => Object.keys(rules).map(run).every((m) => !m);
}

// Messages sent back by the server (after a redirect) are in <body data-flash="...">
const FLASH = (() => { try { return JSON.parse(document.body.dataset.flash || "{}") || {}; } catch (e) { return {}; } })();
function setFormError(msg) { const p = byId("form-error"); if (p) p.textContent = msg || ""; }
function applyFlash() {
  const old = FLASH.old || {};
  Object.keys(old).forEach((k) => {
    const el = byId(k);
    if (!el || el.type === "password") return;
    if (el.type === "checkbox") el.checked = !!old[k]; else el.value = old[k];
    el.dispatchEvent(new Event("change"));
  });
  const errs = FLASH.errors || {};
  Object.keys(errs).forEach((k) => {
    if (k === "form") { setFormError(errs[k]); return; }
    const el = byId(k);
    if (el) setError(el, errs[k]);
  });
  const m = byId("flash-msg");
  if (m && FLASH.msg) m.textContent = FLASH.msg;
  const first = document.querySelector(".invalid");
  if (first) first.focus();
}
function csrfToken() { return document.querySelector('meta[name="csrf"]').content; }

// ---- Month / Day / Year dropdowns ----
const MONTHS = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
function bindDateSelects(id, firstYear, lastYear) {
  const hidden = byId(id), m = byId(id + "_m"), d = byId(id + "_d"), y = byId(id + "_y");
  if (!hidden || !m || !d || !y) return;
  const add = (sel, v, text) => { const o = document.createElement("option"); o.value = v; o.textContent = text; sel.appendChild(o); };
  MONTHS.forEach((name, i) => add(m, String(i + 1), name));
  const step = firstYear <= lastYear ? 1 : -1;
  for (let yr = firstYear; yr !== lastYear + step; yr += step) add(y, String(yr), String(yr));
  const pad = (n) => String(n).padStart(2, "0");

  // Only offer days that exist in the chosen month/year (Feb 30 cannot be picked)
  function fillDays() {
    const keep = d.value;
    const days = m.value && y.value ? new Date(Number(y.value), Number(m.value), 0).getDate() : 31;
    d.length = 1;
    for (let i = 1; i <= days; i++) add(d, String(i), String(i));
    d.value = keep && Number(keep) <= days ? keep : "";
  }
  const compose = () => (m.value && d.value && y.value ? `${y.value}-${pad(m.value)}-${pad(d.value)}` : "");

  function sync() {
    fillDays();
    hidden.value = compose();
    hidden.dispatchEvent(new Event("change"));                      // updates the age box
    if (hidden.value) hidden.dispatchEvent(new Event("blur"));      // runs the field's validation rule
  }
  [m, d, y].forEach((s) => s.addEventListener("change", sync));

  // When the server sends an old value back, show it in the dropdowns
  hidden.addEventListener("change", () => {
    if (hidden.value === compose()) return;
    const [yy, mm, dd] = hidden.value.split("-");
    if (!yy || !mm || !dd) return;
    y.value = String(Number(yy)); m.value = String(Number(mm)); fillDays(); d.value = String(Number(dd));
  });
  fillDays();
}

// ---- Show/hide password buttons ----
function bindPwToggles() {
  document.querySelectorAll(".pw-toggle").forEach((b) => {
    b.addEventListener("click", () => {
      const input = byId(b.dataset.target);
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      b.classList.toggle("on", show);
      b.setAttribute("aria-pressed", String(show));
      b.setAttribute("aria-label", show ? "Hide password" : "Show password");
    });
  });
}