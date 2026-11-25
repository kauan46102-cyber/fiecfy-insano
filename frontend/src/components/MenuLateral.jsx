import { Home, ListMusic, LogOut, Music2, X } from 'lucide-react';
import { NavLink, useNavigate } from 'react-router-dom';
import { toast } from 'sonner';
import { resolverUrlMidia } from '../utils/formatadores';

export default function MenuLateral({ playlists = [], aoTocar, aberto, aoFechar }) {
  const navegar = useNavigate();

  function sair() {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    toast.success('Você saiu da conta.');
    navegar('/login');
  }

  return (
    <>
      {aberto && (
        <div onClick={aoFechar} className="fixed inset-0 bg-black/70 z-40 md:hidden" />
      )}

      <aside
        className={`fixed md:sticky md:top-0 md:h-screen inset-y-0 left-0 z-50 w-60 lg:w-64 shrink-0 bg-[#0c0916] border-r border-white/[0.07] flex flex-col justify-between transition-transform duration-300 ${
          aberto ? 'translate-x-0' : '-translate-x-full md:translate-x-0'
        }`}
      >
        <div className="flex flex-col flex-1 min-h-0 px-4 pt-4">
          <div className="flex items-center justify-between px-1.5 mb-6">
            <div className="flex items-center gap-2.5">
              <div className="w-9 h-9 rounded-full bg-gradient-to-br from-[#8b5cf6] to-[#6d28d9] flex items-center justify-center shadow-lg shadow-violet-700/40">
                <Music2 className="w-5 h-5 text-white" />
              </div>
              <span className="text-2xl font-extrabold tracking-tight">
                <span className="text-white">FIEC</span>
                <span className="text-[#a855f7]">fy</span>
              </span>
            </div>

            <button
              type="button"
              onClick={aoFechar}
              aria-label="Fechar menu"
              className="md:hidden p-1.5 text-slate-400 hover:text-white"
            >
              <X className="w-5 h-5" />
            </button>
          </div>

          <nav className="space-y-1 mb-5">
            <NavLink
              to="/"
              end
              onClick={aoFechar}
              className={({ isActive }) =>
                `flex items-center gap-3 px-4 py-2.5 rounded-full text-sm font-medium transition ${
                  isActive
                    ? 'bg-gradient-to-r from-[#4b2386] to-[#6332ad] text-white shadow-lg shadow-violet-950/60'
                    : 'text-slate-300 hover:text-white hover:bg-white/5'
                }`
              }
            >
              <Home className="w-4 h-4" />
              <span>Início</span>
            </NavLink>
          </nav>

          <div className="flex-1 min-h-0 border-t border-white/[0.06] pt-4 flex flex-col">
            <span className="text-xs font-semibold text-slate-300 px-1.5 mb-3">Playlists</span>

            <div className="flex-1 overflow-y-auto space-y-1.5 pr-1">
              {playlists.map((playlist) => (
                <button
                  key={playlist.id}
                  type="button"
                  onClick={() => {
                    aoTocar(playlist);
                    aoFechar();
                  }}
                  className="w-full flex items-center gap-3 px-1.5 py-1.5 rounded-xl hover:bg-white/5 text-slate-200 transition cursor-pointer text-left"
                >
                  {playlist.cover_url ? (
                    <img
                      src={resolverUrlMidia(playlist.cover_url)}
                      alt={playlist.name}
                      loading="lazy"
                      className="w-9 h-9 rounded-lg object-cover shrink-0 border border-white/10"
                    />
                  ) : (
                    <div className="w-9 h-9 rounded-lg bg-[#1e1836] flex items-center justify-center shrink-0">
                      <ListMusic className="w-4 h-4 text-violet-400" />
                    </div>
                  )}
                  <span className="text-sm font-medium truncate">{playlist.name}</span>
                </button>
              ))}
            </div>
          </div>

          <button
            type="button"
            onClick={sair}
            className="flex items-center gap-3 px-3 py-2.5 my-3 rounded-xl text-sm text-slate-300 hover:text-rose-400 hover:bg-rose-500/10 transition cursor-pointer"
          >
            <LogOut className="w-4 h-4" />
            <span>Sair da conta</span>
          </button>
        </div>

        <div className="relative h-24 w-full overflow-hidden hidden md:block shrink-0">
          <img
            src="/assets/sidebar_bottom_anime.jpg"
            alt="Noite anime"
            loading="lazy"
            className="w-full h-full object-cover opacity-80"
          />
          <div className="absolute inset-0 bg-gradient-to-t from-[#0c0916]/60 via-transparent to-[#0c0916]" />
        </div>
      </aside>
    </>
  );
}
