import { expect, test } from '@playwright/test';

/**
 * The editor compares saved HTML with what each block would save. A pattern
 * that differs opens with "This block contains unexpected or invalid content".
 */
test( 'patterns, templates and parts open in the editor without invalid blocks', async ( { page } ) => {
	await page.goto( '/wp-login.php' );
	await page.locator( '#user_login' ).fill( 'admin' );
	await page.locator( '#user_pass' ).fill( 'password' );
	await page.locator( '#wp-submit' ).click();
	await page.waitForURL( /wp-admin/ );
	await page.goto( '/wp-admin/post-new.php' );
	await page.waitForFunction( () => {
		const wp = ( window as any ).wp;
		return wp?.apiFetch && wp?.blocks?.getBlockType( 'core/query' );
	} );

	const { checked, invalid } = await page.evaluate( async () => {
		const { apiFetch, blocks } = ( window as any ).wp;
		const problems: string[] = [];
		let total = 0;
		const visit = ( source: string, list: any[] ) => {
			for ( const block of list ) {
				total++;
				if ( ! block.isValid || block.name === 'core/missing' ) {
					problems.push( `${ source } → ${ block.name }: ${ ( block.originalContent || '' ).slice( 0, 160 ) }` );
				}
				visit( source, block.innerBlocks );
			}
		};
		const patterns = await apiFetch( { path: '/wp/v2/block-patterns/patterns' } );
		for ( const { name, content } of patterns ) {
			if ( name.startsWith( 'terminal-blog-dev/' ) ) {
				visit( `padrão ${ name }`, blocks.parse( content ) );
			}
		}
		for ( const type of [ 'templates', 'template-parts' ] ) {
			for ( const { id, content } of await apiFetch( { path: `/wp/v2/${ type }?context=edit` } ) ) {
				visit( `${ type } ${ id }`, blocks.parse( content.raw ) );
			}
		}
		return { checked: total, invalid: problems };
	} );

	expect( invalid ).toEqual( [] );
	expect( checked ).toBeGreaterThan( 100 );
} );
