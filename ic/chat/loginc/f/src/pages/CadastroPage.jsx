import { useState } from "react";
import api from "../services/api";

function CadastroPage() {

    const [nome, setNome] = useState("");
    const [email, setEmail] = useState("");
    const [senha, setSenha] = useState("");
    const [mensagem, setMensagem] = useState("");

    async function cadastrar(e) {

        e.preventDefault();

        try {

            await api.post("/usuarios", {
                nome,
                email,
                senha
            });

            setMensagem("Cadastro realizado com sucesso");

        } catch (error) {

            setMensagem(
                error.response.data.erro
            );
        }
    }

    return (
        <div>

            <h1>Cadastro</h1>

            <form onSubmit={cadastrar}>

                <input
                    type="text"
                    placeholder="Nome"
                    value={nome}
                    onChange={(e) => setNome(e.target.value)}
                />

                <input
                    type="email"
                    placeholder="Email"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                />

                <input
                    type="password"
                    placeholder="Senha"
                    value={senha}
                    onChange={(e) => setSenha(e.target.value)}
                />

                <button type="submit">
                    Cadastrar
                </button>

            </form>

            <p>{mensagem}</p>

        </div>
    );
}

export default CadastroPage;