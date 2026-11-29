const validateAll = bindRules({
  password: passwordError,
  confirm: (v) => v === byId("password").value ? "" : "Mismatch Password"
});
bindMeter();
applyFlash();
byId("change-form").addEventListener("submit", (e) => { if (!validateAll()) e.preventDefault(); });
