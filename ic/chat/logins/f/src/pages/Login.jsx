import { useState } from "react";
import api from "../services/api";

export default function Login() {
  const [email, setEmail] = useState("");
  const [senha, setSenha] = useState("");
  const [erro, setErro] = useState("");

  async function login(e) {
    e.preventDefault();

    try {
      const response = await api.post("/auth/login", {
        email,
        senha
      });

      localStorage.setItem(
        "token",
        response.data.token
      );

      alert("Login realizado com sucesso");

      window.location.href = "/dashboard";
    } catch (err) {
      setErro("Email ou senha inválidos");
    }
  }

  return (
    <div>
      <h1>Login</h1>

      {erro && <p>{erro}</p>}

      <form onSubmit={login}>
        <input
          type="email"
          placeholder="Email"
          onChange={(e) => setEmail(e.target.value)}
        />

        <input
          type="password"
          placeholder="Senha"
          onChange={(e) => setSenha(e.target.value)}
        />

        <button type="submit">
          Entrar
        </button>
      </form>
    </div>
  );
}