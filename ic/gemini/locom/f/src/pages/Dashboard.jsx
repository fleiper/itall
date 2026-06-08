import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import api from '../services/api';
import Layout from '../components/Layout';

export default function Dashboard() {
  const [usuario, setUsuario] = useState(null);
  const [error, setError] = useState('');
  const navigate = useNavigate();

  useEffect(() => {
    const buscarUsuario = async () => {
      try {
        const response = await api.get('/auth/me');
        setUsuario(response.data);
      } catch (err) {
        setError('Acesso não autorizado. Redirecionando...');
        localStorage.removeItem('token');
        setTimeout(() => navigate('/login'), 2000);
      }
    };

    buscarUsuario();
  }, [navigate]);

  const handleLogout = () => {
    localStorage.removeItem('token');
    navigate('/login');
  };

  return (
    <Layout title="Dashboard" error={error}>
      {usuario ? (
        <div>
          <p>Bem-vindo, <strong>{usuario.nome}</strong>!</p>
          <p>Email autenticado: {usuario.email}</p>
          <button onClick={handleLogout} style={{ width: '100%', padding: '10px', backgroundColor: '#dc3545', color: '#fff', border: 'none', borderRadius: '4px', cursor: 'pointer', marginTop: '20px' }}>
            Sair do Sistema
          </button>
        </div>
      ) : (
        <p>Carregando dados do usuário...</p>
      )}
    </Layout>
  );
}