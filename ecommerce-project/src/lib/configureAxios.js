function normalizeApiBaseUrl(baseUrl) {
  return baseUrl
    .trim()
    .replace(/\/+$/, '')
    .replace(/\/api$/, '');
}

export function configureAxios(axiosInstance) {
  const rawBaseUrl = import.meta.env.VITE_API_BASE_URL;

  if (typeof rawBaseUrl === 'string' && rawBaseUrl.trim() !== '') {
    axiosInstance.defaults.baseURL = normalizeApiBaseUrl(rawBaseUrl);
  }

  axiosInstance.defaults.withCredentials = true;
  axiosInstance.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
}
