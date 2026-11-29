// Read-only. Every value is put on the page with textContent, so attacker text (a username typed at log-in)
// is shown as plain text and can never run as code (protection 2).
const el = (tag, text, cls) => { const n = document.createElement(tag); if (text !== undefined && text !== null) n.textContent = String(text); if (cls) n.className = cls; return n; };

function fillTable(table, headers, rows) {
  table.replaceChildren();
  const thead = el("thead"), hr = el("tr");
  headers.forEach((h) => hr.appendChild(el("th", h)));
  thead.appendChild(hr);
  const tbody = el("tbody");
  if (!rows.length) { const tr = el("tr"), td = el("td", "Nothing to show."); td.colSpan = headers.length; tr.appendChild(td); tbody.appendChild(tr); }
  rows.forEach((r) => { const tr = el("tr"); r.forEach((c) => tr.appendChild(el("td", c === null || c === undefined ? "" : c))); tbody.appendChild(tr); });
  table.append(thead, tbody);
}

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
    const col = el("div", null, "bar-col"), bar = el("div", null, "bar");
    bar.style.height = Math.round((h.count / max) * 100) + "%";
    bar.title = `${h.label}: ${h.count}`;
    col.append(el("span", h.count, "bar-n"), bar, el("span", h.label, "bar-l"));
    return col;
  }));

  fillTable(byId("ips"), ["IP address", "Failures", "Blocked now?"], d.ips.map((i) => [i.ip, i.failures, i.blocked ? "Yes" : "No"]));
  fillTable(byId("flags"), ["Severity", "Pattern", "Target", "Details", "Date"], d.flags.map((f) => [f.severity, f.pattern, f.target, f.details, f.flag_date]));
  fillTable(byId("events"), ["Time", "Event", "Username typed", "User ID", "IP", "Browser", "Details"],
    d.events.map((v) => [v.created_at, v.event_type, v.username_typed, v.user_id, v.ip_address, v.user_agent, v.details]));

  const sel = byId("f-type");
  if (sel.options.length === 1) d.types.forEach((t) => { const o = el("option", t); o.value = t; sel.appendChild(o); });
  byId("refreshed").textContent = "Last refreshed " + d.time + " (updates every 60 seconds)";
}

byId("filters").addEventListener("submit", (e) => { e.preventDefault(); load(); });
load();
setInterval(load, 60000);
