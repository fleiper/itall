import { useEffect, useState } from "react";
import api from "../services/api";
import Display from "../components/Display";
import CalculatorButtons from "../components/CalculatorButtons";
import HistoricoLista from "../components/HistoricoLista";

export default function Home() {

  const [expressao, setExpressao] = useState("");
  const [resultado, setResultado] = useState("");
  const [historico, setHistorico] = useState([]);

  async function carregarHistorico() {
    const response = await api.get("/historico");
    setHistorico(response.data);
  }

  useEffect(() => {
    carregarHistorico();
  }, []);

  function adicionar(valor) {
    setExpressao(expressao + valor);
  }

  function limparTudo() {
    setExpressao("");
    setResultado("");
  }

  function apagarUltimo() {
    setExpressao(expressao.slice(0, -1));
  }

  async function calcular() {

    try {

      const response = await api.post("/calcular", {
        expressao
      });

      setResultado(response.data.resultado);

      carregarHistorico();

    } catch (error) {

      setResultado(
        error.response.data.erro
      );
    }
  }

  async function calcularSegundoGrau() {

    const a = prompt("Valor de a");
    const b = prompt("Valor de b");
    const c = prompt("Valor de c");

    const response = await api.post("/calcular", {
      expressao: `(${a},${b},${c})`
    });

    setResultado(JSON.stringify(response.data));
  }

  return (
    <div>

      <h1>Calculadora Científica</h1>

      <Display
        expressao={expressao}
        resultado={resultado}
      />

      <CalculatorButtons adicionar={adicionar} />

      <button onClick={calcular}>
        =
      </button>

      <button onClick={apagarUltimo}>
        DEL
      </button>

      <button onClick={limparTudo}>
        AC
      </button>

      <button onClick={calcularSegundoGrau}>
        Equação 2º Grau
      </button>

      <HistoricoLista
        historico={historico}
        reutilizar={setExpressao}
      />

    </div>
  );
}