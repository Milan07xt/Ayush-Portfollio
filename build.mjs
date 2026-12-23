import { cpSync, mkdirSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = dirname(fileURLToPath(import.meta.url));
const output = join(root, 'dist');
const headerInclude = "<?php include __DIR__ . '/header.php'; ?>";
const footerInclude = "<?php include __DIR__ . '/footer.php'; ?>";

let html = readFileSync(join(root, 'index.php'), 'utf8');
const templateEnd = html.indexOf('?>');

if (templateEnd === -1) {
  throw new Error('Could not find the end of the PHP setup in index.php.');
}

html = html.slice(templateEnd + 2);

for (const [include, filename] of [
  [headerInclude, 'header.php'],
  [footerInclude, 'footer.php'],
]) {
  if (!html.includes(include)) {
    throw new Error(`Could not find the ${filename} include in index.php.`);
  }

  html = html.replace(include, readFileSync(join(root, filename), 'utf8').trim());
}

if (html.includes('<?')) {
  throw new Error('The generated page still contains PHP tags.');
}

rmSync(output, { recursive: true, force: true });
mkdirSync(output, { recursive: true });
writeFileSync(join(output, 'index.html'), html.trimStart());

for (const filename of ['style.css', 'script.js', 'ayush.pdf']) {
  cpSync(join(root, filename), join(output, filename));
}
