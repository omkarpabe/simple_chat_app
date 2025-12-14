# ChatApp – Real‑time two‑user chat (SQLite + PHP + Socket.IO)

## Project structure
```
chatapp/
├─ backend/
│  ├─ db.php                # SQLite PDO connection (with CORS headers)
│  ├─ login.php
│  ├─ getMessages.php
│  ├─ sendMessage.php
│  ├─ init_sqlite.php       # Creates tables & seed users
│  └─ users.sql             # (kept for reference, not used with SQLite)
├─ websocket/
│  ├─ package.json
│  └─ server.js             # Socket.IO server (port 3001)
└─ frontend/
   ├─ user1.html           # Alice UI
   └─ user2.html           # Bob UI
```

## Prerequisites
- **PHP 8.x** (with PDO SQLite extension enabled)
- **Node.js** (v18+ recommended) and npm
- **Git** (optional, for version control)
- **A web browser** (Chrome/Edge/Firefox)

## Setup & initialization (run once)
```bash
# 1️⃣ Clone / initialise repo (you already did `git init`)
# 2️⃣ Install Node dependencies for the websocket server
cd websocket
npm install
cd ..

# 3️⃣ Initialise the SQLite database (creates tables & seed users)
php backend/init_sqlite.php
#   → you should see: {"success":true,"message":"SQLite database initialized"}

# 4️⃣ (Optional) Verify tables – you can use the helper script
php backend/list_tables.php
#   → should output {"tables":["users","messages"]}
```

## Running the application (development)
```bash
# Start the PHP API server (serves the `backend` scripts)
# Must be run from the folder *above* `chatapp`
cd ..   # go to the parent of `chatapp`
php -S localhost:80
# Keep this terminal open – it will serve http://localhost/chatapp/backend/…

# In another terminal, start the Socket.IO server
cd chatapp/websocket
npm start   # listens on http://localhost:3001
```

## Using the chat UI
- Open the two HTML files (you can use Live Server or just double‑click):
  - `frontend/user1.html` → Alice (user ID 1)
  - `frontend/user2.html` → Bob   (user ID 2)
- Type a message and press **Send** (or Enter). The message will:
  1. Be sent instantly to the other user via WebSocket.
  2. Be persisted to SQLite via the PHP `sendMessage.php` endpoint.
- Reload a page – the full chat history is loaded from SQLite via `getMessages.php`.

## Helpful commands
- **Reset the DB** (delete the file and re‑initialise):
  ```bash
  rm backend/database.sqlite   # Windows: del backend\database.sqlite
  php backend/init_sqlite.php
  ```
- **View current tables**: `php backend/list_tables.php`
- **Check Node dependencies**: `npm list` (run inside `websocket`)

## .gitignore
The repository already contains a `.gitignore` that excludes:
- `node_modules/` (both root and `websocket/`)
- The SQLite file `backend/database.sqlite`
- Any generated SQL scripts, logs, IDE files, etc.

---
*Happy chatting!*
