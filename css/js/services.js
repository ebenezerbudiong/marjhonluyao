// Simple service highlight animation
const services = document.querySelectorAll(".service-card");

services.forEach(card => {
  card.addEventListener("mouseover", () => {
    card.style.background = "#f4c542";
    card.style.color = "#222";
  });
  card.addEventListener("mouseout", () => {
    card.style.background = "#fff";
    card.style.color = "#333";
  });
});

// Click alert for demonstration
services.forEach(card => {
  card.addEventListener("click", () => {
    alert(`✨ You clicked on: ${card.querySelector("h3").innerText}`);
  });
});
