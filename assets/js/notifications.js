(() => {
  const bell = document.querySelector("[data-notification-bell]");
  if (!bell) return;
  const badge = bell.querySelector(".notification-count");
  const panel = document.querySelector("[data-notification-panel]");
  async function load() {
    try {
      const r = await fetch((window.BCA_BASE || "") + "api/notifications.php", {
        credentials: "same-origin",
      });
      if (!r.ok) return;
      const d = await r.json();
      badge.textContent = d.unread;
      badge.hidden = !d.unread;
      panel.innerHTML = d.items.length
        ? d.items
            .map(
              (n) =>
                `<a href="${n.link || "#"}"><strong>${escapeHtml(n.title)}</strong><small>${escapeHtml(n.message)}</small></a>`,
            )
            .join("")
        : "<p>No notifications.</p>";
    } catch (e) {}
  }
  bell.addEventListener("click", async () => {
    panel.hidden = !panel.hidden;
    if (!panel.hidden) {
      fetch((window.BCA_BASE || "") + "actions/mark-notifications-read.php", {
        method: "POST",
        credentials: "same-origin",
      });
      badge.hidden = true;
    }
  });
  function escapeHtml(v) {
    const d = document.createElement("div");
    d.textContent = v || "";
    return d.innerHTML;
  }
  load();
  setInterval(load, 30000);
})();
