/*
*   This content is licensed according to the W3C Software License at
*   https://www.w3.org/Consortium/Legal/2015/copyright-software-and-document
*/

'use strict';

var aria = aria || {};

/**
 * @class
 * @description
 *  Combobox object representing the state and interactions for a combobox
 *  widget
 * @param input
 *  The input node
 * @param grid
 *  The grid node to load results in
 * @param searchFn
 *  The search function. The function accepts a search string and returns an
 *  array of results.
 */
aria.GridCombobox = function (input, grid, submitBtn, searchFn) {
  this.input = input;
  this.submitBtn = submitBtn;
  this.grid = grid;
  this.searchFn = searchFn;
  this.activeRowIndex = -1;
  this.rowsCount = 0;
  this.gridFocused = false;
  this.shown = false;
  this.cityCode = '';
  this.searchForTitle = 'Search For';
  this.ajaxTimeout = null;
  this.ajaxDelay = 300;

  this.setupEvents();
};

aria.GridCombobox.prototype.setupEvents = function () {
  document.body.addEventListener('click', this.handleBodyClick.bind(this));
  this.input.addEventListener('keyup', this.handleInputKeyUp.bind(this));
  this.input.addEventListener('input', this.handleInputOnInput.bind(this));
  this.input.addEventListener('keydown', this.handleInputKeyDown.bind(this));
  this.input.addEventListener('focus', this.handleInputFocus.bind(this));
  this.grid.addEventListener('click', this.handleGridClick.bind(this));
};

aria.GridCombobox.prototype.handleBodyClick = function (evt) {
  if (evt.target === this.input || this.grid.contains(evt.target)) {
    return;
  }
  this.hideResults();
};

aria.GridCombobox.prototype.handleInputKeyUp = function (evt) {
  var key = evt.which || evt.keyCode;

  switch (key) {
    case aria.KeyCode.RETURN:
      if (this.activeRowIndex === -1) {
        evt.preventDefault();
        this.searchCity();
      } else {
        var selectedItem = this.getItemAt(this.activeRowIndex);
        if (selectedItem) {
          let url = selectedItem.getAttribute('data-city-code');
          if (url) {
            this.searchCity(url);
          } 
        }
      }
      break;
    case aria.KeyCode.UP:
    case aria.KeyCode.DOWN:
    case aria.KeyCode.ESC:
      evt.preventDefault(); // just prevent default
      return;

    case aria.KeyCode.LEFT:
    case aria.KeyCode.RIGHT:
      if (this.gridFocused) {
        evt.preventDefault();
      }
      return;
  }
};

aria.GridCombobox.prototype.handleInputOnInput = function (evt) {
  const searchBox = this;

  this.startSearch()

  if (searchBox.ajaxTimeout != null) clearTimeout(searchBox.ajaxTimeout);

  searchBox.ajaxTimeout = setTimeout(() => {
    searchBox.sendAjax()
  }, this.ajaxDelay)
}

aria.GridCombobox.prototype.handleInputKeyDown = function (evt) {
  var key = evt.which || evt.keyCode;
  var activeRowIndex = this.activeRowIndex;

  if (key === aria.KeyCode.ESC) {
    if (this.gridFocused) {
      this.gridFocused = false;
      this.removeFocusCell(this.activeRowIndex);
      this.activeRowIndex = -1;
      this.input.setAttribute('aria-activedescendant', '');
    } else {
      if (!this.shown) {
        setTimeout(
        function () {
          // On Firefox, input does not get cleared here unless wrapped in
          // a setTimeout
          this.input.value = '';
        }.bind(this),
        1
        );
      }
    }
    if (this.shown) {
      this.hideResults();
    }
    return;
  }

  if (this.rowsCount < 1) {
    return;
  }

  var prevActive = this.getItemAt(activeRowIndex);
  var activeItem;

  switch (key) {
    case aria.KeyCode.UP:
      this.gridFocused = true;
      activeRowIndex = this.getRowIndex(key);
      evt.preventDefault();
      break;
    case aria.KeyCode.DOWN:
      this.gridFocused = true;
      activeRowIndex = this.getRowIndex(key);
      evt.preventDefault();
      break;
    case aria.KeyCode.RETURN:
      evt.preventDefault();
      if (this.activeRowIndex === -1) {
        // No item is selected — just do a keyword search
        this.searchCity();
      } else {
        // Item is selected — follow its link
        const selectedItem = this.getItemAt(this.activeRowIndex);
        if (selectedItem) {
          let pageUri = '';
          const cityCode = selectedItem.getAttribute('data-city-code');
          // const categoryURL = selectedItem.getAttribute('data-category-url');

          if (cityCode) {
            pageUri = cityCode.replace(/^\/+|\/+$/g, '');
          } 

          if (pageUri) {
            this.searchCity(pageUri);
          }
        }
      }
      this.gridFocused = false;
      return;
    case aria.KeyCode.TAB:
      this.hideResults();
      return;
    default:
      return;
  }

  if (prevActive) {
    this.removeFocusCell(this.activeRowIndex);
    prevActive.setAttribute('aria-selected', 'false');
  }

  activeItem = this.getItemAt(activeRowIndex);
  this.activeRowIndex = activeRowIndex;

  if (activeItem) {
    this.input.setAttribute(
    'aria-activedescendant',
    'result-item-' + activeRowIndex
    );
    this.focusCell(activeRowIndex);
    var selectedItem = this.getItemAt(activeRowIndex);
    selectedItem.setAttribute('aria-selected', 'true');
  } else {
    this.input.setAttribute('aria-activedescendant', '');
  }
};

aria.GridCombobox.prototype.handleInputFocus = function () {
  const searchBox = this;

  this.startSearch()

  if (searchBox.ajaxTimeout != null) clearTimeout(searchBox.ajaxTimeout);

  searchBox.ajaxTimeout = setTimeout(() => {
    searchBox.sendAjax()
  }, this.ajaxDelay)

  // ensure the input is in view
  if (!this.isElementInView(this.input)) {
    this.input.scrollIntoView({behavior: 'smooth', block: 'nearest'});
  }
};

aria.GridCombobox.prototype.handleGridClick = function (evt) {
  if (!evt.target) {
    return;
  }

  var selectItem = evt.target;
  this.selectItem(selectItem);
};

aria.GridCombobox.prototype.isElementInView = function (element) {
  var bounding = element.getBoundingClientRect();

  return (
  bounding.top >= 0 &&
  bounding.left >= 0 &&
  bounding.bottom <=
  (window.innerHeight || document.documentElement.clientHeight) &&
  bounding.right <=
  (window.innerWidth || document.documentElement.clientWidth)
  );
};

aria.GridCombobox.prototype.startSearch = function () {
  var searchString = this.input.value;

  if (this.shown) {
    this.hideResults();
    this.removeSpinner();
  }

  if (searchString.length > 0) {
    this.showResults();

    let searchMsg = document.createElement('div');
    searchMsg.className = 'result-message';
    searchMsg.setAttribute('role', 'none');
    searchMsg.setAttribute('class', 'city-result-row');
    searchMsg.innerText = this.searchForTitle + ': "' + searchString + '"';
    searchMsg.addEventListener('click', this.handleButtonClick.bind(this))

    this.grid.appendChild(searchMsg);

    this.addSpinner()
  }
}

aria.GridCombobox.prototype.updateResults = function (results) {
  if (typeof results === 'undefined' || results.length == 0) {
    this.removeSpinner();

    let noResultRow = document.createElement('div');
    noResultRow.innerText = 'No results';

    this.grid.appendChild(noResultRow);
  }

  if (typeof results != 'undefined' && results.length) {
    this.removeSpinner();

    for (let row = 0; row < results.length; row++) {
      let resultRow = document.createElement('div');
      resultRow.className = 'city-result-row';
      resultRow.setAttribute('role', 'option');
      resultRow.setAttribute('id', results[row].id);
      //set url param
      resultRow.setAttribute('data-city-code', results[row].id);

      let cityName = `${results[row].name}, ${results[row].country}`;
      if(results[row].region && results[row].region.length>0){
        cityName = `${results[row].name}, ${results[row].region}, ${results[row].country}`;
      }
      resultRow.innerText = cityName;

      this.grid.appendChild(resultRow);
    }
  }

  this.showResults();
};

aria.GridCombobox.prototype.getRowIndex = function (key) {
  var activeRowIndex = this.activeRowIndex;

  switch (key) {
    case aria.KeyCode.UP:
    case aria.KeyCode.LEFT:
      if (activeRowIndex <= 0) {
        activeRowIndex = this.rowsCount - 1;
      } else {
        activeRowIndex--;
      }
      break;
    case aria.KeyCode.DOWN:
    case aria.KeyCode.RIGHT:
      if (activeRowIndex === -1 || activeRowIndex >= this.rowsCount - 1) {
        activeRowIndex = 0;
      } else {
        activeRowIndex++;
      }
  }

  return activeRowIndex;
};

aria.GridCombobox.prototype.getItemAt = function (rowIndex) {
  const allItems = this.grid.querySelectorAll('[role="option"]');
  return allItems[rowIndex] || null;
};

aria.GridCombobox.prototype.selectItem = function (item) {
 
  if (item) {
    let cityCode = $(item).data('city-code');
    if (typeof cityCode !== "undefined") {
      this.searchCity(cityCode);
    }

    this.hideResults();
  }
};

aria.GridCombobox.prototype.hideResults = function () {
  this.gridFocused = false;
  this.shown = false;
  this.activeRowIndex = -1;
  this.grid.innerHTML = '';
  aria.Utils.addClass(this.grid, 'hidden');
  this.input.setAttribute('aria-expanded', 'false');
  this.rowsCount = 0;
  this.input.setAttribute('aria-activedescendant', '');
};

aria.GridCombobox.prototype.showResults = function () {
  aria.Utils.removeClass(this.grid, 'hidden');
  this.input.setAttribute('aria-expanded', 'true');
  this.rowsCount = this.grid.querySelectorAll('[role="option"]').length;
  this.shown = true;
  //show grid if not in view
  if (!this.isElementInView(this.grid)) {
    this.grid.scrollIntoView({behavior: 'smooth', block: 'nearest'});
  }
};

aria.GridCombobox.prototype.removeFocusCell = function (rowIndex) {
  const row = this.getItemAt(rowIndex);
  if (row) {
    aria.Utils.removeClass(row, 'focused');
  }
};

aria.GridCombobox.prototype.focusCell = function (rowIndex) {
  const row = this.getItemAt(rowIndex);
  if (row) {
    aria.Utils.addClass(row, 'focused');

    // Scroll into view logic
    const container = this.grid;
    const rowTop = row.offsetTop;
    const rowBottom = rowTop + row.offsetHeight;

    if (rowTop < container.scrollTop) {
      container.scrollTop = rowTop;
    } else if (rowBottom > container.scrollTop + container.offsetHeight) {
      container.scrollTop = rowBottom - container.offsetHeight;
    }
  }
};

'use strict';
/**
 * @namespace aria
 */

var aria = aria || {};

/**
 * @description
 *  Key code constants
 */
aria.KeyCode = {
  BACKSPACE: 8,
  TAB: 9,
  RETURN: 13,
  SHIFT: 16,
  ESC: 27,
  SPACE: 32,
  PAGE_UP: 33,
  PAGE_DOWN: 34,
  END: 35,
  HOME: 36,
  LEFT: 37,
  UP: 38,
  RIGHT: 39,
  DOWN: 40,
  DELETE: 46,
};

aria.Utils = aria.Utils || {};

// Polyfill src https://developer.mozilla.org/en-US/docs/Web/API/Element/matches
aria.Utils.matches = function (element, selector) {
  if (!Element.prototype.matches) {
    Element.prototype.matches =
    Element.prototype.matchesSelector ||
    Element.prototype.mozMatchesSelector ||
    Element.prototype.msMatchesSelector ||
    Element.prototype.oMatchesSelector ||
    Element.prototype.webkitMatchesSelector ||
    function (s) {
      var matches = element.parentNode.querySelectorAll(s);
      var i = matches.length;
      while (--i >= 0 && matches.item(i) !== this) {
        // empty
      }
      return i > -1;
    };
  }

  return element.matches(selector);
};

aria.Utils.remove = function (item) {
  if (item.remove && typeof item.remove === 'function') {
    return item.remove();
  }
  if (
  item.parentNode &&
  item.parentNode.removeChild &&
  typeof item.parentNode.removeChild === 'function'
  ) {
    return item.parentNode.removeChild(item);
  }
  return false;
};

aria.Utils.isFocusable = function (element) {
  if (element.tabIndex < 0) {
    return false;
  }

  if (element.disabled) {
    return false;
  }

  switch (element.nodeName) {
    case 'A':
      return !!element.href && element.rel != 'ignore';
    case 'INPUT':
      return element.type != 'hidden';
    case 'BUTTON':
    case 'SELECT':
    case 'TEXTAREA':
      return true;
    default:
      return false;
  }
};

aria.Utils.getAncestorBySelector = function (element, selector) {
  if (!aria.Utils.matches(element, selector + ' ' + element.tagName)) {
    // Element is not inside an element that matches selector
    return null;
  }

  // Move up the DOM tree until a parent matching the selector is found
  var currentNode = element;
  var ancestor = null;
  while (ancestor === null) {
    if (aria.Utils.matches(currentNode.parentNode, selector)) {
      ancestor = currentNode.parentNode;
    } else {
      currentNode = currentNode.parentNode;
    }
  }

  return ancestor;
};

aria.Utils.hasClass = function (element, className) {
  return new RegExp('(\\s|^)' + className + '(\\s|$)').test(element.className);
};

aria.Utils.addClass = function (element, className) {
  if (!aria.Utils.hasClass(element, className)) {
    element.className += ' ' + className;
  }
};

aria.Utils.removeClass = function (element, className) {
  var classRegex = new RegExp('(\\s|^)' + className + '(\\s|$)');
  element.className = element.className.replace(classRegex, ' ').trim();
};

aria.Utils.bindMethods = function (object /* , ...methodNames */) {
  var methodNames = Array.prototype.slice.call(arguments, 1);
  methodNames.forEach(function (method) {
    object[method] = object[method].bind(object);
  });
};

aria.GridCombobox.prototype.handleButtonClick = function () {
  this.searchCity();
};

aria.GridCombobox.prototype.searchCity = function (locationCode = '') {

if (typeof locationCode === "number") {
    const url = new URL(window.location.href);
    // Set or update parameters
    url.searchParams.set('q', locationCode);

    // Redirect to the updated URL
    window.location.href = url.toString();
  }
}

aria.GridCombobox.prototype.sendAjax =  async function () {
  var searchString = this.input.value;

  if (searchString.length > 0) {
    const searchBox = this;

    const res = await fetch('https://api.weatherapi.com/v1/search.json?key=39e68c9caad64f5fb3302335263011&q='+ searchString);
    const data = await res.json();
    searchBox.updateResults(data);
  }
}

aria.GridCombobox.prototype.addSpinner = function () {
  let searchLoader = document.createElement('span');
  searchLoader.setAttribute('id', 'city-search-loader');
  this.grid.appendChild(searchLoader)
}

aria.GridCombobox.prototype.removeSpinner = function () {
    const searchLoader = document.getElementById('city-search-loader')
    if (typeof (searchLoader) != 'undefined' && searchLoader !== null) {
        searchLoader.remove();
    }
}