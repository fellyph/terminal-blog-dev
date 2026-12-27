/**
 * Run tests/*.php inside a temporary WordPress, in WordPress Playground.
 *
 * Each file runs in its own request and must print its "Passed" line: a fatal
 * error or an early exit leaves no such line, so it cannot look like success.
 *
 * Usage: npm run test:wordpress [-- reading search]
 * PHP_VERSION and WP_VERSION choose the versions (defaults: 8.3 and latest).
 */
const { spawnSync } = require( 'node:child_process' );
const fs = require( 'node:fs' );
const os = require( 'node:os' );
const path = require( 'node:path' );

const root = path.resolve( __dirname, '..' );
const themeDir = '/wordpress/wp-content/themes/terminal-blog-dev';
const php = process.env.PHP_VERSION || '8.3';
const wp = process.env.WP_VERSION || 'latest';
const wanted = process.argv.slice( 2 );
const tests = fs
	.readdirSync( path.join( root, 'tests' ) )
	.filter( ( file ) => file.endsWith( '.php' ) )
	// These simulate WordPress on their own: npm run test:agent-readiness.
	.filter( ( file ) => ! file.startsWith( 'agent-readiness' ) )
	.map( ( file ) => path.basename( file, '.php' ) )
	.filter( ( name ) => ! wanted.length || wanted.includes( name ) );

if ( ! tests.length ) {
	console.error( `No test matches: ${ wanted.join( ', ' ) }` );
	process.exit( 1 );
}

const work = fs.mkdtempSync( path.join( os.tmpdir(), 'terminal-wp-' ) );
const results = path.join( work, 'results' );
fs.mkdirSync( results );

const blueprint = JSON.parse(
	fs.readFileSync( path.join( root, 'tests/e2e/blueprint.json' ), 'utf8' )
);
delete blueprint.preferredVersions;
for ( const name of tests ) {
	blueprint.steps.push( {
		step: 'runPHP',
		code: `<?php
require '/wordpress/wp-load.php';
wp_set_current_user( 1 );
ob_start();
try {
	require '${ themeDir }/tests/${ name }.php';
	$output = ob_get_clean();
} catch ( Throwable $error ) {
	ob_end_clean();
	$output = 'FAILED ' . get_class( $error ) . ': ' . $error->getMessage() . ' (' . basename( $error->getFile() ) . ':' . $error->getLine() . ')';
}
file_put_contents( '/results/${ name }.txt', $output );`,
	} );
}
const blueprintPath = path.join( work, 'blueprint.json' );
fs.writeFileSync( blueprintPath, JSON.stringify( blueprint ) );

const run = spawnSync(
	path.join( root, 'node_modules/.bin/wp-playground-cli' ),
	[
		'run-blueprint',
		`--php=${ php }`,
		`--wp=${ wp }`,
		`--mount=${ root }:${ themeDir }`,
		`--mount=${ results }:/results`,
		`--blueprint=${ blueprintPath }`,
	],
	{ cwd: root, encoding: 'utf8' }
);

console.log( `PHP ${ php }, WordPress ${ wp }` );
let failed = run.status !== 0;
for ( const name of tests ) {
	const file = path.join( results, `${ name }.txt` );
	const output = fs.existsSync( file )
		? fs.readFileSync( file, 'utf8' ).trim()
		: 'FAILED before finishing';
	const passed = /^Passed \d+ /m.test( output ) && ! /^FAILED/.test( output );
	failed = failed || ! passed;
	console.log( `${ passed ? '✓' : '✗' } ${ name }: ${ output }` );
}
if ( failed ) {
	console.error( `${ run.stdout }${ run.stderr }`.trim().slice( -4000 ) );
}
fs.rmSync( work, { recursive: true, force: true } );
process.exit( failed ? 1 : 0 );
