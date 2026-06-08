import React from 'react'
import { useNavigate } from 'react-router-dom'
import { logoutUsuario } from '../services/api'
import './Dashboard.css'

export default function Dashboard() {
  const navigate = useNavigate()

  const handleLogout = async () => {
    await logoutUsuario()
    navigate('/login')
  }

  return (
    <div className="dash-shell">
      <div className="dash-card">
        <div className="dash-icon" aria-hidden="true">✦</div>
        <h1 className="dash-title">Você está autenticado!</h1>
        <p className="dash-subtitle">
          Login realizado com sucesso via JWT.
        </p>
        <div className="dash-info">
          <span>Token armazenado no <code>localStorage</code></span>
        </div>
        <button className="btn-logout" onClick={handleLogout}>
          Sair da conta
        </button>
      </div>
    </div>
  )
}
