import "./bootstrap";

import Sortable from "sortablejs";

const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute("content");

function collectBoardState() {
    const lists = document.querySelectorAll(".card-list");

    return Array.from(lists).map((list) => {
        const columnId = Number(list.dataset.columnId);

        const cardIds = Array.from(list.querySelectorAll("[data-card-id]")).map(
            (card) => Number(card.dataset.cardId),
        );

        return {
            column_id: columnId,
            card_ids: cardIds,
        };
    });
}

async function saveCardOrder() {
    const columns = collectBoardState();

    const response = await fetch("/cards/reorder", {
        method: "PATCH",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
            Accept: "application/json",
        },
        body: JSON.stringify({ columns }),
    });

    if (!response.ok) {
        throw new Error("Failed to save card order.");
    }

    return response.json();
}

document.addEventListener("DOMContentLoaded", () => {
    const lists = document.querySelectorAll(".card-list");

    lists.forEach((list) => {
        new Sortable(list, {
            group: "shared-cards",
            animation: 150,
            ghostClass: "opacity-50",
            onEnd: async () => {
                try {
                    await saveCardOrder();
                } catch (error) {
                    console.error(error);
                    window.location.reload();
                }
            },
        });
    });
});
