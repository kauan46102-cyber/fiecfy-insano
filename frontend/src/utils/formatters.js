const API_URL = import.meta.env.VITE_API_URL || '';

export function formatDuration(segundos) {
  const total = Math.floor(Number(segundos));

  if (!total || total < 0) return '00:00';

  const minutos = Math.floor(total / 60);
  const resto = total % 60;

  return `${String(minutos).padStart(2, '0')}:${String(resto).padStart(2, '0')}`;
}

export function formatDateBR(data) {
  if (!data) return '--/--/----';

  const valor = new Date(data);

  if (Number.isNaN(valor.getTime())) return '--/--/----';

  return valor.toLocaleDateString('pt-BR');
}

export function resolveMediaUrl(url) {
  if (!url) return '';
  if (url.startsWith('http')) return url;

  return `${API_URL.replace(/\/api\/?$/, '')}${url}`;
}
