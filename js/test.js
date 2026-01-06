const modal = document.getElementById("modal");
const closeButton = modal.querySelector(".close-button");

closeButton.addEventListener("click", () => {
  modal.style.display = "none";
});

// Open the modal when clicking on the Contact Us button
const contactButton = document.querySelector(".btn-contact");

contactButton.addEventListener("click", () => {
  modal.style.display = "block";
});