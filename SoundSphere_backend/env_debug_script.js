import 'dotenv/config';
import fs from 'fs';
fs.writeFileSync('env_debug.txt', `JWT_SECRET_LENGTH: ${process.env.JWT_SECRET?.length}\nJWT_SECRET_START: ${process.env.JWT_SECRET?.substring(0, 3)}`);
console.log('Env debug written');
