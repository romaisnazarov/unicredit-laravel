export default class ResponsiveGalleryTool {
    static get toolbox() {
        return {
            title: 'Responsive Gallery',
            icon: '<svg viewBox="0 0 24 24" width="18" height="18"><path d="M4 4h16v16H4zM8 8h8v8H8z" fill="none" stroke="currentColor" stroke-width="2"/></svg>'
        };
    }

    constructor({ data, api, config }) {
        this.api = api;
        this.config = config || {};
        this.data = {
            images: Array.isArray(data?.images) ? data.images : []
        };

        this.wrapper = undefined;
        this.sourcesContainer = undefined;

        this.uploadUrl = config.uploadUrl || '/api/upload-image';
        this.getUrlsUrl = config.getUrlsUrl || '/api/image-urls';
        this.deleteUrl = config.deleteUrl || '/api/delete-image/';
        this.additionalRequestData = config.additionalRequestData || {};

        this.groupOptions = new Map(config.groupOptions || [
            ['media_720', 'Маленький экран'],
            ['media_1080', 'Средний экран'],
            ['media_1440', 'Большой экран']
        ]);
    }

    render() {
        this.wrapper = this.createElement('div', 'responsive-gallery-tool');
        this.preRender();
        return this.wrapper;
    }

    async preRender() {
        this.sourcesContainer = this.createElement('div', 'sources-container');
        this.sourcesContainer.classList.add('sources-container-column')
        const allIds = this.data.images.flatMap(set => Object.values(set).map(g => g.id)).filter(Boolean);
        const { files = [] } = allIds.length ? await this.fetchImageUrls(allIds) : {};

        this.data.images.forEach(set => {
            for (let group in set) {
                const img = files.find(f => f.id === set[group]?.id);
                if (img) set[group].url = img.url;
            }
        });

        this.data.images.forEach((set, index) => {
            this.renderImageBlockSet(set, index);
        });

        const addBtn = this.createButton('+ Добавить картинку', () => {
            const imageSet = {};
            this.data.images.push(imageSet);
            this.renderImageBlockSet(imageSet, this.data.images.length - 1);
        });

        this.wrapper.append(this.sourcesContainer, addBtn);
    }

    renderImageBlockSet(imageData, index) {
        const container = this.createElement('div', 'responsive-image-set', {
            display: 'flex',
            flexDirection: 'column',
            gap: '10px',
            border: '1px solid #ddd',
            padding: '10px',
            borderRadius: '6px',
            marginBottom: '10px',
            backgroundColor: '#f9f9f9',
        });

        container.dataset.index = index;
        container.draggable = true;
        this.enableDrag(container);

        for (let [group, label] of this.groupOptions.entries()) {
            const preview = this.createPreview(imageData[group]?.url || '');
            const fileInput = this.createFileInput();
            this.bindFileUpload(fileInput, preview, imageData, group);

            const groupLabel = document.createElement('label');
            groupLabel.textContent = label;

            const groupContainer = this.createElement('div', 'group-upload', {
                display: 'flex',
                alignItems: 'center',
                gap: '8px'
            });

            groupContainer.append(groupLabel, fileInput, preview);
            container.append(groupContainer);
        }

        const deleteBtn = this.createButton('Удалить картинку', () => {
            Object.values(imageData).forEach(img => {
                if (img?.id) this.deleteImage(img.id);
            });
            delete this.data.images[index];
            this.sourcesContainer.removeChild(container);
        });

        container.appendChild(deleteBtn);
        this.sourcesContainer.appendChild(container);
    }

    createFileInput() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        return input;
    }

    createPreview(url) {
        const img = document.createElement('img');
        img.src = url || '';
        img.style.maxWidth = '120px';
        img.style.maxHeight = '80px';
        img.style.objectFit = 'contain';
        return img;
    }

    createButton(text, onClick) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = text;
        btn.style.marginTop = '8px';
        btn.addEventListener('click', onClick);
        return btn;
    }

    createElement(tag, className, styles = {}) {
        const el = document.createElement(tag);
        if (className) el.classList.add(className);
        Object.assign(el.style, styles);
        return el;
    }

    bindFileUpload(input, preview, imageData, group) {
        input.addEventListener('change', async (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const upload = await this.uploadImage(file, group);

            if (imageData[group]?.id) {
                await this.deleteImage(imageData[group].id);
            }

            imageData[group] = {
                id: upload.file.id,
                url: upload.file.url
            };

            preview.src = upload.file.url;
        });
    }

    enableDrag(container) {
        container.addEventListener('dragstart', (e) => {
            container.classList.add('dragging');
            e.dataTransfer.setData('text/plain', container.dataset.index);
        });

        container.addEventListener('dragend', () => {
            container.classList.remove('dragging');
            this.reorderData();
        });

        container.addEventListener('dragover', (e) => {
            e.preventDefault();
            const draggingEl = this.sourcesContainer.querySelector('.dragging');
            const afterEl = [...this.sourcesContainer.children].find(el => {
                const box = el.getBoundingClientRect();
                return e.clientY < box.top + box.height / 2;
            });

            if (afterEl && afterEl !== draggingEl) {
                this.sourcesContainer.insertBefore(draggingEl, afterEl);
            } else {
                this.sourcesContainer.appendChild(draggingEl);
            }
        });
    }

    reorderData() {
        const newData = [];
        const children = Array.from(this.sourcesContainer.children);
        children.forEach(child => {
            const index = child.dataset.index;
            if (this.data.images[index]) newData.push(this.data.images[index]);
        });
        this.data.images = newData;
    }

    async uploadImage(file, group) {
        const form = new FormData();
        form.append('image', file);
        form.append('group', group);

        for (const key in this.additionalRequestData) {
            form.append(key, this.additionalRequestData[key]);
        }

        const res = await fetch(this.uploadUrl, {
            method: 'POST',
            body: form,
        });

        return await res.json();
    }

    async fetchImageUrls(ids) {
        const body = {
            images_id: ids,
            ...this.additionalRequestData
        };

        const res = await fetch(this.getUrlsUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });

        return await res.json();
    }

    async deleteImage(id) {
        const body = {
            id,
            ...this.additionalRequestData
        };

        await fetch(this.deleteUrl, {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });
    }

    save() {
        const reordered = Array.from(this.sourcesContainer.children).map(container => {
            const index = container.dataset.index;
            return this.data.images[index];
        });

        return {
            images: reordered
        };
    }

    validate(data) {
        return data.images.length > 0;
    }
}
