export default class EmbedVkTool {
    static get toolbox() {
        return {
            title: 'VK видео',
            icon: '🎬',
        };
    }

    constructor({ data }) {
        this.data = data || {};
        this.wrapper = null;
    }

    render() {
        this.wrapper = document.createElement('div');
        this.wrapper.classList.add('vk-video-block');

        if (this.data.url) {
            this._createIframe(this.data.url);
        } else {
            this._createInput();
        }

        return this.wrapper;
    }

    save() {
        return { url: this.data.url, class: 'vk-video-block' };
    }

    _isVkVideoUrl(url) {
        return /(?:vk\.com|vkvideo\.ru)\/video-?\d+_\d+/.test(url);
    }

    _getEmbedUrl(url) {
        const match = url.match(/video(-?\d+)_(\d+)/);
        if (!match) return null;

        const [_, ownerId, videoId] = match;
        return `https://vk.com/video_ext.php?oid=${ownerId}&id=${videoId}&hd=2`;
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
        input.placeholder = 'Вставьте ссылку на VK видео...';
        input.setAttribute('contenteditable', 'false');
        input.classList.add('cdx-input');

        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text');

            if (this._isVkVideoUrl(text)) {
                this.data.url = this._getEmbedUrl(text);
                this.wrapper.innerHTML = '';
                this._createIframe(this.data.url);
            } else {
                alert('Неправильная ссылка на VK видео');
            }
        });

        this.wrapper.appendChild(input);
    }
}
