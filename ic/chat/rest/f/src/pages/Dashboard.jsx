import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import api from '../services/api';
import Layout from '../components/Layout';

export default function Dashboard() {
  const [projetos, setProjetos] = useState([]);
  const [nome, setNome] = useState('');
  const [descricao, setDescricao] = useState('');
  const [erro, setErro] = useState('');
  const [carregando, setCarregando] = useState(false);
  const navigate = useNavigate();

  const carregarProjetos = async () => {
    setCarregando(true);
    try {
      const response = await api.get('/projetos');
      setProjetos(response.data);
    } catch (err) {
      setErro('Erro ao obter a lista de projetos.');
    } finally {
      setCarregando(false);
    }
  };

  useEffect(() => {
    carregarProjetos();
  }, []);

  const handleCriarProjeto = async (e) => {
    e.preventDefault();
    if (!nome) {
      setErro('O nome do projeto é obrigatório.');
      return;
    }

    try {
      const response = await api.post('/projetos', { nome, descricao });
      setProjetos([...projetos, response.data]);
      setNome('');
      setDescricao('');
      setErro('');
    } catch (err) {
      setErro('Erro ao criar projeto.');
    }
  };

  const handleDeletarProjeto = async (id, e) => {
    e.stopPropagation();
    if (!window.confirm('Excluir este projeto apagará as tarefas vinculadas. Continuar?')) return;
    
    try {
      await api.delete(`/projetos/${id}`);
      setProjetos(projetos.filter(p => p.id !== id));
    } catch (err) {
      setErro('Erro ao deletar projeto.');
    }
  };

  return (
    <Layout>
      <h2>Meus Projetos</h2>
      {erro && <p style={{ color: 'red' }}>{erro}</p>}
      
      <form onSubmit={handleCriarProjeto} style={{ marginBottom: '30px', background: '#f9f9f9', padding: '15px' }}>
        <h3>Novo Projeto</h3>
        <input type="text" placeholder="Nome do Projeto" value={nome} onChange={(e) => setNome(e.target.value)} style={{ marginRight: '10px', padding: '5px' }} />
        <input type="text" placeholder="Descrição" value={descricao} onChange={(e) => setDescricao(e.target.value)} style={{ marginRight: '10px', padding: '5px', width: '300px' }} />
        <button type="submit">Criar</button>
      </form>

      {carregando ? <p>Carregando projetos...</p> : (
        <table border="1" cellPadding="10" cellSpacing="0" style={{ width: '100%', borderCollapse: 'collapse' }}>
          <thead>
            <tr style={{ backgroundColor: '#eee' }}>
              <th>ID</th>
              <th>Nome</th>
              <th>Descrição</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            {projetos.map(p => (
              <tr key={p.id} onClick={() => navigate(`/projeto/${p.id}`)} style={{ cursor: 'pointer' }}>
                <td>{p.id}</td>
                <td><strong>{p.nome}</strong></td>
                <td>{p.descricao || 'Sem descrição'}</td>
                <td>
                  <button onClick={(e) => handleDeletarProjeto(p.id, e)} style={{ backgroundColor: '#ff4d4d', color: '#fff', border: 'none', padding: '5px', cursor: 'pointer' }}>Excluir</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </Layout>
  );
}