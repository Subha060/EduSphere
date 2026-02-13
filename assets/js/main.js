// Mobile Menu Toggle
const mobileMenuBtn = document.getElementById("mobile-menu-btn");
const mobileMenu = document.getElementById("mobile-menu");

if (mobileMenuBtn) {
  mobileMenuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
    mobileMenu.classList.toggle("active"); // Include active for any leftover custom css
  });
}

// Dark Mode Toggle Logic
function toggleDarkMode() {
  const html = document.documentElement;
  const body = document.body;
  const isDark = html.classList.toggle("dark");

  // Fallback for body class if Tailwind class strategy not working perfectly in all contexts
  body.classList.toggle("dark-mode");

  // Update Button Icon
  const btn = document.getElementById("theme-toggle");
  if (btn) btn.innerHTML = isDark ? "☀️" : "🌙";

  // Save Preference
  localStorage.setItem("theme", isDark ? "dark" : "light");
}

// Check Preference on Load
document.addEventListener("DOMContentLoaded", () => {
  const savedTheme = localStorage.getItem("theme");
  const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;

  if (savedTheme === "dark" || (!savedTheme && prefersDark)) {
    document.documentElement.classList.add("dark");
    document.body.classList.add("dark-mode");
    const btn = document.getElementById("theme-toggle");
    if (btn) btn.innerHTML = "☀️";
  }

  // Initialize AOS Animation Library
  if (typeof AOS !== "undefined") {
    AOS.init({
      duration: 800,
      offset: 100,
      once: true,
      easing: "ease-out-cubic",
    });
  }
});
