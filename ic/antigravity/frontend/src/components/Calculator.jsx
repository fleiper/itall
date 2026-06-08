import React, { useState, useEffect } from 'react';
import axios from 'axios';

const Calculator = () => {
  const [expression, setExpression] = useState('');
  const [result, setResult] = useState('');
  const [error, setError] = useState('');
  const [history, setHistory] = useState([]);

  // Carregar histórico local ao montar o componente
  useEffect(() => {
    const saved = localStorage.getItem('calc_history');
    if (saved) {
      try {
        setHistory(JSON.parse(saved));
      } catch (e) {
        console.error('Falha ao parsear histórico:', e);
      }
    }
  }, []);

  // Real-time calculation with Debouncing (300ms)
  useEffect(() => {
    if (!expression.trim()) {
      setResult('');
      setError('');
      return;
    }

    // Se for uma equação de segundo grau manual digitada, evitamos o tempo real barulhento
    if (expression.toLowerCase().includes('x')) {
      return;
    }

    const timer = setTimeout(() => {
      axios.post('http://localhost:8001/api/calculate', { expression })
        .then(res => {
          if (res.data.success && res.data.type === 'scientific') {
            setResult(res.data.result.toString());
            setError('');
          }
        })
        .catch(() => {
          // Erros são silenciosos durante a digitação em tempo real
        });
    }, 350);

    return () => clearTimeout(timer);
  }, [expression]);

  const handleKeyPress = (val) => {
    setExpression(prev => prev + val);
    setError('');
  };

  const handleClear = () => {
    setExpression('');
    setResult('');
    setError('');
  };

  const handleBackspace = () => {
    setExpression(prev => prev.slice(0, -1));
    setError('');
  };

  const handleEvaluate = async () => {
    if (!expression.trim()) return;

    try {
      const res = await axios.post('http://localhost:8001/api/calculate', { expression });
      if (res.data.success) {
        let finalResult = '';

        if (res.data.type === 'quadratic') {
          const roots = res.data.result;
          if (res.data.details.type === 'complex') {
            finalResult = `x ∈ ℂ: { ${roots[0]}, ${roots[1]} }`;
          } else if (res.data.details.type === 'real_unique') {
            finalResult = `x = ${roots[0]}`;
          } else {
            finalResult = `x = { ${roots[0]} ; ${roots[1]} }`;
          }
        } else {
          finalResult = res.data.result.toString();
        }

        setResult(finalResult);
        setError('');

        // Salvar no histórico
        const newItem = {
          expression,
          result: finalResult,
          id: Date.now()
        };
        const newHistory = [newItem, ...history.slice(0, 19)];
        setHistory(newHistory);
        localStorage.setItem('calc_history', JSON.stringify(newHistory));
      }
    } catch (err) {
      setError(err.response?.data?.error || 'Erro de sintaxe ou de cálculo.');
    }
  };

  const clearHistory = () => {
    setHistory([]);
    localStorage.removeItem('calc_history');
  };

  const loadHistoryItem = (item) => {
    setExpression(item.expression);
    setResult(item.result);
    setError('');
  };

  const buttons = [
    { label: 'AC', type: 'op-action', action: handleClear },
    { label: 'C', type: 'op-action', action: handleBackspace },
    { label: '(', type: 'op-sci', action: () => handleKeyPress('(') },
    { label: ')', type: 'op-sci', action: () => handleKeyPress(')') },
    { label: '^', type: 'op-sci', action: () => handleKeyPress('^') },

    { label: 'log', type: 'op-sci', action: () => handleKeyPress('log(') },
    { label: '7', type: 'num', action: () => handleKeyPress('7') },
    { label: '8', type: 'num', action: () => handleKeyPress('8') },
    { label: '9', type: 'num', action: () => handleKeyPress('9') },
    { label: '/', type: 'op-basic', action: () => handleKeyPress('/') },

    { label: 'ln', type: 'op-sci', action: () => handleKeyPress('ln(') },
    { label: '4', type: 'num', action: () => handleKeyPress('4') },
    { label: '5', type: 'num', action: () => handleKeyPress('5') },
    { label: '6', type: 'num', action: () => handleKeyPress('6') },
    { label: '*', type: 'op-basic', action: () => handleKeyPress('*') },

    { label: 'sqrt', type: 'op-sci', action: () => handleKeyPress('sqrt(') },
    { label: '1', type: 'num', action: () => handleKeyPress('1') },
    { label: '2', type: 'num', action: () => handleKeyPress('2') },
    { label: '3', type: 'num', action: () => handleKeyPress('3') },
    { label: '-', type: 'op-basic', action: () => handleKeyPress('-') },

    { label: 'π', type: 'op-sci', action: () => handleKeyPress('pi') },
    { label: 'e', type: 'op-sci', action: () => handleKeyPress('e') },
    { label: '0', type: 'num', action: () => handleKeyPress('0') },
    { label: '.', type: 'num', action: () => handleKeyPress('.') },
    { label: '+', type: 'op-basic', action: () => handleKeyPress('+') },

    // Equação de 2º Grau Botões de Auxílio
    { label: 'x²', type: 'op-sci', action: () => handleKeyPress('x^2') },
    { label: 'x', type: 'op-sci', action: () => handleKeyPress('x') },
    { label: '= 0', type: 'op-sci', action: () => handleKeyPress('=0') },
    { label: '=', type: 'op-equals', action: handleEvaluate },
  ];

  return (
    <div className="calculator-grid">
      {/* Esquerda: Calculadora */}
      <div className="glass-panel" style={{ padding: '1.5rem', display: 'flex', flexDirection: 'column', gap: '1rem' }}>
        <div className="calculator-display-container">
          <input
            type="text"
            className="expression-field"
            value={expression}
            onChange={(e) => setExpression(e.target.value)}
            placeholder="Digite ou clique nos botões..."
          />
          {result && <div className="result-field">{result}</div>}
          {error && <div className="error-field">{error}</div>}
        </div>

        <div className="keypad-grid">
          {buttons.map((btn, index) => (
            <button
              key={index}
              className={`calc-btn ${btn.type}`}
              onClick={btn.action}
            >
              {btn.label}
            </button>
          ))}
        </div>
      </div>

      {/* Direita: Painel de Histórico */}
      <div className="glass-panel" style={{ padding: '1.5rem' }}>
        <div className="panel-container">
          <div className="panel-header">
            <h3 className="panel-title">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
              </svg>
              Histórico
            </h3>
            {history.length > 0 && (
              <button className="clear-btn" onClick={clearHistory}>Limpar tudo</button>
            )}
          </div>

          <div className="history-list">
            {history.length === 0 ? (
              <div className="history-empty">Nenhum cálculo recente</div>
            ) : (
              history.map((item) => (
                <div
                  key={item.id}
                  className="history-item"
                  onClick={() => loadHistoryItem(item)}
                >
                  <span className="history-item-expr">{item.expression}</span>
                  <span className="history-item-res">{item.result}</span>
                </div>
              ))
            )}
          </div>
        </div>
      </div>
    </div>
  );
};

export default Calculator;
