import React from 'react'
import { Routes, Route, Navigate } from 'react-router-dom'
import Cadastro  from './pages/Cadastro'
import Login     from './pages/Login'
import Dashboard from './pages/Dashboard'

/**
 * Rota protegida: redireciona para /login se não houver token.
 */
function RotaProtegida({ children }) {
  const token = localStorage.getItem('jwt_token')
  return token ? children : <Navigate to="/login" replace />
}

export default function App() {
  return (
    <Routes>
      <Route path="/"          element={<Navigate to="/login" replace />} />
      <Route path="/cadastro"  element={<Cadastro />} />
      <Route path="/login"     element={<Login />} />
      <Route
        path="/dashboard"
        element={
          <RotaProtegida>
            <Dashboard />
          </RotaProtegida>
        }
      />
      {/* Qualquer rota desconhecida → login */}
      <Route path="*" element={<Navigate to="/login" replace />} />
    </Routes>
  )
}
