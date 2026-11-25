import { useState } from 'react';
import { Link, Navigate, useNavigate } from 'react-router-dom';
import { Lock, Mail, Music2 } from 'lucide-react';
import { toast } from 'sonner';
import api from '../services/api';
import BotaoBrilhante from '../components/BotaoBrilhante';
import FundoEntrada from '../components/FundoEntrada';

export default function Entrar() {
  const navegar = useNavigate();
  const [email, setEmail] = useState('');
  const [senha, setSenha] = useState('');
  const [carregando, setCarregando] = useState(false);

  if (localStorage.getItem('token')) {
    return <Navigate to="/" replace />;
  }

  async function entrar(evento) {
    evento.preventDefault();
    setCarregando(true);

    try {
      const resposta = await api.post('/login', { email, password: senha });

      localStorage.setItem('token', resposta.data.token);
      localStorage.setItem('user', JSON.stringify(resposta.data.user));

      toast.success('Login realizado com sucesso!');
      navegar('/', { replace: true });
    } catch (erro) {
      if (!erro.response) {
        toast.error('Não foi possível conectar à API. Verifique se o php artisan serve está rodando.');
        return;
      }

      toast.error(
        erro.response?.data?.message || erro.response?.data?.error || 'E-mail ou senha incorretos.'
      );
    } finally {
      setCarregando(false);
    }
  }

  return (
    <div className="min-h-screen relative flex items-center justify-center p-4 overflow-hidden bg-[#0a0714]">
      <FundoEntrada />

      <div className="relative z-10 w-full max-w-[390px] rounded-[28px] bg-[#100d1c]/90 backdrop-blur-xl border border-violet-500/25 shadow-2xl shadow-black/80 p-7">
        <div className="flex items-center justify-center gap-2.5 mb-5">
          <div className="w-9 h-9 rounded-full bg-gradient-to-br from-[#8b5cf6] to-[#6d28d9] flex items-center justify-center shadow-lg shadow-violet-700/40">
            <Music2 className="w-5 h-5 text-white" />
          </div>
          <span className="text-2xl font-extrabold tracking-tight">
            <span className="text-white">FIEC</span>
            <span className="text-[#a855f7]">fy</span>
          </span>
        </div>

        <div className="text-center mb-6">
          <h1 className="text-[22px] font-bold text-white">Entrar na sua conta</h1>
          <p className="text-xs text-slate-300/80 mt-1">Entre para ouvir suas músicas favoritas</p>
        </div>

        <form onSubmit={entrar} className="space-y-3.5">
          <div className="relative">
            <Mail className="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" />
            <input
              type="email"
              required
              value={email}
              onChange={(evento) => setEmail(evento.target.value)}
              placeholder="Email"
              className="w-full pl-11 pr-4 py-2.5 rounded-2xl bg-[#1a162b] border border-white/10 focus:border-violet-400 text-sm text-white placeholder-slate-400 focus:outline-none"
            />
          </div>

          <div className="relative">
            <Lock className="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" />
            <input
              type="password"
              required
              value={senha}
              onChange={(evento) => setSenha(evento.target.value)}
              placeholder="Senha"
              className="w-full pl-11 pr-4 py-2.5 rounded-2xl bg-[#1a162b] border border-white/10 focus:border-violet-400 text-sm text-white placeholder-slate-400 focus:outline-none"
            />
          </div>

          <BotaoBrilhante type="submit" disabled={carregando} className="w-full mt-2">
            {carregando ? 'Entrando...' : 'Entrar'}
          </BotaoBrilhante>
        </form>

        <p className="text-center text-xs text-slate-300 mt-6">
          Não tem uma conta?{' '}
          <Link to="/register" className="text-[#a855f7] hover:text-violet-300 font-semibold">
            Cadastre-se
          </Link>
        </p>
      </div>
    </div>
  );
}
