import { test, expect, type Page } from '@playwright/test';

function trackRuntimeErrors( page: Page, { allow404 = false } = {} ) {
	const errors: string[] = [];

	page.on( 'pageerror', ( error ) => {
		errors.push( `pageerror: ${ error.message }` );
	} );

	page.on( 'console', ( message ) => {
		if ( message.type() === 'error' ) {
			const text = message.text();
			if ( allow404 && /status of 404 \(Not Found\)/i.test( text ) ) {
				return;
			}
			errors.push( `console.error: ${ text }` );
		}
	} );

	return errors;
}

async function assertCommonChrome( page: Page ) {
	await expect( page.locator( 'header.wp-block-template-part' ).first() ).toBeVisible();
	await expect( page.locator( 'main' ).first() ).toBeVisible();
	await expect( page.locator( 'footer.wp-block-template-part' ).first() ).toBeVisible();
	await expect( page.locator( 'meta[name="color-scheme"]' ) ).toHaveAttribute(
		'content',
		'dark light'
	);
}

test.describe( 'Terminal Blog Dev main pages', () => {
	test( 'home page renders and toggles light/dark theme', async ( { page } ) => {
		const errors = trackRuntimeErrors( page );
		const response = await page.goto( '/' );

		expect( response?.status() ).toBe( 200 );
		await assertCommonChrome( page );

		await expect( page.getByRole( 'heading', { level: 1, name: /BEM-VINDO_AO\s*MEU_BLOG/i } ) ).toBeVisible();
		await expect( page.getByRole( 'link', { name: /Hello Terminal/i } ).first() ).toBeVisible();
		await expect( page.locator( 'form[toolname="search_blog"]' ) ).toHaveCount( 1 );

		// Performance checks: footer SVG has explicit dimensions, archive CSS is skipped, and navigation CSS is inlined.
		const footerArtImg = page.locator( '.terminal-footer-art--image img' );
		await expect( footerArtImg ).toHaveAttribute( 'width', '768' );
		await expect( footerArtImg ).toHaveAttribute( 'height', '144' );
		await expect( footerArtImg ).toHaveAttribute( 'loading', 'lazy' );
		await expect( page.locator( '#terminal-blog-dev-archive-inline-css, #terminal-blog-dev-archive-css' ) ).toHaveCount( 0 );
		await expect( page.locator( 'link#wp-block-navigation-css' ) ).toHaveCount( 0 );
		await expect( page.locator( '.terminal-footer__credits a' ) ).toHaveText( 'WordPress' );

		const welcome = page.locator( '.terminal-welcome' );
		const pause = welcome.getByRole( 'button', { name: 'Pausar cursor' } );
		await expect( welcome ).toHaveClass( /is-blinking/ );
		await expect( welcome.locator( '.terminal-workstation img' ) ).toHaveJSProperty( 'complete', true );
		await pause.click();
		await expect( welcome ).not.toHaveClass( /is-blinking/ );
		await welcome.getByRole( 'button', { name: 'Animar cursor' } ).click();
		await expect( welcome ).toHaveClass( /is-blinking/ );
		await page.emulateMedia( { reducedMotion: 'reduce' } );
		await expect( welcome ).not.toHaveClass( /is-blinking/ );
		await expect( pause ).toBeHidden();

		const initialTheme = await page.locator( 'html' ).getAttribute( 'data-theme' );
		expect( initialTheme ).toMatch( /^(dark|light)$/ );

		const toggle = page.locator( '.terminal-theme-toggle button' ).first();
		await expect( toggle ).toBeVisible();
		await toggle.click();

		const nextTheme = initialTheme === 'dark' ? 'light' : 'dark';
		await expect( page.locator( 'html' ) ).toHaveAttribute( 'data-theme', nextTheme );
		expect( errors ).toEqual( [] );
	} );

	test( 'blog pagination uses the main query and preserves pinned posts', async ( { page } ) => {
		await page.goto( '/' );
		const titles = page.locator( 'main .wp-block-post-title a' );
		await expect( titles ).toHaveCount( 6 );
		await expect( titles.first() ).toHaveText( 'Hello Terminal' );
		const firstPage = await titles.evaluateAll( links => links.map( link => link.getAttribute( 'href' ) ) );
		await page.locator( 'main .wp-block-query-pagination-next' ).click();
		await expect( page ).toHaveURL( /\/page\/2\/$/ );
		const secondPage = await titles.evaluateAll( links => links.map( link => link.getAttribute( 'href' ) ) );
		await expect( titles.last() ).toHaveText( 'Artigo anterior 5' );
		expect( secondPage.filter( url => firstPage.includes( url ) ) ).toEqual( [] );
	} );

	test( 'home and empty search actions lead to published content', async ( { page } ) => {
		await page.goto( '/' );
		const welcome = page.locator( '.terminal-welcome' );
		await welcome.getByRole( 'link', { name: /tutoriais/i } ).click();
		await expect( page ).toHaveURL( /\/category\/tutoriais\/$/ );
		await expect( page.locator( 'main h1' ) ).toHaveText( 'Tutoriais' );
		await page.goto( '/' );
		await welcome.getByRole( 'link', { name: /sobre/i } ).click();
		await expect( page.locator( 'main h1' ) ).toHaveText( 'Sobre Fellyph' );
		await page.goto( '/?s=term-without-any-matches' );
		await page.locator( 'main' ).getByRole( 'link', { name: /sobre/i } ).click();
		await expect( page.locator( 'main h1' ) ).toHaveText( 'Sobre Fellyph' );
	} );

	test( 'single post renders content, code accessibility, reading progress, and related posts', async ( { page } ) => {
		const errors = trackRuntimeErrors( page );
		const response = await page.goto( '/hello-terminal/' );

		expect( response?.status() ).toBe( 200 );
		await assertCommonChrome( page );

		await expect( page.getByRole( 'heading', { level: 1, name: /Hello Terminal/i } ) ).toBeVisible();
		await expect( page.locator( '.terminal-reading-progress' ) ).toHaveAttribute( 'aria-hidden', 'true' );
		await expect( page.locator( 'pre.wp-block-code' ).first() ).toHaveAttribute( 'tabindex', '0' );
		await expect( page.locator( 'pre.wp-block-code' ).first() ).toHaveAttribute( 'role', 'region' );

		const related = page.locator( '.terminal-related-posts' );
		await expect( related ).toBeVisible();
		await expect( related.locator( '.wp-block-post-title a' ) ).toHaveCount( 1 );
		await expect( page.locator( '#commentform' ) ).toBeVisible();
		await expect( related.getByRole( 'link', { name: /Guia de Performance/i } ) ).toBeVisible();
		await expect( related.getByRole( 'link', { name: /Hello Terminal/i } ) ).toHaveCount( 0 );
		expect( errors ).toEqual( [] );
	} );

	test( 'code examples have distinct names and a single scrolling area', async ( { page } ) => {
		await page.setViewportSize( { width: 320, height: 800 } );
		await page.goto( '/hello-terminal/' );
		const code = page.locator( '.entry-content pre.wp-block-code' );
		const names = await code.evaluateAll( blocks => blocks.map( block => block.getAttribute( 'aria-label' ) ) );
		expect( names[ 0 ] ).toMatch( /^Exemplo de código 1/ );
		expect( new Set( names ).size ).toBe( names.length );
		const nested = await code.locator( '*' ).evaluateAll( nodes => nodes.filter( node => /auto|scroll/.test( getComputedStyle( node ).overflowX ) ).length );
		expect( nested ).toBe( 0 );
		expect( await page.evaluate( () => document.documentElement.scrollWidth ) ).toBeLessThanOrEqual( 320 );
	} );

	test( 'a post without category peers shows the related-posts empty state', async ( { page } ) => {
		await page.goto( '/nota-avulsa/' );
		const related = page.locator( '.terminal-related-posts' );
		await expect( related.locator( '.wp-block-post-title' ) ).toHaveCount( 0 );
		await expect( related ).toContainText( 'Ainda não há outras leituras' );
		await related.getByRole( 'link', { name: 'Ver artigos recentes' } ).click();
		await expect( page.locator( '#artigos-recentes' ) ).toBeInViewport();
	} );

	test( 'closed discussions keep existing comments without inviting replies', async ( { page } ) => {
		await page.goto( '/nota-avulsa/' );
		await expect( page.locator( '.wp-block-comment-content' ) ).toContainText( 'Resposta anterior' );
		await expect( page.locator( '#commentform' ) ).toHaveCount( 0 );
		await expect( page.locator( 'main' ) ).not.toContainText( 'adicionar comentário' );
	} );

	test( 'standard page renders with default page template', async ( { page } ) => {
		const errors = trackRuntimeErrors( page );
		const response = await page.goto( '/sample-page/' );

		expect( response?.status() ).toBe( 200 );
		await assertCommonChrome( page );
		await expect( page.getByRole( 'heading', { level: 1 } ) ).toBeVisible();
		expect( errors ).toEqual( [] );
	} );

	test( 'about page renders custom page-about template', async ( { page } ) => {
		const errors = trackRuntimeErrors( page );
		const response = await page.goto( '/about/' );

		expect( response?.status() ).toBe( 200 );
		await assertCommonChrome( page );
		await expect( page.getByRole( 'heading', { level: 1, name: 'Sobre', exact: true } ) ).toBeVisible();
		await expect( page.getByText( 'Conteudo da pagina sobre o projeto Terminal Blog Dev.' ) ).toBeVisible();
		expect( errors ).toEqual( [] );
	} );

	test( 'Sobre uses the page title and editable biography', async ( { page } ) => {
		const response = await page.goto( '/sobre/' );
		expect( response?.status() ).toBe( 200 );
		await assertCommonChrome( page );
		await expect( page.locator( 'main.terminal-about h1' ) ).toHaveText( 'Sobre Fellyph' );
		await expect( page.locator( '.terminal-bio' ) ).toHaveText( 'Biografia de teste.' );
	} );

	test( 'contact page renders custom page-contact template and empty state', async ( { page } ) => {
		const errors = trackRuntimeErrors( page );
		const response = await page.goto( '/contact/' );

		expect( response?.status() ).toBe( 200 );
		await assertCommonChrome( page );
		await expect( page.getByRole( 'heading', { level: 1, name: 'Contato', exact: true } ) ).toBeVisible();
		await expect( page.getByText( 'As informações de contato ainda não foram publicadas.' ) ).toBeVisible();
		expect( errors ).toEqual( [] );
	} );

	test( 'tutorial archive renders posts and the coding illustration', async ( { page } ) => {
		const errors = trackRuntimeErrors( page );
		const response = await page.goto( '/category/tutoriais/' );

		expect( response?.status() ).toBe( 200 );
		await assertCommonChrome( page );
		await expect( page.getByRole( 'heading', { level: 1, name: /Tutoriais/i } ) ).toBeVisible();
		await expect( page.locator( '.terminal-archive__art' ) ).toHaveAttribute( 'aria-hidden', 'true' );
		await expect( page.locator( '.terminal-archive__art' ) ).toHaveCSS( 'background-image', /archive-topics\.svg/ );
		await expect( page.locator( '.terminal-archive__art' ) ).toHaveCSS( 'background-position-x', /^0(px|%)$/ );
		await expect( page.locator( '.terminal-archive__art img' ) ).toHaveAttribute( 'width', '256' );
		await expect( page.locator( '.terminal-archive__art img' ) ).toHaveAttribute( 'height', '64' );
		await expect( page.locator( '#terminal-blog-dev-archive-inline-css, #terminal-blog-dev-archive-css' ) ).toHaveCount( 1 );
		await expect( page.getByRole( 'link', { name: 'Hello Terminal', exact: true } ) ).toBeVisible();
		expect( errors ).toEqual( [] );
	} );

	for ( const [ slug, position ] of [
		[ 'wordpress-2', '50%' ],
		[ 'inteligencia-artificial', '100%' ],
	] ) {
		test( `shows the ${ slug } illustration in both color schemes`, async ( { page } ) => {
			await page.emulateMedia( { colorScheme: 'dark' } );
			await page.goto( `/category/${ slug }/` );
			const art = page.locator( '.terminal-archive__art' );
			await expect( art ).toHaveCSS( 'background-image', /archive-topics\.svg"/ );
			await expect( art ).toHaveCSS( 'background-position-x', position );
			await expect( art ).toHaveCSS( 'animation-name', 'none' );
			await page.locator( '.terminal-theme-toggle button' ).first().click();
			await expect( art ).toHaveCSS( 'background-image', /archive-topics\.svg#day/ );
			await expect( art ).toHaveCSS( 'background-position-x', position );
		} );
	}

	for ( const slug of [ 'playground', 'wordpress-playground' ] ) {
		test( `shows the Playground illustration on the ${ slug } tag in both color schemes`, async ( { page } ) => {
			await page.emulateMedia( { colorScheme: 'dark' } );
			await page.goto( `/tag/${ slug }/` );
			const art = page.locator( '.terminal-archive__art' );
			await expect( art ).toHaveCSS( 'background-image', /archive-playground\.svg"/ );
			await expect( art ).toHaveCSS( 'background-size', '100% 100%' );
			await expect( art ).toHaveCSS( 'animation-name', 'none' );
			// The scene is 112 × 72: any other box would stretch the pixels.
			const box = await art.boundingBox();
			expect( box!.width / box!.height ).toBeCloseTo( 112 / 72, 1 );
			await page.locator( '.terminal-theme-toggle button' ).first().click();
			await expect( art ).toHaveCSS( 'background-image', /archive-playground\.svg#day/ );
			const url = await art.evaluate( el => getComputedStyle( el ).backgroundImage.slice( 5, -2 ) );
			expect( ( await page.request.get( url ) ).status() ).toBe( 200 );
		} );
	}

	test( 'author archive page renders author profile and posts', async ( { page } ) => {
		const errors = trackRuntimeErrors( page );
		const response = await page.goto( '/author/admin/' );
		await expect( page.locator( 'main h1' ) ).toHaveText( /admin/i );
		await expect( page.locator( 'main .wp-block-query-pagination-next' ) ).toHaveCount( 1 );
		await page.evaluate( () => document.fonts.ready.then( () => true ) );
		for ( const width of [ 320, 390 ] ) {
			await page.setViewportSize( { width, height: 800 } );
			expect( await page.evaluate( () => document.documentElement.scrollWidth ) ).toBeLessThanOrEqual( width );
			const title = page.locator( 'main .wp-block-post-title' ).first();
			expect( await title.evaluate( el => el.clientWidth ) ).toBeGreaterThan( width / 2 );
		}

		expect( response?.status() ).toBe( 200 );
		await assertCommonChrome( page );
		await expect( page.getByRole( 'link', { name: 'Hello Terminal', exact: true } ) ).toBeVisible();
		expect( errors ).toEqual( [] );
	} );

	test( 'search results page returns matching posts', async ( { page } ) => {
		const errors = trackRuntimeErrors( page );
		const response = await page.goto( '/?s=Terminal' );

		expect( response?.status() ).toBe( 200 );
		await assertCommonChrome( page );
		await expect( page.getByRole( 'link', { name: 'Hello Terminal', exact: true } ) ).toBeVisible();
		const search = page.locator( '.terminal-search' );
		await expect( search.locator( 'h1' ) ).toHaveText( /^\d+ resultados? para “Terminal”$/ );
		await expect( search.locator( 'input[name="s"]' ) ).toHaveValue( 'Terminal' );
		await expect( search.locator( '.wp-block-post-title mark' ).first() ).toHaveText( 'Terminal' );
		await expect( search.locator( '.terminal-topics' ) ).toHaveCount( 0 );
		const field = await search.locator( 'form' ).boundingBox();
		const heading = await search.locator( 'h1' ).boundingBox();
		expect( field!.y + field!.height ).toBeLessThan( heading!.y );
		expect( errors ).toEqual( [] );
	} );

	test( 'search and 404 pages fit narrow screens', async ( { page } ) => {
		for ( const width of [ 320, 390, 768 ] ) {
			await page.setViewportSize( { width, height: 800 } );
			for ( const url of [ '/?s=Terminal', '/?s=', '/?s=uma-palavra-muito-comprida-que-nao-existe-em-nenhum-artigo', '/pagina-que-nao-existe-e2e/' ] ) {
				await page.goto( url );
				expect( await page.evaluate( () => document.documentElement.scrollWidth ), `${ url } em ${ width }px` ).toBeLessThanOrEqual( width );
			}
		}
	} );

	test( 'header search link opens the search page ready to type', async ( { page } ) => {
		await page.goto( '/hello-terminal/' );
		await page.locator( 'header' ).getByRole( 'link', { name: 'Buscar no blog' } ).click();
		await expect( page ).toHaveURL( /\/\?s=$/ );
		await expect( page.locator( 'main h1' ) ).toHaveText( 'Buscar no blog' );
		await expect( page.locator( 'main input[name="s"]' ) ).toBeFocused();
		await expect( page.locator( '.terminal-topics a' ).first() ).toHaveAttribute( 'href', /\/category\// );
		await page.keyboard.type( 'Terminal' );
		await page.keyboard.press( 'Enter' );
		await expect( page.locator( 'main h1' ) ).toContainText( 'Terminal' );
		await expect( page.locator( 'main input[name="s"]' ) ).not.toBeFocused();
	} );

	for ( const width of [ 320, 360, 375, 768, 1280 ] ) {
		test( `the header keeps the site logo beside the prompt at ${ width }px`, async ( { page } ) => {
			await page.setViewportSize( { width, height: 760 } );
			await page.goto( '/' );
			const logo = page.locator( '.terminal-header .wp-block-site-logo a' );
			await expect( logo ).toHaveAttribute( 'href', /\/$/ );
			await expect( logo.locator( 'img' ) ).toHaveAttribute( 'alt', /\S/ );
			const [ image, prompt, toggle ] = await Promise.all( [ logo, page.locator( '.terminal-header__brand a' ), page.locator( '.terminal-theme-toggle button' ) ].map( item => item.boundingBox() ) );
			expect( [ image!.width, image!.height ] ).toEqual( [ 44, 44 ] );
			expect( prompt!.x ).toBeGreaterThanOrEqual( image!.x + 44 );
			expect( Math.abs( prompt!.y + prompt!.height / 2 - image!.y - 22 ) ).toBeLessThanOrEqual( 1 );
			expect( toggle!.x + toggle!.width ).toBeLessThanOrEqual( width );
			if ( width !== 768 ) {
				expect( Math.abs( toggle!.y - image!.y ), 'uma linha só' ).toBeLessThanOrEqual( 2 );
			}
		} );
	}

	test( 'the open mobile menu shows the whole focus ring', async ( { page } ) => {
		await page.setViewportSize( { width: 375, height: 760 } );
		await page.goto( '/' );
		await page.locator( '.terminal-header .wp-block-navigation__responsive-container-open' ).click();
		const link = page.locator( '.terminal-header .is-menu-open a' ).first();
		await expect( link ).toBeVisible();
		expect( ( await link.boundingBox() )!.x ).toBeGreaterThanOrEqual( 8 );
	} );

	test( 'each listed post is a single keyboard destination', async ( { page } ) => {
		for ( const url of [ '/', '/?s=Terminal', '/category/tutoriais/' ] ) {
			await page.goto( url );
			const post = page.locator( 'main .wp-block-post' ).first();
			await expect( post.locator( '.wp-block-post-title a' ) ).not.toHaveAttribute( 'tabindex' );
			await expect( post.locator( '.wp-block-read-more' ) ).toHaveAttribute( 'tabindex', '-1' );
			await expect( post.locator( '.wp-block-read-more' ) ).toContainText( '[LER_ARTIGO]' );
			await expect( post.locator( 'time' ).first() ).toHaveText( /^\d{2}\/\d{2}\/\d{4}$/ );
		}
	} );

	test( '404 page renders custom error template with HTTP 404 status', async ( { page } ) => {
		const errors = trackRuntimeErrors( page, { allow404: true } );
		const response = await page.goto( '/pagina-que-nao-existe-e2e/' );

		expect( response?.status() ).toBe( 404 );
		await assertCommonChrome( page );
		await expect( page.getByRole( 'heading', { level: 1, name: /PÁGINA_NÃO_ENCONTRADA/i } ) ).toBeVisible();
		await expect( page.getByRole( 'img', { name: /Erro 404/i } ) ).toBeVisible();
		await expect( page.locator( 'main input[name="s"]' ) ).toHaveValue( 'pagina que nao existe e2e' );
		await expect( page.getByRole( 'link', { name: /\[VOLTAR_AO_INÍCIO\]/i } ) ).toBeVisible();
		expect( errors ).toEqual( [] );
	} );

	test( 'single post serves Markdown when requested via Accept header', async ( { request } ) => {
		const response = await request.get( '/hello-terminal/', {
			headers: { Accept: 'text/markdown' },
		} );

		expect( response.status() ).toBe( 200 );
		expect( response.headers()[ 'content-type' ] ).toMatch( /^text\/markdown/i );
		expect( response.headers()[ 'x-content-type-options' ] ).toBe( 'nosniff' );

		const body = await response.text();
		expect( body ).toContain( '# Hello Terminal' );
		expect( body ).not.toContain( '<!DOCTYPE' );
	} );
} );
