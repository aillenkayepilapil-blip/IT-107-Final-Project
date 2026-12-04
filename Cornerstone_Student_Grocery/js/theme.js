// Applies the saved appearance (light / dark / system) before the page paints.
(() => {
  try {
    const t = localStorage.getItem("cornerstone_theme") || "system";
    const dark = t === "dark" || (t === "system" && matchMedia("(prefers-color-scheme: dark)").matches);
    document.documentElement.dataset.theme = dark ? "dark" : "light";
  } catch (e) { document.documentElement.dataset.theme = "light"; }
})();
