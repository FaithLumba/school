document.addEventListener('DOMContentLoaded', () => {
    const gallery = document.querySelector('.js-lightbox');

    if (gallery) {
        lightGallery(gallery, {
            selector: 'a',
            plugins: [lgThumbnail],
            thumbnail: true,
        });
    }
});