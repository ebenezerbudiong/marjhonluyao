// Simple fade-in effect on scroll
const aboutSection = document.querySelector(".about");

window.addEventListener("scroll", () => {
  const sectionPos = aboutSection.getBoundingClientRect().top;
  const screenPos = window.innerHeight / 1.3;

  if (sectionPos < screenPos) {
    aboutSection.style.opacity = "1";
    aboutSection.style.transform = "translateY(0)";
    aboutSection.style.transition = "all 1s ease";
  }
});

// about.js

document.addEventListener("DOMContentLoaded", () => {
  const menuToggle = document.querySelector(".menu-toggle");
  const navUl = document.querySelector("nav ul");

  menuToggle.addEventListener("click", () => {
    navUl.classList.toggle("show");

    // switch between hamburger and close icon
    if (navUl.classList.contains("show")) {
      menuToggle.innerHTML = '<i class="fa-solid fa-xmark"></i>';
    } else {
      menuToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
    }
  });
});
