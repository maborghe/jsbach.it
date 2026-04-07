import { registerBlockType } from '@wordpress/blocks';

registerBlockType('jsbach_it/titled-paragraph', {
    title: 'Titled Paragraph',
    category: 'widgets',
    edit: () => 'Editor works',
    save: () => 'Frontend works',
});