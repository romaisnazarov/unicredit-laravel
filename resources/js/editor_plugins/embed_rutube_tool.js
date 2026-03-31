
export default class EmbedRutubeTool {
    static get toolbox() {
        return {
            title: 'Rutube',
            icon: '📺',
        };
    }

    constructor({ data }) {
        this.data = data || {};
        this.wrapper = null;
    }

    render() {
        this.wrapper = document.createElement('div');
        this.wrapper.classList.add('rutube-video-block');

        if (this.data.url) {
            this._createIframe(this.data.url);
        } else {
            this._createInput();
        }

        return this.wrapper;
    }

    save() {
        return { url: this.data.url, class: 'rutube-video-block' };
    }

    _isRutubeUrl(url) {
        return /rutube\.ru\/(?:video|play\/embed)\/([a-zA-Z0-9-]+)/.test(url);
    }

    _getEmbedUrl(url) {
        const match = url.match(/rutube\.ru\/(?:video|play\/embed)\/([a-zA-Z0-9-]+)/);
        if (!match) return null;
        const videoId = match[1];
        return `https://rutube.ru/play/embed/${videoId}`;
    }

    _createIframe(embedUrl) {
        const iframe = document.createElement('iframe');
        iframe.width = '640';
        iframe.height = '360';
        iframe.frameBorder = '0';
        iframe.allowFullscreen = true;
        iframe.src = embedUrl;

        this.wrapper.appendChild(iframe);
    }

    _createInput() {
        const input = document.createElement('input');
        input.type = 'text';
        input.placeholder = 'Вставьте ссылку на RuTube видео...';
        input.setAttribute('contenteditable', 'false');
        input.classList.add('cdx-input');

        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text');

            if (this._isRutubeUrl(text)) {
                this.data.url = this._getEmbedUrl(text);
                this.wrapper.innerHTML = '';
                this._createIframe(this.data.url);
            } else {
                alert('Неправильная ссылка на RuTube видео');
            }
        });

        this.wrapper.appendChild(input);
    }
}
