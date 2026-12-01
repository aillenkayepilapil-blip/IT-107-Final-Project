(() => {
  const steps = [...document.querySelectorAll(".step")];
  if (!steps.length) return;
  const next = byId("next"), prev = byId("prev"), submit = byId("reg-submit");
  let n = 1;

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
  }

  // Check every field of one step with the same rules register.js uses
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
    if (stepOk(n)) show(n + 1);
    else steps[n - 1].querySelector(".invalid")?.focus();
  });
  prev.addEventListener("click", () => show(n - 1));

  // A failed submit jumps to the first step that has an error
  byId("reg-form").addEventListener("submit", (e) => {
    if (!e.defaultPrevented) return;
    const bad = document.querySelector(".invalid");
    if (bad) { show(steps.indexOf(bad.closest(".step")) + 1); bad.focus(); }
  });

  // Errors sent back by the server open on the right step
  const first = document.querySelector(".invalid");
  show(first ? steps.indexOf(first.closest(".step")) + 1 : 1);
})();