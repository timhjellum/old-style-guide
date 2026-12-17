const MiniCssExtractPlugin = require('mini-css-extract-plugin')
const CssMinimizerPlugin = require("css-minimizer-webpack-plugin")
//const { CleanWebpackPlugin } = require('clean-webpack-plugin')
const TerserPlugin = require("terser-webpack-plugin")
//const BundleAnalyzerPlugin = require('webpack-bundle-analyzer').BundleAnalyzerPlugin;
//const OptimizeCssAssetsPlugin = require("optimize-css-assets-webpack-plugin")


const path = require('path')

module.exports = {
	mode: 'production',
	externals: {
		jquery: "jQuery",
		jqueryui: "jqueryui"
	},
	devtool: 'source-map',
	entry: './src/build-scripts/imports-ieo-page-nav.js',
	output: {
		path: path.resolve(__dirname, '../../'),
		filename: '../outlooks/ieo/scripts/global.ieo-page-nav.min.js',
	},


	module: {
		rules: [
			{
				test: /\.(ttf|otf|woff2?|eot)$/,
				use: [{
					loader: 'file-loader',
					options: {
						name: '[name].[ext]',
						outputPath: 'fonts/',
					}
				}]
			},{
			test: /\.js$/,
			exclude: /(node_modules)/,
			use: {
				loader: 'babel-loader',
				options: {
					presets: ['@babel/preset-env']
				}
			}
		},
		{
			test: /\.(css)$/,
			use: [MiniCssExtractPlugin.loader, 'css-loader', 'less-loader']
		},
		{
			test: /\.(less)$/,
			use: [MiniCssExtractPlugin.loader, 'css-loader']
		}
		]
	},

	optimization: {
		minimize: true,
		minimizer: [
			new TerserPlugin({
				terserOptions: {
					parse: {
						ecma: 8
					},
					compress: {
						ecma: 5,
						warnings: false,
						comparisons: false,
						inline: 2
					},
					output: {
						ecma: 5,
						comments: false,
						ascii_only: true
					}
				},
				//sourceMap: shouldUseSourceMap
			}),
			new CssMinimizerPlugin()
		],
	},

	plugins: [
		new MiniCssExtractPlugin({ filename: '../outlooks/ieo/styles/global.ieo-page-nav.min.css' }),
		//new BundleAnalyzerPlugin({
		//	generateStatsFile: true
		//})
	],
}
