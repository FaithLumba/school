	/**
* Retrieves the translation of text.
*
* @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
*/
import { __ } from '@wordpress/i18n';
 
/**
* Provides utilities to interact with block props and render block content.
* - useBlockProps: Handles block wrapper attributes like className and styles.
* - RichText: A component for rich text editing within blocks.
* - InspectorControls: Allows adding custom controls to the block editor sidebar.
* 
* @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/
*/
import { useBlockProps, RichText, InspectorControls } from '@wordpress/block-editor';
 
/**
* Enables interaction with WordPress entities (e.g., posts, users) using the core data store.
* - useEntityProp: Allows easy access to WordPress custom fields.
* 
* @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-core-data/#useentityprop
*/
import { useEntityProp } from '@wordpress/core-data';
 
/**
* Provides pre-built UI components for creating block settings in the editor.
* - PanelBody: Groups settings into collapsible panels.
* - PanelRow: Lays out content or controls in rows within a panel.
* - ToggleControl: A toggle switch control for boolean settings.
* 
* @see https://developer.wordpress.org/block-editor/reference-guides/components/panel/
* @see https://developer.wordpress.org/block-editor/reference-guides/components/toggle-control/
*/
import { PanelBody, PanelRow, ToggleControl } from '@wordpress/components';
 
/**
* The edit function describes the structure of your block in the context of the
* editor. This represents what the editor will render when the block is used.
*
* @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
*
* @return {Element} Element to render.
*/
export default function Edit( {attributes, setAttributes} ) {
 
	// Set the post ID of your Contact Page
	const postID = 96;
	
	// Fetch meta data as an object and the setMeta function
	const [meta, setMeta] = useEntityProp('postType', 'page', 'meta', postID);
 
	// Destructure all our meta data for ease of use
	const { company_phone } = meta;
 
	// Flexible helper for setting a single meta value w/o mutating state
	const updateMeta = ( key, value ) => {
		setMeta( { ...meta, [key]: value } );
	};
 
	const { svgIcon } = attributes;
 
	return (
		<>
			<address { ...useBlockProps() }>
				{ svgIcon && 
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" role="img" aria-label="Phone Icon">
						<path d="M22 16.92V19C22 19.55 21.55 20 21 20C10.51 20 4 13.49 4 3C4 2.45 4.45 2 5 2H7.09C7.58 2 8 2.36 8.08 2.84L8.42 5.05C8.49 5.48 8.34 5.91 8.03 6.22L6.59 7.66C8.06 10.94 10.94 13.82 14.22 15.29L15.66 13.85C15.97 13.54 16.4 13.39 16.83 13.46L19.04 13.8C19.52 13.88 19.88 14.3 19.88 14.79V16.92Z"
						stroke="#000000"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round"
						fill="none"/>
					</svg>
				}
				<RichText
					placeholder={ __( 'Enter phone here...', 'company-phone' ) }
					tagName="p"
					value={ company_phone }
					onChange={ ( nextValue ) => updateMeta("company_phone", nextValue) }
				/>
			</address>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'company-phone' ) }>
					<PanelRow>
						<ToggleControl
							label={ __( 'Show SVG Icon', 'company-phone' ) }
							checked={ svgIcon }
							onChange={ ( value ) =>
								setAttributes( { svgIcon: value } )
							}
							help={ __( 'Display an SVG icon next to the phone.', 'company-phone' ) }
						/>
					</PanelRow>
				</PanelBody>
			</InspectorControls>
		</>
	);
}