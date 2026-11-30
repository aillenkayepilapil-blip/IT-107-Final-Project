const KEY = "cornerstone_avatar_" + (document.body.dataset.uid || "guest");
const input = document.getElementById("avatar-input");
const msg = document.getElementById("avatar-msg");
const removeBtn = document.getElementById("avatar-remove");

// Show (or clear) the picture in every avatar on the page
function paint(src) {
  document.querySelectorAll("[data-avatar]").forEach((box) => {
    const img = box.querySelector("img");
    img.hidden = !src;
    box.querySelector("b").hidden = !!src;
    if (src) img.src = src;
    else img.removeAttribute("src");
  });
  removeBtn.hidden = !src;
}

try { paint(localStorage.getItem(KEY)); } catch { paint(null); }

input.addEventListener("change", () => {
  const file = input.files[0];
  msg.textContent = "";
  if (!file) return;
  if (!["image/png", "image/jpeg", "image/webp"].includes(file.type)) {
    msg.textContent = "Please choose a PNG, JPG or WebP image.";
    return;
  }
  if (file.size > 2 * 1024 * 1024) {
    msg.textContent = "Image must be 2 MB or smaller.";
    return;
  }
  const reader = new FileReader();
  reader.onload = () => {
    paint(reader.result);
    try { localStorage.setItem(KEY, reader.result); }
    catch { msg.textContent = "Photo shown, but it could not be saved in this browser."; }
  };
  reader.readAsDataURL(file);
});

removeBtn.addEventListener("click", () => {
  try { localStorage.removeItem(KEY); } catch { /* ignore */ }
  input.value = "";
  paint(null);
});