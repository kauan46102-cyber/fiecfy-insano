import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { Toaster } from 'sonner';
import { ProvedorTocador } from './context/ContextoTocador';
import RotaProtegida from './components/RotaProtegida';
import Inicio from './pages/Inicio';
import Entrar from './pages/Entrar';
import Cadastrar from './pages/Cadastrar';

export default function App() {
  return (
    <BrowserRouter>
      <ProvedorTocador>
        <Toaster richColors position="top-right" theme="dark" />

        <Routes>
          <Route path="/entrar" element={<Entrar />} />
          <Route path="/cadastrar" element={<Cadastrar />} />
          <Route
            path="/"
            element={
              <RotaProtegida>
                <Inicio />
              </RotaProtegida>
            }
          />
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </ProvedorTocador>
    </BrowserRouter>
  );
}
