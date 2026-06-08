import React, { useState, useEffect } from 'react';
import axios from 'axios';

const Calculator = () => {
    const [expression, setExpression] = useState('');
    const [result, setResult] = useState('');
    const [error, setError] = useState('');

    // Efeito para calcular em tempo real quando a expressão mudar
    useEffect(() => {
        const delayDebounceFn = setTimeout(() => {
            if (expression.trim() !== '') {
                handleCalculate();
            } else {
                setResult('');
                setError('');
            }
        }, 400); // Debounce de 400ms para evitar requisições excessivas enquanto digita

        return () => clearTimeout(delayDebounceFn);
    }, [expression]);

    const handleCalculate = async () => {
        try {
            setError('');
            const response = await axios.post('http://localhost:8000/api/calculate', {
                expression: expression
            });
            
            if (response.data.success) {
                setResult(response.data.result);
            }
        } catch (err) {
            // Como é tempo real, mantemos o último resultado válido ou mostramos o erro sutilmente
            if (err.response && err.response.data) {
                setError(err.response.data.error);
            } else {
                setError('Erro de conexão');
            }
        }
    };

    const appendValue = (value) => {
        setExpression((prev) => prev + value);
    };

    const clearExpression = () => {
        setExpression('');
        setResult('');
        setError('');
    };

    const handleInputChange = (e) => {
        setExpression(e.target.value);
    };

    // Botões organizados para o teclado da calculadora
    const buttons = [
        { label: 'log(', type: 'func' }, { label: 'ln(', type: 'func' }, { label: '^', type: 'func' }, { label: 'AC', type: 'clear' },
        { label: '7', type: 'num' }, { label: '8', type: 'num' }, { label: '9', type: 'num' }, { label: '/', type: 'op' },
        { label: '4', type: 'num' }, { label: '5', type: 'num' }, { label: '6', type: 'num' }, { label: '*', type: 'op' },
        { label: '1', type: 'num' }, { label: '2', type: 'num' }, { label: '3', type: 'num' }, { label: '-', type: 'op' },
        { label: '0', type: 'num' }, { label: '.', type: 'num' }, { label: '(', type: 'num' }, { label: ')', type: 'num' },
        { label: '+', type: 'op' }, { label: 'x', type: 'func' }, { label: 'x^2', type: 'func' }, { label: '=0', type: 'func' }
    ];

    return (
        <div style={styles.container}>
            <div style={styles.calcBox}>
                <h2 style={styles.title}>Calculadora Científica</h2>
                
                {/* Tela de exibição */}
                <div style={styles.screen}>
                    <input 
                        type="text" 
                        value={expression} 
                        onChange={handleInputChange} 
                        placeholder="Digite ou use o teclado..."
                        style={styles.input}
                    />
                    <div style={styles.resultRow}>
                        {error ? <span style={styles.error}>{error}</span> : <span style={styles.result}>{result}</span>}
                    </div>
                </div>

                {/* Teclado */}
                <div style={styles.grid}>
                    {buttons.map((btn, index) => (
                        <button
                            key={index}
                            onClick={() => {
                                if (btn.type === 'clear') clearExpression();
                                else if (btn.label === 'x^2') appendValue('x^2');
                                else appendValue(btn.label);
                            }}
                            style={{
                                ...styles.btn,
                                ...($btntypes[btn.type] || {})
                            }}
                        >
                            {btn.label}
                        </button>
                    ))}
                </div>
                <div style={styles.footer}>
                    Para equações: <br/><code>1x^2 - 5x + 6 = 0</code>
                </div>
            </div>
        </div>
    );
};

// Estilos inline básicos simulando uma interface profissional e limpa
const $btntypes = {
    num: { backgroundColor: '#333333', color: '#fff' },
    op: { backgroundColor: '#f1a33c', color: '#fff' },
    func: { backgroundColor: '#a5a5a5', color: '#000' },
    clear: { backgroundColor: '#d9534f', color: '#fff' }
};

const styles = {
    container: { display: 'flex', justifyContent: 'center', alignItems: 'center', height: '100vh', backgroundColor: '#2c3e50', fontFamily: 'Arial, sans-serif' },
    calcBox: { width: '360px', padding: '20px', borderRadius: '20px', backgroundColor: '#000', boxShadow: '0px 10px 25px rgba(0,0,0,0.4)' },
    title: { color: '#fff', textAlign: 'center', marginBottom: '15px', fontSize: '1.2rem' },
    screen: { backgroundColor: '#222', padding: '15px', borderRadius: '10px', marginBottom: '20px', textAlign: 'right' },
    input: { width: '100%', backgroundColor: 'transparent', border: 'none', color: '#fff', fontSize: '1.4rem', textAlign: 'right', outline: 'none' },
    resultRow: { minHeight: '30px', marginTop: '10px', display: 'flex', justifyContent: 'flex-end', alignItems: 'center' },
    result: { color: '#2ecc71', fontSize: '1.6rem', fontWeight: 'bold' },
    error: { color: '#e74c3c', fontSize: '0.9rem' },
    grid: { display: 'grid', gridTemplateColumns: 'repeat(4, 1fr)', gap: '10px' },
    btn: { padding: '15px', fontSize: '1.1rem', fontWeight: 'bold', border: 'none', borderRadius: '50px', cursor: 'pointer', transition: '0.2s opacity', transform: 'scale(1)' },
    footer: { color: '#888', fontSize: '0.8rem', textAlign: 'center', marginTop: '15px' }
};

export default Calculator;