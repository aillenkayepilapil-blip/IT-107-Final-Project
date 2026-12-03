(() => {
  const steps = [...document.querySelectorAll(".step")];
  if (!steps.length) return;
  const form = byId("reg-form");
  const next = byId("next"), prev = byId("prev"), submit = byId("reg-submit");
  let n = 1;

  // Silent check: runs the same rules as register.js but does NOT print error messages
  function stepValid(i) {
    return [...steps[i - 1].querySelectorAll("input[id], select[id]")].every((el) => {
      if (!(el.id in rules)) return true;
      return !rules[el.id](el.type === "checkbox" ? el.checked : el.value);
    });
  }

  // Next Step (steps 1-2) and Register (step 3) stay disabled until the current step is valid
  function refresh() {
    let ok = stepValid(n);
    // step 3 also needs a username the server did not report as taken
    if (n === steps.length && byId("username-note").classList.contains("bad")) ok = false;
    next.disabled = !ok;
    submit.disabled = !ok;
  }

  function show(i) {
    n = i;
    steps.forEach((s, k) => { s.hidden = k + 1 !== n; });
    document.querySelectorAll("#steps li").forEach((li) => {
      const k = Number(li.dataset.n);
      li.classList.toggle("active", k === n);
      li.classList.toggle("done", k < n);
      if (k === n) li.setAttribute("aria-current", "step"); else li.removeAttribute("aria-current");
    });
    prev.hidden = n === 1;
    next.hidden = n === steps.length;
    submit.hidden = n !== steps.length;
    const col = document.querySelector(".modal-form");
    if (col) { col.dataset.step = n; col.scrollTo(0, 0); }   // CSS hides the "Sign in" link after step 1; each step starts at the top
    refresh();
  }

  // Check every field of one step and show the messages (used as a second guard on click)
  function stepOk(i) {
    let ok = true;
    steps[i - 1].querySelectorAll("input[id], select[id]").forEach((el) => {
      if (!(el.id in rules)) return;
      const msg = rules[el.id](el.type === "checkbox" ? el.checked : el.value);
      setError(el, msg);
      if (msg) ok = false;
    });
    return ok;
  }

  next.addEventListener("click", () => {
    if (next.disabled) return;
    if (stepOk(n)) show(n + 1);
    else steps[n - 1].querySelector(".invalid")?.focus();
  });
  prev.addEventListener("click", () => show(n - 1));

  // Re-check after every keystroke / selection / tick
  form.addEventListener("input", refresh);
  form.addEventListener("change", refresh);
  form.addEventListener("blur", refresh, true);
  // The username availability note is filled in later by a server reply
  new MutationObserver(refresh).observe(byId("username-note"), { attributes: true, childList: true, characterData: true, subtree: true });

  // A failed submit jumps to the first step that has an error
  form.addEventListener("submit", (e) => {
    if (!e.defaultPrevented) return;
    const bad = document.querySelector(".invalid");
    if (bad) { show(steps.indexOf(bad.closest(".step")) + 1); bad.focus(); }
  });

  // Errors sent back by the server open on the right step
  const first = document.querySelector(".invalid");
  show(first ? steps.indexOf(first.closest(".step")) + 1 : 1);
})();