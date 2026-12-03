function ageOf(v) {
  const b = new Date(v), t = new Date();
  if (isNaN(b)) return -1;
  if (b > t) return -1;
  let a = t.getFullYear() - b.getFullYear();
  if (t.getMonth() < b.getMonth() || (t.getMonth() === b.getMonth() && t.getDate() < b.getDate())) a--;
  return a;
}
const YEARS = ["1st Year", "2nd Year", "3rd Year", "4th Year", "5th Year"];
const SCHOOLS = ["CSUCC", "FSUU", "CITCI", "CSU"];
const answer = (v) => textError(v, "Answer", 2, 50, false, false);

const rules = {
  idnum: (v) => !v ? "ID Number is required." : /^\d{4}-\d{4}$/.test(v) ? "" : "ID Number must follow the format xxxx-xxxx.",
  first: (v) => nameError(v, "First Name"),
  middle: (v) => nameError(v, "Middle Name", { optional: true }),
  family: (v) => nameError(v, "Family Name"),
  extother: (v) => byId("ext").value === "Other" ? nameError(v, "Name Extension", { roman: true }) : "",
  birth: (v) => {
    if (!v) return "Birthdate is required.";
    const a = ageOf(v);
    return new Date(v) > new Date() ? "Birthdate cannot be in the future." : a < 18 ? "You must be at least 18 years old to register." : "";
  },
  street: (v) => textError(v, "Purok / Street", 3, 50, true, false),
  barangay: (v) => textError(v, "Barangay", 2, 50, false, true),
  city: (v) => textError(v, "Municipality / City", 2, 50, false, true),
  province: (v) => textError(v, "Province", 2, 50, false, true),
  country: (v) => textError(v, "Country", 2, 50, false, true),
  zip: (v) => !v ? "ZIP Code is required." : /^\d{4}$/.test(v) ? "" : "ZIP Code must be exactly 4 digits.",
  school: (v) => SCHOOLS.includes(v) ? "" : "Please select a valid school / university.",
  year: (v) => YEARS.includes(v) ? "" : "Please select a valid year level.",
  mobile: (v) => /^09\d{9}$/.test(v) ? "" : "Mobile number must be 11 digits and start with 09.",
  validuntil: (v) => !v ? "Student ID validity date is required." : new Date(v) < new Date(new Date().toDateString()) ? "Student ID must still be valid today." : "",
  email: (v) => !v ? "Email is required." : v.length > 100 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? "Please enter a valid email address." : "",
  username: usernameError,
  password: passwordError,
  confirm: (v) => v === byId("password").value ? "" : "Passwords do not match.",
  qa1: answer, qa2: answer, qa3: answer,
  captcha: (v) => v ? "" : "Please enter the characters shown.",
  consent: (checked) => checked ? "" : "You must agree to the Privacy Notice to register."
};

const validateAll = bindRules(rules);
bindCaptcha();
bindMeter();
bindPwToggles();
const thisYear = new Date().getFullYear();
bindDateSelects("birth", thisYear, thisYear - 100);
bindDateSelects("validuntil", thisYear, thisYear + 10);

byId("ext").addEventListener("change", (e) => { byId("extother-field").hidden = e.target.value !== "Other"; });
byId("birth").addEventListener("change", (e) => {
  const a = e.target.value ? ageOf(e.target.value) : -1;
  byId("age").value = a >= 0 ? a : "";
});
applyFlash();    // errors and old values sent back by the server

// Live username check: php/check_username (a username counts as free only if the server says so)
let nameCheck = 0;   // lets us ignore a slow reply for a name that was already replaced
byId("username").addEventListener("input", async (e) => {
  const note = byId("username-note"), id = ++nameCheck;
  if (usernameError(e.target.value)) { note.textContent = ""; note.className = "note"; return; }
  note.classList.add("pending");   // keep the old message (and its height) until the server answers: no flicker
  try {
    const res = await fetch("php/check_username", { method: "POST", body: new URLSearchParams({ csrf: csrfToken(), u: e.target.value }) });
    const data = await res.json();
    if (id !== nameCheck) return;
    note.textContent = data.taken ? "Username is already taken." : "Username is available.";
    note.className = "note" + (data.taken ? " bad" : "");
  } catch (err) {
    if (id !== nameCheck) return;
    note.textContent = "Availability will be confirmed when you register.";
    note.className = "note";
  }
});

byId("reg-form").addEventListener("submit", (e) => {
  if (!validateAll()) {
    e.preventDefault();
    const first = document.querySelector(".invalid");
    if (first) first.focus();
  }
});
