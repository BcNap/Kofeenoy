document.addEventListener("DOMContentLoaded", function() {
  const ownersSection = document.getElementById("owners-section");
  const owners = ownersSection.getElementsByClassName("owner");
  const ownersHeader = ownersSection.querySelector(".owners-header");
  const investorsHeader = ownersSection.querySelector(".investors-header");

  function isInViewport(element) {
    const rect = element.getBoundingClientRect();
    return (
      rect.top >= 0 &&
      rect.bottom <= (window.innerHeight || document.documentElement.clientHeight)
    );
  }

  function animateOwners() {
    Array.from(owners).forEach(function(owner) {
      if (isInViewport(owner)) {
        owner.classList.add("fade-in");
      } else {
        owner.classList.remove("fade-in");
      }
    });

    if (isInViewport(ownersHeader)) {
      ownersHeader.style.opacity = "1";
    } else {
      ownersHeader.style.opacity = "0";
    }

    if (isInViewport(investorsHeader)) {
      investorsHeader.style.opacity = "1";
    } else {
      investorsHeader.style.opacity = "0";
    }
  }

  window.addEventListener("scroll", animateOwners);
  animateOwners(); // Run animation initially to show owners in viewport on page load
});
