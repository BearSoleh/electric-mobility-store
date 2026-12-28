import { createHash } from 'node:crypto';
import { mkdir, readFile, writeFile } from 'node:fs/promises';

const catalog = JSON.parse(await readFile(new URL('../database/seeders/eforge.json', import.meta.url)));
const dir = new URL('../database/seeders/photos/', import.meta.url);
await mkdir(dir, { recursive: true });
for (const { key, image, sha256 } of catalog) {
    if (!/^[a-z]+\d+$/.test(key) || new URL(image).origin !== 'https://static.wixstatic.com') {
        throw new Error('Unexpected catalog entry');
    }
    const file = new URL(key + '.jpg', dir);
    let data = await readFile(file).catch(error => {
        if (error.code !== 'ENOENT') throw error;
    });
    const cached = Boolean(data);
    if (!cached) {
        const response = await fetch(image, { redirect: 'error', signal: AbortSignal.timeout(30000) });
        if (!response.ok) throw new Error(key + ' HTTP ' + response.status);
        data = Buffer.from(await response.arrayBuffer());
    }
    if (createHash('sha256').update(data).digest('hex') !== sha256) {
        throw new Error('Review changed photo for ' + key);
    }
    if (!cached) await writeFile(file, data, { flag: 'wx' });
    console.log('Verified', key);
}
