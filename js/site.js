(function () {
  const header = document.querySelector("[data-header]");
  const menu = document.querySelector("[data-menu]");
  const openBtn = document.querySelector("[data-open-menu]");
  const closeBtn = document.querySelector("[data-close-menu]");

  const onScroll = () => {
    if (!header) return;
    header.classList.toggle("is-scrolled", window.scrollY > 8);
  };
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  if (openBtn && menu) {
    openBtn.addEventListener("click", () => menu.showModal());
  }
  if (closeBtn && menu) {
    closeBtn.addEventListener("click", () => menu.close());
  }
  if (menu) {
    menu.addEventListener("click", (event) => {
      if (event.target === menu) menu.close();
    });
  }

  document.querySelectorAll("[data-lead-form]").forEach((form) => {
    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      const status = form.querySelector("[data-status]");
      const data = new FormData(form);
      if (status) status.textContent = "Sending…";
      try {
        const prefix = document.body.getAttribute("data-asset-prefix") || "";
        const response = await fetch(prefix + "api/send-mail.php", {
          method: "POST",
          body: data,
          headers: { Accept: "application/json" },
        });
        const payload = await response.json().catch(() => ({}));
        if (response.ok && payload.ok) {
          if (status) status.textContent = "Thank you. The clinic will contact you to confirm.";
          form.reset();
          return;
        }
      } catch (error) {
        // Fall through to WhatsApp if mail is unavailable on the host.
      }
      const lines = [];
      data.forEach((value, key) => {
        if (key !== "website" && String(value).trim()) lines.push(key + ": " + value);
      });
      window.location.href = "https://wa.me/971565402523?text=" + encodeURIComponent(lines.join("\n"));
    });
  });
})();
