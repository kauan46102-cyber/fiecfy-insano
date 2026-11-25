const BASE = (import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api').replace(/\/api\/?$/, '');

export function formatarDuracao(segundos) {
  const total = Math.floor(Number(segundos));

  if (!total || total < 0) return '00:00';

  const minutos = Math.floor(total / 60);
  const resto = total % 60;

  return `${String(minutos).padStart(2, '0')}:${String(resto).padStart(2, '0')}`;
}

export function formatarData(data) {
  if (!data) return '--/--/----';

  const valor = new Date(data);

  if (Number.isNaN(valor.getTime())) return '--/--/----';

  return valor.toLocaleDateString('pt-BR');
}

export function resolverUrlMidia(url) {
  if (!url) return '';

  return url.startsWith('http') ? url : BASE + url;
}
