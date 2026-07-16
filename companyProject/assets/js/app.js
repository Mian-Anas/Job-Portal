// Show modal by id and optionally update message text
function showModal(id, msg = "") {
  const modal = document.getElementById(id);
  if (!modal) return;

  const box = modal.querySelector(".modal-msg");
  if (box && msg) box.innerHTML = msg;

  modal.style.display = "flex";
}

// Hide modal by id
function hideModal(id) {
  const modal = document.getElementById(id);
  if (!modal) return;
  modal.style.display = "none";
}

// Toggle invalid class on form element
function setInvalid(el, on) {
  if (!el) return;
  el.classList.toggle("is-invalid", !!on);
}

// Validate single field with strong regex checks and toggle classes
function validateField(el) {
  if (el.type === "hidden" || el.type === "submit") return true;

  const isRequired = el.hasAttribute("required");

  // Custom validation for file inputs
  if (el.type === "file") {
    const hasFile = el.files && el.files.length > 0;
    if (!hasFile) {
      if (isRequired) {
        el.classList.add("is-invalid");
        el.classList.remove("is-valid");
        return false;
      }
      el.classList.remove("is-invalid");
      el.classList.remove("is-valid");
      return true;
    }

    const file = el.files[0];
    const ext = file.name.split('.').pop().toLowerCase();
    let ok = true;
    if (el.name === "resume") {
      ok = ext === "pdf";
    } else if (el.name === "photo") {
      ok = ["jpg", "jpeg", "png"].includes(ext);
    }

    if (ok) {
      el.classList.remove("is-invalid");
      el.classList.add("is-valid");
    } else {
      el.classList.add("is-invalid");
      el.classList.remove("is-valid");
    }
    return ok;
  }

  const val = (el.value || "").trim();
  const hasValue = val !== "";
  const isRequiredText = el.hasAttribute("required");

  // If empty and not required, clear state
  if (!hasValue && !isRequiredText) {
    el.classList.remove("is-invalid");
    el.classList.remove("is-valid");
    return true;
  }

  // If empty and required
  if (!hasValue && isRequiredText) {
    el.classList.add("is-invalid");
    el.classList.remove("is-valid");
    return false;
  }

  // Strong custom validation checks
  let ok = true;
  if (el.name === "candidate_name") {
    // Words and spaces only
    const nameRegex = /^[a-zA-Z\s]+$/;
    ok = nameRegex.test(val);
  } else if (el.name === "email") {
    // Only Gmail domains accepted
    const gmailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/i;
    ok = gmailRegex.test(val);
  } else if (el.name === "phone" || el.name === "alternate_phone") {
    // Digits only
    const numRegex = /^\d+$/;
    ok = numRegex.test(val);
  } else if (el.name === "experience_years") {
    // Positive decimal / whole number
    const expRegex = /^[0-9]+(\.[0-9]+)?$/;
    ok = expRegex.test(val);
  } else if (el.name === "year_of_passing") {
    // 4 digits year
    const yearRegex = /^\d{4}$/;
    ok = yearRegex.test(val);
  } else {
    // Fallback to browser constraints
    ok = el.checkValidity();
  }

  if (ok) {
    el.classList.remove("is-invalid");
    el.classList.add("is-valid");
  } else {
    el.classList.add("is-invalid");
    el.classList.remove("is-valid");
  }

  return ok;
}

// Validate all form fields and return result
function validateForm(form) {
  const fields = form.querySelectorAll("input, select, textarea");
  let firstBad = null;
  let badCount = 0;

  fields.forEach((el) => {
    const ok = validateField(el);
    if (!ok) {
      badCount++;
      if (!firstBad) firstBad = el;
    }
  });

  return { ok: badCount === 0, firstBad, badCount };
}

// Validate single field quietly (no UI changes)
function checkFieldQuiet(el) {
  if (el.type === "hidden" || el.type === "submit") return true;

  const isRequiredText = el.hasAttribute("required");

  if (el.type === "file") {
    const hasFile = el.files && el.files.length > 0;
    if (!hasFile) return !isRequiredText;
    const ext = el.files[0].name.split('.').pop().toLowerCase();
    if (el.name === "resume") return ext === "pdf";
    if (el.name === "photo") return ["jpg", "jpeg", "png"].includes(ext);
    return true;
  }

  const val = (el.value || "").trim();
  const hasValue = val !== "";
  if (!hasValue) return !isRequiredText;

  if (el.name === "candidate_name") return /^[a-zA-Z\s]+$/.test(val);
  if (el.name === "email") return /^[a-zA-Z0-9._%+-]+@gmail\.com$/i.test(val);
  if (el.name === "phone" || el.name === "alternate_phone") return /^\d+$/.test(val);
  if (el.name === "experience_years") return /^[0-9]+(\.[0-9]+)?$/.test(val);
  if (el.name === "year_of_passing") return /^\d{4}$/.test(val);

  return el.checkValidity();
}

function checkFormReady() {
  const form = document.getElementById("applyForm");
  if (!form) return;
  if (typeof isAdmin !== 'undefined' && isAdmin) return; // Admin can submit anytime

  const fields = form.querySelectorAll("input, select, textarea");
  let allGood = true;
  fields.forEach(el => {
    if (!checkFieldQuiet(el)) allGood = false;
  });

  const btn = form.querySelector('input[type="submit"]');
  if (btn) {
    btn.disabled = !allGood;
    btn.style.opacity = allGood ? '1' : '0.5';
    btn.style.cursor = allGood ? 'pointer' : 'not-allowed';
    btn.title = allGood ? '' : 'Please fill all required fields correctly to submit';
  }
}

// Run after page is fully loaded
document.addEventListener("DOMContentLoaded", () => {
  // Attach close behavior to modal buttons
  document.querySelectorAll("[data-close]").forEach((btn) => {
    btn.addEventListener("click", () => hideModal(btn.getAttribute("data-close")));
  });

  // Handle clicks on missing file links
  document.querySelectorAll(".no-file").forEach((link) => {
    link.addEventListener("click", (e) => {
      e.preventDefault();
      showModal("modalNoFile", link.getAttribute("data-msg") || "File not attached.");
    });
  });

  // Keypress restrictions to block invalid characters instantly while typing
  document.querySelectorAll("input, select, textarea").forEach((el) => {
    if (el.name === "phone" || el.name === "alternate_phone") {
      el.addEventListener("keypress", (e) => {
        if (e.key && !/^[0-9]$/.test(e.key) && e.key !== "Enter") {
          e.preventDefault();
        }
      });
    }
    if (el.name === "candidate_name") {
      el.addEventListener("keypress", (e) => {
        if (e.key && !/^[a-zA-Z\s]$/.test(e.key) && e.key !== "Enter") {
          e.preventDefault();
        }
      });
    }
    if (el.name === "experience_years") {
      el.addEventListener("keypress", (e) => {
        if (e.key && !/^[0-9.]$/.test(e.key) && e.key !== "Enter") {
          e.preventDefault();
        }
      });
    }

    const handleLiveVal = () => {
      // Strip non-alphabets and non-spaces instantly for name field (covers copy-paste)
      if (el.name === "candidate_name") {
        el.value = el.value.replace(/[^a-zA-Z\s]/g, '');
      }
      // Strip non-digits instantly for phone fields to prevent english alphabets (covers copy-paste)
      if (el.name === "phone" || el.name === "alternate_phone") {
        el.value = el.value.replace(/\D/g, '');
      }
      // Strip non-digits and non-dots instantly for experience_years (covers copy-paste)
      if (el.name === "experience_years") {
        el.value = el.value.replace(/[^0-9.]/g, '');
      }
      validateField(el);
      checkFormReady();
    };
    el.addEventListener("input", handleLiveVal);
    el.addEventListener("change", handleLiveVal);
    el.addEventListener("blur", handleLiveVal);
  });
  
  checkFormReady(); // Run once initially to set button state

  // Message container for success / error feedback
  const msgDiv = document.getElementById("message");
  if (!msgDiv) return;

  const params = new URLSearchParams(window.location.search);

  // Show success message if application was submitted
  if (params.get("success") === "1") {
    const appId = params.get("app_id") || "";
    msgDiv.innerHTML =
      `<div class="success-box">✅ Application submitted successfully! Your Application ID: <b>${appId}</b></div>`;
  }

  // Show error message if any error exists
  if (params.get("error")) {
    msgDiv.innerHTML =
      `<div class="error-box">❌ ${decodeURIComponent(params.get("error"))}</div>`;
  }
});
