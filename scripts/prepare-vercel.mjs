import fs from 'node:fs';
import path from 'node:path';

const rootDir = process.cwd();
const publicDir = path.join(rootDir, 'public');
const distDir = path.join(rootDir, 'dist');
const manifestPath = path.join(publicDir, 'build', 'manifest.json');

if (!fs.existsSync(manifestPath)) {
    console.error('Missing public/build/manifest.json. Run "npm run build" first.');
    process.exit(1);
}

const manifest = JSON.parse(fs.readFileSync(manifestPath, 'utf8'));
const cssFile = manifest['resources/css/app.css']?.file;
const jsFile = manifest['resources/js/app.js']?.file;

if (!cssFile || !jsFile) {
    console.error('Could not resolve CSS/JS entries from Vite manifest.json');
    process.exit(1);
}

// Copy freshly built Vite assets & public images into dist/
fs.rmSync(path.join(distDir, 'build'), { recursive: true, force: true });
fs.cpSync(path.join(publicDir, 'build'), path.join(distDir, 'build'), { recursive: true });
fs.cpSync(path.join(publicDir, 'images'), path.join(distDir, 'images'), { recursive: true });

for (const file of ['favicon.ico', 'robots.txt']) {
    const src = path.join(publicDir, file);
    if (fs.existsSync(src)) {
        fs.copyFileSync(src, path.join(distDir, file));
    }
}

// Update Vite CSS/JS filenames in all pre-rendered HTML files inside dist/
function walkHtml(dir) {
    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        const fullPath = path.join(dir, entry.name);
        if (entry.isDirectory()) {
            walkHtml(fullPath);
        } else if (entry.name.endsWith('.html')) {
            let html = fs.readFileSync(fullPath, 'utf8');
            html = html.replace(/build\/assets\/app-[^"']+\.css/g, `build/${cssFile}`);
            html = html.replace(/build\/assets\/app-[^"']+\.js/g, `build/${jsFile}`);
            fs.writeFileSync(fullPath, html, 'utf8');
        }
    }
}

walkHtml(distDir);
console.log(`Prepared Vercel dist/ with ${cssFile} and ${jsFile}`);
