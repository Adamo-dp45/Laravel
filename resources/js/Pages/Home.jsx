/*
    - 'Link' permet de faire des liens internes pour inertia
*/
import { Link, useRemember } from '@inertiajs/react'
import { Layout } from '../Layout'
import { useState } from 'react'

export default function Home({name, date}) { // 'name' va prendre la valeur celui qu'on a mis dans le 'HomeController' par défaut
    // const [n, setN] = useState(0)
    const [n, setN] = useRemember(0) // 'useRemember' permet de sauvagarder un état malgré la navigation du genre la flèche retour du navigateur, peut être utile pour les formulaires
    const increment = () => {
        setN(n => n + 1)
    }

    return <>
        <div className='container'>
            <Link href="/demo">Demo</Link>
            <div>
                Hello <strong>{name}</strong>, {date.date}
            </div>
            <button onClick={increment}>Incrémenter {n}</button>
            <Link href="/inertia" preserveState only={['name']} preserveScroll>Regénérer un nom</Link> {/*
                - 'preserveState' permet de conserver l'état du composant même quand on recharge le composant, en ex on clique sur le bouton mais va rechargé les propriétés qu'il reçoit car il fait un nouvel appel au serveur
                - 'only' permet de limiter les données que le serveur va nous renvoyés, 'name' pour indiquer que seule lui change
                - 'preserveScroll' permet de conserver le scroll
            */}
            <p>
                Aller sur le <Link href="/inertia/blog">Blog</Link>
            </p>
        </div>
    </>
}

Home.layout = (page) => <Layout children={page}></Layout> // 'layout' permet de rendre la page dans le cadre de son layout, pour avoir un layout qui persisté entre les pages 'main.jsx'