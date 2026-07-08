import { Link } from "@inertiajs/react"
import { useState } from "react"

/**
 * Va nous permettre d'avoir un composant racine
 */
export function Layout({children}) {
    const [n, setN] = useState(0)
    const increment = () => {
        setN(n => n + 1)
    }

    return <>
        <header className="container" style={{marginTop: '20px'}}>
            <nav>
                <Link href="/inertia">Accueil</Link>
                <Link href="/demo">Demo</Link>
                <button onClick={increment}>Incrémenter {n}</button> {/* Le layout peut permettre d'avoir des éléments persiant comme des vidéos */}
            </nav>
        </header>

        {children}
    </>
}