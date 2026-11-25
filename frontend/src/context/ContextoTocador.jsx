import { createContext, useContext, useRef, useState } from 'react';
import { resolverUrlMidia } from '../utils/formatadores';

const ContextoTocador = createContext(null);

export function ProvedorTocador({ children }) {
  const referenciaAudio = useRef(null);
  const [musicaAtual, setMusicaAtual] = useState(null);
  const [fila, setFila] = useState([]);
  const [tocando, setTocando] = useState(false);
  const [tempoAtual, setTempoAtual] = useState(0);
  const [duracao, setDuracao] = useState(0);
  const [volume, setVolume] = useState(0.8);

  function iniciarReproducao() {
    const audio = referenciaAudio.current;
    if (!audio) return;

    audio
      .play()
      .then(() => setTocando(true))
      .catch(() => setTocando(false));
  }

  function alternarPlay() {
    const audio = referenciaAudio.current;
    if (!audio || !musicaAtual) return;

    if (audio.paused) {
      iniciarReproducao();
      return;
    }

    audio.pause();
    setTocando(false);
  }

  function tocarMusica(musica, lista) {
    const audio = referenciaAudio.current;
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

    audio.src = resolverUrlMidia(musica.stream_url || musica.audio_url);
    audio.volume = volume;
    iniciarReproducao();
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
    if (!referenciaAudio.current) return;

    referenciaAudio.current.currentTime = valor;
    setTempoAtual(valor);
  }

  function alterarVolume(valor) {
    setVolume(valor);

    if (referenciaAudio.current) {
      referenciaAudio.current.volume = valor;
    }
  }

  function aoTerminar() {
    if (fila.length) {
      proximaMusica();
      return;
    }

    setTocando(false);
  }

  return (
    <ContextoTocador.Provider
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
        ref={referenciaAudio}
        onTimeUpdate={(evento) => setTempoAtual(evento.target.currentTime)}
        onLoadedMetadata={(evento) => setDuracao(evento.target.duration)}
        onEnded={aoTerminar}
      />
    </ContextoTocador.Provider>
  );
}

export function useTocador() {
  return useContext(ContextoTocador);
}
