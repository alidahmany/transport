// Animation des cartes
const cards = document.querySelectorAll(".card");

cards.forEach(card => {
    card.addEventListener("mouseenter", () => {
        card.style.transform = "translateY(-8px)";
    });

    card.addEventListener("mouseleave", () => {
        card.style.transform = "translateY(0)";
    });
});

// Animation au chargement
const elements = document.querySelectorAll(".container, .hero, .card, form, table");

elements.forEach(element => {
    element.style.opacity = "0";
    element.style.transform = "translateY(20px)";
});

window.addEventListener("load", () => {
    elements.forEach((element, index) => {
        setTimeout(() => {
            element.style.transition = "0.6s";
            element.style.opacity = "1";
            element.style.transform = "translateY(0)";
        }, index * 120);
    });
});

// Confirmation suppression
const deleteLinks = document.querySelectorAll("a[href*='delete']");

deleteLinks.forEach(link => {
    link.addEventListener("click", function(e) {
        const confirmation = confirm("Voulez-vous vraiment supprimer cet élément ?");

        if (!confirmation) {
            e.preventDefault();
        }
    });
});