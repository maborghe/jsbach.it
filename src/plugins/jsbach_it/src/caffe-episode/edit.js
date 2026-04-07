import { useBlockProps } from '@wordpress/block-editor';

export default function Edit( { attributes } ) {
    const { number, title, subtitle, guest, conducono, imageUrl, youtubeUrl } = attributes;

    return (
        <div { ...useBlockProps( { className: 'caffe-episode-card' } ) }>
            { imageUrl && (
                <div className="caffe-episode-thumbnail">
                    <img src={ imageUrl } alt={ title } />
                    { youtubeUrl && (
                        <span className="caffe-episode-play-hint">▶ YouTube</span>
                    ) }
                </div>
            ) }
            { ! imageUrl && (
                <div className="caffe-episode-thumbnail caffe-episode-thumbnail--empty">
                    { number > 0 ? `Ep. ${ number }` : 'Episode' }
                </div>
            ) }
            <div className="caffe-episode-info">
                <h3 className="caffe-episode-title">{ title || 'Episode title' }</h3>
                { subtitle && <p className="caffe-episode-subtitle">{ subtitle }</p> }
                { guest && <p className="caffe-episode-guest">{ guest }</p> }
                { conducono && <p className="caffe-episode-conducono">{ conducono }</p> }
            </div>
        </div>
    );
}
