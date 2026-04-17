import {createContext,useContext,useState,useEffect} from React;
import axios from "../axios";

const AdatContext = createContext();

export const AdatProvider = ({children}) => {

const [temaLista,setTemaLista] = useState([]);
const [szavakLista,setszavakLista] = useState([]);

const getLista = async (vegpont, callback) => {
    const {data} = await axios.get(vegpont);
    callback(data);
};

const postAdat = async ({...adat},vegpont) =>{

    try{
        await axios.post(vegpont,adat);
        getLista("api/temaLista",setTemaLista);
    } catch (error){
        console.log(error);
    }
};

useEffect(()=> {
    getLista("api/tema",setTemaLista);
    getLista("api/szavak",setszavakLista);
}, []);

return(
    <AdatContext.Provider
    value = {{temaLista,szavakLista,postAdat}}
    >
        {children}
    </AdatContext.Provider>
);
};

export default function useAdatContext(){
    return useContext(AdatContext);
}


