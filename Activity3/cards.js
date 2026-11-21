document.querySelectorAll(".card").forEach((card) => {
    const addButton = card.querySelector(".add");

    addButton.addEventListener("click", () => {
        const added = addButton.getAttribute("aria-pressed") !== "true";
        addButton.setAttribute("aria-pressed", String(added));
        addButton.textContent = added ? "Added" : "Add";
    });

    card.querySelector(".dismiss").addEventListener("click", () => {
        card.remove();
    });
});
