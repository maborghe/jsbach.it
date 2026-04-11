import { useBlockProps } from '@wordpress/block-editor';

export default function Edit() {
	return (
		<div { ...useBlockProps() } style={ { padding: '0.5rem', background: '#111', color: '#fff', fontStyle: 'italic' } }>
			<em>[ Site Navigation — rendered server-side ]</em>
		</div>
	);
}
