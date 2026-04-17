import {Outlet} from "react-router-dom"
import Navigation from "./Navigation"


function Layout(){
    return(
        <main className="container">
            <header>
                <Navigation />
            <article>
                <Outlet/>
            </article>
            </header>
        </main>
    )
}