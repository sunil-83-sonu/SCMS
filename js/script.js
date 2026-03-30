document.querySelectorAll("[data-table-filter]").forEach((searchField) => {
    const tableId = searchField.getAttribute("data-table-filter");
    const table = document.getElementById(tableId);

    if (!table) {
        return;
    }

    searchField.addEventListener("input", () => {
        const query = searchField.value.trim().toLowerCase();
        const rows = table.querySelectorAll("tbody tr");

        rows.forEach((row) => {
            const match = row.innerText.toLowerCase().includes(query);
            row.style.display = match ? "" : "none";
        });
    });
});

const setStreamPanelState = (id, shouldOpen) => {
    const section = document.getElementById(id);

    if (!section) {
        return;
    }

    const trigger = document.querySelector(`[data-stream-target="${id}"]`);
    const isOpen = typeof shouldOpen === "boolean" ? shouldOpen : section.classList.contains("hidden");

    section.classList.toggle("hidden", !isOpen);

    if (trigger) {
        trigger.setAttribute("aria-expanded", isOpen ? "true" : "false");
        trigger.textContent = isOpen ? "Hide streams" : "View streams";
        trigger.classList.toggle("is-open", isOpen);
    }
};

document.querySelectorAll("[data-stream-toggle]").forEach((button) => {
    const targetId = button.getAttribute("data-stream-target");

    if (!targetId) {
        return;
    }

    setStreamPanelState(targetId, false);

    button.addEventListener("click", () => {
        const panel = document.getElementById(targetId);

        if (!panel) {
            return;
        }

        setStreamPanelState(targetId, panel.classList.contains("hidden"));
    });
});

window.toggleStreams = (id) => {
    const panel = document.getElementById(id);

    if (!panel) {
        return;
    }

    setStreamPanelState(id, panel.classList.contains("hidden"));
};
