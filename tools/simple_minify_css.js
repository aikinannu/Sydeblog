const fs = require('fs');
const path = require('path');

const themeRoot = path.resolve(__dirname, '..');
const inputPath = path.join(themeRoot, 'style.css');
const outputPath = path.join(themeRoot, 'style.min.css');

if (!fs.existsSync(inputPath)) {
  console.error('style.css not found at', inputPath);
  process.exit(1);
}

let css = fs.readFileSync(inputPath, 'utf8');

// Remove comments
css = css.replace(/\/\*[\s\S]*?\*\//g, '');
// Remove newlines and excessive whitespace
css = css.replace(/\s+/g, ' ');
// Remove space around symbols
css = css.replace(/\s*([{}:;,>+~])\s*/g, '$1');
// Remove final semicolons before closing braces
css = css.replace(/;}/g, '}');
// Trim
css = css.trim();

fs.writeFileSync(outputPath, css, 'utf8');
console.log('Wrote', outputPath, '(', Buffer.byteLength(css, 'utf8'), 'bytes )');
