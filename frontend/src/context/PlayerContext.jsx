import { createContext, useContext, useRef, useState } from 'react';
import { resolveMediaUrl } from '../utils/formatters';

const PlayerContext = createContext(null);

export function PlayerProvider({ children }) {
  const audioRef = useRef(null);
  const [musicaAtual, setMusicaAtual] = useState(null);
  const [fila, setFila] = useState([]);
  const [tocando, setTocando] = useState(false);
  const [tempoAtual, setTempoAtual] = useState(0);
  const [duracao, setDuracao] = useState(0);
  const [volume, setVolume] = useState(0.8);

  function darPlay() {
    const audio = audioRef.current;
    if (!audio) return;

    audio
      .play()
      .then(() => setTocando(true))
      .catch(() => setTocando(false));
  }

  function alternarPlay() {
    const audio = audioRef.current;
    if (!audio || !musicaAtual) return;

    if (audio.paused) {
      darPlay();
      return;
    }

    audio.pause();
    setTocando(false);
  }

  function tocarMusica(musica, lista) {
    const audio = audioRef.current;
    if (!audio || !musica) return;

    if (lista && lista.length) {
      setFila(lista);
    }

    if (musicaAtual && musicaAtual.id === musica.id) {
      alternarPlay();
      return;
    }

    setMusicaAtual(musica);
    setTempoAtual(0);
    setDuracao(musica.duration || 0);

    audio.src = resolveMediaUrl(musica.stream_url || musica.audio_url);
    audio.volume = volume;
    darPlay();
  }

  function proximaMusica() {
    if (!fila.length || !musicaAtual) return;

    let posicao = fila.findIndex((item) => item.id === musicaAtual.id) + 1;
    if (posicao >= fila.length) posicao = 0;

    tocarMusica(fila[posicao], fila);
  }

  function musicaAnterior() {
    if (!fila.length || !musicaAtual) return;

    let posicao = fila.findIndex((item) => item.id === musicaAtual.id) - 1;
    if (posicao < 0) posicao = fila.length - 1;

    tocarMusica(fila[posicao], fila);
  }

  function alterarTempo(valor) {
    if (!audioRef.current) return;

    audioRef.current.currentTime = valor;
    setTempoAtual(valor);
  }

  function alterarVolume(valor) {
    setVolume(valor);

    if (audioRef.current) {
      audioRef.current.volume = valor;
    }
  }

  function terminou() {
    if (fila.length) {
      proximaMusica();
      return;
    }

    setTocando(false);
  }

  return (
    <PlayerContext.Provider
      value={{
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
      }}
    >
      {children}
      <audio
        ref={audioRef}
        onTimeUpdate={(event) => setTempoAtual(event.target.currentTime)}
        onLoadedMetadata={(event) => setDuracao(event.target.duration)}
        onEnded={terminou}
      />
    </PlayerContext.Provider>
  );
}

export function usePlayer() {
  return useContext(PlayerContext);
}
