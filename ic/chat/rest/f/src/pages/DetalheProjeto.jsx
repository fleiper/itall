import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import api from '../services/api';
import Layout from '../components/Layout';

export default function DetalheProjeto() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [projeto, setProjeto] = useState(null);
  const [tarefas, setTarefas] = useState([]);
  const [titulo, setTitulo] = useState('');
  const [status, setStatus] = useState('PENDENTE');
  const [erro, setErro] = useState('');

  useEffect(() => {
    const carregarDados = async () => {
      try {
        const resProjeto = await api.get(`/projetos/${id}`);
        setProjeto(resProjeto.data);
        setTarefas(resProjeto.data.tarefas || []);
      } catch (err) {
        setErro('Erro ao carregar detalhes do projeto.');
      }
    };
    carregarDados();
  }, [id]);

  const handleCriarTarefa = async (e) => {
    e.preventDefault();
    if (!titulo) {
      setErro('O título da tarefa é obrigatório.');
      return;
    }

    try {
      const res = await api.post('/tarefas', { titulo, status, projeto_id: parseInt(id) });
      setTarefas([...tarefas, res.data]);
      setTitulo('');
      setStatus('PENDENTE');
      setErro('');
    } catch (err) {
      setErro('Erro ao criar tarefa.');
    }
  };

  const handleAlterarStatus = async (tarefa, novoStatus) => {
    try {
      const res = await api.put(`/tarefas/${tarefa.id}`, {
        titulo: tarefa.titulo,
        status: novoStatus,
        projeto_id: parseInt(id)
      });
      setTarefas(tarefas.map(t => t.id === tarefa.id ? res.data : t));
    } catch (err) {
      setErro('Erro ao atualizar status.');
    }
  };

  const handleDeletarTarefa = async (tarefaId, e) => {
    e.stopPropagation();
    if (!window.confirm('Excluir esta tarefa removerá suas subtarefas. Continuar?')) return;
    try {
      await api.delete(`/tarefas/${tarefaId}`);
      setTarefas(tarefas.filter(t => t.id !== tarefaId));
    } catch (err) {
      setErro('Erro ao remover tarefa.');
    }
  };

  if (!projeto) return <Layout><p>Buscando dados do projeto...</p></Layout>;

  return (
    <Layout>
      <h2>Projeto: {projeto.nome}</h2>
      <p><em>{projeto.descricao}</em></p>
      {erro && <p style={{ color: 'red' }}>{erro}</p>}

      <form onSubmit={handleCriarTarefa} style={{ marginBottom: '25px', background: '#f9f9f9', padding: '15px' }}>
        <h3>Adicionar Tarefa</h3>
        <input type="text" placeholder="Título da Tarefa" value={titulo} onChange={(e) => setTitulo(e.target.value)} style={{ marginRight: '10px', padding: '5px' }} />
        <select value={status} onChange={(e) => setStatus(e.target.value)} style={{ marginRight: '10px', padding: '5px' }}>
          <option value="PENDENTE">PENDENTE</option>
          <option value="EM_ANDAMENTO">EM ANDAMENTO</option>
          <option value="CONCLUIDA">CONCLUÍDA</option>
        </select>
        <button type="submit">Adicionar</button>
      </form>

      <h3>Quadro de Tarefas</h3>
      <table border="1" cellPadding="10" cellSpacing="0" style={{ width: '100%', borderCollapse: 'collapse' }}>
        <thead>
          <tr style={{ backgroundColor: '#eee' }}>
            <th>ID</th>
            <th>Tarefa</th>
            <th>Status</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          {tarefas.map(t => (
            <tr key={t.id} onClick={() => navigate(`/tarefa/${t.id}`)} style={{ cursor: 'pointer' }}>
              <td>{t.id}</td>
              <td><strong>{t.titulo}</strong></td>
              <td onClick={(e) => e.stopPropagation()}>
                <select value={t.status} onChange={(e) => handleAlterarStatus(t, e.target.value)} style={{ padding: '3px' }}>
                  <option value="PENDENTE">PENDENTE</option>
                  <option value="EM_ANDAMENTO">EM ANDAMENTO</option>
                  <option value="CONCLUIDA">CONCLUÍDA</option>
                </select>
              </td>
              <td>
                <button onClick={(e) => handleDeletarTarefa(t.id, e)} style={{ backgroundColor: '#ff4d4d', color: '#fff', border: 'none', padding: '5px', cursor: 'pointer' }}>Excluir</button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </Layout>
  );
}