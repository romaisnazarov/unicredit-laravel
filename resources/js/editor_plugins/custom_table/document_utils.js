import { CSS as TableCSS } from "./custom_table_core"

/**
 * @param {object|string[]|Element[]|HTMLElement|string} elem
 * @returns {boolean}
 * @private
 */
function _isNotMissed(elem) {
  return !(elem === undefined || elem === null)
}

/**
 * @param {string} tagName
 * @param {string[]} cssClasses
 * @param {object} attrs
 * @param {Element[]} children
 * @returns {HTMLElement}
 */
export function create(tagName, cssClasses = null, attrs = null, children = null) {
  const elem = document.createElement(tagName)

  if (_isNotMissed(cssClasses)) {
    for (let i = 0; i < cssClasses.length; i++) {
      if (_isNotMissed(cssClasses[i])) {
        elem.classList.add(cssClasses[i])
      }
    }
  }
  if (_isNotMissed(attrs)) {
    for (let key in attrs) {
      elem.setAttribute(key, attrs[key])
    }
  }
  if (_isNotMissed(children)) {
    for (let i = 0; i < children.length; i++) {
      if (_isNotMissed(children[i])) {
        elem.appendChild(children[i])
      }
    }
  }
  return elem
}

/**
 * Get item position relative to document
 * @param {HTMLElement} elem - item
 * @returns {{x1: number, y1: number, x2: number, y2: number}} coordinates of the upper left (x1,y1) and lower right(x2,y2) corners
 */
export function getCoords(elem) {
  const rect = elem.getBoundingClientRect()

  return {
    y1: Math.floor(rect.top + window.pageYOffset),
    x1: Math.floor(rect.left + window.pageXOffset),
    x2: Math.floor(rect.right + window.pageXOffset),
    y2: Math.floor(rect.bottom + window.pageYOffset),
  }
}

/**
 * @param {{x1: number, y1: number, x2: number, y2: number}} coords
 * @param x - x coord
 * @param y - y coord
 * @return {string}
 */
export function getSideByCoords(coords, x, y) {
  let side
  const sizeArea = 10

  if (x - coords.x1 >= -1 && x - coords.x1 <= sizeArea + 1) {
    side = "left"
  }
  if (coords.x2 - x >= -1 && coords.x2 - x <= sizeArea + 1) {
    side = "right"
  }
  if (y - coords.y1 >= -1 && y - coords.y1 <= sizeArea + 1) {
    side = "top"
  }
  if (coords.y2 - y >= -1 && coords.y2 - y <= sizeArea + 1) {
    side = "bottom"
  }

  return side
}

/**
 * @param cell - TD Element
 */
export function turnTdIntoTh(cell) {
  const th = document.createElement("th")

  th.setAttribute("rowspan", cell.rowSpan)
  th.setAttribute("colspan", cell.colSpan)
  th.setAttribute("class", cell.className)
  th.style.setProperty("display", cell.style.display === "none" ? "none" : null)

  while (cell.firstChild) {
    th.appendChild(cell.firstChild)
  }

  cell.parentNode.replaceChild(th, cell)
}

/**
 * @param cell - TH Element
 */
export function turnThIntoTd(cell) {
  const td = document.createElement("td")

  td.setAttribute("rowspan", cell.rowSpan)
  td.setAttribute("colspan", cell.colSpan)
  td.setAttribute("class", cell.className)
  td.style.setProperty("display", cell.style.display === "none" ? "none" : null)

  while (cell.firstChild) {
    td.appendChild(cell.firstChild)
  }

  cell.parentNode.replaceChild(td, cell)
}

export function hideCell(cell) {
  cell.colSpan = 1
  cell.rowSpan = 1
  cell.style.display = "none"
  cell.setAttribute("data-visibility", "hidden")
  cell.querySelector("." + TableCSS.inputField).contentEditable = false
}

export function showHiddenCell(cell) {
  cell.colSpan = 1
  cell.rowSpan = 1
  cell.style.removeProperty("display")
  cell.removeAttribute("data-visibility")
  cell.querySelector("." + TableCSS.inputField).contentEditable = true
}

/**
 * @param {HTMLElement} element
 * @returns Number
 */
export function getCaretCharacterOffsetWithin(element) {
  var caretOffset = 0
  var doc = element.ownerDocument || element.document
  var win = doc.defaultView || doc.parentWindow
  var sel
  if (typeof win.getSelection != "undefined") {
    sel = win.getSelection()
    if (sel.rangeCount > 0) {
      var range = win.getSelection().getRangeAt(0)
      var preCaretRange = range.cloneRange()
      preCaretRange.selectNodeContents(element)
      preCaretRange.setEnd(range.endContainer, range.endOffset)
      caretOffset = preCaretRange.toString().length
    }
  } else if ((sel = doc.selection) && sel.type != "Control") {
    var textRange = sel.createRange()
    var preCaretTextRange = doc.body.createTextRange()
    preCaretTextRange.moveToElementText(element)
    preCaretTextRange.setEndPoint("EndToEnd", textRange)
    caretOffset = preCaretTextRange.text.length
  }
  return caretOffset
}
