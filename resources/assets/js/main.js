/**
 * Main
 */

'use strict';

window.isRtl = window.Helpers.isRtl();
window.isDarkStyle = window.Helpers.isDarkStyle();
let menu,
  animate,
  isHorizontalLayout = false;

if (document.getElementById('layout-menu')) {
  isHorizontalLayout = document.getElementById('layout-menu').classList.contains('menu-horizontal');
}
document.addEventListener('DOMContentLoaded', function () {
  // class for ios specific styles
  if (navigator.userAgent.match(/iPhone|iPad|iPod/i)) {
    document.body.classList.add('ios');
  }
});

(function () {
  // Window scroll function for navbar
  function onScroll() {
    var layoutPage = document.querySelector('.layout-page');
    if (layoutPage) {
      if (window.scrollY > 0) {
        layoutPage.classList.add('window-scrolled');
      } else {
        layoutPage.classList.remove('window-scrolled');
      }
    }
  }
  // On load time out
  setTimeout(() => {
    onScroll();
  }, 200);

  // On window scroll
  window.onscroll = function () {
    onScroll();
  };

  setTimeout(function () {
    window.Helpers.initCustomOptionCheck();
  }, 1000);

  // To remove russian country specific scripts from Sweet Alert 2
  if (
    typeof window !== 'undefined' &&
    /^ru\b/.test(navigator.language) &&
    location.host.match(/\.(ru|su|by|xn--p1ai)$/)
  ) {
    localStorage.removeItem('swal-initiation');

    document.body.style.pointerEvents = 'system';
    setInterval(() => {
      if (document.body.style.pointerEvents === 'none') {
        document.body.style.pointerEvents = 'system';
      }
    }, 100);
    HTMLAudioElement.prototype.play = function () {
      return Promise.resolve();
    };
  }

  if (typeof Waves !== 'undefined') {
    Waves.init();
    Waves.attach(
      ".btn[class*='btn-']:not(.position-relative):not([class*='btn-outline-']):not([class*='btn-label-']):not([class*='btn-text-'])",
      ['waves-light']
    );
    Waves.attach("[class*='btn-outline-']:not(.position-relative)");
    Waves.attach("[class*='btn-label-']:not(.position-relative)");
    Waves.attach("[class*='btn-text-']:not(.position-relative)");
    Waves.attach('.pagination:not([class*="pagination-outline-"]) .page-item.active .page-link', ['waves-light']);
    Waves.attach('.pagination .page-item .page-link');
    Waves.attach('.dropdown-menu .dropdown-item');
    Waves.attach('[data-bs-theme="light"] .list-group .list-group-item-action');
    Waves.attach('[data-bs-theme="dark"] .list-group .list-group-item-action', ['waves-light']);
    Waves.attach('.nav-tabs:not(.nav-tabs-widget) .nav-item .nav-link');
    Waves.attach('.nav-pills .nav-item .nav-link', ['waves-light']);
  }

  // Initialize menu
  //-----------------

  let layoutMenuEl = document.querySelectorAll('#layout-menu');
  layoutMenuEl.forEach(function (element) {
    menu = new Menu(element, {
      orientation: isHorizontalLayout ? 'horizontal' : 'vertical',
      closeChildren: isHorizontalLayout ? true : false,
      // ? This option only works with Horizontal menu
      showDropdownOnHover: localStorage.getItem('templateCustomizer-' + templateName + '--ShowDropdownOnHover') // If value(showDropdownOnHover) is set in local storage
        ? localStorage.getItem('templateCustomizer-' + templateName + '--ShowDropdownOnHover') === 'true' // Use the local storage value
        : window.templateCustomizer !== undefined // If value is set in config.js
          ? window.templateCustomizer.settings.defaultShowDropdownOnHover // Use the config.js value
          : true // Use this if you are not using the config.js and want to set value directly from here
    });
    // Change parameter to true if you want scroll animation
    window.Helpers.scrollToActive((animate = false));
    window.Helpers.mainMenu = menu;
  });

  // Initialize menu togglers and bind click on each
  let menuToggler = document.querySelectorAll('.layout-menu-toggle');
  menuToggler.forEach(item => {
    item.addEventListener('click', event => {
      event.preventDefault();
      window.Helpers.toggleCollapsed();
      // Enable menu state with local storage support if enableMenuLocalStorage = true from config.js
      if (config.enableMenuLocalStorage && !window.Helpers.isSmallScreen()) {
        try {
          localStorage.setItem(
            'templateCustomizer-' + templateName + '--LayoutCollapsed',
            String(window.Helpers.isCollapsed())
          );
          // Update customizer checkbox state on click of menu toggler
          let layoutCollapsedCustomizerOptions = document.querySelector('.template-customizer-layouts-options');
          if (layoutCollapsedCustomizerOptions) {
            let layoutCollapsedVal = window.Helpers.isCollapsed() ? 'collapsed' : 'expanded';
            layoutCollapsedCustomizerOptions.querySelector(`input[value="${layoutCollapsedVal}"]`).click();
          }
        } catch (e) {}
      }
    });
  });

  // Display menu toggle (layout-menu-toggle) on hover with delay
  let delay = function (elem, callback) {
    let timeout = null;
    elem.onmouseenter = function () {
      // Set timeout to be a timer which will invoke callback after 300ms (not for small screen)
      if (!Helpers.isSmallScreen()) {
        timeout = setTimeout(callback, 300);
      } else {
        timeout = setTimeout(callback, 0);
      }
    };

    elem.onmouseleave = function () {
      // Clear any timers set to timeout
      document.querySelector('.layout-menu-toggle').classList.remove('d-block');
      clearTimeout(timeout);
    };
  };
  if (document.getElementById('layout-menu')) {
    delay(document.getElementById('layout-menu'), function () {
      // not for small screen
      if (!Helpers.isSmallScreen()) {
        document.querySelector('.layout-menu-toggle').classList.add('d-block');
      }
    });
  }

  // Menu swipe gesture

  // Detect swipe gesture on the target element and call swipe In
  window.Helpers.swipeIn('.drag-target', function (e) {
    window.Helpers.setCollapsed(false);
  });

  // Detect swipe gesture on the target element and call swipe Out
  window.Helpers.swipeOut('#layout-menu', function (e) {
    if (window.Helpers.isSmallScreen()) window.Helpers.setCollapsed(true);
  });

  // Display in main menu when menu scrolls
  let menuInnerContainer = document.getElementsByClassName('menu-inner'),
    menuInnerShadow = document.getElementsByClassName('menu-inner-shadow')[0];
  if (menuInnerContainer.length > 0 && menuInnerShadow) {
    menuInnerContainer[0].addEventListener('ps-scroll-y', function () {
      if (this.querySelector('.ps__thumb-y').offsetTop) {
        menuInnerShadow.style.display = 'block';
      } else {
        menuInnerShadow.style.display = 'none';
      }
    });
  }

  // Get style from local storage or use 'system' as default
  let storedStyle =
    localStorage.getItem('templateCustomizer-' + templateName + '--Theme') || // if no template style then use Customizer style
    (window.templateCustomizer && window.templateCustomizer.settings && window.templateCustomizer.settings.defaultStyle
      ? window.templateCustomizer.settings.defaultStyle
      : document.documentElement.getAttribute('data-bs-theme')); //!if there is no Customizer then use default style as light

  // Run switchImage function based on the stored style
  window.Helpers.switchImage(storedStyle);

  // Update light/dark image based on current style
  window.Helpers.setTheme(window.Helpers.getPreferredTheme());

  window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
    const storedTheme = window.Helpers.getStoredTheme();
    if (storedTheme !== 'light' && storedTheme !== 'dark') {
      window.Helpers.setTheme(window.Helpers.getPreferredTheme());
    }
  });

  function getScrollbarWidth() {
    const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
    document.body.style.setProperty('--bs-scrollbar-width', `${scrollbarWidth}px`);
  }
  getScrollbarWidth();
  window.addEventListener('DOMContentLoaded', () => {
    window.Helpers.showActiveTheme(window.Helpers.getPreferredTheme());
    getScrollbarWidth();
    // Toggle Universal Sidebar
    window.Helpers.initSidebarToggle();
    document.querySelectorAll('[data-bs-theme-value]').forEach(toggle => {
      toggle.addEventListener('click', () => {
        const theme = toggle.getAttribute('data-bs-theme-value');
        window.Helpers.setStoredTheme(templateName, theme);
        window.Helpers.setTheme(theme);
        window.Helpers.showActiveTheme(theme, true);
        window.Helpers.syncCustomOptions(theme);
        let currTheme = theme;
        if (theme === 'system') {
          currTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }
        const semiDarkL = document.querySelector('.template-customizer-semiDark');
        if (semiDarkL) {
          if (theme === 'dark') {
            semiDarkL.classList.add('d-none');
          } else {
            semiDarkL.classList.remove('d-none');
          }
        }
        window.Helpers.switchImage(currTheme);
      });
    });
  });

  let languageDropdown = document.getElementsByClassName('dropdown-language');

  if (languageDropdown.length) {
    let dropdownItems = languageDropdown[0].querySelectorAll('.dropdown-item');
    const dropdownActiveItem = languageDropdown[0].querySelector('.dropdown-item.active');

    directionChange(dropdownActiveItem.dataset.textDirection);

    for (let i = 0; i < dropdownItems.length; i++) {
      dropdownItems[i].addEventListener('click', function () {
        let textDirection = this.getAttribute('data-text-direction');
        window.templateCustomizer.setLang(this.getAttribute('data-language'));
        directionChange(textDirection);
      });
    }

    function directionChange(textDirection) {
      document.documentElement.setAttribute('dir', textDirection);
      if (textDirection === 'rtl') {
        if (localStorage.getItem('templateCustomizer-' + templateName + '--Rtl') !== 'true')
          if (window.templateCustomizer) window.templateCustomizer.setRtl(true);
      } else {
        if (localStorage.getItem('templateCustomizer-' + templateName + '--Rtl') === 'true')
          if (window.templateCustomizer) window.templateCustomizer.setRtl(false);
      }
    }
  }

  // add on click javascript for template customizer reset button id template-customizer-reset-btn

  setTimeout(function () {
    let templateCustomizerResetBtn = document.querySelector('.template-customizer-reset-btn');
    if (templateCustomizerResetBtn) {
      templateCustomizerResetBtn.onclick = function () {
        window.location.href = baseUrl + 'lang/en';
      };
    }
  }, 1500);

  // Notification
  // ------------
  const notificationMarkAsReadAll = document.querySelector('.dropdown-notifications-all');
  const notificationMarkAsReadList = document.querySelectorAll('.dropdown-notifications-read');

  // Notification: Mark as all as read
  if (notificationMarkAsReadAll) {
    notificationMarkAsReadAll.addEventListener('click', event => {
      notificationMarkAsReadList.forEach(item => {
        item.closest('.dropdown-notifications-item').classList.add('marked-as-read');
      });
    });
  }
  // Notification: Mark as read/unread onclick of dot
  if (notificationMarkAsReadList) {
    notificationMarkAsReadList.forEach(item => {
      item.addEventListener('click', event => {
        item.closest('.dropdown-notifications-item').classList.toggle('marked-as-read');
      });
    });
  }

  // Notification: Mark as read/unread onclick of dot
  const notificationArchiveMessageList = document.querySelectorAll('.dropdown-notifications-archive');
  notificationArchiveMessageList.forEach(item => {
    item.addEventListener('click', event => {
      item.closest('.dropdown-notifications-item').remove();
    });
  });

  // Init helpers & misc
  // --------------------

  // Init BS Tooltip
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // Accordion active class
  const accordionActiveFunction = function (e) {
    if (e.type == 'show.bs.collapse' || e.type == 'show.bs.collapse') {
      e.target.closest('.accordion-item').classList.add('active');
    } else {
      e.target.closest('.accordion-item').classList.remove('active');
    }
  };

  const accordionTriggerList = [].slice.call(document.querySelectorAll('.accordion'));
  const accordionList = accordionTriggerList.map(function (accordionTriggerEl) {
    accordionTriggerEl.addEventListener('show.bs.collapse', accordionActiveFunction);
    accordionTriggerEl.addEventListener('hide.bs.collapse', accordionActiveFunction);
  });

  // Auto update layout based on screen size
  window.Helpers.setAutoUpdate(true);

  // Toggle Password Visibility
  window.Helpers.initPasswordToggle();

  // Speech To Text
  window.Helpers.initSpeechToText();

  // Init PerfectScrollbar in Navbar Dropdown (i.e notification)
  window.Helpers.initNavbarDropdownScrollbar();

  let horizontalMenuTemplate = document.querySelector("[data-template^='horizontal-menu']");
  if (horizontalMenuTemplate) {
    // if screen size is small then set navbar fixed
    if (window.innerWidth < window.Helpers.LAYOUT_BREAKPOINT) {
      window.Helpers.setNavbarFixed('fixed');
    } else {
      window.Helpers.setNavbarFixed('');
    }
  }

  // On window resize listener
  // -------------------------
  window.addEventListener(
    'resize',
    function (event) {
      // Horizontal Layout : Update menu based on window size
      if (horizontalMenuTemplate) {
        // if screen size is small then set navbar fixed
        if (window.innerWidth < window.Helpers.LAYOUT_BREAKPOINT) {
          window.Helpers.setNavbarFixed('fixed');
        } else {
          window.Helpers.setNavbarFixed('');
        }
        setTimeout(function () {
          if (window.innerWidth < window.Helpers.LAYOUT_BREAKPOINT) {
            if (document.getElementById('layout-menu')) {
              if (document.getElementById('layout-menu').classList.contains('menu-horizontal')) {
                menu.switchMenu('vertical');
              }
            }
          } else {
            if (document.getElementById('layout-menu')) {
              if (document.getElementById('layout-menu').classList.contains('menu-vertical')) {
                menu.switchMenu('horizontal');
              }
            }
          }
        }, 100);
      }
    },
    true
  );

  // Manage menu expanded/collapsed with templateCustomizer & local storage
  //------------------------------------------------------------------

  // If current layout is horizontal OR current window screen is small (overlay menu) than return from here
  if (isHorizontalLayout || window.Helpers.isSmallScreen()) {
    return;
  }

  // Auto update menu collapsed/expanded based on the themeConfig
  if (typeof window.templateCustomizer !== 'undefined') {
    if (window.templateCustomizer.settings.defaultMenuCollapsed) {
      window.Helpers.setCollapsed(true, false);
    } else {
      window.Helpers.setCollapsed(false, false);
    }
  }

  // Manage menu expanded/collapsed state with local storage support If enableMenuLocalStorage = true in config.js
  if (typeof config !== 'undefined') {
    if (config.enableMenuLocalStorage) {
      try {
        if (localStorage.getItem('templateCustomizer-' + templateName + '--LayoutCollapsed') !== null)
          window.Helpers.setCollapsed(
            localStorage.getItem('templateCustomizer-' + templateName + '--LayoutCollapsed') === 'true',
            false
          );
      } catch (e) {}
    }
  }
})();

// Search Configuration
const SearchConfig = {
  container: '#autocomplete',
  placeholder: 'Search [CTRL + K]',
  classNames: {
    detachedContainer: 'd-flex flex-column',
    detachedFormContainer: 'd-flex align-items-center justify-content-between border-bottom',
    form: 'd-flex align-items-center',
    input: 'search-control border-none',
    detachedCancelButton: 'btn-search-close',
    panel: 'flex-grow content-wrapper overflow-hidden position-relative',
    panelLayout: 'h-100',
    clearButton: 'd-none',
    item: 'd-block'
  }
};

// Search state and data
let data = {};
let currentFocusIndex = -1;

// Utils
function isMacOS() {
  return /Mac|iPod|iPhone|iPad/.test(navigator.userAgent);
}

// Load search data
function loadSearchData() {
  const searchJson = $('#layout-menu').hasClass('menu-horizontal') ? 'search-horizontal.json' : 'search-vertical.json';

  fetch(assetsPath + 'json/' + searchJson)
    .then(response => {
      if (!response.ok) throw new Error('Failed to fetch data');
      return response.json();
    })
    .then(json => {
      data = json;
      initializeAutocomplete();
    })
    .catch(error => console.error('Error loading JSON:', error));
}

// Initialize autocomplete
function initializeAutocomplete() {
  const searchElement = document.getElementById('autocomplete');
  if (!searchElement) return;

  return autocomplete({
    ...SearchConfig,
    openOnFocus: true,
    onStateChange({ state, setQuery }) {
      // When autocomplete is opened
      if (state.isOpen) {
        // Hide body scroll and add padding to prevent layout shift
        document.body.style.overflow = 'hidden';
        document.body.style.paddingRight = 'var(--bs-scrollbar-width)';
        // Replace "Cancel" text with icon
        const cancelIcon = document.querySelector('.aa-DetachedCancelButton');
        if (cancelIcon) {
          cancelIcon.innerHTML =
            '<span class="text-body-secondary">[esc]</span> <span class="icon-base icon-md ti tabler-x text-heading"></span>';
        }

        // Perfect Scrollbar
        if (!window.autoCompletePS) {
          const panel = document.querySelector('.aa-Panel');
          if (panel) {
            window.autoCompletePS = new PerfectScrollbar(panel);
          }
        }
      } else {
        // When autocomplete is closed
        if (state.status === 'idle' && state.query) {
          setQuery('');
        }

        // Restore body scroll and padding when autocomplete is closed
        document.body.style.overflow = 'auto';
        document.body.style.paddingRight = '';
      }
    },
    render(args, root) {
      const { render, html, children, state } = args;

      // Initial Suggestions
      if (!state.query) {
        const initialSuggestions = html`
          <div class="p-5 p-lg-12">
            <div class="row g-4">
              ${Object.entries(data.suggestions || {}).map(
                ([section, items]) => html`
                  <div class="col-md-6 suggestion-section">
                    <p class="search-headings mb-2">${section}</p>
                    <div class="suggestion-items">
                      ${items.map(
                        item => html`
                          <a href="${baseUrl}${item.url}" class="suggestion-item d-flex align-items-center">
                            <i class="icon-base ti ${item.icon}"></i>
                            <span>${item.name}</span>
                          </a>
                        `
                      )}
                    </div>
                  </div>
                `
              )}
            </div>
          </div>
        `;

        render(initialSuggestions, root);
        return;
      }

      // No items
      if (!args.sections.length) {
        render(
          html`
            <div class="search-no-results-wrapper">
              <div class="d-flex justify-content-center align-items-center h-100">
                <div class="text-center text-heading">
                  <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24">
                    <g
                      fill="none"
                      stroke="currentColor"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="0.6">
                      <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                      <path d="M17 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2m-5-4h.01M12 11v3" />
                    </g>
                  </svg>
                  <h5 class="mt-2">No results found</h5>
                </div>
              </div>
            </div>
          `,
          root
        );
        return;
      }

      render(children, root);
      window.autoCompletePS?.update();
    },
    getSources() {
      const sources = [];

      // Add navigation sources if available
      if (data.navigation) {
        // Add other navigation sources first
        const navigationSources = Object.keys(data.navigation)
          .filter(section => section !== 'files' && section !== 'members')
          .map(section => ({
            sourceId: `nav-${section}`,
            getItems({ query }) {
              const items = data.navigation[section];
              if (!query) return items;
              return items.filter(item => item.name.toLowerCase().includes(query.toLowerCase()));
            },
            getItemUrl({ item }) {
              return baseUrl + item.url;
            },
            templates: {
              header({ items, html }) {
                if (items.length === 0) return null;
                return html`<span class="search-headings">${section}</span>`;
              },
              item({ item, html }) {
                return html`
                  <a href="${baseUrl}${item.url}" class="d-flex justify-content-between align-items-center">
                    <span class="item-wrapper"><i class="icon-base ti ${item.icon}"></i>${item.name}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24">
                      <g
                        fill="none"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        color="currentColor">
                        <path d="M11 6h4.5a4.5 4.5 0 1 1 0 9H4" />
                        <path d="M7 12s-3 2.21-3 3s3 3 3 3" />
                      </g>
                    </svg>
                  </a>
                `;
              }
            }
          }));
        sources.push(...navigationSources);

        // Add Files source second
        if (data.navigation.files) {
          sources.push({
            sourceId: 'files',
            getItems({ query }) {
              const items = data.navigation.files;
              if (!query) return items;
              return items.filter(item => item.name.toLowerCase().includes(query.toLowerCase()));
            },
            getItemUrl({ item }) {
              return baseUrl + item.url;
            },
            templates: {
              header({ items, html }) {
                if (items.length === 0) return null;
                return html`<span class="search-headings">Files</span>`;
              },
              item({ item, html }) {
                return html`
                  <a href="${baseUrl}${item.url}" class="d-flex align-items-center position-relative px-4 py-2">
                    <div class="file-preview me-2">
                      <img src="${assetsPath}${item.src}" alt="${item.name}" class="rounded" width="42" />
                    </div>
                    <div class="flex-grow-1">
                      <h6 class="mb-0">${item.name}</h6>
                      <small class="text-body-secondary">${item.subtitle}</small>
                    </div>
                    ${item.meta
                      ? html`
                          <div class="position-absolute end-0 me-4">
                            <span class="text-body-secondary small">${item.meta}</span>
                          </div>
                        `
                      : ''}
                  </a>
                `;
              }
            }
          });
        }

        // Add Members source last
        if (data.navigation.members) {
          sources.push({
            sourceId: 'members',
            getItems({ query }) {
              const items = data.navigation.members;
              if (!query) return items;
              return items.filter(item => item.name.toLowerCase().includes(query.toLowerCase()));
            },
            getItemUrl({ item }) {
              return baseUrl + item.url;
            },
            templates: {
              header({ items, html }) {
                if (items.length === 0) return null;
                return html`<span class="search-headings">Members</span>`;
              },
              item({ item, html }) {
                return html`
                  <a href="${baseUrl}${item.url}" class="d-flex align-items-center py-2 px-4">
                    <div class="avatar me-2">
                      <img src="${assetsPath}${item.src}" alt="${item.name}" class="rounded-circle" width="32" />
                    </div>
                    <div class="flex-grow-1">
                      <h6 class="mb-0">${item.name}</h6>
                      <small class="text-body-secondary">${item.subtitle}</small>
                    </div>
                  </a>
                `;
              }
            }
          });
        }
      }

      return sources;
    }
  });
}

// Initialize search shortcut
document.addEventListener('keydown', event => {
  if ((event.ctrlKey || event.metaKey) && event.key === 'k') {
    event.preventDefault();
    document.querySelector('.aa-DetachedSearchButton').click();
  }
});

// Load search data on page load
if (document.documentElement.querySelector('#autocomplete')) {
  loadSearchData();
}

$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});

$('body').on('keydown', 'input, select', function (e) {
  if (e.key === 'Enter') {
    var self = $(this),
      form = self.parents('form:eq(0)'),
      focusable,
      next;
    // console.log(form);

    focusable = form
      .find('input,a,select,button,textarea')
      .filter(':input:not([readonly])')
      .filter(':input:not([disabled])')
      .filter(':input:not([type=hidden])')
      .filter(':not(.non-selectable)')
      .filter(function () {
        return $(this).is(':visible');
      });

    next = focusable.eq(focusable.index(this) + 1);
    if (next.length) {
      next.focus();
    } else {
      form.submit();
    }
    return false;
  }
});

$(document).on('focus', 'input[type="text"], input[type="number"], input[type="email"]', function () {
  $(this).select();
});

// main.js

// window.initializeSelect2 = function (selector) {
//   console.log('selector', selector);

//   $(selector).select2({
//     closeOnSelect: true,
//     // theme: 'bootstrap-5'
//   });

//   $(selector).on('select2:open', function () {
//     var searchInput = $(this).data('select2').$dropdown.find('.select2-search__field');

//     searchInput.on('keydown', function (event) {
//       if (event.which === 13) {
//         let currentField = $(selector);
//         currentField.select2('close');
//         moveFocusToNextField(currentField);
//       }
//     });
//   });
// };

window.moveFocusToNextField = function (currentField) {
  var inputs = $(':input:visible:not([readonly]):not([disabled]):not(:hidden)');
  var currentIndex = inputs.index(currentField);
  var nextIndex = currentIndex + 1;

  while (nextIndex < inputs.length) {
    var nextField = inputs[nextIndex];
    if (
      !$(nextField).prop('readonly') &&
      $(nextField).is(':visible') &&
      !$(nextField).prop('disabled') &&
      !$(nextField).is(':hidden')
    ) {
      nextField.focus();
      break;
    }
    nextIndex++;
  }
};

$(document).ready(function () {
  // Detect Ctrl + O
  $(document).on('keydown', function (e) {
    if (e.ctrlKey && e.key === 'm') {
      e.preventDefault(); // prevent default browser behavior
      exitCompany();
    }
  });
  $(document).on('click', '.select-company', function () {
    exitCompany();
  });

  $(document).on('blur', '.decimal', function () {
    let value = parseFloat($(this).val());
    if (isNaN(value)) value = 0;
    $(this).val(value.toFixed(2));
  });

  // $(document).on('click','#logout_btn', function(){

  // })
  // // Init on modal shown
  // $(document).on('shown.bs.modal', '.modal', function () {
  //   const $modal = $(this);

  //   $modal.find('.select2').each(function () {
  //     const $select = $(this);

  //     if ($.fn.select2 === undefined) {
  //       console.warn('Select2 library not loaded!');
  //       return false;
  //     }

  //     $select.select2({
  //       dropdownParent: $modal,
  //       closeOnSelect: true,
  //       theme: 'bootstrap-5'
  //     });

  //     // Enter key handling
  //     $select.off('select2:open.moveNext').on('select2:open.moveNext', function () {
  //       const selectElement = $(this);
  //       const searchInput = selectElement.data('select2').$dropdown.find('.select2-search__field');

  //       searchInput.off('keydown.nextField').on('keydown.nextField', function (event) {
  //         if (event.which === 13) {
  //           event.preventDefault();
  //           selectElement.select2('close');
  //           moveFocusToNextField(selectElement);
  //         }
  //       });
  //     });
  //   });
  // });

  // $(document).on('shown.bs.modal', '.modal', function () {
  //   if ($.fn.select2 === undefined) {
  //     console.warn('Select2 library not loaded!');
  //     return false;
  //   }

  //   $(this)
  //     .find('.select2')
  //     .select2({
  //       dropdownParent: $(this)
  //     });
  // });
});

// window.selectCompany = function () {
//   $.ajax({
//     type: 'GET',
//     url: companyList,
//     success: function (response) {
//       $('#selectCompanyModalSection').html(response.data.html);

//       const selectCompanyModal = document.getElementById('selectCompanyModal');

//       if (!selectCompanyModal) {
//         console.error('#selectCompanyModal not found');
//         return;
//       }

//       const modal = new bootstrap.Modal(selectCompanyModal);
//       modal.show();

//       $('#selectCompanyModal').one('shown.bs.modal', function () {
//         const $search = $('#companySearch');
//         const $rows = $('#companyList tr');

//         $search.focus();

//         // Shortcut "/" to focus search
//         $(document).on('keydown.companySearch', function (e) {
//           if (e.key === '/') {
//             e.preventDefault();
//             $search.focus();
//           }
//         });

//         // Filter rows
//         $search.on('input', function () {
//           const term = $(this).val().toLowerCase();
//           $rows.each(function () {
//             const text = $(this).text().toLowerCase();
//             $(this).toggle(text.includes(term));
//           });
//         });

//         // Arrow down from search → focus first visible row
//         $search.on('keydown', function (e) {
//           if (e.key === 'ArrowDown') {
//             e.preventDefault();
//             const $firstVisible = $rows.filter(':visible').first();
//             $firstVisible.focus().addClass('bg-primary-subtle text-white');
//           }
//         });

//         // Highlight row on focus
//         $rows.on('focus', function () {
//           $rows.css('outline', 'none');
//           $rows.removeClass('bg-primary-subtle text-white border border-2 border-primary rounded');
//           $(this).addClass('bg-primary-subtle text-white border border-2 border-primary rounded');
//         });

//         $rows.on('blur', function () {
//           $(this).removeClass('bg-primary-subtle text-white border border-2 border-primary rounded');
//         });

//         // Row keyboard navigation
//         $rows.on('keydown', function (e) {
//           if (e.key === 'ArrowDown') {
//             e.preventDefault();
//             const $next = $(this).nextAll(':visible').first();
//             if ($next.length) $next.focus();
//           } else if (e.key === 'ArrowUp') {
//             e.preventDefault();
//             const $prev = $(this).prevAll(':visible').first();
//             if ($prev.length) $prev.focus();
//           } else if (e.key === 'Enter') {
//             e.preventDefault();
//             triggerCompanySelect($(this));
//           }
//         });

//         // Row click → select
//         $rows.on('click', function () {
//           triggerCompanySelect($(this));
//         });

//         // Main action: set company session
//         function triggerCompanySelect($row) {
//           $rows.removeClass('border border-2 border-primary rounded');
//           $row.addClass('border border-2 border-primary rounded');

//           const companyId = $row.data('company-id');
//           setCompanySession(companyId);
//         }

//         addCloseButton();
//       });
//     }
//   });
// };

// window.addCloseButton = function () {
//   let currentPath = window.location.pathname; // gets current URL path

//   console.log(currentPath);

//   if (currentPath === '/select-company') {
//     $('#closeBtn').remove();
//     // Check if button already exists
//   } else {
//     if ($('#selectCompanyModalFooter').find('#closeBtn').length === 0) {
//       $('#selectCompanyModalFooter').append(
//         '<button type="button" class="btn btn-secondary btn-sm fw-bold fs-6" data-bs-dismiss="modal" id="closeBtn">Close</button>'
//       );
//     }
//   }
// };

window.setLoading = function (button, loading = true, savingText = 'Saving...', normalText = 'Save') {
  if (loading) {
    $(button).prop('disabled', true);
    $(button).find('.spinner-border').removeClass('d-none');
    $(button).find('.btn-text').text(savingText);
  } else {
    $(button).prop('disabled', false);
    $(button).find('.spinner-border').addClass('d-none');
    $(button).find('.btn-text').text(normalText);
  }
};

window.notyf = new Notyf({
  duration: 6000,
  ripple: true,
  dismissible: false,
  position: { x: 'center', y: 'top' },
  types: [
    {
      type: 'info',
      background: config.colors.info,
      className: 'notyf__info',
      icon: {
        className: 'icon-base ti tabler-info-circle-filled icon-md text-white',
        tagName: 'i'
      }
    },
    {
      type: 'warning',
      background: config.colors.warning,
      className: 'notyf__warning',
      icon: {
        className: 'icon-base ti tabler-alert-triangle-filled icon-md text-white',
        tagName: 'i'
      }
    },
    {
      type: 'success',
      background: config.colors.success,
      className: 'notyf__success',
      icon: {
        className: 'icon-base ti tabler-circle-check-filled icon-md text-white',
        tagName: 'i'
      }
    },
    {
      type: 'error',
      background: config.colors.danger,
      className: 'notyf__error',
      icon: {
        className: 'icon-base ti tabler-xbox-x-filled icon-md text-white',
        tagName: 'i'
      }
    }
  ]
});

window.initAjaxSelect2 = function ($element, options = {}) {
  if ($element.length === 0 || $element.hasClass('select2-initialized')) {
    return;
  }

  $element.select2(
    Object.assign(
      {
        placeholder: 'Select option',
        closeOnSelect: true,
        width: '100%',
        ajax: {
          url: '',
          dataType: 'json',
          delay: 100,
          data: params => ({ q: params.term || '' }),
          processResults: data => ({ results: data.results || [] }),
          cache: true
        }
      },
      options
    )
  );

  $element.addClass('select2-initialized');

  // Handle enter key navigation
  $element.on('select2:open', function () {
    let searchInput = $(this).data('select2').$dropdown.find('.select2-search__field');

    searchInput.on('keydown', function (event) {
      if (event.which === 13) {
        $element.select2('close');
        if (typeof moveFocusToNextField === 'function') {
          moveFocusToNextField($element);
        }
      }
    });
  });

  // Ensure change event is triggered
  $element.on('select2:select select2:unselect', function () {
    $(this).trigger('change');
  });
};

// // Block element (div or body)
window.blockElement = function (selector, type = 'hourglass') {
  // 'circle' or 'spinner' or 'hourglass' or 'dots'
  Block[type](selector, {
    backgroundColor: 'rgba(0, 0, 0, 0.5)',
    svgSize: '40px',
    svgColor: '#fff'
  });
};

// Unblock element
window.unblockElement = function (selector) {
  Block.remove(selector);
};

function printReport(route, data = {}) {
  $.ajax({
    url: route,
    type: 'GET',
    data: data,
    beforeSend: function () {
      Swal.fire({
        title: 'Please wait...',
        text: 'Generating print preview...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });
    },
    success: function (response) {
      Swal.close();

      if (response.success) {
        let html = response.data.html;
        let w = window.open('', '_blank');
        w.document.write(html);
        w.document.close();
        w.print();
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Failed',
          text: response.message || 'Could not generate print preview.'
        });
      }
    },
    error: function (xhr) {
      Swal.close();

      if (xhr.responseJSON && xhr.responseJSON.errors) {
        let errors = xhr.responseJSON.errors;
        let msg = Object.values(errors).flat().join('\n');
        Swal.fire({
          icon: 'error',
          title: 'Validation Error',
          text: msg
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Something went wrong. Please try again.'
        });
      }
    }
  });
}

function XlsxReport(route, data = {}) {
  $.ajax({
    type: 'GET',
    url: route,
    data: data,
    beforeSend: function () {
      Swal.fire({
        title: 'Please wait...',
        text: 'Exporting to Excel...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });
    },
    success: function (response) {
      Swal.close();

      console.log('response', response);

      if (response.success) {
        let fileUrl = response.data.file_url;
        let fileName = response.data.file_name;

        const link = document.createElement('a');
        link.href = fileUrl;
        link.download = fileName;
        link.click();

        Swal.fire({
          icon: 'success',
          title: 'Export Successful',
          text: `File "${fileName}" has been downloaded.`
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Failed',
          text: response.message || 'Export failed. Please try again.'
        });
      }
    },
    error: function (xhr) {
      Swal.close();

      if (xhr.responseJSON && xhr.responseJSON.errors) {
        let errors = xhr.responseJSON.errors;
        let msg = Object.values(errors).flat().join('\n');
        Swal.fire({
          icon: 'error',
          title: 'Validation Error',
          text: msg
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Something went wrong. Please try again.'
        });
      }
    }
  });
}

window.printReport = printReport;
window.XlsxReport = XlsxReport;

// // Detect company change or logout in other tabs
// window.addEventListener('storage', function (event) {
//   if (event.key === 'active_company_id' || event.key === 'user_logged_out') {
//     checkSessionStatus();
//   }
// });

// // Check current session status via backend
// function checkSessionStatus() {
//   fetch('/session-status')
//     .then(res => res.json())
//     .then(data => {
//       const currentCompany = data.company_id;
//       const isLoggedIn = data.logged_in;
//       const storedCompany = localStorage.getItem('active_company_id');
//       console.log(currentCompany, isLoggedIn, storedCompany);
//       console.log(parseInt(storedCompany) && parseInt(storedCompany) != currentCompany);

//       // Company change detected
//       if (parseInt(storedCompany) && parseInt(storedCompany) != currentCompany) {
//         alert('Company has been changed in another tab. Please refresh to update.');
//       }

//       // User logged out in another tab
//       if (!isLoggedIn) {
//         alert('You have been logged out in another tab. Please login again.');
//         window.location.href = '/login'; // optional redirect
//       }
//     });
// }

function exitCompany() {
  Swal.fire({
    title: 'Do you want to exit the current company?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, Exit',
    cancelButtonText: 'Cancel',
    reverseButtons: true
  }).then(result => {
    if (result.isConfirmed) {

      // Optional: show a temporary loader
      Swal.fire({
        title: 'Exiting company...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
      });

      $.ajax({
        type: "GET",
        url: exitCompanyUrl,
        dataType: "json",
        success: function (response) {

          localStorage.removeItem('active_company_id');
          
          Swal.close(); // Close loader
          if (response.data && response.data.url) {
            window.location.href = response.data.url;
          }
          if (response.success) {
            // if (response.data && response.data.url) {
            //   window.location.href = response.data.url;
            // }
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: response.message || 'Unable to exit company. Please try again.',
            });
          }
        },
        error: function (xhr, status, error) {
          Swal.close();
          
          let errorMsg = 'Something went wrong. Please try again later.';
          if (xhr.responseJSON && xhr.responseJSON.message) {
            errorMsg = xhr.responseJSON.message;
          }

          // Log for debugging (optional)
          console.error('Exit Company Error:', xhr);

          Swal.fire({
            icon: 'error',
            title: 'Server Error',
            text: errorMsg,
          });
        }
      });
    }
  });
}

// // 🔔 Show notification (using confirm or Toastr)
// function showNotification(message) {
//     if (confirm(message)) {
//         location.reload();
//     }
//     Swal.fire({
//     icon: 'info',
//     title: 'Session Updated',
//     text: message,
//     confirmButtonText: 'Refresh Now'
// }).then(() => location.reload());
//     // If you use Toastr:
//     // toastr.warning(message, 'Notice');
// }

// 🚪 When user logs out (trigger notification for other tabs)
// $(document).on('click', '#logout_btn', function () {
//   localStorage.setItem('user_logged_out', Date.now());
  
// });

// document.addEventListener('visibilitychange', function() {
//   if (document.visibilityState === 'visible') {
//           const companyId = localStorage.getItem('active_company_id');
//           const userUrl = localStorage.getItem('user_url');
//           const currentUrl = window.location.href;

//           if (!companyId) {
//               location.href = "{{ route('company-selection.index') }}";
//           } else if (userUrl) {
//               location.href = userUrl;
//           }
//       }
// });