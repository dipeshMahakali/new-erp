import { DateInput, initializeSelect2Fields } from '../utilities/index.js';

document.addEventListener('DOMContentLoaded', () => {
  new DateInput('.date-format', fiscalYearStart, fiscalYearEnd);

  const select2Ids = ['broker_id','account_id'];

  initializeSelect2Fields(select2Ids);

$('#account_id_city').html('Dargam Jnamkdsf ')

$('#po_number').focus();

});
