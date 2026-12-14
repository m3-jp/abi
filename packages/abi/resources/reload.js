(() => {
    const { revision, endpoint, port, transport } = document.currentScript.dataset;
    const url = new URL(endpoint, location.href);
    if (transport === 'polling') {
        async function check() {
            try {
                const response = await fetch(url, { cache: 'no-store' });
                if (response.ok && (await response.text()) !== revision) {
                    location.reload();
                    return;
                }
            } catch {
                // Retry when the server becomes available.
            }
            setTimeout(check, 1000);
        }

        setTimeout(check, 1000);
        return;
    }

    if (port) {
        url.port = port;
    }

    const stream = new EventSource(url);
    stream.addEventListener('revision', (event) => {
        if (event.data !== revision) {
            stream.close();
            location.reload();
        }
    });
})();
