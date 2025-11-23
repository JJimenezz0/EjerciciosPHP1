const http = require('http');
const os = require('os');

const PORT = process.env.PORT || 3000;
const HOST = '0.0.0.0';

function getLocalIP() {
  const ifaces = os.networkInterfaces();
  for (const name of Object.keys(ifaces)) {
    for (const iface of ifaces[name]) {
      if (iface.family === 'IPv4' && !iface.internal) return iface.address;
    }
  }
  return '127.0.0.1';
}

const server = http.createServer((req, res) => {
  const ip = getLocalIP();
  const target = `http://${ip}/Ejercicios/`;
  res.statusCode = 302;
  res.setHeader('Location', target);
  res.setHeader('Content-Type', 'text/plain; charset=utf-8');
  res.end(`Redirigiendo a ${target}`);
});

server.listen(PORT, HOST, () => {
  const ip = getLocalIP();
  console.log(`Servidor escuchando en http://localhost:${PORT} (LAN: http://${ip}:${PORT})`);
});

server.on('error', (err) => {
  console.error('Error del servidor:', err.message);
});
