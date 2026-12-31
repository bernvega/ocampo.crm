export async function apiRequest({
    route='',
    method = "GET",
    data = null,
    params = null,
    url="http://localhost:8000",
    headers = {}
}) {
    try {
        // Construcción de query string si hay parámetros

        const queryString = params 
            ? "?" + new URLSearchParams(params).toString()
            : "";
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");            

        const config = {
            method,
            credentials: "same-origin",            
            cache: "no-store",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "X-Requested-With": "XMLHttpRequest",
                ...headers
            }
        };

        if (data) {
            config.body = JSON.stringify(data);
        }

        const response = await fetch(url + route + queryString, config);

        if (response.status === 419) {
            console.error("====== ERROR 419 ======");
            console.error("Ruta:", route);
            console.error("Datos:", data);
            console.error("CSRF:", csrfToken);
            console.error("Cookies:", document.cookie);
        }

        const contentType = response.headers.get("content-type");

        let responseBody = null;

        if (contentType && contentType.includes("application/json")) {
            responseBody = await response.json();
        } else {
            responseBody = await response.text();
        }

        const ok = response.ok;
        return {
            ok,
            status: response.status,
            message: responseBody?.message || (ok ? "OK" : "Error en la petición"),
            data: responseBody?.data || null,
            errors: responseBody.errors || null,
            empty: responseBody.empty || null,
        };

    } catch (error) {
        console.log("API ERROR:", error);
        return {
            ok: false,
            status: 0,
            message: error.message || "Error de red",
            data: null,
            errors: null,
        };
    }
}