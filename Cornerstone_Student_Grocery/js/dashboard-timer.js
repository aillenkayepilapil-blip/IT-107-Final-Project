// After 5 s a pop-up appears; 10 s later the admin is logged out (server session destroyed).
(() => {
  const SHOW_AFTER = 5000, LOGOUT_AFTER = 10;
  const box = document.createElement("div");
  box.className = "ad-overlay"; box.hidden = true;
  box.innerHTML = '<div class="ad-modal" role="alertdialog" aria-labelledby="ad-t"><h2 id="ad-t">Session ending</h2>' +
    '<p>You will be logged out in <b id="ad-left">10</b> seconds.</p><div class="ad-bar"><span id="ad-fill"></span></div>' +
    '<button type="button" class="btn" id="ad-stay">Stay logged in</button></div>';
  document.body.appendChild(box);
  const left = byId("ad-left"), fill = byId("ad-fill");
  let showT, countT, endAt, done = false;

  async function logout() {
    if (done) return; done = true; clearInterval(countT);
    try { await fetch("php/logout", { method: "POST", body: new URLSearchParams({ csrf: csrfToken() }) }); } catch (e) { /* server times out anyway */ }
    location.href = "login";
  }
  function show() {
    box.hidden = false; endAt = Date.now() + LOGOUT_AFTER * 1000;
    countT = setInterval(() => {
      const ms = endAt - Date.now();
      left.textContent = Math.max(0, Math.ceil(ms / 1000));
      fill.style.width = Math.max(0, ms / (LOGOUT_AFTER * 10)) + "%";
      if (ms <= 0) logout();
    }, 200);
  }
  byId("ad-stay").addEventListener("click", async () => {
    try { await fetch("php/keepalive", { method: "POST", body: new URLSearchParams({ csrf: csrfToken() }) }); } catch (e) { /* ignore */ }
    box.hidden = true; clearInterval(countT); showT = setTimeout(show, SHOW_AFTER);
  });
  window.addEventListener("pageshow", (e) => { if (e.persisted) location.reload(); });
  showT = setTimeout(show, SHOW_AFTER);
})();