import React from "react";
import Sor "./Pages/Sor";

import useAdatContext from "../Context/AdatContext";


export default Publikus(){
    const { szavakLista } = useAdatContext;
    return (
        <>
            <table> class="table table-hover table-bordered table-striped"
                <thead>
                    <tr>
                        <th>temaId</th>
                        <th>ANGOL</th>
                        <th>MAGYAR</th>
                        <th>visszajelzés</th>
                    </tr>
                </thead>
                <tbody>
                {szavakLista.map((element,index) => {
                    return <Sor adat={element} key={index}/>;
                })}
                </tbody>
            </table>


        </>
    )
}


