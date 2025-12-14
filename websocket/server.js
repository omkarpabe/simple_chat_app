// server.js - Socket.IO real-time server for chatapp
const http = require('http');
const { Server } = require('socket.io');

// Create a basic HTTP server (no request handling needed)
const server = http.createServer();

// Initialize Socket.IO on the HTTP server
const io = new Server(server, {
  cors: {
    origin: '*', // Allow any origin for local testing
    methods: ['GET', 'POST']
  }
});

io.on('connection', (socket) => {
  console.log('🔌 New client connected:', socket.id);

  // Client should emit 'join' with its user ID to join a private room
  socket.on('join', (userId) => {
    const room = `user_${userId}`;
    socket.join(room);
    console.log(`User ${userId} joined room ${room}`);
  });

  // Private message event – forward to the receiver's room only
  socket.on('private_message', (data) => {
    const { sender_id, receiver_id, message } = data;
    const payload = { sender_id, receiver_id, message, created_at: new Date().toISOString() };
    // Emit to the receiver's private room
    io.to(`user_${receiver_id}`).emit('new_message', payload);
    console.log(`Message from ${sender_id} to ${receiver_id}: ${message}`);
  });

  socket.on('disconnect', () => {
    console.log('❌ Client disconnected:', socket.id);
  });
});

const PORT = 3001;
server.listen(PORT, () => {
  console.log(`🚀 Socket.IO server listening on http://localhost:${PORT}`);
});
