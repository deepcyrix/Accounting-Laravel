class Common {
    get options() {
      return {};
    }
  
    constructor(options = {}) {
      this.settings = Object.assign(this.options, options);
      this._init();
    }
    _init() {
      this._initDropdownAsSelect();
      this._initDropdownSubMenu();
    }
  
    // Dropdown submenu
    _initDropdownSubMenu() {
      if (jQuery().submenupicker) {
        jQuery('[data-submenu]').submenupicker();
      }
    }
  
    _initDropdownAsSelect() {
      // data-childSelector provides a way to set inner item selector of button. Used as a span in datatables per page count to provide both data-bs-toggle=dropdown and data-bs-toggle=tooltip.
      // data-setActive provides a way to enable or disable setting active class. Used in tab navigation dropdowns since tabs should set active class themself otherwise they don't work.
      document.querySelectorAll('.dropdown-as-select .dropdown-menu a').forEach((element) => {
        element.addEventListener('click', (event) => {
          event.preventDefault();
          const currentTarget = event.currentTarget;
          const selText = currentTarget.textContent;
          const parent = currentTarget.closest('.dropdown-as-select');
          let childSelector = '';
          if (parent.getAttribute('data-childSelector')) {
            childSelector = ' ' + parent.getAttribute('data-childSelector');
          }
          parent.querySelector('[data-bs-toggle="dropdown"]' + childSelector).innerHTML = selText;
          parent.querySelectorAll('a').forEach((anchor) => {
            anchor.classList.remove('active');
          });
          if (parent.getAttribute('data-setActive') !== 'false') {
            currentTarget.classList.add('active');
          }
        });
      });
      document.querySelectorAll('.dropdown-as-select').forEach((element) => {
        let childSelector = '';
        if (element.getAttribute('data-childSelector')) {
          childSelector = ' ' + element.getAttribute('data-childSelector');
        }
        element.querySelector('[data-bs-toggle="dropdown"]' + childSelector).innerHTML = element.querySelector('.dropdown-menu a.active').textContent;
      });
    }
  }