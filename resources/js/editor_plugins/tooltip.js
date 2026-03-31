export default class Tooltip {
    static get isInline() { return true; }
    static get title() { return 'Tooltip'; }

    static get sanitize() {
        return {
            span: { class: true, style: true },
            svg: { '*': true },
            path: { '*': true },
            g: { '*': true },
            circle: { '*': true },
            line: { '*': true },
            i: {
                class: true,
                'data-tippy': true,
                'data-tippy-position': true,
                'data-tippy-theme': true,
                'data-tippy-trigger': true,
                'data-tippy-max-width': true,
                'aria-expanded': true,
            },
        };
    }

    constructor({ api, readOnly }) {
        this.api = api;
        this.readOnly = !!readOnly;
        this.button = null;
    }

    render() {
        const button = document.createElement('button');
        button.type = 'button';
        // Используем textContent вместо innerHTML для безопасности CSP
        button.textContent = 'ⓘ';
        button.classList.add(this.api.styles.inlineToolButton);
        this.button = button;
        return button;
    }

    surround(range) {
        if (!range) return;

        const existing = this._findWrapper(range);
        if (existing) {
            // Вместо удаления открываем диалог редактирования
            this._showEditTooltipDialog(existing, range);
            return;
        }

        // Используем кастомное модальное окно для лучшего UX
        this._showTooltipDialog(range);
    }

    _showTooltipDialog(range, existingWrapper = null, existingData = null) {
        const overlay = document.createElement('div');
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        `;

        const dialog = document.createElement('div');
        dialog.style.cssText = `
            background: white;
            padding: 20px;
            border-radius: 8px;
            min-width: 400px;
            max-width: 500px;
        `;

        // Создаем элементы через DOM API вместо innerHTML для безопасности CSP
        const title = document.createElement('h3');
        title.style.marginTop = '0';
        title.textContent = existingWrapper ? 'Редактировать тултип' : 'Добавить тултип';

        const textareaContainer = document.createElement('div');
        textareaContainer.style.marginBottom = '15px';

        const textareaLabel = document.createElement('label');
        textareaLabel.style.display = 'block';
        textareaLabel.style.marginBottom = '5px';
        textareaLabel.style.fontWeight = 'bold';
        textareaLabel.textContent = 'Текст тултипа:';

        const textarea = document.createElement('textarea');
        textarea.id = 'tooltip-text';
        textarea.style.cssText = 'width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;';
        textarea.rows = 3;
        textarea.placeholder = 'Введите текст подсказки...';
        
        // Если редактируем существующий тултип, заполняем поля
        if (existingData) {
            textarea.value = existingData.tooltip || '';
        }

        textareaContainer.appendChild(textareaLabel);
        textareaContainer.appendChild(textarea);

        const iconTypeContainer = document.createElement('div');
        iconTypeContainer.style.marginBottom = '20px';

        const iconTypeLabel = document.createElement('label');
        iconTypeLabel.style.display = 'block';
        iconTypeLabel.style.marginBottom = '10px';
        iconTypeLabel.style.fontWeight = 'bold';
        iconTypeLabel.textContent = 'Тип иконки:';

        const iconTypeOptions = document.createElement('div');
        iconTypeOptions.style.display = 'flex';
        iconTypeOptions.style.gap = '15px';

        const blackIconLabel = document.createElement('label');
        blackIconLabel.style.display = 'flex';
        blackIconLabel.style.alignItems = 'center';
        blackIconLabel.style.cursor = 'pointer';

        const blackIconInput = document.createElement('input');
        blackIconInput.type = 'radio';
        blackIconInput.name = 'icon-type';
        blackIconInput.value = 'black';
        blackIconInput.checked = !existingData || existingData.iconType !== 'transparent';
        blackIconInput.style.marginRight = '8px';

        const blackIconSpan = document.createElement('span');
        blackIconSpan.textContent = 'Черная иконка';

        blackIconLabel.appendChild(blackIconInput);
        blackIconLabel.appendChild(blackIconSpan);

        const transparentIconLabel = document.createElement('label');
        transparentIconLabel.style.display = 'flex';
        transparentIconLabel.style.alignItems = 'center';
        transparentIconLabel.style.cursor = 'pointer';

        const transparentIconInput = document.createElement('input');
        transparentIconInput.type = 'radio';
        transparentIconInput.name = 'icon-type';
        transparentIconInput.value = 'transparent';
        transparentIconInput.checked = existingData && existingData.iconType === 'transparent';
        transparentIconInput.style.marginRight = '8px';

        const transparentIconSpan = document.createElement('span');
        transparentIconSpan.textContent = 'Прозрачная иконка';

        transparentIconLabel.appendChild(transparentIconInput);
        transparentIconLabel.appendChild(transparentIconSpan);

        iconTypeOptions.appendChild(blackIconLabel);
        iconTypeOptions.appendChild(transparentIconLabel);

        iconTypeContainer.appendChild(iconTypeLabel);
        iconTypeContainer.appendChild(iconTypeOptions);

        const buttonsContainer = document.createElement('div');
        buttonsContainer.style.display = 'flex';
        buttonsContainer.style.gap = '10px';
        buttonsContainer.style.justifyContent = 'flex-end';

        // Кнопка удаления только для редактирования существующего тултипа
        let deleteBtn = null;
        if (existingWrapper) {
            deleteBtn = document.createElement('button');
            deleteBtn.type = 'button';
            deleteBtn.classList.add('tooltip-delete');
            deleteBtn.style.cssText = 'padding: 8px 16px; border: none; background: #f44336; color: white; border-radius: 4px; cursor: pointer; margin-right: auto;';
            deleteBtn.textContent = 'Удалить';
            buttonsContainer.appendChild(deleteBtn);
        }

        const cancelBtn = document.createElement('button');
        cancelBtn.type = 'button';
        cancelBtn.classList.add('tooltip-cancel');
        cancelBtn.style.cssText = 'padding: 8px 16px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer;';
        cancelBtn.textContent = 'Отмена';

        const confirmBtn = document.createElement('button');
        confirmBtn.type = 'button';
        confirmBtn.classList.add('tooltip-confirm');
        confirmBtn.style.cssText = 'padding: 8px 16px; border: none; background: #4CAF50; color: white; border-radius: 4px; cursor: pointer;';
        confirmBtn.textContent = existingWrapper ? 'Сохранить' : 'Добавить';

        buttonsContainer.appendChild(cancelBtn);
        buttonsContainer.appendChild(confirmBtn);

        dialog.appendChild(title);
        dialog.appendChild(textareaContainer);
        dialog.appendChild(iconTypeContainer);
        dialog.appendChild(buttonsContainer);

        overlay.appendChild(dialog);
        document.body.appendChild(overlay);

        // Обработчики событий (элементы уже созданы выше)
        textarea.focus();

        const cleanup = () => {
            document.body.removeChild(overlay);
        };

        confirmBtn.addEventListener('click', () => {
            const tooltipText = textarea.value.trim();
            const iconType = dialog.querySelector('input[name="icon-type"]:checked').value;

            if (!tooltipText) {
                alert('Пожалуйста, введите текст тултипа');
                return;
            }

            if (existingWrapper) {
                // Редактируем существующий тултип
                this._updateTooltip(existingWrapper, tooltipText, iconType === 'transparent');
            } else {
                // Создаем новый тултип
                this._createTooltip(range, tooltipText, iconType === 'transparent');
            }
            cleanup();
        });

        // Обработчик удаления тултипа
        if (deleteBtn && existingWrapper) {
            deleteBtn.addEventListener('click', () => {
                if (confirm('Вы уверены, что хотите удалить этот тултип?')) {
                    this._unwrap(existingWrapper);
                    cleanup();
                }
            });
        }

        cancelBtn.addEventListener('click', cleanup);
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) cleanup();
        });
    }

    _showEditTooltipDialog(existingWrapper, range) {
        // Извлекаем данные из существующего тултипа
        const text = existingWrapper.querySelector('.tippy-text')?.textContent || '';
        const tooltip = existingWrapper.querySelector('.info__img')?.dataset.tooltip || '';
        const iconElement = existingWrapper.querySelector('.info');
        const isTransparentIcon = iconElement ? iconElement.classList.contains('info_text') : false;
        
        const existingData = {
            text,
            tooltip,
            iconType: isTransparentIcon ? 'transparent' : 'black'
        };

        // Открываем диалог с заполненными данными
        this._showTooltipDialog(range, existingWrapper, existingData);
    }

    _updateTooltip(wrapper, tooltipText, isTransparentIcon) {
        // Обновляем иконку
        const icon = wrapper.querySelector('.info');
        const iElem = wrapper.querySelector('.info__img');
        
        if (!icon || !iElem) {
            console.error('Tooltip structure is invalid');
            return;
        }

        // Обновляем классы иконки
        icon.classList.remove('info_text');
        iElem.classList.remove('info__img_active');
        
        if (isTransparentIcon) {
            icon.classList.add('info_text');
            iElem.classList.add('info__img_active');
        }

        // Обновляем данные тултипа
        iElem.dataset.tooltip = tooltipText;
        
        // Обновляем tippy атрибуты
        const tippyContent = document.createElement('div');
        const tippyParagraph = document.createElement('p');
        tippyParagraph.classList.add('text-body');
        tippyParagraph.textContent = tooltipText;
        
        const tippyButton = document.createElement('button');
        tippyButton.classList.add('info__button-close');
        const tippySvg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        const tippyUse = document.createElementNS('http://www.w3.org/2000/svg', 'use');
        tippyUse.setAttribute('href', '#close');
        tippySvg.appendChild(tippyUse);
        tippyButton.appendChild(tippySvg);
        
        tippyContent.appendChild(tippyParagraph);
        tippyContent.appendChild(tippyButton);
        
        iElem.setAttribute('data-tippy-content', tippyContent.innerHTML);
        iElem.setAttribute('data-tippy', tippyContent.innerHTML);
        
        // Убеждаемся, что структура сохранена правильно
        // EditorJS должен правильно распознать обновленную структуру
    }

    _createTooltip(range, tooltipText, isTransparentIcon) {
        const text = range.toString();
        const wrapper = Tooltip._render({
            text,
            tooltip: tooltipText,
            isTransparentIcon
        });

        range.deleteContents();
        range.insertNode(wrapper);

        const sel = window.getSelection();
        if (sel) {
            sel.removeAllRanges();
            const newRange = document.createRange();
            newRange.setStartAfter(wrapper);
            newRange.collapse(true);
            sel.addRange(newRange);
        }
    }

    _findWrapper(range) {
        if (!range) return null;
        
        // Проверяем, находится ли выделение внутри wrapper
        let node = range.commonAncestorContainer;
        if (!node) return null;
        
        // Если это текстовый узел, берем родительский элемент
        if (node.nodeType === 3) {
            node = node.parentElement;
        }
        
        // Ищем ближайший wrapper
        const wrapper = node ? node.closest('.tippy-wrapper') : null;
        
        // Дополнительная проверка: убеждаемся, что range действительно внутри wrapper
        if (wrapper) {
            const wrapperRange = document.createRange();
            wrapperRange.selectNodeContents(wrapper);
            
            // Проверяем, пересекается ли выделение с wrapper
            if (range.intersectsNode && range.intersectsNode(wrapper)) {
                return wrapper;
            }
            
            // Альтернативная проверка: проверяем, находится ли начало или конец range внутри wrapper
            if (wrapper.contains(range.startContainer) || wrapper.contains(range.endContainer)) {
                return wrapper;
            }
        }
        
        return null;
    }

    _unwrap(wrapper) {
        const textSpan = wrapper.querySelector('.tippy-text');
        const textContent = textSpan ? textSpan.textContent : wrapper.textContent;
        const textNode = document.createTextNode(textContent);

        const parent = wrapper.parentNode;
        if (!parent) return;

        parent.replaceChild(textNode, wrapper);

        const sel = window.getSelection();
        if (sel) {
            sel.removeAllRanges();
            const range = document.createRange();
            range.setStartAfter(textNode);
            range.collapse(true);
            sel.addRange(range);
        }
    }

    static _render({ text = '', tooltip = '', isTransparentIcon = false } = {}) {
        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        const wrapper = document.createElement('span');
        wrapper.classList.add('tippy-wrapper');

        const textSpan = document.createElement('span');
        textSpan.classList.add('tippy-text');
        textSpan.textContent = text;

        const icon = document.createElement('span');
        icon.classList.add('info', 'd-inline-block');

        // Ключевое изменение - добавляем класс info_text для прозрачной иконки
        if (isTransparentIcon) {
            icon.classList.add('info_text');
        }

        icon.style.marginLeft = '4px';

        const iElem = document.createElement('i');
        iElem.classList.add('info__img');

        // И класс info__img_active для элемента <i>
        if (isTransparentIcon) {
            iElem.classList.add('info__img_active');
        }

        iElem.dataset.tooltip = tooltip;

        // Создаем элементы через DOM API вместо HTML-строки для безопасности CSP
        // Tippy.js может использовать innerHTML для парсинга data-tippy, поэтому создаем структуру через DOM
        const tippyContent = document.createElement('div');
        const tippyParagraph = document.createElement('p');
        tippyParagraph.classList.add('text-body');
        tippyParagraph.textContent = tooltip;
        
        const tippyButton = document.createElement('button');
        tippyButton.classList.add('info__button-close');
        const tippySvg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        const tippyUse = document.createElementNS('http://www.w3.org/2000/svg', 'use');
        tippyUse.setAttribute('href', '#close');
        tippySvg.appendChild(tippyUse);
        tippyButton.appendChild(tippySvg);
        
        tippyContent.appendChild(tippyParagraph);
        tippyContent.appendChild(tippyButton);
        
        // Используем textContent для безопасной передачи контента
        // Если tippy.js требует HTML, используем уже созданный DOM-элемент
        iElem.setAttribute('data-tippy-content', tippyContent.innerHTML);
        iElem.setAttribute('data-tippy', tippyContent.innerHTML);
        iElem.setAttribute('data-tippy-position', 'top-start');
        iElem.setAttribute('data-tippy-theme', 'info-theme');
        iElem.setAttribute('data-tippy-trigger', 'click');
        iElem.setAttribute('data-tippy-max-width', '347');

        icon.appendChild(iElem);
        wrapper.appendChild(textSpan);
        wrapper.appendChild(icon);

        return wrapper;
    }

    checkState() {
        try {
            const sel = window.getSelection();
            if (!sel || sel.rangeCount === 0) {
                if (this.button) this.button.classList.remove(this.api.styles.inlineToolButtonActive);
                return false;
            }
            
            const range = sel.getRangeAt(0);
            
            // Проверяем, что выделение не пустое
            if (range.collapsed) {
                if (this.button) this.button.classList.remove(this.api.styles.inlineToolButtonActive);
                return false;
            }
            
            const wrapper = this._findWrapper(range);
            const active = !!wrapper;
            
            if (this.button) {
                if (active) {
                    this.button.classList.add(this.api.styles.inlineToolButtonActive);
                } else {
                    this.button.classList.remove(this.api.styles.inlineToolButtonActive);
                }
            }
            
            return active;
        } catch (e) {
            console.error('Tooltip checkState error:', e);
            if (this.button) this.button.classList.remove(this.api.styles.inlineToolButtonActive);
            return false;
        }
    }

    save(wrapper) {
        // Для inline tools EditorJS сохраняет HTML напрямую
        // Но мы можем вернуть данные для дополнительной обработки, если нужно
        const text = wrapper.querySelector('.tippy-text')?.textContent || '';
        const tooltip = wrapper.querySelector('.info__img')?.dataset.tooltip || '';
        const iconElement = wrapper.querySelector('.info');
        const isTransparentIcon = iconElement ? iconElement.classList.contains('info_text') : false;

        // EditorJS для inline tools сохраняет HTML структуру напрямую
        // Метод save() может использоваться для валидации или дополнительной обработки
        return {
            text,
            tooltip,
            iconType: isTransparentIcon ? 'transparent' : 'black'
        };
    }
}
