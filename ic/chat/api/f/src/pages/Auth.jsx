import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import api from '../services/api';

export default function Auth({ setAuth }) {
  const [isLogin, setIsLogin] = useState(true);
  const [formData, setFormData] = useState({ nome: '', email: '', senha: '' });
  const [mensagem, setMensagem] = useState({ texto: '', tipo: '' });
  const navigate = useNavigate();

  const handleSubmit = async (e) => {
    e.preventDefault();
    setMensagem({ texto: '', tipo: '' });
    const endpoint = isLogin ? '/login' : '/register';

    try {
      const response = await api.post(endpoint, formData);
      localStorage.setItem('token', response.data.token);
      setAuth(true);
      navigate('/dashboard');
    } catch (err) {
      const erroMsg = err.response?.data?.error || Object.values(err.response?.data || {}).join(' ') || 'Erro de conexão.';
      setMensagem({ texto: erroMsg, tipo: 'erro' });
    }
  };

  return (
    <div style={{ maxWidth: '400px', margin: '50px auto', padding: '20px', border: '1px solid #ccc', borderRadius: '8px' }}>
      <h2>{isLogin ? 'Login' : 'Cadastro'}</h2>
      {mensagem.texto && (
        <p style={{ color: mensaje.tipo === 'erro' ? 'red' : 'green' }}>{mensagem.texto}</p>
      )}
      <form onSubmit={handleSubmit}>
        {!isLogin && (
          <div style={{ marginBottom: '10px' }}>
            <label>Nome:</label>
            <input type="text" style={{ width: '100%' }} required onChange={e => setFormData({...formData, nome: e.target.value})} />
          </div>
        )}
        <div style={{ marginBottom: '10px' }}>
          <label>Email:</label>
          <input type="email" style={{ width: '100%' }} required onChange={e => setFormData({...formData, email: e.target.value})} />
        </div>
        <div style={{ marginBottom: '15px' }}>
          <label>Senha:</label>
          <input type="password" style={{ width: '100%' }} required onChange={e => setFormData({...formData, senha: e.target.value})} />
        </div>
        <button type="submit" style={{ width: '100%', padding: '10px' }}>{isLogin ? 'Entrar' : 'Registrar'}</button>
      </form>
      <button onClick={() => setIsLogin(!isLogin)} style={{ background: 'none', border: 'none', color: 'blue', marginTop: '10px', cursor: 'pointer' }}>
        {isLogin ? 'Não tem conta? Cadastre-se' : 'Já tem conta? Faça Login'}
      </button>
    </div>
  );
}