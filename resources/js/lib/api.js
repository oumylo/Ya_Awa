// Petit client pour l'API JSON de Laravel (routes/api.php)
export class ApiError extends Error {
    constructor(message, status, data) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.data = data;
    }
}

export async function api(url, { method = 'GET', body, signal } = {}) {
    let response;

    try {
        response = await fetch(url, {
            method,
            signal,
            headers: {
                Accept: 'application/json',
                ...(body ? { 'Content-Type': 'application/json' } : {}),
            },
            body: body ? JSON.stringify(body) : undefined,
        });
    } catch (error) {
        if (error.name === 'AbortError') {
            throw error;
        }
        throw new ApiError('Le serveur est momentanément indisponible.', 0, null);
    }

    const data = await response.json().catch(() => null);

    if (!response.ok) {
        throw new ApiError(data?.message || 'Une erreur est survenue.', response.status, data);
    }

    return data;
}
