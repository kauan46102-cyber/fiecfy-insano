import { useEffect, useState } from 'react';
import { ChevronLeft, ChevronRight, Menu, Music2, Play, RefreshCw, Search, WifiOff } from 'lucide-react';
import { toast } from 'sonner';
import api from '../servicos/api';
import { useTocador } from '../context/ContextoTocador';
import MenuLateral from '../components/MenuLateral';
import CartaoPlaylist from '../components/CartaoPlaylist';
import CartaoCategoria from '../components/CartaoCategoria';
import LinhaMusica from '../components/LinhaMusica';
import BotaoBrilhante from '../components/BotaoBrilhante';
import BarraPlayer from '../components/BarraPlayer';
import { EsqueletoInicio, EsqueletoLinha } from '../components/CartaoCarregando';

const CATEGORIAS = ['Em alta', 'Músicas', 'Jogos'];

export default function Inicio() {
  const { musicaAtual, tocando, tocarMusica } = useTocador();

  const [playlists, setPlaylists] = useState([]);
  const [musicas, setMusicas] = useState([]);
  const [pagina, setPagina] = useState(1);
  const [ultimaPagina, setUltimaPagina] = useState(1);
  const [total, setTotal] = useState(0);
  const [busca, setBusca] = useState('');
  const [categoria, setCategoria] = useState('');
  const [carregando, setCarregando] = useState(true);
  const [carregandoMusicas, setCarregandoMusicas] = useState(false);
  const [erro, setErro] = useState(false);
  const [menuAberto, setMenuAberto] = useState(false);

  const usuario = JSON.parse(localStorage.getItem('user') || 'null');

  async function carregarCatalogo() {
    setCarregando(true);
    setErro(false);

    try {
      const [respostaPlaylists, respostaMusicas] = await Promise.all([
        api.get('/playlists'),
        api.get('/musicas'),
      ]);

      setPlaylists(respostaPlaylists.data.dados);
      setMusicas(respostaMusicas.data.dados);
      setPagina(respostaMusicas.data.meta.pagina_atual);
      setUltimaPagina(respostaMusicas.data.meta.ultima_pagina);
      setTotal(respostaMusicas.data.meta.total);
    } catch (e) {
      setErro(true);
      toast.error('Não foi possível carregar o catálogo.');
    } finally {
      setCarregando(false);
    }
  }

  useEffect(() => {
    carregarCatalogo();
  }, []);

  async function buscarMusicas(paginaPedida, termo, filtro) {
    setCarregandoMusicas(true);

    try {
      const resposta = await api.get('/musicas', {
        params: {
          page: paginaPedida,
          busca: termo || undefined,
          categoria: filtro || undefined,
        },
      });

      setMusicas(resposta.data.dados);
      setPagina(resposta.data.meta.pagina_atual);
      setUltimaPagina(resposta.data.meta.ultima_pagina);
      setTotal(resposta.data.meta.total);
    } catch (e) {
      toast.error('Erro ao buscar músicas.');
    } finally {
      setCarregandoMusicas(false);
    }
  }

  function buscar(paginaPedida) {
    buscarMusicas(paginaPedida, busca.trim(), categoria);
  }

  function enviarBusca(evento) {
    evento.preventDefault();
    buscar(1);
  }

  function alternarCategoria(nome) {
    const escolhida = categoria === nome ? '' : nome;

    setCategoria(escolhida);
    buscarMusicas(1, busca.trim(), escolhida);
  }

  function tocarPlaylist(playlist) {
    const faixas = playlist.musicas || [];

    if (!faixas.length) {
      toast.info('Esta playlist ainda não possui músicas.');
      return;
    }

    tocarMusica(faixas[0], faixas);
    toast.success(`Tocando "${playlist.nome}"`);
  }

  return (
    <div className="min-h-screen flex bg-[#0b0914] text-white">
      <MenuLateral
        playlists={playlists}
        aoTocar={tocarPlaylist}
        aberto={menuAberto}
        aoFechar={() => setMenuAberto(false)}
      />

      <div className="flex-1 flex flex-col min-w-0 pb-24">
        <header className="sticky top-0 z-30 h-16 px-4 md:px-7 bg-[#0c0916]/90 backdrop-blur-md flex items-center justify-between gap-4 border-b border-white/[0.05]">
          <div className="flex items-center gap-3 flex-1 max-w-lg">
            <button
              type="button"
              onClick={() => setMenuAberto(true)}
              aria-label="Abrir menu"
              className="md:hidden p-2 rounded-xl bg-[#18132b] text-slate-200 border border-violet-500/20"
            >
              <Menu className="w-5 h-5" />
            </button>

            <form onSubmit={enviarBusca} className="relative flex-1">
              <Search className="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" />
              <input
                type="text"
                value={busca}
                onChange={(evento) => setBusca(evento.target.value)}
                placeholder="Buscar músicas ou artistas..."
                className="w-full pl-11 pr-4 py-2 rounded-full bg-[#171425] text-sm text-white placeholder-slate-400 border border-white/[0.06] focus:border-violet-500/50 focus:outline-none"
              />
            </form>
          </div>

          <div className="flex items-center gap-2.5">
            <div className="hidden sm:flex flex-col items-end leading-tight">
              <span className="text-xs font-semibold text-white truncate max-w-[140px]">
                {usuario?.nome || 'Ouvinte'}
              </span>
              <span className="text-[10px] text-slate-400">Ouvinte FIECfy</span>
            </div>
            <img
              src="/assets/avatar_anime.jpg"
              alt="Avatar"
              className="w-9 h-9 rounded-full object-cover border border-violet-500/40"
            />
          </div>
        </header>

        <main className="flex-1 p-4 md:p-7 max-w-7xl w-full mx-auto space-y-8">
          {carregando ? (
            <EsqueletoInicio />
          ) : erro ? (
            <div className="rounded-3xl bg-[#161228] border border-violet-500/20 p-10 text-center max-w-lg mx-auto mt-10">
              <div className="w-14 h-14 rounded-2xl bg-rose-500/15 text-rose-400 flex items-center justify-center mx-auto mb-4">
                <WifiOff className="w-7 h-7" />
              </div>
              <h2 className="text-lg font-bold text-white">Servidor indisponível</h2>
              <p className="text-sm text-slate-400 mt-2 mb-6">
                Verifique se a API Laravel está rodando em http://127.0.0.1:8000
              </p>
              <BotaoBrilhante onClick={carregarCatalogo}>
                <RefreshCw className="w-4 h-4" />
                <span>Tentar novamente</span>
              </BotaoBrilhante>
            </div>
          ) : (
            <>
              <section className="relative overflow-hidden rounded-3xl border border-violet-500/20 bg-[#150d29] min-h-[230px] p-6 sm:p-8 flex flex-col justify-between shadow-2xl shadow-violet-950/50">
                <div className="absolute inset-y-0 right-0 w-full sm:w-3/5 pointer-events-none">
                  <img
                    src="/assets/hero_gojo_right.jpg"
                    alt="Banner FIECfy"
                    className="w-full h-full object-cover object-center opacity-90"
                  />
                  <div
                    className="absolute inset-0"
                    style={{
                      background:
                        'linear-gradient(90deg, #150d29 0%, rgba(21,13,41,0.92) 25%, rgba(21,13,41,0.35) 60%, rgba(21,13,41,0.12) 100%)',
                    }}
                  />
                </div>

                <div className="relative z-10 max-w-md pt-1">
                  <p className="text-lg font-semibold text-white/95">Bem-vindo ao</p>
                  <h1 className="text-4xl sm:text-5xl font-extrabold tracking-tight leading-none mt-0.5">
                    <span className="text-white">FIEC</span>
                    <span className="text-[#9333ea]">fy</span>
                  </h1>
                  <p className="text-sm text-slate-200/90 mt-2.5">Sua música, do seu jeito.</p>

                  <div className="mt-5 flex flex-wrap items-center gap-3">
                    <BotaoBrilhante onClick={() => musicas[0] && tocarMusica(musicas[0], musicas)}>
                      <Play className="w-4 h-4 fill-white" />
                      <span>Ouvir agora</span>
                    </BotaoBrilhante>

                    <span className="text-xs text-slate-300/80">
                      {total} faixas • {playlists.length} playlists
                    </span>
                  </div>
                </div>
              </section>

              <section>
                <div className="flex items-end justify-between mb-3.5">
                  <h2 className="text-lg md:text-xl font-bold text-white">Feito para você</h2>
                  <span className="text-xs text-slate-400">{playlists.length} playlists</span>
                </div>

                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                  {playlists.map((playlist) => (
                    <CartaoPlaylist
                      key={playlist.id}
                      playlist={playlist}
                      tocandoAgora={
                        tocando && playlist.musicas?.some((musica) => musica.id === musicaAtual?.id)
                      }
                      aoTocar={tocarPlaylist}
                    />
                  ))}
                </div>
              </section>

              <section>
                <div className="flex items-center justify-between mb-3.5">
                  <h2 className="text-lg md:text-xl font-bold text-white">Navegue por categoria</h2>
                  {categoria && (
                    <button
                      type="button"
                      onClick={() => alternarCategoria(categoria)}
                      className="text-xs text-violet-400 hover:text-violet-300 cursor-pointer"
                    >
                      Limpar filtro ({categoria})
                    </button>
                  )}
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                  {CATEGORIAS.map((nome) => (
                    <CartaoCategoria
                      key={nome}
                      nome={nome}
                      ativo={categoria === nome}
                      aoClicar={alternarCategoria}
                    />
                  ))}
                </div>
              </section>

              <section className="rounded-3xl bg-[#130f22]/75 border border-white/[0.06] p-4 md:p-6">
                <div className="flex flex-wrap items-center justify-between gap-3 mb-4">
                  <div>
                    <h2 className="text-lg md:text-xl font-bold text-white">
                      {categoria ? `Músicas em ${categoria}` : 'Catálogo de Músicas'}
                    </h2>
                    <p className="text-xs text-slate-400 mt-0.5">
                      {total} faixas • Página {pagina} de {ultimaPagina}
                    </p>
                  </div>

                  {ultimaPagina > 1 && (
                    <div className="flex items-center gap-2">
                      <button
                        type="button"
                        disabled={pagina <= 1 || carregandoMusicas}
                        onClick={() => buscar(pagina - 1)}
                        aria-label="Página anterior"
                        className="p-2 rounded-xl bg-[#1c1633] hover:bg-violet-600/30 disabled:opacity-40 text-slate-200 border border-violet-500/20 cursor-pointer"
                      >
                        <ChevronLeft className="w-4 h-4" />
                      </button>

                      <span className="text-xs text-slate-300 px-2">
                        {pagina} / {ultimaPagina}
                      </span>

                      <button
                        type="button"
                        disabled={pagina >= ultimaPagina || carregandoMusicas}
                        onClick={() => buscar(pagina + 1)}
                        aria-label="Próxima página"
                        className="p-2 rounded-xl bg-[#1c1633] hover:bg-violet-600/30 disabled:opacity-40 text-slate-200 border border-violet-500/20 cursor-pointer"
                      >
                        <ChevronRight className="w-4 h-4" />
                      </button>
                    </div>
                  )}
                </div>

                <div className="hidden md:flex items-center justify-between gap-3 px-4 py-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500 border-b border-white/[0.06] mb-2">
                  <div className="flex-1">Título</div>
                  <div className="w-44">Álbum</div>
                  <div className="hidden lg:block w-28">Lançamento</div>
                  <div className="w-14 text-right">Duração</div>
                </div>

                {carregandoMusicas ? (
                  <div className="space-y-2">
                    {[1, 2, 3, 4].map((n) => (
                      <EsqueletoLinha key={n} />
                    ))}
                  </div>
                ) : musicas.length === 0 ? (
                  <div className="py-12 text-center text-slate-400">
                    <Music2 className="w-10 h-10 mx-auto mb-2 text-violet-400/50" />
                    <p className="text-sm">Nenhuma música encontrada.</p>
                  </div>
                ) : (
                  <div className="space-y-1">
                    {musicas.map((musica, indice) => (
                      <LinhaMusica
                        key={musica.id}
                        musica={musica}
                        indice={(pagina - 1) * 15 + indice}
                        lista={musicas}
                      />
                    ))}
                  </div>
                )}
              </section>
            </>
          )}
        </main>
      </div>

      <BarraPlayer />
    </div>
  );
}
