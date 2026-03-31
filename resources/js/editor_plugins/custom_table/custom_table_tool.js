import {TableConstructor} from "./table_constructor";

/**
 *
 *  @typedef {object} TableData
 *  @property {string[][]} content
 */
export default class CustomTableTool {
    /**
     * @returns {boolean}
     */
    static get isReadOnlySupported() {
        return true
    }

    /**
     * @returns {boolean}
     * @public
     */
    static get enableLineBreaks() {
        return true
    }

    /**
     * Sanitizer rules
     */
    static get sanitize() {
        return {
            br: true,
            mark: true,
            content: {
                a: true,
                b: true,
                div: true,
                i: true,
                span: true,
                svg: true,
                br: true,
                ol: true,
                ul: true,
            }
        }
    }

    /**
     * @returns {{icon: string, title: string}}
     */
    static get toolbox() {
        return {
            icon: `<svg width="18" height="14">
                <path d="M2.833 8v1.95a1.7 1.7 0 0 0 1.7 1.7h3.45V8h-5.15zm0-2h5.15V2.35h-3.45a1.7 1.7 0 0 0-1.7 1.7V6zm12.3 2h-5.15v3.65h3.45a1.7 1.7 0 0 0 1.7-1.7V8zm0-2V4.05a1.7 1.7 0 0 0-1.7-1.7h-3.45V6h5.15zM4.533.1h8.9a3.95 3.95 0 0 1 3.95 3.95v5.9a3.95 3.95 0 0 1-3.95 3.95h-8.9a3.95 3.95 0 0 1-3.95-3.95v-5.9A3.95 3.95 0 0 1 4.533.1z"/>
                </svg>`,
            title: "Таблица",
        }
    }

    /**
     * Render plugin`s main Element and fill it with saved data
     *
     * @param {TableData} data
     * @param {object} config
     * @param {object} api
     * @param {boolean} readOnly
     */
    constructor({data, config, api, readOnly}) {
        this.api = api
        this.readOnly = readOnly

        this._tableConstructor = new TableConstructor(data, config, api, readOnly)

        this._CSS = {
            input: "tc-table__inp",
            settingsButton: this.api.styles.settingsButton,
            settingsButtonActive: this.api.styles.settingsButtonActive,
        }

        this.borderActive = data.settings?.withBorder

        this.data = data || {};
    }

    /**
     * Return Tool's view
     *
     * @returns {HTMLDivElement}
     * @public
     */
    render() {
        const element = this._tableConstructor.htmlElement;

        const tableContainer = element.querySelector('.table');
        if (tableContainer && this.data.tableType) {
            tableContainer.className = 'table ' + this.data.tableType.typeClassName;
        }

        return element;
    }

    /**
     * Extract Tool's data from the view
     *
     * @param {HTMLElement} toolsContent - Tool HTML element
     *
     * @returns {TableData} - saved data
     */
    save(toolsContent) {
        const table = toolsContent.querySelector("table");
        const colgroup = [];
        const rows = [];

        for (let i = 0; i < table.rows.length; i++) {
            const row = table.rows[i];
            const rowData = [];

            for (let j = 0; j < row.cells.length; j++) {
                const cell = row.cells[j];
                const inputField = cell.querySelector("." + this._CSS.input);

                const data = {
                    content: inputField.innerHTML,
                    colspan: cell.colSpan,
                    rowspan: cell.rowSpan,
                    display: cell.style.display === "none" ? false : true,
                    bgColor: cell.style.backgroundColor,
                    isHeader: cell.tagName === "TH",
                    textAlign: inputField.style.textAlign || 'left'
                };

                rowData.push(data);
            }

            rows.push(rowData);
        }

        table.querySelectorAll("col").forEach((col) => {
            colgroup.push({
                span: col.span,
                width: col.style.width,
            });
        });

        return {
            rows,
            colgroup,
        };
    }

    /**
     * @private
     * @param {HTMLElement} input - input field
     * @returns {boolean}
     */
    _isEmpty(input) {
        return !input.textContent.trim()
    }

    toggleBorder = () => {
        this.borderActive = !this.borderActive
        this.toggleBorderButton.classList.toggle(this._CSS.settingsButtonActive, this.borderActive)
        this._tableConstructor._table._element.classList.toggle(
            this._tableConstructor._CSS.withBorder,
            this.borderActive
        )
    }

    /**
     * Create Block's settings block
     *
     * @returns {HTMLElement}
     */
    renderSettings() {
        const holder = document.createElement("DIV")

        /** Add border toggle */
        const toggleBorderButton = document.createElement("SPAN")

        toggleBorderButton.classList.add(this._CSS.settingsButton)

        /**
         * Highlight current level button
         */
        if (this.borderActive) {
            toggleBorderButton.classList.add(this._CSS.settingsButtonActive)
        }

        /**
         * Add SVG icon
         */
        // Создаем SVG через DOM API вместо innerHTML для безопасности CSP
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('width', '18');
        svg.setAttribute('height', '18');
        svg.setAttribute('viewBox', '0 0 18 18');
        svg.setAttribute('fill', 'none');
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('fill-rule', 'evenodd');
        path.setAttribute('clip-rule', 'evenodd');
        path.setAttribute('d', 'M0 2V8V10V16V18H2H8H10H16H18V16V10V8V2V0H16H10H8H2H0V2ZM8 2L2 2V8H8L8 2ZM8 10H2V16H8L8 10ZM10 16V10H16V16H10ZM10 8V2L16 2V8H10Z');
        svg.appendChild(path);
        toggleBorderButton.appendChild(svg);

        /**
         * Save level to its button
         */
        toggleBorderButton.dataset.active = this.borderActive

        /**
         * Set up click handler
         */
        toggleBorderButton.addEventListener("click", () => {
            this.toggleBorder()
        })

        /**
         * Append settings button to holder
         */
        // holder.appendChild(toggleBorderButton);

        /**
         * Save settings buttons
         */
        this.toggleBorderButton = toggleBorderButton

        return holder
    }
}
