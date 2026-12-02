// Axios / Fetch global setup can live here
window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
