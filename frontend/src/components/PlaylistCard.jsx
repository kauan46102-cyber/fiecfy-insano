import { ListMusic, Pause, Play } from 'lucide-react';
import { resolveMediaUrl } from '../utils/formatters';

export default function PlaylistCard({ playlist, aoTocar, tocandoAgora = false }) {
  const capa = resolveMediaUrl(playlist.cover_url);

  return (
    <div
      onClick={() => aoTocar(playlist)}
      className="group relative aspect-[4/3.6] rounded-2xl overflow-hidden bg-[#161228] border border-white/[0.08] hover:border-violet-400/50 shadow-xl shadow-black/40 transition-all duration-300 hover:-translate-y-1 cursor-pointer"
    >
      {capa ? (
        <img
          src={capa}
          alt={playlist.name}
          className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        />
      ) : (
        <div className="w-full h-full flex items-center justify-center bg-gradient-to-br from-violet-900/60 to-indigo-950 text-violet-300/60">
          <ListMusic className="w-12 h-12" />
        </div>
      )}

      <div className="absolute inset-0 bg-gradient-to-t from-[#0b0814] via-[#0b0814]/45 to-transparent" />

      <div className="absolute inset-x-0 bottom-0 p-3.5 flex items-end justify-between gap-2">
        <div className="min-w-0 flex-1">
          <h3 className="font-semibold text-sm md:text-[15px] text-white truncate">
            {playlist.name}
          </h3>
          <p className="text-[11px] text-slate-300/85 truncate mt-0.5">
            {playlist.description || 'Playlist • FIECfy'}
          </p>
        </div>

        <button
          type="button"
          aria-label={`Tocar ${playlist.name}`}
          className="w-9 h-9 rounded-full bg-[#e9d5ff] hover:bg-white text-[#120e21] flex items-center justify-center shadow-lg shrink-0 transition-transform group-hover:scale-110 cursor-pointer"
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
