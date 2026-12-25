import { build } from 'esbuild';
await build({ entryPoints: ['assets/js/src/main.js'], outfile: 'assets/js/main.min.js', bundle: true, minify: true, target: 'es2019', legalComments: 'none' });
await build({ entryPoints: ['assets/js/src/den.js'], outfile: 'assets/js/den.min.js', bundle: true, minify: true, target: 'es2019', format: 'iife', legalComments: 'none' });
console.log('JS hotovo');
