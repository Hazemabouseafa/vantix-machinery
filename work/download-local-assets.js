const https = require('node:https');
const fs = require('node:fs');
const path = require('node:path');

const out = path.join(process.cwd(), 'work', 'downloads');
fs.mkdirSync(out, { recursive: true });

function download(url, filename, depth = 0) {
  if (depth > 6) return Promise.reject(new Error('Too many redirects for ' + filename));
  return new Promise((resolve, reject) => {
    const req = https.get(url, { headers: { 'User-Agent': 'VANTIX-local-setup/1.0' } }, (res) => {
      if ([301, 302, 303, 307, 308].includes(res.statusCode) && res.headers.location) {
        res.resume();
        const next = new URL(res.headers.location, url).toString();
        return download(next, filename, depth + 1).then(resolve, reject);
      }
      if (res.statusCode !== 200) {
        res.resume();
        return reject(new Error(filename + ' returned HTTP ' + res.statusCode));
      }
      const target = path.join(out, filename);
      const stream = fs.createWriteStream(target);
      res.pipe(stream);
      stream.on('finish', () => stream.close(() => resolve({ file: target, bytes: fs.statSync(target).size })));
      stream.on('error', reject);
    });
    req.on('error', reject);
  });
}

const downloads = [
  ['https://wordpress.org/latest.zip', 'wordpress-latest.zip'],
  ['https://downloads.wordpress.org/plugin/sqlite-database-integration.3.2.0.zip', 'sqlite-database-integration-3.2.0.zip'],
  ['https://codeload.github.com/Motionsites-AI/claude-skill/zip/refs/heads/main', 'motionsites-skill-main.zip'],
  ['https://codeload.github.com/pbakaus/impeccable/zip/refs/heads/main', 'impeccable-skill-main.zip'],
];

Promise.all(downloads.map(([url, name]) => download(url, name)))
  .then((results) => results.forEach((item) => process.stdout.write(path.basename(item.file) + '\t' + item.bytes + '\n')))
  .catch((error) => { process.stderr.write(error.stack + '\n'); process.exitCode = 1; });
