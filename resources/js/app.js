import './bootstrap'
import Alpine from 'alpinejs'

window.Alpine = Alpine
Alpine.start()

/*
|--------------------------------------------------------------------------
| Bootstrap
|--------------------------------------------------------------------------
*/
import Button from "bootstrap/js/src/button"
import Collapse from "bootstrap/js/src/collapse"
import Alert from 'bootstrap/js/src/alert'
import Carousel from 'bootstrap/js/src/carousel'
import Dropdown from 'bootstrap/js/src/dropdown'
import Modal from 'bootstrap/js/src/modal'
import Offcanvas from 'bootstrap/js/src/offcanvas'
import Tab from 'bootstrap/js/src/tab'
// ----- //
import $ from 'jquery'
import "slick-carousel"
import "slick-carousel/slick/slick.css"
import "slick-carousel/slick/slick-theme.css"
import '@grafikart/drop-files-element'
import EasyMDE from "easymde"
import "easymde/dist/easymde.min.css"
import TomSelect from 'tom-select'
import 'tom-select/dist/css/tom-select.bootstrap5.min.css'
// ----- //
import { FileManager } from 'filemanager-element'
import 'filemanager-element/FileManager.css'
// ----- //
import { createApp } from 'vue'
// import Messagerie from './Messagerie.vue'
// import Message from './Messages.vue'
// ----- //
import { io } from 'socket.io-client'
import dotenv from 'dotenv'
// ----- //
import 'htmx.org'
import 'htmx-ext-multi-swap'
import 'htmx-ext-disable-element'
import 'idiomorph/htmx'
// ----- //
import Echo from 'laravel-echo'
import Pusher from 'pusher-js'

/* -- Permet d'utiliser react dans le fichier js
    import React from 'react'
    import { createRoot } from 'react-dom/client'

    createRoot(el).render(
        React.createElement(App)
    )
*/

new EasyMDE({
    element: document.getElementById('description'),
    toolbar: ["bold", "italic", "heading", "code", "quote", "strikethrough", "undo", "|", "link", "image", "|", "preview", "side-by-side", "fullscreen"],
    spellChecker: false,  // Désactiver le correcteur orthographique si non nécessaire
    placeholder: "Rédigez votre texte en Markdown...",
})
// --- Carousel --- //
$('[data-slider]').slick({
    dots: true,
    arrows: true
})
// ----- //
let select = document.querySelector('select[multiple]')
if(select !== null) {
    new TomSelect('select[multiple]', {
        plugins : {
            remove_button : {title: 'Supprimer'}
        }
    })
}
// ----- //
/* On a des évènements pour pouvoir récupérer le moment ou un fichier a été sélectionné
 */
const input = document.querySelector('.input')
const filemanager = document.querySelector('file-manager')
const button = document.querySelector('.button')

if(button !== null) {
    button.addEventListener('click', (e) => {
        filemanager.removeAttribute('hidden')
    })
    filemanager.addEventListener('close', () => {
        filemanager.setAttribute('hidden', '')
    })
    filemanager.addEventListener('selectfile', (e) => {
        input.value = e.detail.url
        filemanager.setAttribute('hidden', '')
    })
}

FileManager.register()
// ----- //
// dotenv.config({ path: '/path/to/.env' }) - process.env.JWT_SECRET
// --- Websocket --- //
let presence = document.querySelector('#presence')
let addUser = (user) => {
    if(document.querySelector('#user' + user.id)) {
        return
    }
    let li = document.createElement('li')
    li.innerText = user.name
    li.id = 'user' + user.id
    presence.appendChild(li)
}
if(presence !== null) {
    let socket = io('http://localhost:3000')
    socket.on('connect', () => { // On se connecte au serveur
        socket.emit('identify', { // On émèt un évènement qui pourra être capturé par le serveur
            token: presence.dataset.token
        })

        socket.on('users.new', ({user}) => addUser(user)) // On n'écoute cet évènement

        socket.on('users', ({users}) => {
            presence.innerHTML = ''
            users.forEach(user => addUser(user))
            // for(let k in users) {
            //    addUser(users[k])
            // }
        })

        socket.on('users.leave', ({user}) => {
            let li = document.querySelector('#user' + user.id)
            if (li) {
                presence.removeChild(li)
            }
        })
    })
}
// ----- //
let messages = document.querySelector('#messages')
if(messages !== null) {
    let socket = io('http://localhost:4000')
    document.querySelector('.form').addEventListener('submit', (e) => {
        e.preventDefault()
        let name = document.querySelector('#name').value
        let message = document.querySelector('#message').value
        socket.emit('chat', {name: name, message: message})

        document.querySelector('#name').value = '' // Par contre ici, seule celui qui a soumis aura son formulaire vide
        document.querySelector('#message').value = ''
    })

    socket.on('recive', (msg) => {
        messages.innerHTML += `<p>${msg.name} dit ${msg.message}</p>`
        // document.querySelector('#name').value = '' -- Si on le fait comme ça, pour tout le monde serais éffacé, donc il faudra vérifier qui est l'éméteur
    })
}
// --- Echo --- //
/*
    - Ex
        window.Pusher = Pusher
        window.Echo = new Echo({
            broadcaster: 'reverb', -- Le type de broadcaster à utiliser
            key: import.meta.env.VITE_REVERB_APP_KEY,
            wsHost: import.meta.env.VITE_REVERB_HOST, -- Ou se situe notre système de websocket
            wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
            wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
            forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
            enabledTransports: ['ws', 'wss'],
        })
    - Tp
        let e = new Echo({
            broadcaster: 'reverb',
            wsHost: import.meta.env.VITE_REVERB_HOST
        })
        e.channel('chan-demo') -- 'channel' pour utiliser un canal
            .listen('PostCreatedEvent', (e) => {
                console.log(
                    e -- Permet de récupérer les données envoyées par l'évènement
                )
            }) -- 'listen' pour écouter et on doit lui indique le nom de l'évènement

        -- e.private('chan-private-demo') -- 'private' pour un canal privé

        -- Bouton pour notifier
        document.getElementById('echo').addEventListener('click', e => {
            e.preventDefault()
            fetch('/echo')
        })
*/
// ----- //
/*
    const $messagerie = document.getElementById('cvs')
    if($messagerie !== null) {
        const app = createApp(Messagerie)
        // app.use()
        const routes = [
            {path: '/'},
            {path: '/:id', component: Message, name: 'conversation'}
        ]
        const router = new VueRouter({
            mode history,
            routes,
            base: $messagerie.dataset.base -- Pour lui donner un chemin de base
        })
        app.mount('#cvs')
    }
*/

// Pour informer laravel qu'on l'appelle en ajax on met dans le header 'X-Request..' sinon va nous renvoyer une 302 de redirection