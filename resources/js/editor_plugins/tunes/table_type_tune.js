export default class TableTypeTune {
    constructor({ api, data, config, block }) {
        this.api = api;

        this.tableTypes = [
            {
                label: 'С границами',
                typeClassName: 'table',
                icon: this._iconWithBorder()
            },
            {
                label: 'Без границ',
                typeClassName: 'table table_no-column-line',
                icon: this._iconWithoutBorder()
            }
        ];

        this.data = {
            typeClassName: data?.tableType?.typeClassName
                || data?.typeClassName
                || this.tableTypes[0].typeClassName,
        };

        this.config = config || {};
        this.block = block;
        this.wrapper = null;
    }

    static get isTune() {
        return true;
    }

    static get isInternal() {
        return false;
    }

    wrap(blockContent) {
        const tableContainer = blockContent.querySelector('.table');
        if (tableContainer) {
            this.tableTypes.forEach(type => {
                tableContainer.classList.remove(...type.typeClassName.split(' '));
            });
            this.data.typeClassName.split(' ').forEach(className => {
                if (className) {
                    tableContainer.classList.add(className);
                }
            });
        }

        return blockContent;
    }

    render() {
        return {
            icon: this._iconTable(),
            label: this.api.i18n.t('Тип таблицы'),
            children: {
                items: this.tableTypes.map(opt => ({
                    icon: opt.icon,
                    title: opt.label,
                    isActive: this.data.typeClassName === opt.typeClassName,
                    closeOnActivate: true,
                    onActivate: () => { this.setType(opt.typeClassName) }
                }))
            }
        };
    }

    setType(typeClassName) {
        if (!typeClassName) return;

        this.data.typeClassName = typeClassName;
        this._applyClass(typeClassName);

        this.block.dispatchChange();
    }

    _applyClass(className) {
        const wrapper = this.block.holder;
        if (!wrapper) {
            return;
        }

        const tableContainer = wrapper.querySelector('.table');
        if (tableContainer) {
            this.tableTypes.forEach(type => {
                tableContainer.classList.remove(...type.typeClassName.split(' '));
            });
            className.split(' ').forEach(cls => {
                if (cls) {
                    tableContainer.classList.add(cls);
                }
            });
        }

        this.data.typeClassName = className;
    }

    save() {
        return {
            typeClassName: this.data?.typeClassName || this.tableTypes[0].typeClassName
        };
    }

    _iconWithBorder() {
        // Создаем элементы через DOM API для безопасности CSP
        // Возвращаем outerHTML, так как EditorJS ожидает HTML-строку для иконок
        // Это безопасно, так как мы контролируем весь контент
        const span = document.createElement('span');
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('width', '16');
        svg.setAttribute('height', '16');
        svg.setAttribute('viewBox', '0 0 16 16');
        svg.setAttribute('fill', 'none');

        const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
        rect.setAttribute('x', '1');
        rect.setAttribute('y', '1');
        rect.setAttribute('width', '14');
        rect.setAttribute('height', '14');
        rect.setAttribute('stroke', 'currentColor');
        rect.setAttribute('stroke-width', '2');
        rect.setAttribute('fill', 'none');
        svg.appendChild(rect);

        const lines = [
            {x1: '1', y1: '4', x2: '15', y2: '4'},
            {x1: '1', y1: '8', x2: '15', y2: '8'},
            {x1: '1', y1: '12', x2: '15', y2: '12'},
            {x1: '4', y1: '1', x2: '4', y2: '15'},
            {x1: '8', y1: '1', x2: '8', y2: '15'},
            {x1: '12', y1: '1', x2: '12', y2: '15'},
        ];

        lines.forEach(line => {
            const lineEl = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            lineEl.setAttribute('x1', line.x1);
            lineEl.setAttribute('y1', line.y1);
            lineEl.setAttribute('x2', line.x2);
            lineEl.setAttribute('y2', line.y2);
            lineEl.setAttribute('stroke', 'currentColor');
            lineEl.setAttribute('stroke-width', '1');
            svg.appendChild(lineEl);
        });

        span.appendChild(svg);
        return span.outerHTML;
    }

    _iconWithoutBorder() {
        // Создаем элементы через DOM API для безопасности CSP
        // Возвращаем outerHTML, так как EditorJS ожидает HTML-строку для иконок
        // Это безопасно, так как мы контролируем весь контент
        const span = document.createElement('span');
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('width', '16');
        svg.setAttribute('height', '16');
        svg.setAttribute('viewBox', '0 0 16 16');
        svg.setAttribute('fill', 'none');

        const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
        rect.setAttribute('x', '1');
        rect.setAttribute('y', '1');
        rect.setAttribute('width', '14');
        rect.setAttribute('height', '14');
        rect.setAttribute('stroke', 'currentColor');
        rect.setAttribute('stroke-width', '1');
        rect.setAttribute('fill', 'none');
        rect.setAttribute('stroke-dasharray', '2,2');
        svg.appendChild(rect);

        const lines = [
            {x1: '1', y1: '4', x2: '15', y2: '4'},
            {x1: '1', y1: '8', x2: '15', y2: '8'},
            {x1: '1', y1: '12', x2: '15', y2: '12'},
            {x1: '4', y1: '1', x2: '4', y2: '15'},
            {x1: '8', y1: '1', x2: '8', y2: '15'},
            {x1: '12', y1: '1', x2: '12', y2: '15'},
        ];

        lines.forEach(line => {
            const lineEl = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            lineEl.setAttribute('x1', line.x1);
            lineEl.setAttribute('y1', line.y1);
            lineEl.setAttribute('x2', line.x2);
            lineEl.setAttribute('y2', line.y2);
            lineEl.setAttribute('stroke', 'currentColor');
            lineEl.setAttribute('stroke-width', '1');
            lineEl.setAttribute('stroke-dasharray', '2,2');
            svg.appendChild(lineEl);
        });

        span.appendChild(svg);
        return span.outerHTML;
    }

    _iconTable() {
        // Создаем элементы через DOM API для безопасности CSP
        // Возвращаем outerHTML, так как EditorJS ожидает HTML-строку для иконок
        // Это безопасно, так как мы контролируем весь контент
        const span = document.createElement('span');
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('width', '16');
        svg.setAttribute('height', '16');
        svg.setAttribute('viewBox', '0 0 16 16');
        svg.setAttribute('fill', 'none');

        const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
        rect.setAttribute('x', '1');
        rect.setAttribute('y', '1');
        rect.setAttribute('width', '14');
        rect.setAttribute('height', '14');
        rect.setAttribute('stroke', 'currentColor');
        rect.setAttribute('stroke-width', '1');
        rect.setAttribute('fill', 'none');
        svg.appendChild(rect);

        const lines = [
            {x1: '1', y1: '5', x2: '15', y2: '5'},
            {x1: '1', y1: '9', x2: '15', y2: '9'},
            {x1: '1', y1: '13', x2: '15', y2: '13'},
            {x1: '5', y1: '1', x2: '5', y2: '15'},
            {x1: '9', y1: '1', x2: '9', y2: '15'},
            {x1: '13', y1: '1', x2: '13', y2: '15'},
        ];

        lines.forEach(line => {
            const lineEl = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            lineEl.setAttribute('x1', line.x1);
            lineEl.setAttribute('y1', line.y1);
            lineEl.setAttribute('x2', line.x2);
            lineEl.setAttribute('y2', line.y2);
            lineEl.setAttribute('stroke', 'currentColor');
            lineEl.setAttribute('stroke-width', '1');
            svg.appendChild(lineEl);
        });

        span.appendChild(svg);
        return span.outerHTML;
    }
}
