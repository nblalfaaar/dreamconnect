// Konfirmasi hapus
document.addEventListener("DOMContentLoaded", function () {
  // Mobile nav toggle
  const navToggle = document.querySelector(".nav-toggle");
  const navMenu = document.querySelector(".nav-menu");
  if (navToggle) {
    // ensure button has accessible attributes
    navToggle.setAttribute("aria-expanded", "false");

    navToggle.addEventListener("click", function (e) {
      e.stopPropagation();
      const isOpen = document.body.classList.toggle("nav-open");
      navToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
    });

    // close when clicking outside the menu
    document.addEventListener("click", function (e) {
      if (!document.body.classList.contains("nav-open")) return;
      if (!navMenu) return;
      const target = e.target;
      if (!navMenu.contains(target) && !navToggle.contains(target)) {
        document.body.classList.remove("nav-open");
        navToggle.setAttribute("aria-expanded", "false");
      }
    });

    // close on Escape
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && document.body.classList.contains("nav-open")) {
        document.body.classList.remove("nav-open");
        navToggle.setAttribute("aria-expanded", "false");
        navToggle.focus();
      }
    });
  }
  const deleteButtons = document.querySelectorAll(".btn-delete");

  deleteButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      if (!confirm("Apakah Anda yakin ingin menghapus data ini?")) {
        e.preventDefault();
      }
    });
  });

  // Auto-hide alerts setelah 5 detik
  const alerts = document.querySelectorAll(".alert");
  alerts.forEach((alert) => {
    setTimeout(() => {
      alert.style.opacity = "0";
      setTimeout(() => {
        if (alert.parentNode) {
          alert.parentNode.removeChild(alert);
        }
      }, 300);
    }, 5000);
  });

  // Form validation
  const forms = document.querySelectorAll("form");
  forms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      const requiredFields = form.querySelectorAll("[required]");
      let valid = true;

      requiredFields.forEach((field) => {
        if (!field.value.trim()) {
          valid = false;
          field.style.borderColor = "#ef4444";

          // Tambahkan pesan error
          let errorMessage = field.parentNode.querySelector(".field-error");
          if (!errorMessage) {
            errorMessage = document.createElement("div");
            errorMessage.className = "field-error";
            errorMessage.style.color = "#ef4444";
            errorMessage.style.fontSize = "0.875rem";
            errorMessage.style.marginTop = "0.25rem";
            field.parentNode.appendChild(errorMessage);
          }
          errorMessage.textContent = "Field ini wajib diisi!";
        } else {
          field.style.borderColor = "";

          // Hapus pesan error
          const errorMessage = field.parentNode.querySelector(".field-error");
          if (errorMessage) {
            errorMessage.remove();
          }
        }
      });

      if (!valid) {
        e.preventDefault();
        // Scroll ke field pertama yang error
        const firstError = form.querySelector("[required]:invalid");
        if (firstError) {
          firstError.scrollIntoView({ behavior: "smooth", block: "center" });
        }
      }
    });
  });

  // Real-time validation untuk required fields
  const requiredFields = document.querySelectorAll("[required]");
  requiredFields.forEach((field) => {
    field.addEventListener("blur", function () {
      if (!this.value.trim()) {
        this.style.borderColor = "#ef4444";
      } else {
        this.style.borderColor = "";
      }
    });
  });

  // Add data-label attributes to table cells for responsive mobile layout
  const responsiveTables = document.querySelectorAll(".table-responsive table");
  responsiveTables.forEach((table) => {
    const headers = Array.from(table.querySelectorAll("thead th")).map((th) => th.innerText.trim());
    table.querySelectorAll("tbody tr").forEach((row) => {
      Array.from(row.children).forEach((cell, i) => {
        if (!cell.hasAttribute("data-label")) {
          cell.setAttribute("data-label", headers[i] || "");
        }
      });
    });
  });

  // Scroll-to-top button behavior
  const scrollBtn = document.querySelector(".scroll-to-top");
  if (scrollBtn) {
    const toggleScrollBtn = () => {
      if (window.scrollY > 300) {
        scrollBtn.classList.add("show");
      } else {
        scrollBtn.classList.remove("show");
      }
    };

    // initial state
    toggleScrollBtn();

    window.addEventListener("scroll", toggleScrollBtn, { passive: true });

    scrollBtn.addEventListener("click", function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: "smooth" });
      this.blur();
    });
  }

  try {
    const heroImage = document.querySelector(".hero-image");
    if (heroImage && "IntersectionObserver" in window) {
      const io = new IntersectionObserver(
        (entries, observer) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add("in-view");
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.2 }
      );
      io.observe(heroImage);
    } else if (heroImage) {
      // Fallback: add class immediately
      heroImage.classList.add("in-view");
    }
  } catch (err) {
    // non-fatal
    console.warn("hero image observer failed", err);
  }
});
