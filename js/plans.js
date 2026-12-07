
document.querySelectorAll('.plans-photo-toggle').forEach((button) => {

    button.addEventListener('click', () => {

        const photosId = button.getAttribute('aria-controls');
        const photos = document.getElementById(photosId);

        if (!photos) return;

        const isOpen = !photos.hidden;

        photos.hidden = isOpen;

        button.setAttribute('aria-expanded', String(!isOpen));

        button.textContent = isOpen ? '写真を見る' : '写真を閉じる';

    });

});
