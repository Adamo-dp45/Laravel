import { createServer } from "node:http"
import { Server } from "socket.io"

const server = createServer(async (req, res) => {
    res.write('Hello')
    res.end()
})

const io = new Server(server, {
    cors: {
        origin: "*", // On peut restreindre à notre front
        // methods: ['GET', 'POST']
    },
})

io.on("connection", (socket) => {
    socket.on('disconnect', () => {
        console.log('Un utilisateur s\'est déconnecter')
    })

    socket.on('chat', (msg) => { // On reçoit le message et on le retransmet à tout le monde
        io.emit('recive', msg) // On peut emettre chat ou autre
    })
})

server.listen(4000)