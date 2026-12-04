// Profile page: QR code, avatar menu (Appearance + Log Out), and the "Update Information" button.
(() => {
  // QR code: built from the student's own data (data-qr), never a picture
  document.querySelectorAll("[data-qr]").forEach((box) => {
    try { box.innerHTML = QR.svg(box.dataset.qr, box.getAttribute("aria-label"), 1); } catch (e) { box.textContent = ""; }
  });

  // Avatar dropdown
  const btn = document.getElementById("menu-btn"), menu = document.getElementById("avatar-menu");
  const close = () => { menu.hidden = true; btn.setAttribute("aria-expanded", "false"); };
  btn.addEventListener("click", (e) => { e.stopPropagation(); const open = menu.hidden; menu.hidden = !open; btn.setAttribute("aria-expanded", String(open)); });
  document.addEventListener("click", (e) => { if (!menu.hidden && !menu.contains(e.target)) close(); });
  document.addEventListener("keydown", (e) => { if (e.key === "Escape" && !menu.hidden) { close(); btn.focus(); } });

  // Appearance
  const sub = document.getElementById("theme-options"), toggle = document.getElementById("appearance-btn");
  toggle.addEventListener("click", () => { sub.hidden = !sub.hidden; toggle.setAttribute("aria-expanded", String(!sub.hidden)); });
  const apply = (t) => {
    try { localStorage.setItem("cornerstone_theme", t); } catch (e) { /* not saved */ }
    const dark = t === "dark" || (t === "system" && matchMedia("(prefers-color-scheme: dark)").matches);
    document.documentElement.dataset.theme = dark ? "dark" : "light";
  };
  let saved = "system"; try { saved = localStorage.getItem("cornerstone_theme") || "system"; } catch (e) { /* default */ }
  document.querySelectorAll('input[name="theme"]').forEach((r) => { r.checked = r.value === saved; r.addEventListener("change", () => apply(r.value)); });
  matchMedia("(prefers-color-scheme: dark)").addEventListener("change", () => { if ((localStorage.getItem("cornerstone_theme") || "system") === "system") apply("system"); });
})();
