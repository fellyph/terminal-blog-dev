import { expect, test, type Page } from '@playwright/test';

/**
 * The main screens share one design. These checks read what the browser
 * computed, so a rule written for a single screen cannot drift unnoticed.
 */
const lists = {
	home: '/',
	categoria: '/category/tutoriais/',
	tag: '/tag/wordpress/',
	autor: '/author/admin/',
	busca: '/?s=Terminal',
};
const titled = {
	artigo: '/hello-terminal/',
	página: '/sample-page/',
	sobre: '/sobre/',
	contato: '/contact/',
	categoria: lists.categoria,
	tag: lists.tag,
	autor: lists.autor,
};

const styles = ( page: Page, selector: string, names: string[] ) =>
	page.locator( selector ).first().evaluate(
		( el, props ) => Object.fromEntries( props.map( prop => [ prop, getComputedStyle( el ).getPropertyValue( prop ) ] ) ),
		names
	);

async function same( page: Page, screens: Record<string, string>, selector: string, names: string[] ) {
	const found: Record<string, unknown> = {};
	for ( const [ name, url ] of Object.entries( screens ) ) {
		await page.goto( url );
		// The main stylesheet is applied after the first paint.
		await page.waitForFunction( () => ! document.querySelector( 'link[data-terminal-defer-style][media="print"]' ) );
		if ( await page.locator( selector ).count() ) {
			found[ name ] = await styles( page, selector, names );
		}
	}
	const [ first ] = Object.values( found );
	expect( Object.keys( found ).length, `${ selector } deve existir em mais de uma tela` ).toBeGreaterThan( 1 );
	expect( found ).toEqual( Object.fromEntries( Object.keys( found ).map( name => [ name, first ] ) ) );
}

const type = [ 'font-size', 'font-weight', 'letter-spacing', 'line-height', 'color', 'text-shadow', 'text-transform' ];
const box = [ 'background-color', 'box-shadow', 'border-top-width', 'border-top-color', 'border-top-left-radius' ];

for ( const colorScheme of [ 'light', 'dark' ] as const ) {
	test.describe( `Consistência visual ${ colorScheme }`, () => {
		test.use( { colorScheme, viewport: { width: 1280, height: 800 }, contextOptions: { reducedMotion: 'reduce' } } );

		test( 'títulos de página usam a mesma escala', async ( { page } ) => {
			await same( page, titled, 'main h1', type );
		} );

		test( 'itens das listas têm o mesmo título, data, resumo e assunto', async ( { page } ) => {
			const entry = 'main .wp-block-query:not(.terminal-related-posts) .wp-block-post';
			await same( page, lists, `${ entry } .wp-block-post-title`, type );
			await same( page, lists, `${ entry } .wp-block-post-title a`, [ 'color', 'text-decoration-line' ] );
			await same( page, lists, `${ entry } .wp-block-post-date`, [ ...type, 'font-family' ] );
			await same( page, lists, `${ entry } .wp-block-post-excerpt__excerpt`, type );
			await same( page, lists, `${ entry } .wp-block-post-terms a`, [ ...type, 'text-decoration-line' ] );
			await same( page, lists, `${ entry } .wp-block-read-more`, [ ...type, 'text-decoration-line' ] );
		} );

		test( 'nenhuma lista ganha fundo de cartão', async ( { page } ) => {
			for ( const url of [ ...Object.values( lists ), titled.artigo ] ) {
				await page.goto( url );
				const surface = await styles( page, 'main .wp-block-post', [ 'background-color', 'box-shadow' ] );
				expect( surface, url ).toEqual( { 'background-color': 'rgba(0, 0, 0, 0)', 'box-shadow': 'none' } );
			}
		} );

		test( 'busca e paginação têm a mesma forma', async ( { page } ) => {
			const { busca, ...withSmallSearch } = lists;
			await same( page, withSmallSearch, 'main .wp-block-search__inside-wrapper', box );
			await same( page, lists, 'main .wp-block-search__button', [ 'background-color', 'color', 'border-top-left-radius' ] );
			await same( page, lists, 'main .page-numbers.current', [ ...box, 'color', 'min-height', 'min-width' ] );
		} );
	} );
}

test( 'na lista, data e link seguem a linha do título', async ( { page } ) => {
	await page.setViewportSize( { width: 1280, height: 800 } );
	for ( const url of [ lists.categoria, lists.autor, lists.busca ] ) {
		await page.goto( url );
		const baselines = await page.locator( 'main .file-entry' ).first().evaluate( entry =>
			[ '.file-date', '.wp-block-post-title a', '.wp-block-read-more' ].map( selector => {
				// An empty inline box sits exactly on the baseline of its line.
				const probe = document.createElement( 'span' );
				probe.style.cssText = 'display:inline-block;width:0;height:0';
				const target = entry.querySelector( selector )!;
				( target.querySelector( 'time' ) ?? target ).prepend( probe );
				const { bottom } = probe.getBoundingClientRect();
				probe.remove();
				return bottom;
			} )
		);
		expect( Math.max( ...baselines ) - Math.min( ...baselines ), url ).toBeLessThanOrEqual( 1 );
	}
} );

for ( const width of [ 390, 1024, 1440 ] ) {
	test( `cabeçalho, conteúdo e rodapé começam na mesma margem em ${ width }px`, async ( { page } ) => {
		await page.setViewportSize( { width, height: 800 } );
		const left = ( selector: string ) => page.locator( selector ).first().evaluate( el => Math.round( el.getBoundingClientRect().left ) );
		for ( const [ name, url ] of Object.entries( lists ) ) {
			await page.goto( url );
			const header = await left( '.terminal-header .wp-block-site-title' );
			expect( await left( 'main h1' ), name ).toBe( header );
			expect( await left( 'main .wp-block-post' ), name ).toBe( header );
			expect( await left( '.terminal-footer .wp-block-site-title' ), name ).toBe( header );
		}
	} );
}

test( 'comentários sem foto mostram o avatar do tema', async ( { page } ) => {
	await page.goto( '/nota-avulsa/' );
	const avatar = page.locator( '.terminal-comment img.terminal-avatar' ).first();
	await expect( avatar ).toHaveCSS( 'background-image', /avatar\.svg/ );
	await expect( avatar ).toHaveAttribute( 'src', /d=blank/ );
} );

test( 'os dois modos de cores mantêm o cabeçalho em uma linha a 320px', async ( { page } ) => {
	await page.setViewportSize( { width: 320, height: 700 } );
	for ( const colorScheme of [ 'light', 'dark' ] as const ) {
		await page.emulateMedia( { colorScheme } );
		await page.goto( '/' );
		const tops = await page.locator( '.terminal-header__controls > *' ).evaluateAll( items => items.map( item => Math.round( item.getBoundingClientRect().top ) ) );
		expect( new Set( tops ).size, `${ colorScheme }: ${ tops }` ).toBe( 1 );
		const field = page.locator( 'main .wp-block-search__inside-wrapper' ).first();
		expect( await field.evaluate( el => el.scrollWidth <= el.clientWidth ), 'o botão de busca não pode cortar' ).toBe( true );
	}
} );
