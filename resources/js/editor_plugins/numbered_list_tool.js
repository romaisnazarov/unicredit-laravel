/**
 * Inline tool for Editor.js
 * Turns selected text into ordered list (split by <br>)
 */
export default class NumberedListTool {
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
        this.button.title = 'Ordered list (toggle)';
        this.button.innerHTML = '1.'; // можно заменить на иконку
        this.button.classList.add(this.api.styles.inlineToolButton);
        return this.button;
    }

    /**
     * Main entry: toggle depending on whether selection is inside an <ol>.
     * @param {Range} range
     */
    surround(range) {
        if (!range) return;

        const ol = this._findClosestOL(range);

        if (ol) {
            this._unwrapList(ol);
        } else {
            this._wrapInList(range);
        }
    }

    /**
     * Find nearest ancestor <ol> for the provided range (returns element or null)
     * @param {Range} range
     * @returns {HTMLElement|null}
     */
    _findClosestOL(range) {
        if (!range) return null;

        // Try from commonAncestorContainer first
        let node = range.commonAncestorContainer;
        if (!node) return null;
        if (node.nodeType === Node.TEXT_NODE) node = node.parentElement;

        while (node) {
            if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'OL') {
                return node;
            }
            node = node.parentElement;
        }

        // As extra fallback, check startContainer ancestry
        node = range.startContainer;
        if (node && node.nodeType === Node.TEXT_NODE) node = node.parentElement;
        while (node) {
            if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'OL') {
                return node;
            }
            node = node.parentElement;
        }

        return null;
    }

    /**
     * Convert selected fragment into <ol><li>...</li></ol>.
     * Splits by BR nodes (or newline nodes if present inside text).
     * @param {Range} range
     */
    _wrapInList(range) {
        // Extract selection contents
        const fragment = range.extractContents();

        const ol = document.createElement('ol');
        let li = document.createElement('li');

        // Move nodes from fragment into li's; split on <br> nodes
        // (we operate on fragment.firstChild so we actually move nodes instead of cloning)
        while (fragment.firstChild) {
            const node = fragment.firstChild;
            // Treat <br> as separator
            if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'BR') {
                // if current li has content, push it; otherwise create empty li (keeps empty lines)
                ol.appendChild(li);
                li = document.createElement('li');
                // remove BR from fragment (we already consumed it)
                fragment.removeChild(node);
                continue;
            }

            // If node is text and contains newline characters, split them into separate li's
            if (node.nodeType === Node.TEXT_NODE && /\r?\n/.test(node.nodeValue)) {
                // split text by newlines, keeping nodes between
                const parts = node.nodeValue.split(/\r?\n/);
                for (let i = 0; i < parts.length; i++) {
                    if (parts[i].length) {
                        li.appendChild(document.createTextNode(parts[i]));
                    }
                    if (i < parts.length - 1) {
                        ol.appendChild(li);
                        li = document.createElement('li');
                    }
                }
                // remove original text node
                fragment.removeChild(node);
                continue;
            }

            // Otherwise move the node into current li
            li.appendChild(node); // this moves the node from fragment to li
        }

        // push last li (if it has any child or we want to keep empty last line)
        // if li has no children (selection was empty) do not append an empty li
        if (li.childNodes.length > 0) {
            ol.appendChild(li);
        } else if (!ol.children.length) {
            // nothing was added (e.g. user selected empty text) -> create single empty LI
            ol.appendChild(document.createElement('li'));
        }

        // Insert ol into document at the original range position
        range.insertNode(ol);

        // Put caret after inserted ol (so user can continue typing)
        try {
            const sel = window.getSelection();
            sel.removeAllRanges();
            const newRange = document.createRange();
            newRange.setStartAfter(ol);
            newRange.collapse(true);
            sel.addRange(newRange);
        } catch (e) {
            // if anything fails, silently ignore — it's non-critical
            // (some environments may have selection restrictions)
            // eslint-disable-next-line no-console
            console.warn('InlineOrderedList: could not set cursor after created OL', e);
        }
    }

    /**
     * Convert an <ol> into plain nodes separated by <br>.
     * Replaces the whole <ol> element.
     * @param {HTMLElement} ol
     */
    _unwrapList(ol) {
        if (!ol || !ol.parentNode) return;

        const parent = ol.parentNode;
        const nextSibling = ol.nextSibling;

        // Build fragment with li contents and <br> between items
        const fragment = document.createDocumentFragment();
        const lis = Array.from(ol.children).filter(n => n.tagName === 'LI');

        lis.forEach((li, index) => {
            // Move all child nodes of li into fragment (preserving structure)
            while (li.firstChild) {
                fragment.appendChild(li.firstChild); // moves node
            }

            // Insert <br> between items (not after last)
            if (index < lis.length - 1) {
                fragment.appendChild(document.createElement('br'));
            }
        });

        // Replace OL with the fragment
        parent.replaceChild(fragment, ol);

        // Restore a sensible caret position: place it after the inserted fragment
        try {
            const sel = window.getSelection();
            sel.removeAllRanges();
            const range = document.createRange();

            if (nextSibling) {
                range.setStartBefore(nextSibling);
            } else {
                // place at end of parent
                const last = parent.lastChild;
                if (!last) {
                    // nothing -> create empty text node and place caret inside
                    const t = document.createTextNode('');
                    parent.appendChild(t);
                    range.setStart(t, 0);
                } else if (last.nodeType === Node.TEXT_NODE) {
                    range.setStart(last, last.length);
                } else {
                    // element node -> place after it
                    range.setStartAfter(last);
                }
            }
            range.collapse(true);
            sel.addRange(range);
        } catch (e) {
            // ignore selection errors
            // eslint-disable-next-line no-console
            console.warn('InlineOrderedList: could not restore cursor after unwrap', e);
        }
    }

    /**
     * Highlight button when caret is inside an <ol>
     */
    checkState() {
        // use current selection to detect ol
        const sel = window.getSelection();
        if (!sel || sel.rangeCount === 0) {
            this.button.classList.remove(this.api.styles.inlineToolButtonActive);
            return;
        }

        const range = sel.getRangeAt(0);
        const insideOL = !!this._findClosestOL(range);
        this.button.classList.toggle(this.api.styles.inlineToolButtonActive, insideOL);
    }

    static get sanitize() {
        return {
            br: true,
            li: true,
            // ol is intentionally not preserved by sanitize because when inserted it's a block.
            // but keeping sanitize minimal — Editor.js sanitizer applies to outputs from tools.
        };
    }
}
