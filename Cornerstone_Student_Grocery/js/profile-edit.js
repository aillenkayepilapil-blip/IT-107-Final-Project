// "Update Information": the registration fields again, pre-filled, as an edit form (same rules as registration).
(() => {
  const modal = byId("edit-modal"), form = byId("edit-form");
  if (!modal || !form) return;
  const opener = byId("edit-open");
  const YEARS = ["1st Year", "2nd Year", "3rd Year", "4th Year", "5th Year"], SCHOOLS = ["CSUCC", "FSUU", "CITCI", "CSU"];
  const ageOf = (v) => { const b = new Date(v), t = new Date(); if (isNaN(b) || b > t) return -1; let a = t.getFullYear() - b.getFullYear(); if (t.getMonth() < b.getMonth() || (t.getMonth() === b.getMonth() && t.getDate() < b.getDate())) a--; return a; };

  const rules = {
    idnum: (v) => !v ? "ID Number is required." : /^\d{4}-\d{4}$/.test(v) ? "" : "ID Number must follow the format xxxx-xxxx.",
    first: (v) => nameError(v, "First Name"),
    middle: (v) => nameError(v, "Middle Name", { optional: true }),
    family: (v) => nameError(v, "Family Name"),
    extother: (v) => byId("ext").value === "Other" ? nameError(v, "Name Extension", { roman: true }) : "",
    birth: (v) => !v ? "Birthdate is required." : new Date(v) > new Date() ? "Birthdate cannot be in the future." : ageOf(v) < 18 ? "You must be at least 18 years old." : "",
    street: (v) => textError(v, "Purok / Street", 3, 50, true, false),
    barangay: (v) => textError(v, "Barangay", 2, 50, false, false),
    city: (v) => textError(v, "Municipality / City", 2, 50, false, false),
    province: (v) => textError(v, "Province", 2, 50, false, false),
    country: (v) => textError(v, "Country", 2, 50, false, false),
    zip: (v) => !v ? "ZIP Code is required." : /^\d{4}$/.test(v) ? "" : "ZIP Code must be exactly 4 digits.",
    school: (v) => SCHOOLS.includes(v) ? "" : "Please select a valid school / university.",
    year: (v) => YEARS.includes(v) ? "" : "Please select a valid year level.",
    mobile: (v) => /^09\d{9}$/.test(v) ? "" : "Mobile number must be 11 digits and start with 09.",
    email: (v) => !v ? "Email is required." : v.length > 100 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? "Please enter a valid email address." : "",
    current: (v) => v ? "" : "Enter your current password to save the changes.",
  };
  const validateAll = bindRules(rules);
  const thisYear = new Date().getFullYear();
  bindDateSelects("birth", thisYear, thisYear - 100);
  byId("birth").dispatchEvent(new Event("change"));                        // show the saved birthdate in the dropdowns
  const syncExt = () => { byId("extother-field").hidden = byId("ext").value !== "Other"; };
  byId("ext").addEventListener("change", syncExt); syncExt();

  let last = null;
  const open = () => { last = document.activeElement; modal.hidden = false; document.body.style.overflow = "hidden"; byId("first").focus(); };
  const close = () => { modal.hidden = true; document.body.style.overflow = ""; if (last) last.focus(); };
  opener.addEventListener("click", open);
  byId("edit-cancel").addEventListener("click", close);
  byId("edit-x").addEventListener("click", close);
  modal.addEventListener("mousedown", (e) => { if (e.target === modal) close(); });
  document.addEventListener("keydown", (e) => { if (e.key === "Escape" && !modal.hidden) close(); });

  form.addEventListener("submit", (e) => {
    if (!validateAll()) { e.preventDefault(); const f = form.querySelector(".invalid"); if (f) f.focus(); }
  });

  applyFlash();                                                            // errors from the server (and what was typed)
  if (modal.dataset.open === "1") { modal.hidden = false; document.body.style.overflow = "hidden"; }
})();
