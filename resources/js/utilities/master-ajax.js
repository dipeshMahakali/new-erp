export function getItem({productId, route}) {
    if (!productId) return;
    
    $.ajax({
        type: "GET",
        url: route,
        data: { id: productId }, 
        dataType: "json",
        success: function(response) {
            return response;
        },
        error: function(err) {
            return err;
        }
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