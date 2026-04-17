import React,{useState} from "react";
import useAdatContext from "../Context/AdatContext";


export default function Urlap(){
    const {temaLista,postAdat,setTemaLista} = useAdatContext();
    const {szavakLista} = ["gyönyörű","okos"," "];

    const[tema,setTema] = useState();
    const[szavak,setSzavak] = useState();

    function kuld(event){
        event.preventDefault();

        let adat = {
            temaId: tema,
            szsv
        }
    }

}