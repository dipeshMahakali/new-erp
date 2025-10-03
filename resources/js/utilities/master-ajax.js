export function getItem({ itemId, route }) {
    if (!itemId) return Promise.reject("No itemId provided");

    return $.ajax({
        type: "GET",
        url: route,
        data: { id: itemId },
        dataType: "json"
    });
}

export function getAccount({ accountId, route }) {
    if (!accountId) return Promise.reject("No accountId provided");

    return $.ajax({
        type: "GET",
        url: route,
        data: { id: accountId },
        dataType: "json"
    });
}