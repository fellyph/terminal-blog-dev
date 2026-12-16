import fs from 'node:fs';
import { expect, test, type Browser, type TestInfo } from '@playwright/test';

const limits = { LCP: 2500, INP: 200, CLS: 0.1 };
type Metric = keyof typeof limits;
type Sample = Record<Metric, number>;
const metrics = Object.keys( limits ) as Metric[];
const child = process.env.VITALS_THEME === 'terminal-old-school';
const routes = [
	[ '/', child ? '.terminal-workstation img' : '.terminal-topic-index' ],
	[ '/hello-terminal/', 'main pre.wp-block-code' ],
	[ '/category/tutoriais/', '.terminal-archive__art' ],
	[ '/sobre/', child ? 'main.terminal-about .terminal-bio' : 'main .entry-content' ],
];

// One init script guarantees that observers start before any page script.
const observers = fs.readFileSync( require.resolve( 'web-vitals' ), 'utf8' ) + `
if (window === window.top && location.pathname !== '/vitals-end') {
	const sample = {};
	const record = ({ name, value }) => {
		sample[name] = value;
		sessionStorage.setItem('vitals', JSON.stringify(sample));
	};
	const options = { reportAllChanges: true, durationThreshold: 16 };
	webVitals.onLCP(record, options);
	webVitals.onCLS(record, options);
	webVitals.onINP(record, options);
}
`;

async function measure( browser: Browser, url: string, selector: string, info: TestInfo ) {
	const { viewport, isMobile, hasTouch, userAgent, deviceScaleFactor } = info.project.use;
	const page = await browser.newPage( {
		baseURL: info.project.use.baseURL, colorScheme: 'dark',
		viewport, isMobile, hasTouch, userAgent, deviceScaleFactor,
	} );
	try {
		await page.addInitScript( { content: observers } );
		const response = await page.goto( url );
		expect( response?.status() ).toBe( 200 );
		await expect( page.locator( selector ).first() ).toBeVisible();
		await expect( page.locator( 'body' ) ).toHaveClass(
			child ? /wp-child-theme-terminal-old-school/ : /wp-theme-terminal-blog-dev/
		);
		await page.evaluate( () => document.fonts.ready.then( () => true ) );
		// Allow late content and layout shifts before the first input ends LCP.
		await page.waitForFunction(
			() => JSON.parse( sessionStorage.vitals || '{}' ).LCP > 0,
			null, { timeout: 10_000 }
		);
		await page.waitForTimeout( 1000 );
		const toggle = page.locator( '.terminal-theme-toggle button, button.theme-toggle' ).first();
		if ( hasTouch ) {
			await toggle.tap();
		} else {
			await toggle.click();
		}
		await expect( page.locator( 'html' ) ).toHaveAttribute( 'data-theme', 'light' );
		// Exercise keyboard activation as well as pointer input.
		await toggle.press( 'Enter' );
		await expect( page.locator( 'html' ) ).toHaveAttribute( 'data-theme', 'dark' );
		await page.waitForTimeout( 500 );
		// Flush pending observations when the document becomes hidden.
		await page.route( '/vitals-end', route =>
			route.fulfill( { contentType: 'text/html', body: '<!doctype html>' } )
		);
		await page.goto( '/vitals-end' );
		const sample: Sample = await page.evaluate( () => JSON.parse( sessionStorage.vitals ) );
		for ( const key of metrics ) {
			expect( Number.isFinite( sample[ key ] ), key ).toBeTruthy();
			expect( sample[ key ] ).toBeGreaterThanOrEqual( 0 );
		}
		return sample;
	} finally {
		await page.close();
	}
}

function report( line: string ) {
	console.log( line );
	if ( process.env.GITHUB_STEP_SUMMARY ) {
		fs.appendFileSync( process.env.GITHUB_STEP_SUMMARY, line + '\n' );
	}
}

test.beforeAll( ( {}, info ) => {
	report( `\n### ${ info.project.name } · Core Web Vitals (laboratório)\n` );
	report( '| Página | LCP (ms) | INP (ms) | CLS |' );
	report( '| --- | ---: | ---: | ---: |' );
} );

for ( const [ url, selector ] of routes ) {
	test( url, async ( { browser }, info ) => {
		const samples: Sample[] = [];
		for ( let run = 1; run <= 3; run++ ) {
			const sample = await measure( browser, url, selector, info );
			console.log( url, run, sample );
			samples.push( sample );
		}
		const values = metrics.map( key => {
			const median = samples.map( s => s[ key ] ).sort( ( a, b ) => a - b )[ 1 ];
			expect.soft( median, key ).toBeLessThanOrEqual( limits[ key ] );
			return median.toFixed( key === 'CLS' ? 4 : 0 ) + ( median > limits[ key ] ? ' ❌' : '' );
		} );
		report( `| ${ url } | ${ values.join( ' | ' ) } |` );
	} );
}
