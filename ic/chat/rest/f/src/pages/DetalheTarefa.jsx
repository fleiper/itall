import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import api from '../services/api';
import Layout from '../components/Layout';

export default function DetalheTarefa() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [tarefa, setTarefa] = useState(null);
  const [subtarefas, setSubtarefas] = useState([]);
  const [titulo, setTitulo] = useState('');
  const [erro, setErro] = useState('');

  useEffect(() => {
    const carregarSubtarefas = async () => {
      try {
        const res = await api.get(`/tarefas/${id}`);
        setTarefa(res.data);
        setSubtarefas(res.data.subtarefas || []);
      } catch (err) {
        setErro('Erro ao obter detalhes do escopo de tarefas.');
      }
    };
    carregarSubtarefas();
  }, [id]);

  const handleCriarSubtarefa = async (e) => {
    e.preventDefault();
    if (!titulo) {
      setErro('O título da subtarefa é mandatório.');
      return;
    }

    try {
      const res = await api.post('/subtarefas', { titulo, concluida: false, tarefa_id: parseInt(id) });
      setSubtarefas([...subtarefas, res.data]);
      setTitulo('');
      setErro('');
    } catch (err) {
      setErro('Erro ao registrar subtarefa.');
    }
  };

  const handleAlternarConclusao = async (sub) => {
    try {
      const res = await api.put(`/subtarefas/${sub.id}`, {
        titulo: sub.titulo,
        concluida: !sub.concluida,
        tarefa_id: parseInt(id)
      });
      setSubtarefas(subtarefas.map(s => s.id === sub.id ? res.data : s));
    } catch (err) {
      setErro('Erro ao alterar estado da subtarefa.');
    }
  };

  const handleDeletarSubtarefa = async (subId) => {
    if (!window.confirm('Remover subtarefa selecionada?')) return;
    try {
      await api.delete(`/subtarefas/${subId}`);
      setSubtarefas(subtarefas.filter(s => s.id !== subId));
    } catch (err) {
      setErro('Erro ao deletar subtarefa.');
    }
  };

  if (!tarefa) return <Layout><p>Buscando dados da tarefa...</p></Layout>;

  return (
    <Layout>
      <button onClick={() => navigate(`/projeto/${tarefa.projeto_id}`)} style={{ marginBottom: '15px' }}>Voltar ao Projeto</button>
      <h2>Tarefa: {tarefa.titulo}</h2>
      <p>Status Atual: <strong>{tarefa.status}</strong></p>
      {erro && <p style={{ color: 'red' }}>{erro}</p>}

      <form onSubmit={handleCriarSubtarefa} style={{ marginBottom: '25px', background: '#f9f9f9', padding: '15px' }}>
        <h3>Nova Subtarefa</h3>
        <input type="text" placeholder="Título da Subtarefa" value={titulo} onChange={(e) => setTitulo(e.target.value)} style={{ marginRight: '10px', padding: '5px', width: '250px' }} />
        <button type="submit">Inserir</button>
      </form>

      <h3>Lista de Componentes / Subtarefas</h3>
      <ul style={{ listStyleType: 'none', paddingLeft: 0 }}>
        {subtarefas.map(s => (
          <li key={s.id} style={{ padding: '10px', borderBottom: '1px solid #ddd', display: 'flex', alignItems: 'center', justifyContent: 'space-between' }}>
            <div style={{ display: 'flex', alignItems: 'center', gap: '10px' }}>
              <input type="checkbox" checked={s.concluida} onChange={() => handleAlternarConclusao(s)} style={{ transform: 'scale(1.2)', cursor: 'pointer' }} />
              <span style={{ textDecoration: s.concluida ? 'line-through' : 'none', color: s.concluida ? '#888' : '#000' }}>
                {s.titulo}
              </span>
            </div>
            <button onClick={() => handleDeletarSubtarefa(s.id)} style={{ backgroundColor: '#ff4d4d', color: '#fff', border: 'none', padding: '5px 10px', cursor: 'pointer' }}>Excluir</button>
          </li>
        ))}
      </ul>
    </Layout>
  );
}