// Add to cart simulation
const buttons = document.querySelectorAll(".add-btn");

buttons.forEach(btn => {
  btn.addEventListener("click", () => {
    alert("📚 Book added to cart!");
    btn.innerText = "Added!";
    btn.style.background = "#28a745";
    btn.style.color = "#fff";
  });
});

// Product hover animation (extra)
const cards = document.querySelectorAll(".product-card");

cards.forEach(card => {
  card.addEventListener("mouseover", () => {
    card.style.transform = "scale(1.05)";
  });
  card.addEventListener("mouseout", () => {
    card.style.transform = "scale(1)";
  });
});
