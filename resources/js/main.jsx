import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import Hello from './components/App.jsx'
import { createInertiaApp } from '@inertiajs/react'
import {App} from '@inertiajs/react'
import { Layout } from './Layout.jsx'

const root = document.querySelector('#root')
if(root) {
    createRoot(root).render(
        <StrictMode>
            <Hello />
        </StrictMode>
    )
}
// -- Inertia -- //
const el = document.querySelector('#app')
/*
    - Pour générer des liens automatiquement, on peut le générer des url côté serveur - Doc - Routing, ou la librairie 'Ziggy' qui permet d'encoder l'entièrté des routes
    - Pour gérer les formulaires aussi l'uploads on peut le faire manuellement ou - Doc - Forms, on a une librairie
    - On peut utiliser un indicateur de progression dans le cas ou la page met un bon moment pour charger - Doc - Progress indicators
    - Pour avoir une transition entre les pages on peut utiliser la librairie 'framer-motion' - Doc - 'Animate Layout' permet d'animer un layout
*/
const layout = (page) => <Layout children={page} />

if(el !== null) {
    createInertiaApp({
        // id: '#app', -- Permet de spécifier l'élément racine, par défaut a l'id '#app'
        resolve: name => { // Le 'resolve' indique à inertia comment charger un composant de page
            const pages = import.meta.glob('./Pages/**/*.jsx', {
                eager: true
            })
            return pages[`./Pages/${name}.jsx`]
        },
        setup({ el, App, props }) { // Le 'setup' va recevoir tout ce qui est nécessaire pour initialiser le framework côté client
            createRoot(el).render(<App 
                {...props}

                /*
                    - initialPage={JSON.parse(el.dataset.page)} -- On lui passait la page initial qu'il va récupérer en parsant l'attribut 'data-page' de la div dans la directive '@inertia'
                    - resolveComponent={name => import(`./Pages/${name}`).default} -- Nous permettait de trouver dynamiquement le composant à chargé, ou..
                    - resolveComponent={name => import(`./Pages/${name}`).then((module) => { -- Si on voulait avoir un layout par défaut pour toutes les pages
                        module.default.layout = layout
                        return module.default
                    })}
                */
            />)
        },

        progress: { // 'progress' pour utiliser l'indicateur de progression
            delay: 250, // Le délai d'affichage de la barre de progression en ms
            color: '#CCC', // La couleur
            includeCSS: true, // Permet d'inclure le css
            showSpinner: false
        }
    })
}