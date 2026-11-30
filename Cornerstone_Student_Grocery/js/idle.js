// Idle timeout (6 minutes from the seed). The SERVER enforces it; this only warns and logs out neatly.
(() => {
  const mins = parseInt(document.body.dataset.idle || "0", 10);
  if (!mins) return;
  const box = document.getElementById("idle-box"), leftEl = document.getElementById("idle-left");
  let warnTimer, endTimer, countTimer, endAt;

  function arm() {
    clearTimeout(warnTimer); clearTimeout(endTimer); clearInterval(countTimer);
    box.hidden = true;
    endAt = Date.now() + mins * 60000;
    warnTimer = setTimeout(warn, mins * 60000 - 10000);     // warn one minute before
    endTimer = setTimeout(logout, mins * 60000);
  }
  function warn() {
    box.hidden = false;
    const tick = () => { leftEl.textContent = Math.max(0, Math.ceil((endAt - Date.now()) / 1000)); };
    tick();
    countTimer = setInterval(tick, 500);
  }
  async function logout() {
    try { await fetch("php/logout", { method: "POST", body: new URLSearchParams({ csrf: csrfToken() }) }); } catch (e) { /* the server will time out anyway */ }
    location.href = "login";
  }
  document.getElementById("idle-stay").addEventListener("click", async () => {
    try { await fetch("php/keepalive", { method: "POST", body: new URLSearchParams({ csrf: csrfToken() }) }); } catch (e) { /* ignore */ }
    arm();
  });
  // Back button after log-out: if the browser shows a cached copy, reload so the server can say no
  window.addEventListener("pageshow", (e) => { if (e.persisted) location.reload(); });
  arm();
})();
