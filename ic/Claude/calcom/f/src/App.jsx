import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom'
import CalculadoraPage from './pages/CalculadoraPage'

/**
 * App — raiz da aplicação React.
 * Configura o roteador e define as rotas disponíveis.
 */
export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/"            element={<CalculadoraPage />} />
        {/* Redireciona qualquer rota desconhecida para a calculadora */}
        <Route path="*"            element={<Navigate to="/" replace />} />
      </Routes>
    </BrowserRouter>
  )
}