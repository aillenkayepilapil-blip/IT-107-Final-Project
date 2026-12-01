// Read-only. Every value is put on the page with textContent, so attacker text (a username typed at log-in)
// is shown as plain text and can never run as code (protection 2).
const el = (tag, text, cls) => { const n = document.createElement(tag); if (text !== undefined && text !== null) n.textContent = String(text); if (cls) n.className = cls; return n; };

// A cell is plain text, or { t: text, c: colour } which is drawn as a coloured pill.
function cell(c) {
  const td = el("td");
  if (c && typeof c === "object") td.appendChild(el("span", c.t, "pill " + c.c));
  else td.textContent = c === null || c === undefined ? "" : String(c);
  return td;
}

function fillTable(table, headers, rows) {
  table.replaceChildren();
  const thead = el("thead"), hr = el("tr");
  headers.forEach((h) => hr.appendChild(el("th", h)));
  thead.appendChild(hr);
  const tbody = el("tbody");
  if (!rows.length) { const tr = el("tr"), td = el("td", "Nothing to show."); td.colSpan = headers.length; tr.appendChild(td); tbody.appendChild(tr); }
  rows.forEach((r) => { const tr = el("tr"); r.forEach((c) => tr.appendChild(cell(c))); tbody.appendChild(tr); });
  table.append(thead, tbody);
}

const SEVERITY = { HIGH: "bad", MEDIUM: "warn", LOW: "mute" };
const eventPill = (t) => ({ t, c: /FAIL|LOCK|BLOCK|REJECT|DENIED|CANCEL|EXPIRED|WRONG/i.test(t) ? "bad" : /SUCCESS|OK|VERIFIED|REGISTERED|CHANGED/i.test(t) ? "good" : "mute" });

function filterQuery() {
  const p = new URLSearchParams();
  [["from", "f-from"], ["to", "f-to"], ["type", "f-type"], ["user", "f-user"], ["ip", "f-ip"]].forEach(([k, id]) => { if (byId(id).value) p.set(k, byId(id).value); });
  return p.toString();
}

async function load() {
  let res;
  try { res = await fetch("php/dashboard_data?" + filterQuery(), { headers: { Accept: "application/json" } }); }
  catch (e) { byId("dash-msg").textContent = "Could not load data."; return; }
  if (!res.ok || !(res.headers.get("content-type") || "").includes("json")) { location.href = "login"; return; }   // logged out
  const d = await res.json();
  byId("dash-msg").hidden = true;
  byId("dash").hidden = false;

  byId("cards").replaceChildren(...d.summary.map(([label, n]) => { const c = el("div", null, "card-stat"); c.append(el("b", n), el("span", label)); return c; }));

  const max = Math.max(1, ...d.hours.map((h) => h.count));
  byId("bars").replaceChildren(...d.hours.map((h) => {
    const col = el("div", null, "bar-col"), track = el("div", null, "bar-track"), bar = el("div", null, "bar" + (h.count === max && h.count > 0 ? " peak" : ""));
    bar.style.height = Math.round((h.count / max) * 100) + "%";
    bar.title = `${h.label}: ${h.count}`;
    bar.appendChild(el("span", h.count, "bar-n" + (h.count === 0 ? " zero" : "")));
    track.appendChild(bar);
    col.append(track, el("span", h.label, "bar-l"));
    return col;
  }));

  fillTable(byId("ips"), ["IP address", "Failures", "Blocked now?"], d.ips.map((i) => [i.ip, i.failures, { t: i.blocked ? "Yes" : "No", c: i.blocked ? "bad" : "good" }]));
  fillTable(byId("flags"), ["Severity", "Pattern", "Target", "Details", "Date"],
    d.flags.map((f) => [{ t: f.severity, c: SEVERITY[String(f.severity).toUpperCase()] || "mute" }, f.pattern, f.target, f.details, f.flag_date]));
  fillTable(byId("events"), ["Time", "Event", "Username typed", "User ID", "IP", "Browser", "Details"],
    d.events.map((v) => [v.created_at, eventPill(v.event_type), v.username_typed, v.user_id, v.ip_address, v.user_agent, v.details]));

  const sel = byId("f-type");
  if (sel.options.length === 1) d.types.forEach((t) => { const o = el("option", t); o.value = t; sel.appendChild(o); });
  byId("refreshed").textContent = "Last refreshed " + d.time + " (updates every 60 seconds)";
}

byId("filters").addEventListener("submit", (e) => { e.preventDefault(); load(); });
load();
setInterval(load, 60000);