import { store, getContext } from '@wordpress/interactivity';

const mq = window.matchMedia( '(prefers-color-scheme: dark)' );

function applyTheme( theme ) {
	const resolved = theme === 'system' ? ( mq.matches ? 'dark' : 'light' ) : theme;
	document.documentElement.setAttribute( 'data-theme', resolved );
}

function setTheme( context, theme ) {
	context.theme = theme;
	context.isLight = theme === 'light';
	context.isSystem = theme === 'system';
	context.isDark = theme === 'dark';
	applyTheme( theme );
	localStorage.setItem( 'colorScheme', theme );
}

store( 'gg/darkMode', {
	actions: {
		setLight() {
			setTheme( getContext(), 'light' );
		},
		setSystem() {
			setTheme( getContext(), 'system' );
		},
		setDark() {
			setTheme( getContext(), 'dark' );
		},
	},
	callbacks: {
		init() {
			const context = getContext();
			const saved = localStorage.getItem( 'colorScheme' );

			// Migrate old values: if null or not one of our 3 values, default to "system"
			const theme = [ 'light', 'system', 'dark' ].includes( saved ) ? saved : 'system';
			setTheme( context, theme );

			// Listen for OS preference changes so "system" mode updates in real-time
			mq.addEventListener( 'change', () => {
				if ( context.theme === 'system' ) {
					applyTheme( 'system' );
				}
			} );
		},
	},
} );
