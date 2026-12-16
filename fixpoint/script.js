alert("FixPoint JavaScript is working!");
// FixPoint — Mobile navigation and WhatsApp contact form

const menuToggle = document.getElementById("menuToggle");
const siteNav = document.getElementById("siteNav");
const contactForm = document.getElementById("contactForm");
const formNote = document.getElementById("formNote");
const yearElement = document.getElementById("year");

// Replace this placeholder with the real business WhatsApp number.
// Format: country code + number, without + or spaces.
const businessWhatsApp = "923XXXXXXXXX";

// Display the current year in the footer.
if (yearElement) {
  yearElement.textContent = new Date().getFullYear();
}

// Mobile navigation toggle.
if (menuToggle && siteNav) {
  menuToggle.addEventListener("click", () => {
    const isOpen = siteNav.classList.toggle("open");

    menuToggle.setAttribute("aria-expanded", String(isOpen));
    menuToggle.textContent = isOpen ? "✕" : "☰";
  });

  // Close the menu after selecting a navigation link.
  siteNav.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      siteNav.classList.remove("open");
      menuToggle.setAttribute("aria-expanded", "false");
      menuToggle.textContent = "☰";
    });
  });
}

// Contact form: prepare a WhatsApp message.
if (contactForm) {
  contactForm.addEventListener("submit", (event) => {
    event.preventDefault();

    const customerName = document
      .getElementById("customerName")
      .value.trim();

    const customerMessage = document
      .getElementById("customerMessage")
      .value.trim();

    if (!customerName || !customerMessage) {
      formNote.textContent = "Please complete both fields.";
      return;
    }

    if (businessWhatsApp.includes("X")) {
      formNote.textContent =
        "Demo mode: replace the placeholder WhatsApp number in script.js before publishing.";
      return;
    }

    const message =
      `Hello! My name is ${customerName}.\n\n` +
      `I need help with:\n${customerMessage}`;

    const whatsappURL =
      `https://wa.me/${businessWhatsApp}?text=${encodeURIComponent(message)}`;

    window.open(whatsappURL, "_blank", "noopener,noreferrer");

    formNote.textContent = "Your WhatsApp message is ready.";
  });
}
