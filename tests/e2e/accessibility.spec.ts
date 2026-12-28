import { expect, test } from '@playwright/test';

declare const axe: any;

const pages = {
	home: '/',
	artigo: '/hello-terminal/',
	categoria: '/category/tutoriais/',
	tag: '/tag/wordpress/',
	autor: '/author/admin/',
	sobre: '/sobre/',
	contato: '/contact/',
	busca: '/?s=Terminal',
	'busca vazia': '/?s=',
	'busca sem resultados': '/?s=termo-sem-resultados-e2e',
	'erro 404': '/pagina-que-nao-existe-e2e/',
};
const views = [
	{ colorScheme: 'dark', viewport: { width: 1280, height: 800 } },
	{ colorScheme: 'light', viewport: { width: 390, height: 844 } },
] as const;

for ( const view of views ) {
	test.describe( `Acessibilidade ${ view.colorScheme } ${ view.viewport.width }px`, () => {
		test.use( { ...view, contextOptions: { reducedMotion: 'reduce' } } );

		for ( const [ name, url ] of Object.entries( pages ) ) {
			test( name, async ( { page } ) => {
				await page.goto( url );
				await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
				expect( await page.evaluate( () => document.documentElement.scrollWidth ) ).toBeLessThanOrEqual( view.viewport.width );
				await page.addScriptTag( { path: require.resolve( 'axe-core/axe.min.js' ) } );
				const violations = await page.evaluate( async () => {
					const result = await axe.run( document, {
						runOnly: [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa', 'best-practice' ],
					} );
					// Without a menu, WordPress itself nests the page list in another list.
					const fromCore = ( id: string, node: any ) =>
						id === 'list' && document.querySelector( node.target[ 0 ] )?.matches( ':has(> .wp-block-page-list)' );
					return result.violations.flatMap( ( { id, nodes }: any ) =>
						nodes.filter( ( node: any ) => ! fromCore( id, node ) ).map( ( node: any ) => `${ id }: ${ node.target.join( ' ' ) } — ${ node.any[ 0 ]?.message ?? node.failureSummary }` )
					);
				} );
				expect( violations ).toEqual( [] );
			} );
		}
	} );
}
