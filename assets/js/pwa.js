if ("serviceWorker" in navigator) {
  window.addEventListener("load", () =>
    navigator.serviceWorker
      .register((window.BCA_BASE || "") + "sw.js")
      .catch(() => {}),
  );
}
