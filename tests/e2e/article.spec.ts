import { expect, test, type Page } from '@playwright/test';

/** The article page: what the reader sees, and what works while reading. */
const article = '/hello-terminal/';
const css = ( page: Page, selector: string, name: string ) =>
	page.locator( selector ).first().evaluate( ( el, prop ) => getComputedStyle( el ).getPropertyValue( prop ), name );

test( 'nenhum rótulo de terminal entre o título e o fim dos comentários', async ( { page } ) => {
	for ( const url of [ article, '/nota-avulsa/' ] ) {
		await page.goto( url );
		const text = await page.locator( 'main' ).evaluate( main => {
			const copy = main.cloneNode( true ) as HTMLElement;
			copy.querySelectorAll( 'pre' ).forEach( pre => pre.remove() );
			return copy.textContent!;
		} );
		expect( text ).not.toMatch( /Code language|PUBLICADO:|AUTOR:|ATUALIZADO:|\[[A-ZÀ-Ú_]{3,}\]|\.log\b/ );
		expect( ( text.match( /\/\/ [^\n<]+/g ) ?? [] ).map( label => label.trim() ).filter( label => ! /^\/\/ (neste artigo|leituras relacionadas)/.test( label ) ) ).toEqual( [] );
		for ( const heading of await page.locator( 'main :is(h1, h2, h3)' ).all() ) {
			await expect( heading ).toHaveCSS( 'text-transform', 'none' );
		}
		await expect( page.locator( '.terminal-article__share button' ) ).toHaveCount( 1 );
	}
} );

test( 'o topo mostra assunto, resumo, data legível e tempo de leitura', async ( { page } ) => {
	await page.goto( article );
	const header = page.locator( '.terminal-article__header' );
	await expect( header.getByRole( 'link', { name: 'Tutoriais' } ) ).toHaveAttribute( 'href', /\/category\/tutoriais\// );
	await expect( header.locator( '.terminal-article__trail' ) ).toHaveText( 'Tutoriais / WordPress' );
	await expect( header.locator( '.terminal-article__lead' ) ).toHaveText( 'Um resumo escrito para o artigo.' );
	await expect( header.locator( '.terminal-article__meta' ) ).toHaveText( /^\d{1,2} \S+ \d{4} · \d+ min de leitura$/ );
	await page.goto( '/guia-de-performance/' );
	await expect( page.locator( '.terminal-article__lead' ) ).toHaveCount( 0 );
	await expect( page.locator( '.terminal-toc' ) ).toHaveCount( 0 );
} );

for ( const width of [ 375, 768, 1280 ] ) {
	test( `as medidas do texto seguem o desenho em ${ width }px`, async ( { page } ) => {
		await page.setViewportSize( { width, height: 900 } );
		await page.goto( article );
		await page.evaluate( () => document.fonts.ready.then( () => true ) );
		expect( await page.evaluate( () => document.documentElement.scrollWidth ) ).toBeLessThanOrEqual( width );
		expect( await css( page, '.entry-content > p', 'font-size' ) ).toBe( '18px' );
		expect( await css( page, '.entry-content > p', 'line-height' ) ).toBe( '31.5px' );
		expect( await css( page, '.entry-content > h2', 'margin-top' ) ).toBe( '56px' );
		expect( await css( page, '.entry-content > h2', 'margin-bottom' ) ).toBe( '16px' );
		expect( await css( page, '.entry-content > p code', 'font-size' ) ).toBe( '16px' );
		expect( await css( page, '.terminal-code code', 'font-size' ) ).toBe( '15px' );
		const scrolls = await page.locator( '.terminal-code pre' ).last().evaluate( pre => pre.scrollWidth > pre.clientWidth && getComputedStyle( pre ).overflowX );
		expect( scrolls, 'linhas compridas de código rolam na horizontal' ).toBe( 'auto' );
		const box = async ( selector: string ) => ( await page.locator( selector ).first().boundingBox() )!;
		const text = await box( '.entry-content' );
		const summary = await box( '.terminal-toc' );
		expect( text.width ).toBeLessThanOrEqual( 680 );
		expect( ( await box( '.terminal-article__end' ) ).x ).toBe( text.x );
		if ( width === 1280 ) {
			expect( await css( page, 'h1', 'font-size' ) ).toBe( '48px' );
			expect( await css( page, '.entry-content > h2', 'font-size' ) ).toBe( '30px' );
			expect( [ summary.width, text.x - summary.x - summary.width ] ).toEqual( [ 220, 56 ] );
			expect( summary.y ).toBe( text.y );
		} else {
			expect( summary.y + summary.height ).toBeLessThan( text.y );
		}
		// Links inside sentences are the exception WCAG makes for target size.
		const small = await page.locator( ':is(header, main, footer) :is(a, button, input, textarea):visible' ).evaluateAll( items =>
			items
				.filter( item => ! item.closest( '.entry-content, .terminal-card, .logged-in-as, .comment-notes' ) )
				// A checkbox is also pressed through its label.
				.map( item => ( item.matches( '[type="checkbox"]' ) && ( item as HTMLInputElement ).labels![ 0 ] ) || item )
				.map( item => ( { name: item.textContent!.trim() || item.id, box: item.getBoundingClientRect() } ) )
				.filter( ( { box: { width: w, height: h } } ) => Math.min( w, h ) < 43.5 )
				.map( ( { name, box: { width: w, height: h } } ) => `${ name } ${ Math.round( w ) }×${ Math.round( h ) }` )
		);
		expect( small ).toEqual( [] );
	} );
}

test( 'o sumário leva às seções e marca a que está sendo lida', async ( { page } ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.goto( article );
	const summary = page.getByRole( 'navigation', { name: 'Neste artigo' } );
	await expect( summary.getByRole( 'link' ) ).toHaveText( [ 'Preparar o ambiente', 'Escrever o tema', 'Publicar com segurança' ] );
	const active = summary.locator( '[aria-current="true"]' );
	await expect( active ).toHaveText( 'Preparar o ambiente' );
	await expect( active ).toHaveCSS( 'font-weight', '700' );
	const height = await summary.evaluate( el => el.offsetHeight );
	await summary.getByRole( 'link', { name: 'Escrever o tema' } ).click();
	await expect( page ).toHaveURL( /#escrever-o-tema$/ );
	await expect( page.locator( '#escrever-o-tema' ) ).toBeInViewport();
	await expect( active ).toHaveText( 'Escrever o tema' );
	expect( await summary.evaluate( el => el.offsetHeight ), 'a marca não pode mover o sumário' ).toBe( height );
} );

test( 'o sumário fica fixo ao lado do texto até o fim do artigo', async ( { page } ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.setViewportSize( { width: 1280, height: 700 } );
	await page.goto( article );
	const summary = page.locator( '.terminal-toc' );
	const top = async ( selector: string ) => ( await page.locator( selector ).boundingBox() )!.y;
	for ( const id of [ 'escrever-o-tema', 'publicar-com-seguranca' ] ) {
		await summary.locator( `a[href="#${ id }"]` ).click();
		await expect.poll( () => top( `#${ id }` ) ).toBeCloseTo( 32, 0 );
		expect( await top( '.terminal-toc' ) ).toBeCloseTo( 32, 0 );
	}
	await page.locator( '.terminal-comments' ).evaluate( el => el.scrollIntoView() );
	await expect( summary ).not.toBeInViewport();
	// On a short screen the list scrolls by itself and follows the mark.
	await page.setViewportSize( { width: 1280, height: 190 } );
	await page.locator( '#publicar-com-seguranca' ).evaluate( el => el.scrollIntoView() );
	await expect( summary.locator( '[aria-current="true"]' ) ).toHaveText( 'Publicar com segurança' );
	await expect( summary.locator( '[aria-current="true"]' ) ).toBeInViewport( { ratio: 0.9 } );
	expect( await summary.evaluate( el => el.getBoundingClientRect().bottom ) ).toBeLessThanOrEqual( 190 );
	// Above the text, on phones, it scrolls away with the page.
	await page.setViewportSize( { width: 375, height: 700 } );
	await expect( summary ).toHaveCSS( 'position', 'static' );
} );

test( 'o sumário rola com suavidade, menos para quem pede menos movimento', async ( { page } ) => {
	const positions = async ( reducedMotion: 'reduce' | 'no-preference' ) => {
		await page.emulateMedia( { reducedMotion } );
		await page.goto( article );
		await page.evaluate( () => {
			( window as any ).seen = new Set();
			addEventListener( 'scroll', () => ( window as any ).seen.add( Math.round( scrollY ) ) );
		} );
		await page.locator( '.terminal-toc a' ).last().click();
		await expect.poll( async () => ( await page.locator( '#publicar-com-seguranca' ).boundingBox() )!.y ).toBeCloseTo( 32, 0 );
		await expect( page.locator( 'html' ) ).not.toHaveClass( /is-scrolling-to-section/ );
		return page.evaluate( () => ( window as any ).seen.size );
	};
	expect( await positions( 'no-preference' ) ).toBeGreaterThan( 5 );
	expect( await css( page, '.terminal-toc a', 'transition-property' ) ).toContain( 'border-color' );
	expect( await positions( 'reduce' ) ).toBeLessThanOrEqual( 2 );
} );

test( 'copiar leva o código inteiro e avisa', async ( { page, context } ) => {
	await context.grantPermissions( [ 'clipboard-read', 'clipboard-write' ] );
	await page.goto( article );
	await expect( page.locator( '.terminal-code__bar > span' ) ).toHaveText( [ /\S/, 'functions.php' ] );
	const button = page.getByRole( 'button', { name: 'Copiar exemplo de código 2' } );
	await button.click();
	await expect( button ).toHaveText( 'Copiado' );
	await expect( page.locator( 'p[role="status"]' ) ).toHaveText( 'Copiado' );
	expect( await page.evaluate( () => navigator.clipboard.readText() ) ).toMatch( /^add_action\( 'init', 'tema_inicia' \);\n\/\/ Uma linha/ );
	await expect( button ).toHaveText( 'Copiar' );
} );

test( 'copiar funciona sem a Clipboard API', async ( { page } ) => {
	await page.addInitScript( () => {
		Object.defineProperty( navigator, 'clipboard', { value: undefined } );
		document.addEventListener( 'copy', () => {
			( window as any ).copied = document.getSelection()!.toString() || ( document.activeElement as HTMLTextAreaElement ).value;
		} );
	} );
	await page.goto( article );
	const button = page.getByRole( 'button', { name: 'Copiar exemplo de código 1' } );
	await button.click();
	await expect( button ).toHaveText( 'Copiado' );
	expect( await page.evaluate( () => ( window as any ).copied ) ).toBe( "console.log('terminal-blog-dev');" );
	await expect( button ).toBeFocused();
} );

test( 'compartilhar usa o sistema e, sem ele, copia o link', async ( { page, context } ) => {
	await context.grantPermissions( [ 'clipboard-read', 'clipboard-write' ] );
	await page.addInitScript( () => {
		( navigator as any ).share = async ( data: ShareData ) => {
			( window as any ).shared = data;
		};
	} );
	await page.goto( article );
	const button = page.locator( '.terminal-article__share button' );
	await button.click();
	await expect.poll( () => page.evaluate( () => ( window as any ).shared?.url ) ).toMatch( /\/hello-terminal\/$/ );
	await expect( button ).toHaveText( 'Compartilhar' );
	await page.evaluate( () => {
		( navigator as any ).share = undefined;
	} );
	await button.click();
	await expect( button ).toHaveText( 'Link copiado' );
	expect( await page.evaluate( () => navigator.clipboard.readText() ) ).toMatch( /\/hello-terminal\/$/ );
} );

test( 'a barra de progresso acompanha a rolagem e respeita menos movimento', async ( { page } ) => {
	await page.emulateMedia( { reducedMotion: 'no-preference' } );
	await page.goto( article );
	const bar = page.locator( '.terminal-reading-progress' );
	const filled = () => bar.evaluate( el => new DOMMatrix( getComputedStyle( el, '::before' ).transform ).a );
	await expect( bar ).toHaveCSS( 'height', '3px' );
	await expect.poll( filled ).toBeLessThan( 0.02 );
	await page.evaluate( () => window.scrollTo( 0, ( document.documentElement.scrollHeight - innerHeight ) / 2 ) );
	await expect.poll( filled ).toBeGreaterThan( 0.4 );
	expect( await filled() ).toBeLessThan( 0.6 );
	await page.evaluate( () => window.scrollTo( 0, document.documentElement.scrollHeight ) );
	await expect.poll( filled ).toBeGreaterThan( 0.98 );
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await expect( bar ).toBeHidden();
} );

test( 'as cores do artigo trocam com o botão de tema', async ( { page } ) => {
	await page.emulateMedia( { colorScheme: 'light' } );
	await page.goto( article );
	const colors = () => Promise.all( [ css( page, 'body', 'background-color' ), css( page, 'main h1', 'color' ), css( page, '.terminal-author', 'background-color' ), css( page, '.is-style-callout', 'background-color' ) ] );
	expect( await colors() ).toEqual( [ 'rgb(251, 250, 247)', 'rgb(27, 31, 28)', 'rgb(255, 255, 255)', 'rgb(234, 243, 227)' ] );
	await page.getByRole( 'button', { name: /tema de cores/i } ).click();
	await expect( page.locator( 'body' ) ).toHaveCSS( 'background-color', 'rgb(15, 19, 17)' );
	expect( await colors() ).toEqual( [ 'rgb(15, 19, 17)', 'rgb(231, 236, 232)', 'rgb(22, 27, 24)', 'rgb(27, 39, 23)' ] );
	await expect( page.locator( '.terminal-footer' ) ).toHaveCSS( 'background-color', 'rgb(10, 13, 11)' );
} );
