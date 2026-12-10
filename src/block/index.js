( function ( blocks, blockEditor, components, element, i18n ) {
	'use strict';

	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var TextControl = components.TextControl;
	var ToggleControl = components.ToggleControl;
	var RangeControl = components.RangeControl;
	var Notice = components.Notice;
	var Button = components.Button;
	var settings = window.gamesiknowEmbedBlock || {};

	function optionsFromObject( values ) {
		return Object.keys( values || {} ).map( function ( value ) {
			return {
				label: values[ value ],
				value: value,
			};
		} );
	}

	function getDefaults() {
		return Object.assign(
			{
				game: 'tic-tac-toe',
				width: '500px',
				height: 720,
				maxWidth: '',
				align: 'none',
				theme: 'default',
				mode: 'default',
				campaignId: '',
				borderRadius: 12,
				shadow: 'none',
				lazy: true,
				allowFullscreen: true,
				className: '',
			},
			settings.defaults || {}
		);
	}

	function getRecommendation( game ) {
		var recommendations = settings.recommendations || {};
		return recommendations[ game ] || {};
	}

	function numberValue( value, fallback ) {
		var parsed = parseInt( value, 10 );
		return Number.isNaN( parsed ) ? fallback : parsed;
	}

	function sanitizeIdentifier( value ) {
		return String( value || '' ).replace( /[^A-Za-z0-9_.:-]/g, '' ).slice( 0, 128 );
	}

	function buildShortcode( attributes ) {
		return '[gamesiknow game="' + sanitizeIdentifier( attributes.game || 'tic-tac-toe' ) + '"]';
	}

	function partnerNotice() {
		if ( settings.partnerId ) {
			return null;
		}

		return el(
			Notice,
			{
				status: 'warning',
				isDismissible: false,
				className: 'gamesiknow-editor-notice',
			},
			el( 'strong', null, __( 'Partner ID missing. ', 'gamesiknow-embed' ) ),
			__( 'Games will not load without a Partner ID. Add one in plugin settings to connect embeds to your Games I Know account.', 'gamesiknow-embed' ),
			el( 'div', { className: 'gamesiknow-editor-notice-actions' },
				el( 'a', { href: settings.settingsUrl }, __( 'Open Settings', 'gamesiknow-embed' ) ),
				el( 'a', { href: settings.partnerSetupUrl, target: '_blank', rel: 'noopener noreferrer' }, __( 'Get Partner ID', 'gamesiknow-embed' ) )
			)
		);
	}

	function edit( props ) {
		var defaults = getDefaults();
		var attributes = Object.assign( {}, defaults, props.attributes || {} );
		var recommendation = getRecommendation( attributes.game );
		var blockProps = useBlockProps( { className: 'gamesiknow-editor-block' } );
		var options = settings.options || {};
		var games = options.games || {};
		var gameLabel = games[ attributes.game ] || attributes.game || __( 'Games I Know game', 'gamesiknow-embed' );

		function setAttribute( name, value ) {
			var update = {};
			update[ name ] = value;
			props.setAttributes( update );
		}

		function applyRecommendationForGame( game ) {
			var size = getRecommendation( game );
			var update = { game: game };

			if ( size.width ) {
				update.width = size.width;
			}

			if ( size.height ) {
				update.height = numberValue( size.height, defaults.height );
			}

			props.setAttributes( update );
		}

		function applyRecommendation() {
			applyRecommendationForGame( attributes.game );
		}

		return el(
			Fragment,
			null,
			el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: __( 'Game', 'gamesiknow-embed' ), initialOpen: true },
					el( SelectControl, {
						label: __( 'Game', 'gamesiknow-embed' ),
						value: attributes.game,
						options: optionsFromObject( options.games ),
						help: recommendation.label || __( 'Choose the game to embed.', 'gamesiknow-embed' ),
						onChange: function ( value ) {
							applyRecommendationForGame( value );
						},
					} ),
					el( Button, {
						variant: 'secondary',
						isSmall: true,
						onClick: applyRecommendation,
						disabled: ! recommendation.width || ! recommendation.height,
					}, __( 'Use Recommended Size', 'gamesiknow-embed' ) ),
					el( SelectControl, {
						label: __( 'Theme', 'gamesiknow-embed' ),
						value: attributes.theme,
						options: optionsFromObject( options.themes ),
						onChange: function ( value ) {
							setAttribute( 'theme', value );
						},
					} ),
					el( SelectControl, {
						label: __( 'Mode', 'gamesiknow-embed' ),
						value: attributes.mode,
						options: optionsFromObject( options.modes ),
						onChange: function ( value ) {
							setAttribute( 'mode', value );
						},
					} )
				),
				el(
					PanelBody,
					{ title: __( 'Layout', 'gamesiknow-embed' ), initialOpen: true },
					el( TextControl, {
						label: __( 'Width', 'gamesiknow-embed' ),
						value: attributes.width,
						help: __( 'Defaults to the selected game size. You can still enter a custom safe CSS size.', 'gamesiknow-embed' ),
						onChange: function ( value ) {
							setAttribute( 'width', value );
						},
					} ),
					el( TextControl, {
						label: __( 'Height', 'gamesiknow-embed' ),
						type: 'number',
						min: 240,
						max: 2000,
						value: attributes.height,
						help: __( 'Height in pixels.', 'gamesiknow-embed' ),
						onChange: function ( value ) {
							setAttribute( 'height', numberValue( value, defaults.height ) );
						},
					} ),
					el( TextControl, {
						label: __( 'Max width', 'gamesiknow-embed' ),
						value: attributes.maxWidth,
						help: __( 'Optional. Example: 720px.', 'gamesiknow-embed' ),
						onChange: function ( value ) {
							setAttribute( 'maxWidth', value );
						},
					} ),
					el( SelectControl, {
						label: __( 'Alignment', 'gamesiknow-embed' ),
						value: attributes.align,
						options: optionsFromObject( options.alignments ),
						onChange: function ( value ) {
							setAttribute( 'align', value );
						},
					} )
				),
				el(
					PanelBody,
					{ title: __( 'Appearance', 'gamesiknow-embed' ), initialOpen: false },
					el( RangeControl, {
						label: __( 'Border radius', 'gamesiknow-embed' ),
						value: attributes.borderRadius,
						min: 0,
						max: 48,
						onChange: function ( value ) {
							setAttribute( 'borderRadius', numberValue( value, defaults.borderRadius ) );
						},
					} ),
					el( SelectControl, {
						label: __( 'Shadow', 'gamesiknow-embed' ),
						value: attributes.shadow,
						options: optionsFromObject( options.shadows ),
						onChange: function ( value ) {
							setAttribute( 'shadow', value );
						},
					} )
				),
				el(
					PanelBody,
					{ title: __( 'Advanced', 'gamesiknow-embed' ), initialOpen: false },
					el( TextControl, {
						label: __( 'Campaign ID', 'gamesiknow-embed' ),
						value: attributes.campaignId,
						help: __( 'Optional label for tracking where this embed is used.', 'gamesiknow-embed' ),
						onChange: function ( value ) {
							setAttribute( 'campaignId', value );
						},
					} ),
					el( ToggleControl, {
						label: __( 'Lazy load iframe', 'gamesiknow-embed' ),
						checked: !! attributes.lazy,
						onChange: function ( value ) {
							setAttribute( 'lazy', !! value );
						},
					} ),
					el( ToggleControl, {
						label: __( 'Allow fullscreen', 'gamesiknow-embed' ),
						checked: !! attributes.allowFullscreen,
						onChange: function ( value ) {
							setAttribute( 'allowFullscreen', !! value );
						},
					} ),
					el( TextControl, {
						label: __( 'Additional CSS class', 'gamesiknow-embed' ),
						value: attributes.className,
						onChange: function ( value ) {
							setAttribute( 'className', value );
						},
					} )
				)
			),
			el(
				'div',
				blockProps,
				partnerNotice(),
				el(
					'div',
					{ className: 'gamesiknow-editor-summary-card' },
					el(
						'div',
						{ className: 'gamesiknow-editor-summary-header' },
						el(
							'div',
							null,
							el( 'strong', null, settings.i18n && settings.i18n.summaryTitle ? settings.i18n.summaryTitle : __( 'Games I Know embed', 'gamesiknow-embed' ) ),
							el( 'p', null, recommendation.label || __( 'Recommended size varies by game.', 'gamesiknow-embed' ) )
						),
						el( 'span', { className: 'gamesiknow-editor-summary-badge' }, __( 'Frontend only', 'gamesiknow-embed' ) )
					),
					el(
						'div',
						{ className: 'gamesiknow-editor-summary-body' },
						el(
							'div',
							{ className: 'gamesiknow-editor-summary-placeholder' },
							el(
								'div',
								null,
								el( 'strong', null, gameLabel ),
								el( 'p', null, __( 'The game embed is rendered only on the public frontend.', 'gamesiknow-embed' ) ),
								el( 'code', { className: 'gamesiknow-editor-shortcode' }, buildShortcode( attributes ) )
							)
						)
					)
				)
			)
		);
	}

	blocks.registerBlockType( 'gamesiknow/embed', {
		edit: edit,
		save: function () {
			return null;
		},
	} );
}(
	window.wp.blocks,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.element,
	window.wp.i18n
) );
