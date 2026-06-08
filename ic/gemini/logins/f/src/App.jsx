import React from 'react';
import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import Login from './components/Login';
import Register from './components/Register';

// Um componente simples de Dashboard para simular a rota protegida pós-login
function Dashboard() {
  const token = localStorage.getItem('token');
  
  if (!token) {
    return <Navigate to="/" />;
  }

  return (
    <div style={{ textAlign: 'center', marginTop: '50px' }}>
      <h1>🎉 Bem-vindo ao Sistema Stateless!</h1>
      <p>Você está autenticado com um token JWT válido.</p>
      <button onClick={() => { localStorage.clear(); window.location.href = '/'; }} style={{ padding: '8px', background: '#dc3545', color: '#fff', border: 'none' }}>
        Sair / Logout
      </button>
    </div>
  );
}

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<Login />} />
        <Route path="/cadastro" element={<Register />} />
        <Route path="/dashboard" element={<Dashboard />} />
      </Routes>
    </BrowserRouter>
  );
}