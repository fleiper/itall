import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import api from '../services/api';

export default function Cadastro() {
  const [nome, setNome] = useState('');
  const [email, setEmail] = useState('');
  const [senha, setSenha] = useState('');
  const [erro, setErro] = useState('');
  const [sucesso, setSucesso] = useState('');
  const [carregando, setCarregando] = useState(false);
  const navigate = useNavigate();

  const handleSubmit = async (e) => {
    e.preventDefault();
    setErro('');
    setSucesso('');

    if (!nome || !email || !senha) {
      setErro('Todos os campos são obrigatórios.');
      return;
    }

    setCarregando(true);
    try {
      await api.post('/usuarios', { nome, email, senha });
      setSucesso('Cadastro realizado com sucesso! Redirecionando...');
      setTimeout(() => navigate('/login'), 2000);
    } catch (err) {
      setErro(err.response?.data?.error || 'Erro ao realizar o cadastro.');
    } finally {
      setCarregando(false);
    }
  };

  return (
    <div style={{ padding: '50px', maxWidth: '400px', margin: '0 auto', fontFamily: 'sans-serif' }}>
      <h2>Criar Conta</h2>
      {erro && <p style={{ color: 'red' }}>{erro}</p>}
      {sucesso && <p style={{ color: 'green' }}>{sucesso}</p>}
      <form onSubmit={handleSubmit}>
        <div style={{ marginBottom: '10px' }}>
          <label>Nome:</label><br />
          <input type="text" value={nome} onChange={(e) => setNome(e.target.value)} style={{ width: '100%', padding: '8px' }} />
        </div>
        <div style={{ marginBottom: '10px' }}>
          <label>Email:</label><br />
          <input type="email" value={email} onChange={(e) => setEmail(e.target.value)} style={{ width: '100%', padding: '8px' }} />
        </div>
        <div style={{ marginBottom: '15px' }}>
          <label>Senha:</label><br />
          <input type="password" value={senha} onChange={(e) => setSenha(e.target.value)} style={{ width: '100%', padding: '8px' }} />
        </div>
        <button type="submit" disabled={carregando} style={{ width: '100%', padding: '10px', cursor: 'pointer' }}>
          {carregando ? 'Processando...' : 'Cadastrar'}
        </button>
      </form>
      <p style={{ marginTop: '15px', textAlign: 'center' }}>
        Já tem uma conta? <span style={{ color: 'blue', cursor: 'pointer' }} onClick={() => navigate('/login')}>Faça Login</span>
      </p>
    </div>
  );
}