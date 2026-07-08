import { Server } from "socket.io"
import jwt from 'jsonwebtoken'

const io = new Server(3000, {
    cors: {
        origin: "*", // On peut restreindre à notre front
        // methods: ['GET', 'POST']
    },
})

let users = []

io.on("connection", (socket) => {
    let currentUser = null

    socket.on('identify', ({token}) => {
        try {
            let decoded = jwt.verify(token, 'demo', {
                algorithms: ['HS256']
            })
            console.log('Token valide :', decoded);

            currentUser = {
                id: decoded.id,
                name: decoded.name,
                count: 1 // Pour éviter si l'utilisateur a ouvert plusieurs onglets et qu'il ferme une ça le déconnect
            }
            let user = users.find(u => u.id === currentUser.id)
            if(user) {
                user.count++
            } else {
                users.push(currentUser)
                socket.broadcast.emit('users.new', {user: currentUser}) // On émet un évènement pour dire qu'un utilisateur s'est connecté
            }
            socket.emit('users', {users}) // On émet un évènement
        } catch (e) {
            console.error('Token invalide :', e.message);
            // socket.disconnect();
        }
    })

    socket.on('disconnect', () => {
        if(currentUser) {
            let user = users.find(u => u.id === currentUser.id)
            if(user) {
                user.count--
                if(user.count === 0) { // Voudra dire que l'utilisateur a véritablement quitter l'application
                    users = users.filter(u => u.id !== currentUser.id)
                    socket.broadcast.emit('users.leave', {user: currentUser})
                }
            }
        }
    })
})