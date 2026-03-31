export default class VideoPosterTool {
    static get toolbox() {
        return {
            title: 'Video with poster',
            icon: '<svg viewBox="0 0 24 24" width="18" height="18"><path d="M10 16.5l6-4.5-6-4.5v9zM21 19V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14h18z" fill="currentColor"/></svg>'
        };
    }

    constructor({data, config}) {
        this.data = data || {};
        this.config = config || {};

        this.uploadVideoUrl = config.uploadVideoUrl || '/api/upload-video';
        this.uploadImageUrl = config.uploadImageUrl || '/api/upload-video';
        this.getUrlsUrl = config.getUrlsUrl || '/api/file-urls';
        this.deleteUrl = config.deleteUrl || '/api/delete-file/';
        this.additionalRequestData = config.additionalRequestData || {};
    }

    render() {
        this.wrapper = document.createElement('div');
        this.wrapper.classList.add('video-poster-tool');

        this.videoInput = this.createFileInput('video/mp4');
        this.posterInput = this.createFileInput('image/*');

        this.videoPreview = document.createElement('video');
        this.videoPreview.controls = true;

        this.posterPreview = document.createElement('img');

        const videoBlock = this.createInputBlock('Видео (mp4)', this.videoInput, this.videoPreview);
        const posterBlock = this.createInputBlock('Постер (изображение)', this.posterInput, this.posterPreview);

        this.videoInput.addEventListener('change', (e) => this.handleUpload(e, 'video'));
        this.posterInput.addEventListener('change', (e) => this.handleUpload(e, 'poster'));

        this.wrapper.append(videoBlock, posterBlock);
        this.loadPreview(); // async

        return this.wrapper;
    }

    createInputBlock(labelText, inputEl, previewEl) {
        const block = document.createElement('div');
        block.classList.add('input-block');

        const label = document.createElement('label');
        label.textContent = labelText;
        label.style.fontWeight = '500';

        block.append(label, inputEl, previewEl);
        return block;
    }

    createFileInput(accept) {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = accept;
        return input;
    }

    createLabelledBlock(label, input, preview) {
        const container = document.createElement('div');
        container.style.display = 'flex';
        container.style.flexDirection = 'column';
        container.style.gap = '4px';

        const labelEl = document.createElement('label');
        labelEl.textContent = label;

        container.append(labelEl, input, preview);
        return container;
    }

    async loadPreview() {
        const ids = [this.data.videoId, this.data.posterId].filter(Boolean);
        if (!ids.length) return;

        const res = await this.fetchFileUrls(ids);
        const map = new Map(res.files.map(file => [file.id, file.url]));
        console.log(map)
        if (this.data.videoId && map.has(this.data.videoId)) {
            this.videoPreview.src = map.get(this.data.videoId);
        }

        if (this.data.posterId && map.has(this.data.posterId)) {
            this.posterPreview.src = map.get(this.data.posterId);
        }
    }

    _isVideo(type) {
        return type === 'video'
    }
    async handleUpload(event, type) {
        const file = event.target.files[0];
        if (!file) return;

        if (this.data[`${type}Id`]) {
            await this.deleteFile(this.data[`${type}Id`]);
        }

        const formData = new FormData();
        formData.append(this._isVideo(type) ? 'file': 'image', file);
        for (const key in this.additionalRequestData) {
            formData.append(key, this.additionalRequestData[key]);
        }

        const res = await fetch(this._isVideo(type) ? this.uploadVideoUrl : this.uploadImageUrl, {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        });

        const uploaded = await res.json();
        const fileId = uploaded.file.id;
        const fileUrl = uploaded.file.url;

        this.data[`${type}Id`] = fileId;

        if (type === 'video') {
            this.videoPreview.src = fileUrl;
        } else {
            this.posterPreview.src = fileUrl;
        }
    }

    async fetchFileUrls(ids) {
        const body = {
            images_id: ids,
            ...this.additionalRequestData
        };

        const res = await fetch(this.getUrlsUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(body)
        });

        return await res.json();
    }

    async deleteFile(id) {
        const body = {
            id,
            ...this.additionalRequestData
        };

        await fetch(this.deleteUrl, {
            method: 'DELETE',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(body)
        });
    }

    save() {
        return {
            videoId: this.data.videoId || null,
            posterId: this.data.posterId || null
        };
    }

    validate(data) {
        return !!data.videoId;
    }
}
