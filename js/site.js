(function () {
  var toggle = document.querySelector(".menu-toggle");
  var nav = document.querySelector("#site-nav");
  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      var open = nav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  var CLINIC = {
    phoneDisplay: "+971 (04) 388 6432",
    whatsapp: "971565402523",
    email: "hr.imcsatwa@gmail.com"
  };

  function value(form, name) {
    var field = form.elements[name];
    return field ? String(field.value || "").trim() : "";
  }

  function showError(form, message) {
    var box = form.querySelector(".error");
    if (box) box.textContent = message || "";
  }

  function buildMessage(form) {
    var lines = [
      "Appointment or enquiry request from the Islamabad Medical Clinic website.",
      "Name: " + value(form, "name"),
      "Phone: " + value(form, "phone")
    ];
    if (value(form, "email")) lines.push("Email: " + value(form, "email"));
    if (value(form, "service")) lines.push("Department: " + value(form, "service"));
    if (value(form, "doctor")) lines.push("Doctor: " + value(form, "doctor"));
    if (value(form, "date")) lines.push("Preferred date: " + value(form, "date"));
    if (value(form, "message")) lines.push("Message: " + value(form, "message"));
    lines.push("Please confirm availability. I have not included sensitive medical history.");
    return lines.join("\n");
  }

  document.querySelectorAll("form[data-clinic-form]").forEach(function (form) {
    var date = form.elements.date;
    if (date) {
      var today = new Date();
      var iso = today.toISOString().slice(0, 10);
      date.min = iso;
    }

    form.addEventListener("submit", function (event) {
      event.preventDefault();
      showError(form, "");
      var name = value(form, "name");
      var phone = value(form, "phone");
      var email = value(form, "email");
      if (!name || !phone) {
        showError(form, "Please enter your name and phone number.");
        return;
      }
      if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showError(form, "Please enter a valid email address, or leave email blank.");
        return;
      }
      if (form.dataset.clinicForm === "appointment" && !value(form, "service")) {
        showError(form, "Please choose a department.");
        return;
      }

      var text = buildMessage(form);
      var result = form.querySelector(".form-result");
      var wa = form.querySelector("[data-send-whatsapp]");
      var mail = form.querySelector("[data-send-email]");
      if (wa) {
        wa.href = "https://wa.me/" + CLINIC.whatsapp + "?text=" + encodeURIComponent(text);
      }
      if (mail) {
        mail.href = "mailto:" + CLINIC.email +
          "?subject=" + encodeURIComponent("Clinic request from " + name) +
          "&body=" + encodeURIComponent(text);
      }
      if (result) result.classList.add("show");
    });
  });
})();
