(() => {
  const modal = byId("modal");
  if (!modal) return;
  document.body.classList.add("no-scroll");

  const focusable = () => [...modal.querySelectorAll("a[href], button, input, select")]
    .filter((el) => !el.disabled && el.offsetParent !== null);

  (modal.querySelector(".invalid") || modal.querySelector("input:not([type=hidden]), select"))?.focus();

  // Click outside the box, or Esc, closes the pop-up
  modal.addEventListener("click", (e) => { if (e.target === modal) location.href = "index"; });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") { location.href = "index"; return; }
    if (e.key !== "Tab") return;
    const items = focusable();
    if (!items.length) return;
    const first = items[0], last = items[items.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  });
})();