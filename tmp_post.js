import http from 'http';

const data = JSON.stringify({
  name: 'Test',
  description: 'Desc',
  visibility: 'public'
});

const options = {
  hostname: 'localhost',
  port: 5000,
  path: '/api/playlists',
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Content-Length': data.length,
    // Add mock cookies if necessary, but testing unauthenticated first
  }
};

const req = http.request(options, res => {
  let body = '';
  console.log(`STATUS: ${res.statusCode}`);
  res.on('data', chunk => body += chunk);
  res.on('end', () => console.log('BODY:', body));
});

req.on('error', error => console.error('Error:', error));
req.write(data);
req.end();
