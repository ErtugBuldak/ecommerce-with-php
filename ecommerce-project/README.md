# Ecommerce Project Frontend

## API configuration

This frontend now supports a decoupled backend via Axios base URL + credentials.

- Copy `.env.example` to `.env.local`
- Set `VITE_API_BASE_URL` to your Laravel backend URL
- `withCredentials` is enabled globally, so the browser will send the guest cart cookie to the API

Examples:

- `VITE_API_BASE_URL=http://127.0.0.1:8000/api`
- `VITE_API_BASE_URL=https://api.example.com/api`

Notes:

- The frontend still calls paths like `/api/products`, so the Axios bootstrap strips a trailing `/api` from `VITE_API_BASE_URL` automatically to avoid `.../api/api/...`
- If `VITE_API_BASE_URL` is not set, the app falls back to relative `/api/...` requests and the Vite proxy in `vite.config.js`
- If the API is on a different origin, Laravel CORS must allow the frontend origin and support credentials
