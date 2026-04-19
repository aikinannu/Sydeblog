const fs = require('fs');
const path = require('path');

const input = path.resolve(__dirname, '..', 'assets', 'js', 'theme.js');
const output = path.resolve(__dirname, '..', 'assets', 'js', 'theme.min.js');

try {
  let js = fs.readFileSync(input, 'utf8');
  // Remove block comments
  js = js.replace(/\/\*[\s\S]*?\*\//g, '');
  // Remove line comments that start on a line (naive)
  js = js.replace(/(^|\s)\/\/.*$/gm, '');
  // Collapse whitespace
  js = js.replace(/\s+/g, ' ');
  // Tighten up around common tokens
  js = js.replace(/\s*([=+\-*/{}():;,<>])\s*/g, '$1');
  js = js.trim();
  fs.writeFileSync(output, js, 'utf8');
  console.log('Wrote', output);
} catch (err) {
  console.error('Failed to minify JS:', err.message);
  process.exit(1);
}
