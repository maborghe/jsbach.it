import { useBlockProps } from '@wordpress/block-editor';

export default function Save({ attributes }) {
    const { heading, content } = attributes;

    return (
        <section {...useBlockProps.save()}>
            <h2>{heading}</h2>
            <p>{content}</p>
        </section>
    );
}