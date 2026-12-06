import { ListMusic, Pause, Play } from 'lucide-react';
import { resolverUrlMidia } from '../utils/formatadores';

export default function CartaoPlaylist({ playlist, aoTocar, tocandoAgora = false }) {
  const capa = resolverUrlMidia(playlist.url_capa);
  const totalFaixas = playlist.total_musicas ?? playlist.musicas?.length ?? 0;

  return (
    <div
      onClick={() => aoTocar(playlist)}
      className="group relative aspect-[4/3.4] rounded-2xl overflow-hidden bg-[#161228] border border-white/[0.08] hover:border-violet-400/60 shadow-xl shadow-black/40 transition-all duration-300 hover:-translate-y-1 cursor-pointer"
    >
      {capa ? (
        <img
          src={capa}
          alt={playlist.nome}
          loading="lazy"
          className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.06]"
        />
      ) : (
        <div className="w-full h-full flex items-center justify-center bg-gradient-to-br from-violet-900/60 to-indigo-950 text-violet-300/60">
          <ListMusic className="w-12 h-12" />
        </div>
      )}

      <div className="absolute inset-0 bg-gradient-to-t from-[#0b0814] via-[#0b0814]/40 to-transparent" />

      <div className="absolute inset-x-0 bottom-0 p-3.5 flex items-end justify-between gap-2">
        <div className="min-w-0 flex-1">
          <h3 className="font-semibold text-sm md:text-[15px] text-white truncate">
            {playlist.nome}
          </h3>
          <p className="text-[11px] text-slate-300/85 truncate mt-0.5">
            {totalFaixas > 0 ? `${totalFaixas} faixas` : playlist.descricao || 'Playlist FIECfy'}
          </p>
        </div>

        <button
          type="button"
          aria-label={`Tocar ${playlist.nome}`}
          className="w-10 h-10 rounded-full bg-[#e9d5ff] hover:bg-white text-[#120e21] flex items-center justify-center shadow-lg shrink-0 transition-transform group-hover:scale-110 cursor-pointer"
        >
          {tocandoAgora ? (
            <Pause className="w-4 h-4 fill-current" />
          ) : (
            <Play className="w-4 h-4 fill-current ml-0.5" />
          )}
        </button>
      </div>
    </div>
  );
}
