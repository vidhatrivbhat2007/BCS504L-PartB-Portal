document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("regForm");
  if (!form) return;

  const setError = (name, message) => {
    const el = form.querySelector(`.error-msg[data-for="${name}"]`);
    if (el) el.textContent = message;
  };

  const clearErrors = () => {
    form.querySelectorAll(".error-msg").forEach((el) => {
      el.textContent = "";
    });
  };

  form.addEventListener("reset", () => {
    setTimeout(clearErrors, 0);
  });

  form.addEventListener("submit", (e) => {
    clearErrors();
    let valid = true;

    const fullName = (form.elements.full_name?.value || "").trim();
    const usn = (form.elements.usn?.value || "").trim().toUpperCase();
    const email = (form.elements.email?.value || "").trim();
    const phone = (form.elements.phone?.value || "").replace(/\D/g, "");
    const semester = form.elements.semester?.value || "";
    const track = form.elements.track?.value || "";

    if (form.elements.usn) form.elements.usn.value = usn;

    if (fullName.length < 2) {
      setError("full_name", "Enter your full name.");
      valid = false;
    }

    if (!/^[A-Z0-9]{6,15}$/.test(usn)) {
      setError("usn", "USN must be 6-15 letters or numbers.");
      valid = false;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      setError("email", "Enter a valid email address.");
      valid = false;
    }

    if (!/^\d{10}$/.test(phone)) {
      setError("phone", "Enter a 10-digit phone number.");
      valid = false;
    }

    if (!semester) {
      setError("semester", "Select a semester.");
      valid = false;
    }

    if (!track) {
      setError("track", "Select a session track.");
      valid = false;
    }

    if (!valid) {
      e.preventDefault();
    }
  });
});
