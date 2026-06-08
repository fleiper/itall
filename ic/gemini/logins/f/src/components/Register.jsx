import React, { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import axios from 'axios';

export default function Register() {
  const [nome, setNome] = useState('');
  const [email, setEmail] = useState('');
  const [senha, setSenha] = useState('');
  const [erro, setErro] = useState('');
  const [sucesso, setSucesso] = useState('');
  const navigate = useNavigate();

  const handleRegister = async (e) => {
    e.preventDefault();
    setErro('');
    setSucesso('');

    try {
      const response = await axios.post('http://localhost:8000/api/usuarios', {
        nome,
        email,
        senha,
      });
      setSucesso(response.data.message || 'Cadastro realizado com sucesso!');
      setTimeout(() => navigate('/'), 2000); // Redireciona para o login
    } catch (err) {
      if (err.response && err.response.data.errors) {
        // Pega a primeira mensagem de validação retornada pelo Laravel
        const mensagensErro = Object.values(err.response.data.errors).flat();
        setErro(mensagensErro[0]);
      } else {
        setErro(err.response?.data?.message || 'Erro ao realizar cadastro.');
      }
    }
  };

  return (
    <div style={{ maxWidth: '400px', margin: '50px auto', padding: '20px', border: '1px solid #ccc', borderRadius: '8px' }}>
      <h2>Cadastro de Usuário</h2>
      {erro && <p style={{ color: 'red' }}>{erro}</p>}
      {sucesso && <p style={{ color: 'green' }}>{sucesso}</p>}
      
      <form onSubmit={handleRegister}>
        <div style={{ marginBottom: '10px' }}>
          <label>Nome:</label>
          <input type="text" value={nome} onChange={(e) => setNome(e.target.value)} style={{ width: '100%', padding: '8px' }} />
        </div>
        <div style={{ marginBottom: '10px' }}>
          <label>E-mail:</label>
          <input type="email" value={email} onChange={(e) => setEmail(e.target.value)} style={{ width: '100%', padding: '8px' }} />
        </div>
        <div style={{ marginBottom: '15px' }}>
          <label>Senha:</label>
          <input type="password" value={senha} onChange={(e) => setSenha(e.target.value)} style={{ width: '100%', padding: '8px' }} />
        </div>
        <button type="submit" style={{ width: '100%', padding: '10px', background: '#28a745', color: '#fff', border: 'none', cursor: 'pointer' }}>
          Cadastrar
        </button>
      </form>
      <p style={{ marginTop: '15px', textAlign: 'center' }}>
        Já tem uma conta? <Link to="/">Faça Login</Link>
      </p>
    </div>
  );
}