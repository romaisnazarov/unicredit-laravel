export default class ResponsiveImageTool {
    static get toolbox() {
        return {
            title: 'Responsive Image',
            icon: '<svg viewBox="0 0 24 24" width="18" height="18"><path d="M21 19V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14m18 0H3m18 0-5.586-5.586a1 1 0 0 0-1.414 0L9 19m12 0-2.586-2.586a1 1 0 0 0-1.414 0L15 19" fill="none" stroke="currentColor" stroke-width="2"/></svg>'
        };
    }

    constructor({data, api, config}) {
        this.api = api;
        this.config = config || {};
        this.data = {
            images: Array.isArray(data?.images) ? data.images : [],
            width: data?.width || '',
            height: data?.height || ''
        };

        this.wrapper = undefined;
        this.sourcesContainer = undefined;

        this.uploadUrl = config.uploadUrl || '/api/upload-image';
        this.getUrlsUrl = config.getUrlsUrl || '/api/image-urls';
        this.deleteUrl = config.deleteUrl || '/api/delete-image/';
        this.additionalRequestData = config.additionalRequestData || {}

        this.groupOptions = new Map(config.groupOptions || [
            ['media_720', 'Маленький экран'],
            ['media_1080', 'Средний экран'],
            ['media_1440', 'Большой экран']
        ]);
    }

    render() {
        this.wrapper = this.createElement('div', 'responsive-image-tool');

        this.applySizes();

        this.preRender();
        this.renderSettingsButton();

        return this.wrapper;
    }

    renderSettingsButton() {
        this.settingsButton = this.createElement('button', 'image-settings-button');
        this.settingsButton.innerHTML = `
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1Z"/>
      </svg>
      Настройки размера
    `;
        this.settingsButton.type = 'button';

        this.settingsButton.addEventListener('click', () => {
            this.toggleSettingsPanel();
        });

        this.wrapper.appendChild(this.settingsButton);
    }

    toggleSettingsPanel() {
        if (this.settingsPanel) {
            this.settingsPanel.remove();
            this.settingsPanel = undefined;
            return;
        }

        this.settingsPanel = this.createElement('div', 'image-settings-panel');

        const title = this.createElement('div', 'settings-title');
        title.textContent = 'Настройки размера изображения';

        const widthGroup = this.createElement('div', 'input-group');
        const widthLabel = this.createElement('label', 'input-label');
        widthLabel.textContent = 'Ширина:';
        widthLabel.htmlFor = 'image-width';

        const widthInput = this.createElement('input', 'size-input');
        widthInput.id = 'image-width';
        widthInput.type = 'text';
        widthInput.placeholder = '100%, 200px, auto...';
        widthInput.value = this.data.width || '';
        widthInput.addEventListener('input', (e) => {
            this.data.width = e.target.value;
            this.applySizes();
        });

        // const heightGroup = this.createElement('div', 'input-group');
        // const heightLabel = this.createElement('label', 'input-label');
        // heightLabel.textContent = 'Высота:';
        // heightLabel.htmlFor = 'image-height';
        //
        // const heightInput = this.createElement('input', 'size-input');
        // heightInput.id = 'image-height';
        // heightInput.type = 'text';
        // heightInput.placeholder = '100%, 200px, auto...';
        // heightInput.value = this.data.height || '';
        // heightInput.addEventListener('input', (e) => {
        //     this.data.height = e.target.value;
        //     this.applySizes();
        // });

        const resetButton = this.createElement('button', 'reset-button');
        resetButton.textContent = 'Сбросить размеры';
        resetButton.type = 'button';
        resetButton.addEventListener('click', () => {
            widthInput.value = '';
            // heightInput.value = '';
            this.data.width = '';
            this.data.height = '';
            this.applySizes();
        });

        widthGroup.appendChild(widthLabel);
        widthGroup.appendChild(widthInput);
        // heightGroup.appendChild(heightLabel);
        // heightGroup.appendChild(heightInput);

        this.settingsPanel.appendChild(title);
        this.settingsPanel.appendChild(widthGroup);
        // this.settingsPanel.appendChild(heightGroup);
        this.settingsPanel.appendChild(resetButton);

        this.settingsButton.after(this.settingsPanel);
    }

    applySizes() {
        if (this.data.width) {
            this.wrapper.style.width = this.data.width;
        } else {
            this.wrapper.style.width = '';
        }

        if (this.data.height) {
            this.wrapper.style.height = this.data.height;
        } else {
            this.wrapper.style.height = '';
        }
    }

    async preRender() {
        this.sourcesContainer = this.createElement('div', 'sources-container');

        const allIds = this.data.images.map(img => img.id).filter(Boolean);
        const {files = []} = allIds.length ? await this.fetchImageUrls(allIds) : {};

        this.data.images.forEach((imgData, index) => {
            const match = files.find(u => u.id === imgData.id);
            this.renderImageBlock(imgData, index, match?.url);
        });

        const addBtn = this.createButton('+ Добавить картинку', () => {
            const newData = {id: null, group: null};
            this.data.images.push(newData);
            const lastIndex = this.data.images.length - 1;
            this.renderImageBlock(newData, lastIndex);
        });

        this.wrapper.append(this.sourcesContainer, addBtn);
    }

    renderImageBlock(imgData, index, url = '') {
        const container = this.createElement('div', 'draggable-image', {
            display: 'flex',
            alignItems: 'center',
            flexDirection: 'column',
            justifyContent: 'space-between',
            rowGap: '8px'
        });
        container.draggable = true;
        container.dataset.index = index;

        const fileInput = this.createFileInput();
        const groupSelect = this.createGroupSelect(imgData, url);
        const preview = this.createPreview(url);
        const deleteBtn = this.createButton('Удалить', async () => {
            if (imgData.id) await this.deleteImage(imgData.id);
            delete this.data.images[index]
            this.sourcesContainer.removeChild(container);
        });

        this.bindFileUpload(fileInput, preview, imgData, groupSelect);

        //this.enableDrag(container);

        if (!url) container.append(fileInput);
        container.append(groupSelect, preview, deleteBtn);
        this.sourcesContainer.appendChild(container);
    }

    createGroupSelect(imgData, url) {
        const select = document.createElement('select');
        const availableGroups = new Map(this.groupOptions);

        this.data.images.forEach(image => {
            availableGroups.delete(image.group);
        });

        const groupsToShow = url ? new Map([[imgData.group, this.groupOptions.get(imgData.group)]]) : availableGroups;

        groupsToShow.forEach((label, value) => {
            const option = new Option(label, value, false, imgData.group === value);
            select.appendChild(option);
        });

        select.disabled = !!url;
        select.addEventListener('change', e => {
            imgData.group = e.target.value;
        });

        return select;
    }

    createFileInput() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        return input;
    }

    createPreview(url) {
        const img = document.createElement('img');
        img.src = url;
        img.style.maxWidth = '120px';
        return img;
    }

    createButton(text, onClick) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = text;
        btn.addEventListener('click', onClick);
        return btn;
    }

    createElement(tag, className, styles = {}) {
        const el = document.createElement(tag);
        if (className) el.classList.add(className);
        Object.assign(el.style, styles);
        return el;
    }

    bindFileUpload(input, preview, imgData, groupSelect) {
        input.addEventListener('change', async (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const upload = await this.uploadImage(file, groupSelect.value);
            if (imgData.id) await this.deleteImage(imgData.id);

            imgData.id = upload.file.id;
            imgData.group = groupSelect.value;

            if (upload.file.url) {
                preview.src = upload.file.url;
            }
        });
    }

    enableDrag(container) {
        container.addEventListener('dragstart', (e) => {
            container.classList.add('dragging');
            e.dataTransfer.setData('text/plain', container.dataset.index);
        });

        container.addEventListener('dragend', () => {
            container.classList.remove('dragging');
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
            headers: {'Content-Type': 'application/json'},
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
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(body)
        });
    }

    save() {
        this.data.images = Array.from(this.sourcesContainer.children).map(container => {
            const idx = parseInt(container.dataset.index);
            return this.data.images[idx];
        });

        return {
            images: this.data.images,
            width: this.data.width,
            height: this.data.height
        };
    }

    validate(data) {
        return data.images.length > 0;
    }
}
