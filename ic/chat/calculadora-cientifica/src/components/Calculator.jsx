import { useState, useEffect } from 'react';
import api from '../services/api';

function Calculator() {

  const [expression, setExpression] = useState('');
  const [result, setResult] = useState('');

  const buttons = [
    '7', '8', '9', '/',
    '4', '5', '6', '*',
    '1', '2', '3', '-',
    '0', '.', '+', '=',
    'log(', 'ln(', 'pow(', 'AC',
    'quad('
  ];

  const handleClick = async (value) => {

    if (value === 'AC') {
      setExpression('');
      setResult('');
      return;
    }

    if (value === '=') {
      calculate();
      return;
    }

    setExpression(prev => prev + value);
  };

  const calculate = async () => {

    try {

      const response = await api.post('/calculate', {
        expression
      });

      setResult(JSON.stringify(response.data.result));

    } catch (error) {

      setResult('Erro');
    }
  };

  useEffect(() => {

    if (expression.length > 0) {
      calculate();
    }

  }, [expression]);

  return (
    <div className="calculator">

      <h1>Calculadora Científica</h1>

      <input
        type="text"
        value={expression}
        onChange={(e) => setExpression(e.target.value)}
        placeholder="Digite a expressão"
      />

      <div className="result">
        Resultado: {result}
      </div>

      <div className="buttons">
        {
          buttons.map((btn, index) => (
            <button
              key={index}
              onClick={() => handleClick(btn)}
            >
              {btn}
            </button>
          ))
        }
      </div>
    </div>
  );
}

export default Calculator;