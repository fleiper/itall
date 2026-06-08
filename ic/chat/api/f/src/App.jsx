import React, { useState } from 'react';
import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import Auth from './pages/Auth';
import Dashboard from './pages/Dashboard';

export default function App() {
  const [autenticado, setAutenticado] = useState(!!localStorage.getItem('token'));

  return (
    <BrowserRouter>
      <Routes>
        <Route 
          path="/" 
          element={!autenticado ? <Auth setAuth={setAutenticado} /> : <Navigate to="/dashboard" />} 
        />
        <Route 
          path="/dashboard" 
          element={autenticado ? <Dashboard setAuth={setAutenticado} /> : <Navigate to="/" />} 
        />
      </Routes>
    </BrowserRouter>
  );
}