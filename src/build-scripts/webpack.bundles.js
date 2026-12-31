/*
 * EIA bundles - one webpack config for every bundle.
 *
 * Build everything:   npx webpack --config src/build-scripts/webpack.bundles.js
 * Build some:         npx webpack --config src/build-scripts/webpack.bundles.js --env only=global,aeo
 *
 * Output goes next to package.json: scripts/, styles/ and fonts/.
 * To add a bundle: add an entry file in entries/ and a line in BUNDLES below.
 */
const path = require('path')
const MiniCssExtractPlugin = require('mini-css-extract-plugin')
const CssMinimizerPlugin = require('css-minimizer-webpack-plugin')
const TerserPlugin = require('terser-webpack-plugin')

const ROOT = path.resolve(__dirname, '../../')
const ENTRIES = './src/build-scripts/entries/'

// Leave server paths like url(/global/images/...) alone; css-loader 4+ would try to find them on disk.
// (css-loader 3 to 5 take the filter as a plain function, 6 and up inside an object. Both work here.)
const keepServerPaths = url => !url.startsWith('/')
const cssLoaderMajor = parseInt(require('css-loader/package.json').version, 10)
const cssLoader = {
	loader: 'css-loader',
	options: { sourceMap: false, url: cssLoaderMajor >= 6 ? { filter: keepServerPaths } : keepServerPaths }
}

// name: [js file, css file, options]
//   sourceMap: false -> no .map file (as before for these bundles)
//   entry: 'page-nav' -> build from another bundle's entry file (these three are the same code)
//   globalFonts: true -> fonts referenced as /global/fonts/... in the CSS
const BUNDLES = {
	'global':          ['scripts/global.min.js',                 'styles/global.min.css',                 { globalFonts: true }],
	'aeo':             ['scripts/global.aeo.min.js',             'styles/global.aeo.min.css'],
	'aeo-page-nav':    ['../outlooks/aeo/scripts/global.aeo-page-nav.min.js', '../outlooks/aeo/styles/global.ieo-nav.min.css'],
	'beta':            ['scripts/global.beta.min.js',            'styles/global.beta.min.css'],
	'homepage':        ['scripts/global.homepage.min.js',        'styles/global.homepage.min.css'],
	'ieo':             ['scripts/global.ieo.min.js',             'styles/global.ieo.min.css'],
	'ieo-page-nav':    ['../outlooks/ieo/scripts/global.ieo-page-nav.min.js', '../outlooks/ieo/styles/global.ieo-page-nav.min.css'],
	'international':   ['scripts/global.international.min.js',   'styles/global.international.min.css'],
	'legacy':          ['scripts/eia-scripts.min.js',            'styles/eia-styles.min.css',             { sourceMap: false }],
	'mecs':            ['scripts/global.mecs.min.js',            'styles/global.mecs.min.css'],
	'navigator':       ['scripts/global.navigator.min.js',       'styles/global.navigator.min.css',       { sourceMap: false }],
	'opendata':        ['scripts/global.opendata.min.js',        'styles/global.opendata.min.css',        { globalFonts: true }],
	'outlooks':        ['scripts/global.outlooks.min.js',        'styles/global.outlooks.min.css'],
	'page-nav':        ['scripts/global.page-nav.min.js',        'styles/global.page-nav.min.css'],
	'page-nav-nested': ['scripts/global.page-nav-nested.min.js', 'styles/global.page-nav-nested.min.css', { entry: 'page-nav' }],
	'page-nav-offset': ['scripts/global.page-nav-offset.min.js', 'styles/global.page-nav-offset.min.css', { entry: 'page-nav' }],
	'print':           ['scripts/global.print.min.js',           'styles/global.print.min.css',           { globalFonts: true }],
	'reports':         ['scripts/reports.min.js',                'styles/reports.min.css',                { sourceMap: false }],
	'sas':             ['scripts/global.sas.min.js',             'styles/global.sas.min.css'],
	'style-guide':     ['scripts/style-guide.min.js',            'styles/style-guide.min.css',            { sourceMap: false }],
	'table':           ['scripts/global.table.js',               'styles/global.table.css'],
}

function bundleConfig(name, [js, css, opts = {}]) {
	return {
		name,
		mode: 'production',
		devtool: opts.sourceMap === false ? false : 'source-map',
		entry: ENTRIES + (opts.entry || name) + '.js',
		output: Object.assign(
			{ path: ROOT, filename: js },
			opts.globalFonts ? { publicPath: '/global/fonts/' } : {}
		),
		externals: {
			jquery: 'jQuery',
			jqueryui: 'jqueryui'
		},
		module: {
			rules: [
				{
					test: /\.js$/,
					exclude: /node_modules/,
					use: { loader: 'babel-loader', options: { presets: ['@babel/preset-env'] } }
				},
				{
					// the theme .css files contain LESS
					test: /\.css$/,
					use: [MiniCssExtractPlugin.loader, cssLoader, 'less-loader']
				},
				{
					test: /\.less$/,
					use: [
						MiniCssExtractPlugin.loader,
						cssLoader,
						'less-loader'
					]
				},
				{
					// fonts are copied to fonts/ (webpack's built-in asset modules; replaces file-loader)
					test: /\.(ttf|otf|woff2?|eot)$/,
					type: 'asset/resource',
					generator: Object.assign(
						{ filename: 'fonts/[name][ext]' },
						opts.globalFonts ? { publicPath: '/global/' } : {}
					)
				}
			]
		},
		optimization: {
			minimize: true,
			minimizer: [
				new TerserPlugin({
					terserOptions: {
						parse: { ecma: 8 },
						compress: { ecma: 5, warnings: false, comparisons: false, inline: 2 },
						output: { ecma: 5, comments: false, ascii_only: true }
					}
				}),
				// cssDeclarationSorter off: sorting properties alphabetically breaks
				// shorthand/longhand order (e.g. animation vs animation-timeline)
				new CssMinimizerPlugin({ minimizerOptions: { preset: ['default', { cssDeclarationSorter: false }] } })
			]
		},
		plugins: [new MiniCssExtractPlugin({ filename: css })],
		stats: { colors: true, errorDetails: true }
	}
}

module.exports = (env = {}) => {
	const only = env.only ? String(env.only).split(',').map(s => s.trim()) : null
	if (only) {
		const unknown = only.filter(n => !BUNDLES[n])
		if (unknown.length) throw new Error('Unknown bundle(s): ' + unknown.join(', ') + '\nKnown: ' + Object.keys(BUNDLES).join(', '))
	}
	return Object.entries(BUNDLES)
		.filter(([name]) => !only || only.includes(name))
		.map(([name, spec]) => bundleConfig(name, spec))
}
