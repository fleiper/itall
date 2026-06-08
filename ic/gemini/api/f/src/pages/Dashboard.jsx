import { useEffect,useState } from "react";
import api from "../services/api";

export default function Dashboard(){

 const [projetos,setProjetos] = useState([]);

 async function carregar(){

   const response = await api.get("/projetos");

   setProjetos(response.data);
 }

 useEffect(()=>{
   carregar();
 },[]);

 return (
   <div>

     <h1>Projetos</h1>

     {projetos.map((p)=>(
       <div key={p.id}>
          {p.nome}
       </div>
     ))}

   </div>
 );
}