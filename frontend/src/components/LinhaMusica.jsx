import { Music2, Pause, Play } from 'lucide-react';
import { useTocador } from '../context/ContextoTocador';
import { formatarData, formatarDuracao, resolverUrlMidia } from '../utils/formatadores';

export default function LinhaMusica({ musica, indice, lista }) {
  const { musicaAtual, tocando, tocarMusica } = useTocador();

  const atual = musicaAtual?.id === musica.id;
  const capa = resolverUrlMidia(musica.cover_url || musica.album?.cover_url);
  const duracao = musica.duration_formatted || formatarDuracao(musica.duration);
  const lancamento = musica.released_at_br || formatarData(musica.released_at);

  return (
    <div
      onClick={() => tocarMusica(musica, lista)}
      className={`group flex items-center justify-between gap-3 px-3 md:px-4 py-2.5 rounded-xl transition cursor-pointer ${
        atual
          ? 'bg-violet-600/20 border border-violet-500/40'
          : 'hover:bg-[#1a1530]/90 border border-transparent hover:border-violet-500/15'
      }`}
    >
      <div className="flex items-center gap-3 min-w-0 flex-1">
        <div className="w-7 h-7 flex items-center justify-center text-xs font-semibold text-slate-400 shrink-0">
          {atual && tocando ? (
            <Pause className="w-4 h-4 text-violet-400 fill-violet-400" />
          ) : (
            <>
              <span className="group-hover:hidden">
                {atual ? <Play className="w-4 h-4 text-violet-400 fill-violet-400" /> : indice + 1}
              </span>
              <Play className="w-4 h-4 hidden group-hover:block text-white fill-white" />
            </>
          )}
        </div>

        <div className="w-11 h-11 rounded-lg overflow-hidden bg-violet-950/80 shrink-0 border border-white/5">
          {capa ? (
            <img
              src={capa}
              alt={musica.title}
              loading="lazy"
              className="w-full h-full object-cover"
            />
          ) : (
            <div className="w-full h-full flex items-center justify-center text-violet-400">
              <Music2 className="w-5 h-5" />
            </div>
          )}
        </div>

        <div className="min-w-0 flex-1">
          <p
            className={`text-sm truncate ${
              atual ? 'text-violet-300 font-semibold' : 'text-white font-medium'
            }`}
          >
            {musica.title}
          </p>
          <p className="text-xs text-slate-400 truncate">
            {musica.artist?.name || 'Artista desconhecido'}
            {musica.category ? ` • ${musica.category}` : ''}
          </p>
        </div>
      </div>

      <div className="hidden md:block w-44 truncate text-xs text-slate-400">
        {musica.album?.title || 'Single'}
      </div>
      <div className="hidden lg:block w-28 text-xs text-slate-500">{lancamento}</div>
      <div className="w-14 text-right text-xs font-mono text-slate-400">{duracao}</div>
    </div>
  );
}
