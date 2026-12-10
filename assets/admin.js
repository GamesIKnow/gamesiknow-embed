( function () {
	'use strict';

	var data = window.gamesiknowEmbedAdmin || {};
	data.defaults = data.defaults || {};
	var labels = {
		copiedShortcode: 'Shortcode copied.',
		copyFailed: 'Copy failed. Select the text and copy it manually.',
	};

	if ( data.i18n ) {
		labels = Object.assign( labels, data.i18n );
	}

	function getRecommendation( game ) {
		return data.recommendations && data.recommendations[ game ] ? data.recommendations[ game ] : null;
	}

	function applyRecommendedSize( game, widthField, heightField ) {
		var recommendation = getRecommendation( game );

		if ( ! recommendation ) {
			return;
		}

		if ( widthField && recommendation.width ) {
			widthField.value = recommendation.width;
		}

		if ( heightField && recommendation.height ) {
			heightField.value = recommendation.height;
		}
	}

	function sanitizeDimension( value, fallback, allowEmpty ) {
		value = String( value || '' ).trim();

		if ( ! value ) {
			return allowEmpty ? '' : fallback;
		}

		if ( /^[0-9]+(\.[0-9]+)?$/.test( value ) ) {
			value += 'px';
		}

		if ( /^[0-9]{1,4}(\.[0-9]{1,2})?(px|%|rem|em|vw|vh)$/.test( value ) ) {
			return value;
		}

		return fallback;
	}

	function sanitizeInteger( value, fallback, min, max ) {
		value = parseInt( value, 10 );

		if ( Number.isNaN( value ) || value < min || value > max ) {
			return fallback;
		}

		return value;
	}

	function sanitizeIdentifier( value ) {
		return String( value || '' ).replace( /[^A-Za-z0-9_.:-]/g, '' ).slice( 0, 128 );
	}

	function getField( form, name ) {
		return form.querySelector( '[data-gik-field="' + name + '"]' );
	}

	function getFieldValue( form, name ) {
		var field = getField( form, name );

		if ( ! field ) {
			return '';
		}

		if ( 'checkbox' === field.type ) {
			return field.checked;
		}

		return field.value;
	}

	function getGeneratorAttributes( form ) {
		return {
			game: getFieldValue( form, 'game' ) || data.defaults.game,
			width: getFieldValue( form, 'width' ) || data.defaults.width,
			height: parseInt( getFieldValue( form, 'height' ), 10 ) || data.defaults.height,
			max_width: getFieldValue( form, 'max_width' ) || '',
			align: getFieldValue( form, 'align' ) || 'none',
			theme: getFieldValue( form, 'theme' ) || 'default',
			mode: getFieldValue( form, 'mode' ) || 'default',
			campaign_id: getFieldValue( form, 'campaign_id' ) || '',
			border_radius: parseInt( getFieldValue( form, 'border_radius' ), 10 ) || 0,
			shadow: getFieldValue( form, 'shadow' ) || 'none',
			lazy: !! getFieldValue( form, 'lazy' ),
			allow_fullscreen: !! getFieldValue( form, 'allow_fullscreen' ),
		};
	}

	function normalize( attributes ) {
		var options = data.options || {};
		var games = Object.keys( options.games || {} );
		var themes = Object.keys( options.themes || {} );
		var modes = Object.keys( options.modes || {} );
		var alignments = Object.keys( options.alignments || {} );
		var shadows = Object.keys( options.shadows || {} );

		attributes.game = games.indexOf( attributes.game ) >= 0 ? attributes.game : data.defaults.game;
		attributes.width = sanitizeDimension( attributes.width, data.defaults.width, false );
		attributes.height = sanitizeInteger( attributes.height, data.defaults.height, 240, 2000 );
		attributes.max_width = sanitizeDimension( attributes.max_width, '', true );
		attributes.align = alignments.indexOf( attributes.align ) >= 0 ? attributes.align : 'none';
		attributes.theme = themes.indexOf( attributes.theme ) >= 0 ? attributes.theme : 'default';
		attributes.mode = modes.indexOf( attributes.mode ) >= 0 ? attributes.mode : 'default';
		attributes.campaign_id = sanitizeIdentifier( attributes.campaign_id );
		attributes.border_radius = sanitizeInteger( attributes.border_radius, data.defaults.borderRadius || 12, 0, 48 );
		attributes.shadow = shadows.indexOf( attributes.shadow ) >= 0 ? attributes.shadow : 'none';

		return attributes;
	}

	function buildShortcode( attributes ) {
		var defaults = data.defaults || {};
		var recommendation = getRecommendation( attributes.game ) || {};
		var pairs = [];
		var compare = {
			game: '',
			width: recommendation.width || defaults.width,
			height: recommendation.height || defaults.height,
			max_width: defaults.maxWidth || '',
			align: defaults.align || 'none',
			theme: defaults.theme || 'default',
			mode: defaults.mode || 'default',
			campaign_id: defaults.campaignId || '',
			border_radius: defaults.borderRadius,
			shadow: defaults.shadow || 'none',
			lazy: !! defaults.lazy,
			allow_fullscreen: !! defaults.allowFullscreen,
		};

		Object.keys( compare ).forEach( function ( key ) {
			var value = attributes[ key ];
			var defaultValue = compare[ key ];

			if ( value === defaultValue || '' === value ) {
				return;
			}

			if ( 'boolean' === typeof value ) {
				value = value ? 'true' : 'false';
			}

			pairs.push( key + '="' + String( value ).replace( /"/g, '' ) + '"' );
		} );

		return '[gamesiknow ' + pairs.join( ' ' ) + ']';
	}

	function updateRecommendations( attributes ) {
		var recommendation = getRecommendation( attributes.game );
		var gameHelp = document.getElementById( 'gamesiknow-recommended-size' );

		if ( gameHelp && recommendation && recommendation.label ) {
			gameHelp.textContent = recommendation.label;
		}
	}

	function bindGenerator() {
		var form = document.getElementById( 'gamesiknow-embed-generator-form' );
		var shortcodeOutput = document.getElementById( 'gamesiknow-generated-shortcode' );

		if ( ! form ) {
			return;
		}

		function updateOutput() {
			var attributes = normalize( getGeneratorAttributes( form ) );

			updateRecommendations( attributes );

			if ( shortcodeOutput ) {
				shortcodeOutput.value = buildShortcode( attributes );
			}
		}

		form.addEventListener( 'input', updateOutput );
		form.addEventListener( 'change', updateOutput );

		var gameField = getField( form, 'game' );

		if ( gameField ) {
			gameField.addEventListener( 'change', function () {
				applyRecommendedSize( gameField.value, getField( form, 'width' ), getField( form, 'height' ) );
				updateOutput();
			} );
		}

		updateOutput();
	}

	function copyText( targetId, statusElement ) {
		var target = document.getElementById( targetId );
		var text = target ? target.value : '';

		if ( ! text ) {
			return Promise.reject();
		}

		if ( navigator.clipboard && navigator.clipboard.writeText ) {
			return navigator.clipboard.writeText( text );
		}

		target.focus();
		target.select();
		return new Promise( function ( resolve, reject ) {
			try {
				if ( document.execCommand( 'copy' ) ) {
					resolve();
				} else {
					reject();
				}
			} catch ( error ) {
				reject( error );
			}
		} ).finally( function () {
			if ( statusElement ) {
				statusElement.focus();
			}
		} );
	}

	function bindCopyButtons() {
		var copyButtons = document.querySelectorAll( '.gamesiknow-copy-button' );

		copyButtons.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				var targetId = button.getAttribute( 'data-copy-target' );
				var status = button.parentElement ? button.parentElement.querySelector( '.gamesiknow-copy-status' ) : null;

				if ( ! status && button.nextElementSibling ) {
					status = button.nextElementSibling;
				}

				copyText( targetId, status )
					.then( function () {
						if ( status ) {
							status.textContent = labels.copiedShortcode;
						}
					} )
					.catch( function () {
						if ( status ) {
							status.textContent = labels.copyFailed;
						}
					} );
			} );
		} );
	}

	function bindSettingsAutosave() {
		var form = document.querySelector( '.gamesiknow-settings-form' );
		var context = document.getElementById( 'gamesiknow-settings-save-context' );
		var autosaveFields;
		var partnerSaveButton;

		if ( ! form || ! context ) {
			return;
		}

		partnerSaveButton = form.querySelector( '[data-gik-save-context="partner_id"]' );
		autosaveFields = form.querySelectorAll( '[data-gik-autosave="1"]' );

		if ( partnerSaveButton ) {
			partnerSaveButton.addEventListener( 'click', function () {
				context.value = 'partner_id';
			} );
		}

		autosaveFields.forEach( function ( field ) {
			field.addEventListener( 'change', function () {
				context.value = 'checkboxes';

				if ( form.requestSubmit ) {
					form.requestSubmit();
				} else {
					form.submit();
				}
			} );
		} );
	}

	bindGenerator();
	bindCopyButtons();
	bindSettingsAutosave();
}() );
