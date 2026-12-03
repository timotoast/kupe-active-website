#!/usr/bin/env node
/* Prints the prototype's catalogue (design-prototype/assets/js/data.js) as JSON, for tools/import-products.php.
   node tools/export-catalogue.js > tools/content/catalogue.json */
const path = require('path');
global.window = {};
require(path.join(__dirname, '..', 'design-prototype', 'assets', 'js', 'data.js'));
const K = window.KUPE;
process.stdout.write(JSON.stringify({ colours: K.colours, categories: K.categories, products: K.products }, null, 1));
