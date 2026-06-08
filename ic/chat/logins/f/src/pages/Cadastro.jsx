import { useState } from "react";
import api from "../services/api";
import { useNavigate } from "react-router-dom";

export default function Cadastro() {
  const navigate = useNavigate();

  const [form, setForm] = useState({
    nome: "",
    email: "",
    senha: ""
  });

  const [erro, setErro] = useState("");

  async function cadastrar(e) {
    e.preventDefault();

    try {
      await api.post("/usuarios", form);

      alert("Cadastro realizado com sucesso");

      navigate("/");
    } catch (err) {
      setErro("Erro ao cadastrar usuário");
    }
  }

  return (
    <div>
      <h1>Cadastro</h1>

      {erro && <p>{erro}</p>}

      <form onSubmit={cadastrar}>
        <input
          type="text"
          placeholder="Nome"
          onChange={(e) =>
            setForm({ ...form, nome: e.target.value })
          }
        />

        <input
          type="email"
          placeholder="Email"
          onChange={(e) =>
            setForm({ ...form, email: e.target.value })
          }
        />

        <input
          type="password"
          placeholder="Senha"
          onChange={(e) =>
            setForm({ ...form, senha: e.target.value })
          }
        />

        <button type="submit">
          Cadastrar
        </button>
      </form>
    </div>
  );
}