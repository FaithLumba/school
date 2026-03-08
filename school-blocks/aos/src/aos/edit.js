/**
* Imports.
*/
import { __ } from '@wordpress/i18n';
import { InnerBlocks, InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';

/**
* Export.
*/
export default function Edit( { attributes, setAttributes } ) {
    const { animation } = attributes;

    const blockProps = useBlockProps( {
        'data-aos': animation,

    } );
    
    return (
        <>
            <InspectorControls>
                <PanelBody title={ __( 'Animation Settings', 'aos' ) }>
                        <SelectControl
                            label={ __( 'Animation Type', 'aos' ) }
                            value={ animation }
							options= { [
								{ label: __( 'Fade Up', 'aos' ), value: 'fade-up' },
								{ label: __( 'Fade Down', 'aos' ), value: 'fade-down' },
								{ label: __( 'Fade Left', 'aos' ), value: 'fade-left' },
								{ label: __( 'Fade Right', 'aos' ), value: 'fade-right' },

							]}
							  onChange={ ( value ) => setAttributes( { animation: value } ) }
                          
                      
                         
                        />
                   
                </PanelBody>
            </InspectorControls>
            <div { ...blockProps }>
				<InnerBlocks />
			</div>
			</>
			);
		}