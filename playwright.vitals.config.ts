import fs from 'node:fs';
import path from 'node:path';
import { defineConfig, devices } from '@playwright/test';

const child = process.env.VITALS_THEME === 'terminal-old-school';
const port = Number( process.env.PLAYGROUND_PORT || 9410 );
const baseURL = `http://127.0.0.1:${ port }`;
const themes = '/wordpress/wp-content/themes';
const mounts = [ `--mount="${ __dirname }:${ themes }/terminal-blog-dev"` ];
const blueprint = JSON.parse( fs.readFileSync( path.join( __dirname, 'tests/e2e/blueprint.json' ), 'utf8' ) );
blueprint.preferredVersions.wp = '7.2';
if ( child ) {
	mounts.push( `--mount="${ __dirname }/child-themes/terminal-old-school:${ themes }/terminal-old-school"` );
	blueprint.steps[ 0 ].themeFolderName = 'terminal-old-school';
}
blueprint.steps.push( {
	step: 'runPHP',
	code: `<?php require '/wordpress/wp-load.php';
		$about = get_page_by_path( 'about' );
		wp_update_post( array( 'ID' => $about->ID, 'post_name' => 'sobre' ), true );`,
} );
const blueprintPath = path.join( __dirname, '.cache', `vitals-${ port }.json` );
fs.mkdirSync( path.dirname( blueprintPath ), { recursive: true } );
fs.writeFileSync( blueprintPath, JSON.stringify( blueprint ) );

export default defineConfig( {
	testDir: './tests/performance',
	workers: 1,
	retries: 0,
	forbidOnly: true,
	timeout: 90_000,
	reporter: 'list',
	use: { baseURL, channel: process.env.PLAYWRIGHT_CHANNEL, colorScheme: 'dark' },
	projects: [
		{ name: 'desktop', use: { ...devices[ 'Desktop Chrome' ] } },
		{ name: 'mobile', use: { ...devices[ 'Pixel 5' ] } },
	],
	webServer: {
		command: `wp-playground-cli server --port=${ port } ${ mounts.join( ' ' ) } --blueprint="${ blueprintPath }"`,
		url: baseURL,
		timeout: 180_000,
	},
} );
