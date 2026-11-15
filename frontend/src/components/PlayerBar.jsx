import { useEffect, useState } from 'react';
import { Music2, Pause, Play, SkipBack, SkipForward, Volume2 } from 'lucide-react';
import { usePlayer } from '../context/PlayerContext';
import { formatDuration, resolveMediaUrl } from '../utils/formatters';

export default function PlayerBar() {
  const {
    musicaAtual,
    tocando,
    tempoAtual,
    duracao,
    volume,
    alternarPlay,
    proximaMusica,
    musicaAnterior,
    alterarTempo,
    alterarVolume,
  } = usePlayer();

  const [capaFalhou, setCapaFalhou] = useState(false);

  useEffect(() => {
    setCapaFalhou(false);
  }, [musicaAtual?.id]);

  const capa = resolveMediaUrl(musicaAtual?.cover_url || musicaAtual?.album?.cover_url);
  const total = duracao || musicaAtual?.duration || 0;

  return (
    <footer className="fixed bottom-0 left-0 right-0 z-40 h-20 bg-[#0d0917]/95 backdrop-blur-xl border-t border-violet-500/20 px-4 md:px-6 flex items-center justify-between gap-4">
      <div className="flex items-center gap-3 min-w-0 w-1/3 md:w-64">
        <div className="w-12 h-12 rounded-xl overflow-hidden bg-[#1e1836] border border-violet-500/20 shrink-0 flex items-center justify-center">
          {capa && !capaFalhou ? (
            <img
              src={capa}
              alt={musicaAtual?.title}
              onError={() => setCapaFalhou(true)}
              className="w-full h-full object-cover"
            />
          ) : (
            <Music2 className="w-5 h-5 text-violet-400" />
          )}
        </div>

        <div className="min-w-0">
          <p className="text-sm font-semibold text-white truncate">
            {musicaAtual?.title || 'Selecione uma música'}
          </p>
          <p className="text-xs text-slate-400 truncate">
            {musicaAtual?.artist?.name || 'FIECfy Player'}
          </p>
        </div>
      </div>

      <div className="flex flex-col items-center flex-1 max-w-xl">
        <div className="flex items-center gap-5">
          <button
            type="button"
            onClick={musicaAnterior}
            aria-label="Música anterior"
            className="text-slate-300 hover:text-white cursor-pointer"
          >
            <SkipBack className="w-5 h-5 fill-current" />
          </button>

          <button
            type="button"
            onClick={alternarPlay}
            aria-label={tocando ? 'Pausar' : 'Tocar'}
            className="w-10 h-10 rounded-full bg-white hover:scale-105 text-[#100c1c] flex items-center justify-center shadow-lg transition cursor-pointer"
          >
            {tocando ? (
              <Pause className="w-5 h-5 fill-current" />
            ) : (
              <Play className="w-5 h-5 fill-current ml-0.5" />
            )}
          </button>

          <button
            type="button"
            onClick={proximaMusica}
            aria-label="Próxima música"
            className="text-slate-300 hover:text-white cursor-pointer"
          >
            <SkipForward className="w-5 h-5 fill-current" />
          </button>
        </div>

        <div className="hidden sm:flex items-center gap-2.5 w-full mt-1.5">
          <span className="text-[11px] font-mono text-slate-400 w-10 text-right">
            {formatDuration(tempoAtual)}
          </span>

          <input
            type="range"
            min={0}
            max={total || 0}
            step={1}
            value={Math.min(tempoAtual, total)}
            onChange={(event) => alterarTempo(Number(event.target.value))}
            aria-label="Progresso da música"
            className="flex-1 accent-violet-500 cursor-pointer"
          />

          <span className="text-[11px] font-mono text-slate-400 w-10">
            {formatDuration(total)}
          </span>
        </div>
      </div>

      <div className="hidden md:flex items-center justify-end gap-2.5 w-52">
        <Volume2 className="w-4 h-4 text-slate-300" />

        <input
          type="range"
          min={0}
          max={1}
          step={0.05}
          value={volume}
          onChange={(event) => alterarVolume(Number(event.target.value))}
          aria-label="Volume"
          className="w-24 accent-violet-500 cursor-pointer"
        />
      </div>
    </footer>
  );
}
