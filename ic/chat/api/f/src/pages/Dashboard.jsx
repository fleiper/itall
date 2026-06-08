import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import api from '../services/api';

export default function Dashboard({ setAuth }) {
  const [projetos, setProjetos] = useState([]);
  const [novoProjeto, setNovoProjeto] = useState('');
  const [novaTarefa, setNovaTarefa] = useState({});
  const [novaSubtarefa, setNovaSubtarefa] = useState({});
  const [notificacao, setNotificacao] = useState('');
  const navigate = useNavigate();

  const carregarDados = async () => {
    try {
      const res = await api.get('/projetos');
      setProjetos(res.data);
    } catch (err) {
      triggerNotificacao('Erro ao buscar dados do servidor');
    }
  };

  useEffect(() => { carregarDados(); }, []);

  const triggerNotificacao = (msg) => {
    setNotificacao(msg);
    setTimeout(() => setNotificacao(''), 4000);
  };

  const logout = () => {
    localStorage.removeItem('token');
    setAuth(false);
    navigate('/');
  };

  // --- Operações CRUD de Projetos ---
  const handleCriarProjeto = async (e) => {
    e.preventDefault();
    if (!novoProjeto) return;
    try {
      await api.post('/projetos', { nome: novoProjeto });
      setNovoProjeto('');
      carregarDados();
      triggerNotificacao('Projeto adicionado com sucesso!');
    } catch { triggerNotificacao('Erro ao criar projeto.'); }
  };

  const handleDeletarProjeto = async (id) => {
    try {
      await api.delete(`/projetos/${id}`);
      carregarDados();
      triggerNotificacao('Projeto removido.');
    } catch { triggerNotificacao('Erro ao deletar projeto.'); }
  };

  // --- Operações CRUD de Tarefas ---
  const handleCriarTarefa = async (e, projetoId) => {
    e.preventDefault();
    if (!novaTarefa[projetoId]) return;
    try {
      await api.post('/tarefas', { titulo: novaTarefa[projetoId], projeto_id: projetoId });
      setNovaTarefa({ ...novaTarefa, [projetoId]: '' });
      carregarDados();
      triggerNotificacao('Tarefa mapeada.');
    } catch { triggerNotificacao('Erro ao adicionar tarefa.'); }
  };

  const handleDeletarTarefa = async (id) => {
    try {
      await api.delete(`/tarefas/${id}`);
      carregarDados();
      triggerNotificacao('Tarefa removida.');
    } catch { triggerNotificacao('Erro ao remover tarefa.'); }
  };

  // --- Operações CRUD de Subtarefas ---
  const handleCriarSubtarefa = async (e, tarefaId) => {
    e.preventDefault();
    if (!novaSubtarefa[tarefaId]) return;
    try {
      await api.post('/subtarefas', { titulo: novaSubtarefa[tarefaId], tarefa_id: tarefaId });
      setNovaSubtarefa({ ...novaSubtarefa, [tarefaId]: '' });
      carregarDados();
      triggerNotificacao('Subtarefa anexada.');
    } catch { triggerNotificacao('Erro ao injetar subtarefa.'); }
  };

  const handleAlternarSubtarefa = async (id, statusAtual) => {
    try {
      await api.put(`/subtarefas/${id}`, { concluida: !statusAtual });
      carregarDados();
    } catch { triggerNotificacao('Erro ao atualizar status.'); }
  };

  const handleDeletarSubtarefa = async (id) => {
    try {
      await api.delete(`/subtarefas/${id}`);
      carregarDados();
    } catch { triggerNotificacao('Erro ao deletar subtarefa.'); }
  };

  return (
    <div style={{ padding: '20px', fontFamily: 'sans-serif' }}>
      <header style={{ display: 'flex', justifyContent: 'space-between', borderBottom: '2px solid #eee', paddingBottom: '10px' }}>
        <h1>Meu Dashboard Gerencial</h1>
        <button onClick={logout} style={{ height: '40px', background: '#f44336', color: 'white', border: 'none', cursor: 'pointer' }}>Sair</button>
      </header>

      {notificacao && <div style={{ background: '#333', color: '#fff', padding: '10px', margin: '10px 0', borderRadius: '4px' }}>{notificacao}</div>}

      {/* Input Criação Projeto */}
      <form onSubmit={handleCriarProjeto} style={{ margin: '20px 0' }}>
        <input type="text" placeholder="Nome do novo projeto..." value={novoProjeto} onChange={e => setNovoProjeto(e.target.value)} style={{ padding: '8px', width: '250px', marginRight: '10px' }} />
        <button type="submit" style={{ padding: '8px 15px' }}>Criar Projeto</button>
      </form>

      {/* Árvore de Listagem Relacional */}
      <div style={{ display: 'flex', gap: '20px', flexWrap: 'wrap' }}>
        {projetos.map(proj => (
          <div key={proj.id} style={{ border: '1px solid #ddd', padding: '15px', borderRadius: '6px', minWidth: '300px', background: '#fafafa' }}>
            <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
              <h3>📁 {proj.nome}</h3>
              <button onClick={() => handleDeletarProjeto(proj.id)} style={{ color: 'red', border: 'none', background: 'none', cursor: 'pointer' }}>Excluir</button>
            </div>

            {/* Inserir Tarefa */}
            <form onSubmit={(e) => handleCriarTarefa(e, proj.id)} style={{ marginTop: '10px' }}>
              <input type="text" placeholder="Adicionar tarefa..." value={novaTarefa[proj.id] || ''} onChange={e => setNovaTarefa({...novaTarefa, [proj.id]: e.target.value})} style={{ padding: '4px', width: '150px' }} />
              <button type="submit" style={{ padding: '4px 8px', marginLeft: '5px' }}>+</button>
            </form>

            {/* Listar Tarefas */}
            <ul style={{ listStyleType: 'none', paddingLeft: '10px' }}>
              {proj.tarefas?.map(tar => (
                <li key={tar.id} style={{ margin: '15px 0', borderLeft: '3px solid #007BFF', paddingLeft: '10px' }}>
                  <div style={{ display: 'flex', justifyContent: 'space-between' }}>
                    <strong>📋 {tar.titulo}</strong>
                    <button onClick={() => handleDeletarTarefa(tar.id)} style={{ color: 'orange', border: 'none', background: 'none', cursor: 'pointer', fontSize: '12px' }}>Remover</button>
                  </div>

                  {/* Adicionar Subtarefa */}
                  <form onSubmit={(e) => handleCriarSubtarefa(e, tar.id)} style={{ margin: '5px 0' }}>
                    <input type="text" placeholder="Subtarefa..." value={novaSubtarefa[tar.id] || ''} onChange={e => setNovaSubtarefa({...novaSubtarefa, [tar.id]: e.target.value})} style={{ padding: '2px', width: '120px', fontSize: '12px' }} />
                    <button type="submit" style={{ padding: '2px 5px', fontSize: '12px' }}>+</button>
                  </form>

                  {/* Listar Subtarefas */}
                  <ul style={{ paddingLeft: '15px', fontSize: '13px' }}>
                    {tar.subtarefas?.map(sub => (
                      <li key={sub.id} style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', margin: '3px 0' }}>
                        <span 
                          onClick={() => handleAlternarSubtarefa(sub.id, sub.concluida)} 
                          style={{ textDecoration: sub.concluida ? 'line-through' : 'none', cursor: 'pointer', color: sub.concluida ? '#888' : '#000' }}
                        >
                          {sub.concluida ? '✅ ' : '⬜ '} {sub.titulo}
                        </span>
                        <button onClick={() => handleDeletarSubtarefa(sub.id)} style={{ color: 'red', border: 'none', background: 'none', cursor: 'pointer', fontSize: '10px' }}>x</button>
                      </li>
                    ))}
                  </ul>
                </li>
              ))}
            </ul>
          </div>
        ))}
      </div>
    </div>
  );
}