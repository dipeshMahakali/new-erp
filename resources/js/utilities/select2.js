/**
 * Initialize Select2 fields with custom behavior
 * @param {string[]} select2Ids - Array of element IDs (without #)
 *  @param {string} str - Array of element IDs (without #)
 */

export function initializeSelect2Fields(select2Ids,prefix = '#') {
  if (!Array.isArray(select2Ids)) return;

  select2Ids.forEach(elementId => {
    let selector = `${prefix}${elementId}`;

    // Wrap and initialize select2
    $(selector).each(function () {
      let $this = $(this);
      $this.wrap('<div class="position-relative"></div>').select2({
        dropdownParent: $this.parent()
      });
    });

    // Handle Enter key inside search input
    $(selector).on('select2:open', function () {
      let searchInput = $(this).data('select2').$dropdown.find('.select2-search__field');

      searchInput.on('keydown', function (event) {
        if (event.which === 13) {
          $(selector).select2('close');

          if (typeof moveFocusToNextField === 'function') {
            moveFocusToNextField($(selector));
          }
        }
      });
    });
  });
}
