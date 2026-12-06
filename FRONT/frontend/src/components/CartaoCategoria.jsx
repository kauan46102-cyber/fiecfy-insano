import { Flame, Gamepad2, Music } from 'lucide-react';

const ESTILOS = {
  'Em alta': { cor: 'bg-[#2f7d4a] hover:bg-[#379156]', Icone: Flame },
  Músicas: { cor: 'bg-[#8b2c52] hover:bg-[#9c335d]', Icone: Music },
  Jogos: { cor: 'bg-[#4d2786] hover:bg-[#592f99]', Icone: Gamepad2 },
};

export default function CartaoCategoria({ nome, ativo = false, aoClicar }) {
  const { cor, Icone } = ESTILOS[nome] || ESTILOS['Músicas'];

  return (
    <button
      type="button"
      onClick={() => aoClicar(nome)}
      aria-pressed={ativo}
      className={`group relative overflow-hidden rounded-2xl ${cor} px-4 py-4 md:py-5 text-left transition-all duration-200 hover:-translate-y-0.5 shadow-lg shadow-black/30 border cursor-pointer ${
        ativo ? 'border-white ring-2 ring-violet-300/70' : 'border-white/10'
      }`}
    >
      <div className="flex items-center gap-3.5">
        <div className="w-11 h-11 rounded-xl bg-white/90 flex items-center justify-center shrink-0 shadow-inner">
          <Icone className="w-5 h-5 text-[#18122b]" />
        </div>
        <h3 className="font-semibold text-base text-white truncate">{nome}</h3>
      </div>

      <span className="absolute -right-6 -bottom-8 w-24 h-24 rounded-full bg-black/15 group-hover:bg-black/10 transition" />
    </button>
  );
}
