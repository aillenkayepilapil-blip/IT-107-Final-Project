bindCaptcha();
if (byId("fp1")) {
  const validateAll = bindRules({
    username: (v) => v ? "" : "Username is required.",
    captcha: (v) => v ? "" : "Please enter the characters shown."
  });
  byId("fp1").addEventListener("submit", (e) => { if (!validateAll()) e.preventDefault(); });
}
if (byId("fp2")) {
  const validateAll = bindRules({
    answer: (v) => textError(v, "Answer", 2, 50, false, false),
    answer2: (v) => v === byId("answer").value ? "" : "Answers do not match."
  });
  byId("fp2").addEventListener("submit", (e) => { if (byId("fp-btn").disabled || !validateAll()) e.preventDefault(); });
  if (FLASH.lock > 0) {                           // locked: visible countdown, button disabled
    const until = Date.now() + FLASH.lock * 1000;
    byId("fp-btn").disabled = true;
    const timer = setInterval(() => {
      const s = Math.ceil((until - Date.now()) / 1000);
      if (s <= 0) { clearInterval(timer); byId("fp-btn").disabled = false; byId("countdown").textContent = ""; return; }
      byId("countdown").textContent = `Too many attempts. Try again in ${s} seconds.`;
    }, 250);
  }
}
applyFlash();
