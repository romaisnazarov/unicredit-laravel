import {create} from "./document_utils"

export const CellMenuCSS = {
    openCellMenuButton: "tc-table__option_button",
    iconBox: "tc-table__option_button__inner_box",
    cellMenu: "tc-table__option_table",
    cellMenuInner: "tc-table__option_table__inner",
    option: "tc-table__option_table__inner__option",
    mergeOption: "merge-option",
    unmergeOption: "unmerge-option",
    colorOption: "color-option",
    colorPalette: "tc-table__color-palette",
    colorBlock: "color-block",
    toggleRowHeaderOption: "toggle-row-header-option",
    toggleColHeaderOption: "toggle-col-header-option",
    rowHeaderOn: "row-header-on",
    colHeaderOn: "col-header-on",
}

const COLORS = [
    "#ffffff",
    "#e0ebfd",
    "#eafbfe",
    "#e8fbf0",
    "#fefae8",
    "#fcece7",
    "#e9e6fd",
    "#f4f5f7",
    "#b9d4fb",
    "#c1f3fd",
    "#bbf3d3",
    "#fcf0ba",
    "#f5c0b0",
    "#beb7ee",
    "#b4bac4",
    "#5f9af8",
    "#93dfef",
    "#7cd5a7",
    "#f6c544",
    "#f0957a",
    "#978ed4",
]

export class CellMenu {
    constructor(table, config, api) {
        this.table = table
        this._colors = config.colors || COLORS
        this.api = api

        this._init()
        this._fillCellMenu()
    }

    createElem(cell) {
        const openCellMenuButton = create("button", [CellMenuCSS.openCellMenuButton], {
            "data-turbo": "false",
            "type": "button"
        })
        const iconContainer = create("div", [CellMenuCSS.iconBox])

        // Создаем SVG через DOM API вместо innerHTML для безопасности CSP
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
        svg.setAttribute('height', '20');
        svg.setAttribute('width', '20');
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('d', 'M10 12.458q-.167 0-.323-.062-.156-.063-.302-.208L5.604 8.417q-.25-.25-.229-.625.021-.375.25-.604.271-.271.625-.261.354.011.604.261L10 10.354l3.167-3.166q.25-.25.593-.25.344 0 .615.27.25.25.25.615t-.25.615l-3.75 3.75q-.146.145-.302.208-.156.062-.323.062Z');
        svg.appendChild(path);
        iconContainer.appendChild(svg);

        openCellMenuButton.appendChild(iconContainer)
        openCellMenuButton.addEventListener("mousedown", this._handleMouseDown.bind(this))
        openCellMenuButton.addEventListener("click", this._handleCellMenuButtonClick.bind(this))
        cell.appendChild(openCellMenuButton)
    }

    _hideCellMenu(event) {
        if (event.target.closest("." + CellMenuCSS.openCellMenuButton)) return

        this.container.style.visibility = "hidden"

        this.table.body.querySelectorAll("." + CellMenuCSS.iconBox).forEach((iconBox) => {
            iconBox.classList.remove("activated")
        })
    }

    _createMergeButton() {
        const option = document.createElement("button")

        option.textContent = "Объединить ячейки"

        option.classList.add(CellMenuCSS.option)
        option.classList.add(CellMenuCSS.mergeOption)
        option.addEventListener("click", this.mergeCells.bind(this))

        return option
    }

    _createUnmergeButton() {
        const option = document.createElement("button")

        option.textContent = "Разделить ячейки"

        option.classList.add(CellMenuCSS.option)
        option.classList.add(CellMenuCSS.unmergeOption)
        option.addEventListener("click", this.unmerge.bind(this))

        return option
    }

    _createAddColumnOnRightButton() {
        const option = document.createElement("button")

        option.textContent = "Вставить колонку справа"

        option.classList.add(CellMenuCSS.option)
        option.addEventListener("click", this.addColumnOnRight.bind(this))

        return option
    }

    _createAddRowBelow() {
        const option = document.createElement("button")

        option.textContent = "Вставить строку снизу"

        option.classList.add(CellMenuCSS.option)
        option.addEventListener("click", this.addRowBelow.bind(this))

        return option
    }

    _createColRemoveButton() {
        const option = document.createElement("button")

        const removeSelectedCols = (event) => {
            const focusedCell = this.selectedCell
            const selectedCols = this.selectedCols

            if (selectedCols.length === 0) {
                this.removeColumn(focusedCell.cellIndex)
                return
            }

            selectedCols.forEach((row, i) => {
                this.removeColumn(row - i)
            })
        }

        option.textContent = "Удалить колонку"

        option.classList.add(CellMenuCSS.option)
        option.addEventListener("click", removeSelectedCols.bind(this))

        return option
    }

    _createRowRemoveButton() {
        const option = document.createElement("button")

        const removeSelectedRows = (event) => {
            const focusedCell = this.selectedCell
            const selectedRows = this.selectedRows

            if (selectedRows.length === 0) {
                this.removeRow(focusedCell.parentNode.rowIndex)
                return
            }

            selectedRows.forEach((row, i) => {
                this.removeRow(row - i)
            })
        }

        option.textContent = "Удалить строку"

        option.classList.add(CellMenuCSS.option)
        option.addEventListener("click", removeSelectedRows.bind(this))

        return option
    }

    _createColorPickerButton() {
        const option = document.createElement("button")

        option.textContent = "Цвет ячейки"

        option.classList.add(CellMenuCSS.option)
        option.classList.add(CellMenuCSS.colorOption)

        option.addEventListener("mouseenter", (event) => {
            const {top, left} = option.getBoundingClientRect()
            const scrollY = Math.floor(window.scrollY)
            const {width} = this.colorPalette.getBoundingClientRect()

            this.colorPalette.style.top = `${Math.floor(top) + scrollY}px`
            this.colorPalette.style.left = `${left - width}px`
            this.colorPalette.style.visibility = "visible"
        })

        option.addEventListener("mouseleave", (event) => {
            this.colorPalette.style.visibility = "hidden"
        })

        return option
    }

    _changeCellColor(event) {
        if (event.target.closest("." + CellMenuCSS.colorBlock)) {
            const color =
                event.target.dataset.color === this._colors[0] ? null : event.target.dataset.color
            const selectedRows = this.table.selectedRows
            const selectedCols = this.table.selectedCols
            const selectedCell = this.table.selectedCell

            this.colorPalette.style.visibility = "hidden"
            this._hideCellMenu(event)

            if (!selectedRows.length && !selectedCols.length) {
                selectedCell.style.backgroundColor = color
                this.table.deselectCells()
                return
            }

            for (let i = selectedRows[0]; i <= selectedRows[selectedRows.length - 1]; i++) {
                for (let j = selectedCols[0]; j <= selectedCols[selectedCols.length - 1]; j++) {
                    const cell = this.table.body.rows[i].cells[j]
                    cell.style.backgroundColor = color
                }
            }

            this.table.deselectCells()
        }
    }

    _hideColorPalette() {
        this.colorPalette.style.visibility = "hidden"
    }

    _showColorPalette() {
        this.colorPalette.style.visibility = "visible"
    }

    _createToggleFirstRowHeaderButton() {
        const option = document.createElement("button")

        option.textContent = "Сделать первую строку заголовком"

        option.classList.add(CellMenuCSS.option)
        option.classList.add(CellMenuCSS.toggleRowHeaderOption)

        option.addEventListener("click", this.toggleFirstRowHeader.bind(this))

        return option
    }

    _createToggleFirstColHeaderButton() {
        const option = document.createElement("button")

        option.textContent = "Сделать первую колонку заголовком"

        option.classList.add(CellMenuCSS.option)
        option.classList.add(CellMenuCSS.toggleColHeaderOption)

        option.addEventListener("click", this.toggleFirstColHeader.bind(this))

        return option
    }

    _createCenterTextButton() {
        const option = document.createElement("button");

        option.textContent = "Центрировать текст";

        option.classList.add(CellMenuCSS.option);
        option.addEventListener("click", () => {
            this.table.centerText();
        });

        return option;
    }

    _fillCellMenu() {
        const colorPickerButton = this._createColorPickerButton()
        const toggleFirstRowHeaderButton = this._createToggleFirstRowHeaderButton.call(this.table)
        const toggleFirstColHeaderButton = this._createToggleFirstColHeaderButton.call(this.table)
        const addColumnOnRightButton = this._createAddColumnOnRightButton.call(this.table)
        const addRowBelowButton = this._createAddRowBelow.call(this.table)
        const centerTextButton = this._createCenterTextButton();
        const mergeButton = this._createMergeButton.call(this.table)
        const unmergeButton = this._createUnmergeButton.call(this.table)
        const rowRemoveButton = this._createRowRemoveButton.call(this.table)
        const colRemoveButton = this._createColRemoveButton.call(this.table)

        this._cellMenuInner.appendChild(colorPickerButton)
        this._cellMenuInner.appendChild(toggleFirstRowHeaderButton)
        this._cellMenuInner.appendChild(toggleFirstColHeaderButton)
        this._cellMenuInner.appendChild(addColumnOnRightButton)
        this._cellMenuInner.appendChild(addRowBelowButton)
        this._cellMenuInner.appendChild(centerTextButton);
        this._cellMenuInner.appendChild(mergeButton)
        this._cellMenuInner.appendChild(unmergeButton)
        this._cellMenuInner.appendChild(rowRemoveButton)
        this._cellMenuInner.appendChild(colRemoveButton)
    }

    /**
     * @param {MouseEvent} event
     */
    _handleMouseDown(event) {
        event.preventDefault()
    }

    _handleCellMenuButtonClick(event) {
        try {
            const openCellMenuButton = event.target.closest("." + CellMenuCSS.openCellMenuButton)
            const iconBox = openCellMenuButton.querySelector("." + CellMenuCSS.iconBox)
            const mergeOption = this.container.querySelector("." + CellMenuCSS.mergeOption)
            const unmergeOption = this.container.querySelector("." + CellMenuCSS.unmergeOption)
            const toggleRowHeaderOption = this.container.querySelector("." + CellMenuCSS.toggleRowHeaderOption)
            const toggleColHeaderOption = this.container.querySelector("." + CellMenuCSS.toggleColHeaderOption)
            const {top, right} = iconBox.getBoundingClientRect()
            const scrollY = Math.floor(window.scrollY)
            const isMergePossible = this.table.checkIfMergePossible.call(this.table)
            const isCurrentCellMerged =
                this.table.selectedCell.colSpan > 1 || this.table.selectedCell.rowSpan > 1
            const isToggleRowHeaderPossible = this.table.selectedCell.parentNode.rowIndex === 0
            const isToggleColHeaderPossible = this.table.selectedCell.cellIndex === 0

            iconBox.classList.add("activated")

            this.container.style.top = `${Math.floor(top) + scrollY}px`
            this.container.style.left = `${right + 4}px`
            this.container.style.visibility = "visible"

            if (isToggleRowHeaderPossible) {
                toggleRowHeaderOption.style.display = "flex"

                this.table.isRowHeaderOn
                    ? toggleRowHeaderOption.classList.add(CellMenuCSS.rowHeaderOn)
                    : toggleRowHeaderOption.classList.remove(CellMenuCSS.rowHeaderOn)
            } else {
                toggleRowHeaderOption.style.display = "none"
            }

            if (isToggleColHeaderPossible) {
                toggleColHeaderOption.style.display = "flex"

                this.table.isColHeaderOn
                    ? toggleColHeaderOption.classList.add(CellMenuCSS.colHeaderOn)
                    : toggleColHeaderOption.classList.remove(CellMenuCSS.colHeaderOn)
            } else {
                toggleColHeaderOption.style.display = "none"
            }

            if (isMergePossible) {
                mergeOption.disabled = false
            } else {
                mergeOption.disabled = true
            }

            if (isCurrentCellMerged) {
                unmergeOption.style.display = "flex"
            } else {
                unmergeOption.style.display = "none"
            }
        } catch (e) {
            console.log(e)
        }
    }

    _init() {
        const cellMenuInner = document.createElement("div")
        cellMenuInner.classList.add(CellMenuCSS.cellMenuInner)

        const cellMenu = document.createElement("div")
        cellMenu.appendChild(cellMenuInner)
        cellMenu.classList.add(CellMenuCSS.cellMenu)

        const colorPalette = document.createElement("div")
        colorPalette.classList.add(CellMenuCSS.colorPalette)

        this._colors.forEach((color) => {
            const colorBlock = document.createElement("figure")
            colorBlock.style.backgroundColor = color
            colorBlock.classList.add(CellMenuCSS.colorBlock)
            colorBlock.setAttribute("data-color", color)
            colorPalette.appendChild(colorBlock)
        })

        this.container = cellMenu
        this.colorPalette = colorPalette
        this._cellMenuInner = cellMenuInner

        this._cellMenuInner.addEventListener("click", this._catchClickEventDelegation.bind(this))
        this.colorPalette.addEventListener("click", this._changeCellColor.bind(this))
        this.colorPalette.addEventListener("mouseenter", this._showColorPalette.bind(this))
        this.colorPalette.addEventListener("mouseleave", this._hideColorPalette.bind(this))

        document.body.appendChild(cellMenu)
        document.body.appendChild(colorPalette)
        document.addEventListener("click", this._hideCellMenu.bind(this))
    }

    _catchClickEventDelegation(event) {
        if (event.target.classList.contains(CellMenuCSS.option)) {
            this._hideCellMenu(event)
        }
    }
}
