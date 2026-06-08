import React from 'react';
import { BrowserRouter, Routes, Route } from 'react-router-dom';
import Cadastro from './pages/Cadastro';
import Login from './pages/Login';
import Dashboard from './pages/Dashboard';
import DetalheProjeto from './pages/DetalheProjeto';
import DetalheTarefa from './pages/DetalheTarefa';
import PrivateRoute from './components/PrivateRoute';

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        {/* Rotas Públicas */}
        <Route path="/" element={<Cadastro />} />
        <Route path="/login" element={<Login />} />

        {/* Rotas Privadas (Proteção LocalStorage JWT) */}
        <Route path="/dashboard" element={<PrivateRoute><Dashboard /></PrivateRoute>} />
        <Route path="/projeto/:id" element={<PrivateRoute><DetalheProjeto /></PrivateRoute>} />
        <Route path="/tarefa/:id" element={<PrivateRoute><DetalheTarefa /></PrivateRoute>} />
      </Routes>
    </BrowserRouter>
  );
}