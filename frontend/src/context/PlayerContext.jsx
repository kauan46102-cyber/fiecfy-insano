import { createContext, useContext, useRef, useState } from 'react';
import { resolveMediaUrl } from '../utils/formatters';

const PlayerContext = createContext(null);

export function PlayerProvider({ children }) {
  const audioRef = useRef(null);
  const [fila, setFila] = useState([]);
  const [musicaAtual, setMusicaAtual] = useState(null);
  const [tocando, setTocando] = useState(false);
  const [tempoAtual, setTempoAtual] = useState(0);
  const [duracao, setDuracao] = useState(0);
  const [volume, setVolume] = useState(0.8);

  function tocarMusica(musica, lista = []) {
    if (!audioRef.current || !musica) return;

    if (lista.length > 0) {
      setFila(lista);
    }

    if (musicaAtual?.id === musica.id) {
      alternarPlay();
      return;
    }

    setMusicaAtual(musica);
    setTempoAtual(0);
    setDuracao(musica.duration || 0);

    audioRef.current.src = resolveMediaUrl(musica.audio_url);
    audioRef.current.volume = volume;
    audioRef.current
      .play()
      .then(() => setTocando(true))
      .catch(() => setTocando(false));
  }

  function alternarPlay() {
    if (!audioRef.current || !musicaAtual) return;

    if (tocando) {
      audioRef.current.pause();
      setTocando(false);
      return;
    }

    audioRef.current
      .play()
      .then(() => setTocando(true))
      .catch(() => setTocando(false));
  }

  function proximaMusica() {
    if (fila.length === 0 || !musicaAtual) return;

    const indice = fila.findIndex((item) => item.id === musicaAtual.id);
    tocarMusica(fila[(indice + 1) % fila.length], fila);
  }

  function musicaAnterior() {
    if (fila.length === 0 || !musicaAtual) return;

    const indice = fila.findIndex((item) => item.id === musicaAtual.id);
    tocarMusica(fila[indice > 0 ? indice - 1 : fila.length - 1], fila);
  }

  function alterarTempo(tempo) {
    if (!audioRef.current) return;

    audioRef.current.currentTime = tempo;
    setTempoAtual(tempo);
  }

  function alterarVolume(valor) {
    setVolume(valor);

    if (audioRef.current) {
      audioRef.current.volume = valor;
    }
  }

  const valor = {
    fila,
    musicaAtual,
    tocando,
    tempoAtual,
    duracao,
    volume,
    tocarMusica,
    alternarPlay,
    proximaMusica,
    musicaAnterior,
    alterarTempo,
    alterarVolume,
  };

  return (
    <PlayerContext.Provider value={valor}>
      {children}
      <audio
        ref={audioRef}
        onTimeUpdate={() => setTempoAtual(audioRef.current?.currentTime || 0)}
        onLoadedMetadata={() => setDuracao(audioRef.current?.duration || 0)}
        onEnded={proximaMusica}
      />
    </PlayerContext.Provider>
  );
}

export function usePlayer() {
  return useContext(PlayerContext);
}
