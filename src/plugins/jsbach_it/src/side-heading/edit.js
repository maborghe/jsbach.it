import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const { title, level } = attributes;

	const TagName = level || 'h2';

	return (
		<>
			<InspectorControls>
				<PanelBody title="Side Heading Settings">
					<SelectControl
						label="Heading Level"
						value={ level }
						options={ [
							{ label: 'H2', value: 'h2' },
							{ label: 'H3', value: 'h3' },
							{ label: 'H4', value: 'h4' },
						] }
						onChange={ ( val ) => setAttributes( { level: val } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<TextControl
					label="Side heading text"
					value={ title }
					onChange={ ( val ) => setAttributes( { title: val } ) }
					placeholder="SECTION TITLE"
				/>
				<TagName className="jsbach-side-heading">
					{ title || 'SECTION TITLE' }
				</TagName>
			</div>
		</>
	);
}
