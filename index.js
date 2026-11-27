(async () => {
    const scriptTag =
        document.currentScript ||
        document.querySelector('script[data-auto-play]');
    const autoPlay = JSON.parse(scriptTag?.dataset.autoPlay);

    if (!autoPlay) return;
    const formData = new FormData();
    formData.append('next', true);

    await wait(1000);

    await fetch(window.location.href, {
        method: 'POST',
        body: formData,
    });

    window.location.reload();
})();

function wait(ms) {
    return new Promise((resolve) => {
        setTimeout(() => resolve(), ms);
    });
}
