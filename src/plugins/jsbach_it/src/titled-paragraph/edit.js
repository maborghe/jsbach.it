import { TextControl } from '@wordpress/components';
import { useBlockProps } from '@wordpress/block-editor';

export default function Edit({ attributes, setAttributes }) {
    const { heading, content } = attributes;

    return (
        <div {...useBlockProps()}>
            <TextControl
                label="Heading"
                value={heading}
                onChange={(value) => setAttributes({ heading: value })}
            />
            <TextControl
                label="Content"
                value={content}
                onChange={(value) => setAttributes({ content: value })}
            />
        </div>
    );
}