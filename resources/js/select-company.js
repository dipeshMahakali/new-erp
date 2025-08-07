'use strict';

$(document).ready(function () {
  $.ajax({
    type: 'get',
    url: '/select-company/list',
    success: function (response) {
      $('#modalContainer').html(response.data.html);

      const shareProject = document.getElementById('shareProject');

      if (!shareProject) {
        console.error('#shareProject not found');
        return;
      }

      const modal = new bootstrap.Modal(shareProject);
      modal.show();

      $('#shareProject').one('shown.bs.modal', function () {
        const $search = $('#companySearch');
        const $rows = $('#companyList tr');

        $search.focus();

        $(document).on('keydown.companySearch', function (e) {
          if (e.key === '/') {
            e.preventDefault();
            $search.focus();
          }
        });

        $search.on('input', function () {
          const term = $(this).val().toLowerCase();
          $rows.each(function () {
            const text = $(this).text().toLowerCase();
            $(this).toggle(text.includes(term));
          });
        });

        $search.on('keydown', function (e) {
          if (e.key === 'ArrowDown') {
            e.preventDefault();
            const $firstVisible = $rows.filter(':visible').first();
            $firstVisible.focus().addClass('bg-primary-subtle text-white');
          }
        });

        $rows.on('focus', function () {
          $rows.css('outline', 'none');
          $rows.removeClass('bg-primary-subtle text-white border border-2 border-primary rounded');
          $(this).addClass('bg-primary-subtle text-white border border-2 border-primary rounded');
        });

        $rows.on('blur', function () {
          $(this).removeClass('bg-primary-subtle text-white border border-2 border-primary rounded');
        });

        $rows.on('click', function () {
          $rows.removeClass('border border-2 border-primary rounded');
          $(this).addClass('border border-2 border-primary rounded');
        });

        $rows.on('keydown', function (e) {
          if (e.key === 'ArrowDown') {
            e.preventDefault();
            const $next = $(this).nextAll(':visible').first();
            if ($next.length) $next.focus();
          } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            const $prev = $(this).prevAll(':visible').first();
            if ($prev.length) $prev.focus();
          } else if (e.key === 'Enter') {
            e.preventDefault();
            $(this).trigger('click');
          }
        });

        $rows.on('click', function () {
          const companyId = $(this).data('company-id');
          const yearId = $(this).data('year-id');
          setCompanySession(companyId, yearId);
        });

        $rows.on('keydown', function (e) {
          if (e.key === 'Enter') {
            e.preventDefault();
            const companyId = $(this).data('company-id');
            const yearId = $(this).data('year-id');
            setCompanySession(companyId, yearId);
          }
        });
      });
    }
  });
});

const select2Fields = ['#country'];
select2Fields.forEach(initializeSelect2);

function setCompanySession(companyId, yearId) {
  console.log(companyId, yearId);

  // $.ajax({
  //   type: 'POST',
  //   url: '/set-company-session',
  //   data: {
  //     company_id: companyId,
  //     year_id: yearId
  //   },
  //   headers: {
  //     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //   },
  //   success: function (response) {
  //     location.reload();
  //   },
  //   error: function (xhr) {
  //     alert('Session could not be set.');
  //   }
  // });
}
