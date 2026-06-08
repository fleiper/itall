import { useEffect, useState } from "react";
import api from "../services/api";

function DashboardPage() {

    const [usuario, setUsuario] = useState(null);

    useEffect(() => {

        async function carregarUsuario() {

            try {

                const response = await api.get(
                    "/auth/me"
                );

                setUsuario(response.data);

            } catch (error) {

                console.log(error);
            }
        }

        carregarUsuario();

    }, []);

    if (!usuario) {
        return <p>Carregando...</p>;
    }

    return (
        <div>

            <h1>
                Bem-vindo, {usuario.nome}
            </h1>

        </div>
    );
}

export default DashboardPage;