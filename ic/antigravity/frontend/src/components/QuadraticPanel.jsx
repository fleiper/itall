import React, { useState } from 'react';
import axios from 'axios';

const QuadraticPanel = () => {
  const [coefs, setCoefs] = useState({ a: '1', b: '-5', c: '6' });
  const [solution, setSolution] = useState(null);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);

  const handleInputChange = (e) => {
    const { name, value } = e.target;
    setCoefs(prev => ({
      ...prev,
      [name]: value
    }));
    setError('');
  };

  const handleSolve = async (e) => {
    e.preventDefault();
    if (coefs.a === '' || coefs.b === '' || coefs.c === '') {
      setError('Por favor, preencha todos os coeficientes.');
      return;
    }

    setLoading(true);
    setSolution(null);
    setError('');

    try {
      const res = await axios.post('http://localhost:8001/api/calculate', {
        a: parseFloat(coefs.a),
        b: parseFloat(coefs.b),
        c: parseFloat(coefs.c),
        is_quadratic: true
      });

      if (res.data.success) {
        setSolution(res.data.details);
      }
    } catch (err) {
      setError(err.response?.data?.error || 'Erro ao resolver a equação. Verifique os valores.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="glass-panel quadratic-panel">
      <h3 style={{ fontSize: '1.5rem', fontWeight: '800', marginBottom: '1.5rem', display: 'flex', alignItems: 'center', gap: '0.5rem' }}>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" style={{ color: 'hsl(var(--primary))' }}>
          <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
          <line x1="9" y1="9" x2="15" y2="15"/>
          <line x1="15" y1="9" x2="9" y2="15"/>
        </svg>
        Equação do 2º Grau
      </h3>

      <p style={{ color: 'hsl(var(--txt-secondary))', fontSize: '0.9rem', marginBottom: '2rem' }}>
        Insira os coeficientes para resolver a equação na forma estruturada: <strong style={{ color: 'white', fontFamily: 'var(--font-mono)' }}>ax² + bx + c = 0</strong>
      </p>

      <form onSubmit={handleSolve}>
        <div className="coef-inputs">
          <div className="coef-field">
            <label className="coef-label" htmlFor="coef-a">Coeficiente A (a)</label>
            <input
              id="coef-a"
              type="number"
              step="any"
              name="a"
              className="coef-input"
              value={coefs.a}
              onChange={handleInputChange}
              placeholder="a"
              required
            />
          </div>

          <div className="coef-field">
            <label className="coef-label" htmlFor="coef-b">Coeficiente B (b)</label>
            <input
              id="coef-b"
              type="number"
              step="any"
              name="b"
              className="coef-input"
              value={coefs.b}
              onChange={handleInputChange}
              placeholder="b"
              required
            />
          </div>

          <div className="coef-field">
            <label className="coef-label" htmlFor="coef-c">Coeficiente C (c)</label>
            <input
              id="coef-c"
              type="number"
              step="any"
              name="c"
              className="coef-input"
              value={coefs.c}
              onChange={handleInputChange}
              placeholder="c"
              required
            />
          </div>
        </div>

        {error && (
          <div className="error-field" style={{ textAlign: 'left', marginBottom: '1rem', paddingLeft: '0.25rem' }}>
            {error}
          </div>
        )}

        <button type="submit" className="solve-btn" disabled={loading}>
          {loading ? 'Calculando...' : 'Resolver Equação'}
        </button>
      </form>

      {solution && (
        <div className="solution-container">
          <h4 style={{ fontSize: '1.1rem', fontWeight: '700', marginBottom: '1rem' }}>Resultado</h4>
          
          <div className="roots-row">
            {solution.roots.map((root, index) => (
              <div key={index} className="root-box">
                <span className="root-title">Raiz x{index + 1}</span>
                <span className="root-val">{root}</span>
              </div>
            ))}
          </div>

          <div className="steps-container">
            <h5 className="steps-title">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" style={{ color: 'hsl(var(--secondary))' }}>
                <line x1="4" y1="9" x2="20" y2="9"/>
                <line x1="4" y1="15" x2="20" y2="15"/>
                <line x1="10" y1="3" x2="8" y2="21"/>
                <line x1="16" y1="3" x2="14" y2="21"/>
              </svg>
              Resolução Passo a Passo
            </h5>
            
            <div style={{ display: 'flex', flexDirection: 'column', gap: '0.25rem' }}>
              {solution.steps.map((step, index) => (
                <div key={index} className="step-item">
                  {step}
                </div>
              ))}
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default QuadraticPanel;
