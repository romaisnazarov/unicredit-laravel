export default class UnorderedListTool {
    static get isInline() {
        return true;
    }

    constructor({ api }) {
        this.api = api;
        this.button = null;
    }

    render() {
        this.button = document.createElement('button');
        this.button.type = 'button';
        this.button.title = 'Bulleted list (toggle)';
        this.button.innerHTML = '•'; // иконка точки
        this.button.classList.add(this.api.styles.inlineToolButton);
        return this.button;
    }

    surround(range) {
        if (!range) return;

        const ul = this._findClosestUL(range);

        if (ul) {
            this._unwrapList(ul);
        } else {
            this._wrapInList(range);
        }
    }

    _findClosestUL(range) {
        let node = range.commonAncestorContainer;
        if (node.nodeType === Node.TEXT_NODE) node = node.parentElement;

        while (node) {
            if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'UL') {
                return node;
            }
            node = node.parentElement;
        }
        return null;
    }

    _wrapInList(range) {
        const fragment = range.extractContents();

        const ul = document.createElement('ul');
        let li = document.createElement('li');

        while (fragment.firstChild) {
            const node = fragment.firstChild;

            if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'BR') {
                ul.appendChild(li);
                li = document.createElement('li');
                fragment.removeChild(node);
                continue;
            }

            if (node.nodeType === Node.TEXT_NODE && /\r?\n/.test(node.nodeValue)) {
                const parts = node.nodeValue.split(/\r?\n/);
                for (let i = 0; i < parts.length; i++) {
                    if (parts[i].length) {
                        li.appendChild(document.createTextNode(parts[i]));
                    }
                    if (i < parts.length - 1) {
                        ul.appendChild(li);
                        li = document.createElement('li');
                    }
                }
                fragment.removeChild(node);
                continue;
            }

            li.appendChild(node);
        }

        if (li.childNodes.length > 0) {
            ul.appendChild(li);
        } else if (!ul.children.length) {
            ul.appendChild(document.createElement('li'));
        }

        range.insertNode(ul);

        // ставим курсор после вставленного списка
        const sel = window.getSelection();
        sel.removeAllRanges();
        const newRange = document.createRange();
        newRange.setStartAfter(ul);
        newRange.collapse(true);
        sel.addRange(newRange);
    }

    _unwrapList(ul) {
        if (!ul || !ul.parentNode) return;

        const parent = ul.parentNode;
        const nextSibling = ul.nextSibling;

        const fragment = document.createDocumentFragment();
        const lis = Array.from(ul.children).filter(n => n.tagName === 'LI');

        lis.forEach((li, index) => {
            while (li.firstChild) {
                fragment.appendChild(li.firstChild);
            }
            if (index < lis.length - 1) {
                fragment.appendChild(document.createElement('br'));
            }
        });

        parent.replaceChild(fragment, ul);

        // вернуть курсор
        const sel = window.getSelection();
        sel.removeAllRanges();
        const range = document.createRange();
        if (nextSibling) {
            range.setStartBefore(nextSibling);
        } else {
            const last = parent.lastChild;
            if (last && last.nodeType === Node.TEXT_NODE) {
                range.setStart(last, last.length);
            } else if (last) {
                range.setStartAfter(last);
            } else {
                const t = document.createTextNode('');
                parent.appendChild(t);
                range.setStart(t, 0);
            }
        }
        range.collapse(true);
        sel.addRange(range);
    }

    checkState() {
        const sel = window.getSelection();
        if (!sel || sel.rangeCount === 0) {
            this.button.classList.remove(this.api.styles.inlineToolButtonActive);
            return;
        }

        const range = sel.getRangeAt(0);
        const insideUL = !!this._findClosestUL(range);
        this.button.classList.toggle(this.api.styles.inlineToolButtonActive, insideUL);
    }

    static get sanitize() {
        return {
            br: true,
            li: true
        };
    }
}
