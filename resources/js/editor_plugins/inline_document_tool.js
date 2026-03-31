export default class InlineDocumentTool {
    static get isInline() {
        return true;
    }

    static get title() {
        return 'Добавить документ';
    }

    constructor({ api, config }) {
        this.api = api;
        this.config = config;
        this._ranges = null;

        this.isTest = config.isTest;
        this.testUser = config.testUser;
        this.testPass = config.testPass;
    }

    render() {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.classList.add('document-tool-btn');
        btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M13 4.57a.5.5 0 0 0-.024-.235l-.013-.063a1.5 1.5 0 0 0-.18-.434c-.092-.15-.222-.28-.482-.54L9.711.707c-.259-.26-.389-.39-.54-.483a1.5 1.5 0 0 0-.496-.193a.5.5 0 0 0-.235-.024C8.329.004 8.194.004 8.015.004h-3.21c-1.68 0-2.52 0-3.16.327a3.02 3.02 0 0 0-1.31 1.31C.008 2.283.008 3.12.008 4.8v6.4c0 1.68 0 2.52.327 3.16a3.02 3.02 0 0 0 1.31 1.31c.642.327 1.48.327 3.16.327h1.2v-1h-1.2c-.857 0-1.44-.001-1.89-.038c-.438-.036-.663-.101-.82-.18a2 2 0 0 1-.873-.874c-.08-.156-.145-.381-.18-.819c-.037-.45-.038-1.03-.038-1.89v-6.4c0-.857 0-1.44.038-1.89c.035-.438.1-.663.18-.819c.192-.376.498-.682.874-.874c.156-.08.38-.145.819-.18c.45-.037 1.03-.038 1.89-.038h3.2v3.5a.5.5 0 0 0 .484.5h4.52V4.99c0-.178 0-.313-.005-.425zM9 1.41L11.59 4H9z" clip-rule="evenodd"/><path fill="currentColor" d="M11.5 7a.5.5 0 0 1 .5.5V11h3.5a.5.5 0 0 1 0 1H12v3.5a.5.5 0 0 1-1 0V12H7.5a.5.5 0 0 1 0-1H11V7.5a.5.5 0 0 1 .5-.5"/></svg>`;

        const tooltip = document.createElement('span');
        tooltip.classList.add('document-tool-tooltip');
        tooltip.textContent = 'Добавить документ';
        btn.appendChild(tooltip);

        btn.addEventListener('click', () => setTimeout(() => this.onButtonClick(), 100));

        return btn;
    }

    async onButtonClick() {
        const selection = window.getSelection();
        const range = selection.getRangeAt(0);

        if (!this._ranges) return;

        const selectedText = this._ranges;

        const baseUrl = window.location.protocol + '//' + window.location.host;

        try {
            const apiUrl = `${baseUrl}/api/v1/documents/${selectedText.trim()}`;

            const headers = {
                'Accept': 'application/json',
            };

            if (this.isTest) {
                const credentials = btoa(`${this.testUser}:${this.testPass}`);
                headers['Authorization'] = `Basic ${credentials}`;
            }

            const response = await fetch(apiUrl, { headers });

            if (!response.ok) throw new Error('Network response was not ok');

            const { data } = await response.json();

            if (data && data.attachment && data.attachment.length > 0) {
                range.deleteContents();

                const attachment = data.attachment[0];
                const originalName = attachment.original_name;

                let documentUrl;
                if (originalName) {
                    documentUrl = `/documents/${encodeURIComponent(originalName)}`;
                } else {
                    documentUrl = attachment.url;
                }

                const el = document.createElement('a');
                el.setAttribute('href', documentUrl);
                el.setAttribute('target', '_blank');
                el.rel = 'noopener noreferrer';

                const fileSize = attachment.human_size || attachment.size;
                el.setAttribute('data-after', `${fileSize}`);

                el.innerText = data.title;
                el.classList.add('custom-link-pdf')
                range.insertNode(el);

                selection.removeAllRanges();
            } else {
                console.warn('Данные или вложение отсутствуют');
            }
        } catch (err) {
            alert("Не удалось добавить документ")
            console.error('Ошибка при выполнении запроса:', err);
        }
    }

    checkState(selection) {
        this._ranges = selection.anchorNode.data
    }
}
