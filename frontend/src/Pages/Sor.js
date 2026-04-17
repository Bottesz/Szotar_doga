import React from "react";

export default Sor({adat}){
    return(
        <tr>
        <td>{adat.id}</td>
        <td>{adat.angol}</td>
        <td>{adat.magyar}</td>
        {adat.allapot ===0 ? <td>nincs elfogadva</td> : <td>elfogadva</td>}
        </tr>
    )
    
}