import { existsSync, rmSync, mkdirSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { spawnSync } from 'node:child_process';

const __dirname = dirname( fileURLToPath( import.meta.url ) );
const root = resolve( __dirname, '..' );
const dist = resolve( root, 'dist' );
const zipPath = resolve( dist, 'gamesiknow-embed.zip' );

mkdirSync( dist, { recursive: true } );

if ( existsSync( zipPath ) ) {
	rmSync( zipPath );
}

const result = spawnSync(
	'zip',
	[
		'-r',
		zipPath,
		'gamesiknow-embed',
		'-x',
		'gamesiknow-embed/.DS_Store',
		'gamesiknow-embed/dist/*',
		'gamesiknow-embed/node_modules/*',
		'gamesiknow-embed/.git/*',
	],
	{
		cwd: resolve( root, '..' ),
		stdio: 'inherit',
	}
);

if ( result.status !== 0 ) {
	throw new Error( 'Failed to build plugin ZIP.' );
}

console.log( `Built ${ zipPath }` );
