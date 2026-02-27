const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require( 'path' );

module.exports = {
	...defaultConfig,
	entry: {
		...defaultConfig.entry(),
		'shared/view': path.resolve( __dirname, 'blocks/shared/view.js' ),
	},
};
