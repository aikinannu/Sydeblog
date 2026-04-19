const fs = require('fs');
const path = require('path');

const input = path.resolve(__dirname, '..', 'style.css');
const output = path.resolve(__dirname, '..', 'style.min.css');

try {
  let css = fs.readFileSync(input, 'utf8');
  // Remove comments
  css = css.replace(/\/\*[\s\S]*?\*\//g, '');
  // Collapse whitespace
  css = css.replace(/\s+/g, ' ');
  css = css.replace(/\s*{\s*/g, '{');
  css = css.replace(/\s*}\s*/g, '}');
  css = css.replace(/\s*;\s*/g, ';');
  css = css.replace(/\s*:\s*/g, ':');
  css = css.replace(/\s*,\s*/g, ',');
  css = css.trim();
  fs.writeFileSync(output, css, 'utf8');
  console.log('Wrote', output);
} catch (err) {
  console.error('Failed to minify CSS:', err.message);
  process.exit(1);
}
