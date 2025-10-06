import {
  DateInput,
  initializeSelect2Fields,
  addEllipsis,
  formatDecimal,
  getItem,
  getAccount,
  toNumber,
  formatIndianNumber,
  appStore
} from '../utilities/index.js';

import { DECIMALS, ACCOUNT_TYPE } from '../config.js';

document.addEventListener('DOMContentLoaded', () => {
  new DateInput('.date-format', FINANCIAL_YEAR_START, FINANCIAL_YEAR_END);

  const select2FieldIds = ['broker_id', 'account_id', 'destination_id'];
  const select2FieldClasses = ['item_id', 'condition_id'];

  initializeSelect2Fields(select2FieldIds, '#');
  initializeSelect2Fields(select2FieldClasses, '.');

  // --- ACCOUNT CHANGE ---
  $(document).on('change', '#account_id', async function () {
    const accountId = $(this).val();
    if (!accountId) return;

    try {
      const { data } = await getAccount({
        accountId,
        route: Routes.lookup.account
      });

      appStore.setAccount(data);
      fillAccountDetails();

      // Recalculate all rows because GST type may change
      recalculateAllRows(true); // force full recalculation
    } catch (err) {
      appStore.setAccount(null);
      console.warn('Account data cleared due to error', err);
    }
  });

  // --- ITEM CHANGE ---
  $(document).on('change', '.item_id', async function () {
    const itemId = $(this).val();
    const { $row, rowId } = getRowContext(this);

    // Clear any previous data
    appStore.deleteItem(rowId);
    if (!itemId) {
      recalculateAllRows();
      return;
    }

    try {
      const { data } = await getItem({ itemId, route: Routes.lookup.item });
      appStore.setItem(rowId, { ...data });
      $row.find('.unit_name').val(data.unit_name || '');

      // Recalculate this row after item data fetched
      const rowCtx = { $row, rowId, changedField: 'itemChanged' };
      calculateRow(rowCtx);
    } catch (err) {
      appStore.setItem(rowId, null);
      console.warn('Item data cleared due to error', err);
    }
  });

  // --- INPUT CHANGE (qty/rate/inclusive_rate/amount) ---
  $(document).on('blur', '.qty, .rate, .inclusive_rate, .amount', function () {
    const rowCtx = getRowContext(this);
    calculateRow(rowCtx);
  });

  // --- FORM VALIDATION

  const itemForm = document.getElementById('item_form');
  const itemFormValidation = FormValidation.formValidation(itemForm, {
    fields: {
      date: { validators: { notEmpty: { message: 'Required Field' } } },
      account_id: { validators: { notEmpty: { message: 'Required Field' } } },
      delivery_days: {
        validators: { notEmpty: { message: 'Required Field' } }
      },
      destination_id: {
        validators: { notEmpty: { message: 'Required Field' } }
      }
    },
    plugins: {
      trigger: new FormValidation.plugins.Trigger(),
      bootstrap5: new FormValidation.plugins.Bootstrap5({
        eleValidClass: '',
        rowSelector: '.form-control-validation'
      }),
      autoFocus: new FormValidation.plugins.AutoFocus()
      // submitButton: new FormValidation.plugins.SubmitButton(),
    },
    init: instance => {
      instance.on('plugins.message.placed', function (e) {
        if (e.element.parentElement.classList.contains('input-group')) {
          e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
        }
      });
    }
  });

  // $("#item_form").on("submit", function (e) {
  //   e.preventDefault();
  //   console.log("form submit");

  //   itemFormValidation.validate().then(function (status) {
  //     if (status !== "Valid") return;

  //     let valid = true;
  //     let firstInvalidField = null;

  //     $("#item_table tbody tr").each(function (index, row) {
  //       const item = $(row).find(".item_id");
  //       const qty = $(row).find(".qty");
  //       const rate = $(row).find(".rate");
  //       const amount = $(row).find(".amount");

  //       if (!item.val()) {
  //         valid = false;
  //         if (!firstInvalidField) firstInvalidField = item;
  //         showNotification(`Row ${index + 1}: Product is required`);
  //         return false;
  //       }

  //       if (!qty.val() || parseFloat(qty.val()) <= 0) {
  //         valid = false;
  //         if (!firstInvalidField) firstInvalidField = qty;
  //         showNotification(`Row ${index + 1}: Qty should be greater than 0`);
  //         return false;
  //       }

  //       if (!rate.val() || parseFloat(rate.val()) <= 0) {
  //         valid = false;
  //         if (!firstInvalidField) firstInvalidField = rate;
  //         showNotification(`Row ${index + 1}: Rate should be greater than 0`);
  //         return false;
  //       }
  //     });

  //     if (!valid) {
  //       firstInvalidField.focus();
  //       return false;
  //     }

  //     // All valid, submit form
  //     $("#item_form")[0].submit();
  //   });
  // });

  // Separate function to validate all table rows

  // Main form submit
  // $('#item_form').on('submit', function (e) {
  //   e.preventDefault();
  //   console.log('form submit');

  //   itemFormValidation.validate().then(status => {
  //     if (status !== 'Valid') return;

  //     const firstInvalidField = validateItemRows();
  //     if (firstInvalidField) {
  //       firstInvalidField.focus();
  //       return false;
  //     }

  //     let formData = $(this).serializeArray();

  //     $.ajax({
  //       type: "POST",
  //       url: Routes.purchaseOrder.store,
  //       data : formData,
  //       dataType: "dataType",
  //       success: function (response) {
  //         console.log(response);

  //       }
  //     });
  //   });
  // });
  let uuid = $('#uuid').val();
  let url = formMode === 'create' ? billSundryStore : billSundryUpdate(uuid);
  let method = formMode === 'create' ? 'POST' : 'PUT';

  $.ajax({
    url: url,
    type: method,
    data: formData,
    beforeSend: function () {
      setLoading(
        '#save_btn',
        true,
        formMode === 'create' ? 'Saving..' : 'Updating..',
        formMode === 'create' ? 'Save' : 'Update'
      );
    },
    success: function (response) {
      $('#bill_sundry_modal').modal('hide');
      notyf.open({
        type: 'success',
        message: response.message ?? (formMode === 'create' ? 'Saved successfully!' : 'Updated successfully!')
      });

      if ($.fn.dataTable.isDataTable('#bill_sundry_table')) {
        var table = $('#bill_sundry_table').DataTable();
        table.draw(false);
      }
    },
    error: function (xhr) {
      $('.text-danger').remove();
      if (xhr.status === 422) {
        $.each(xhr.responseJSON.errors, function (key, messages) {
          let input = $(`#bill_sundry_form [name="${key}"]`);
          if (input.length) input.after(`<span class="text-danger">${messages[0]}</span>`);
        });
      } else {
        notyf.open({ type: 'error', message: xhr.responseJSON?.message ?? 'Oops, something went wrong!' });
      }
    },
    complete: function () {
      setLoading(
        '#save_btn',
        false,
        formMode === 'create' ? 'Saving' : 'Updating',
        formMode === 'create' ? 'Save' : 'Update'
      );
    }
  });

  $('#po_number').focus();
});

function validateItemRows() {
  const rows = $('#item_table tbody tr').toArray();
  for (let i = 0; i < rows.length; i++) {
    const row = $(rows[i]);
    const item = row.find('.item_id');
    const qty = row.find('.qty');
    const rate = row.find('.rate');

    if (!item.val()) {
      showNotification(`Row ${i + 1}: Product is required`);
      return item; // return the invalid field
    }

    if (!qty.val() || parseFloat(qty.val()) <= 0) {
      showNotification(`Row ${i + 1}: Qty should be greater than 0`);
      return qty;
    }

    if (!rate.val() || parseFloat(rate.val()) <= 0) {
      showNotification(`Row ${i + 1}: Rate should be greater than 0`);
      return rate;
    }
  }

  return null; // all valid
}

function showNotification(message) {
  if (typeof notyf !== 'undefined') {
    notyf.open({
      type: 'error',
      message: message
    });
  }
}

// ========================== CALCULATION ==============================

function calculateRow(rowCtx) {
  const { $row, rowId, changedField } = rowCtx;

  let qty = toNumber($row.find('.qty').val(), DECIMALS.QTY);
  let rate = toNumber($row.find('.rate').val(), DECIMALS.RATE);
  let inclusiveRate = toNumber($row.find('.inclusive_rate').val(), DECIMALS.RATE);
  let amount = toNumber($row.find('.amount').val(), DECIMALS.AMOUNT);

  const itemData = appStore.getItem(rowId);
  const accountData = appStore.getAccount();
  if (!accountData) return;

  let accountType = accountData.account_transaction_type ?? ACCOUNT_TYPE.LOCAL;
  let cgst = toNumber(itemData?.cgst);
  let sgst = toNumber(itemData?.sgst);
  let igst = toNumber(itemData?.igst);
  let gstPercent = accountType === ACCOUNT_TYPE.LOCAL ? cgst + sgst : igst;

  // Sanitize negative values
  qty = Math.max(qty, 0);
  rate = Math.max(rate, 0);
  inclusiveRate = Math.max(inclusiveRate, 0);
  amount = Math.max(amount, 0);

  // Precision control
  function round(value, decimals = 2) {
    return Number(Number(value).toFixed(decimals));
  }

  // Full precision variables
  let preciseRate = rate;
  let preciseInclusiveRate = inclusiveRate;
  let preciseAmount = amount;

  switch (changedField) {
    case 'rate':
      preciseRate = round(rate, 2);
      preciseInclusiveRate = round(preciseRate * (1 + gstPercent / 100), 2);
      preciseAmount = round(qty * preciseRate, 2);
      break;

    case 'inclusiveRate':
      preciseInclusiveRate = round(inclusiveRate, 2);
      preciseRate = round(preciseInclusiveRate / (1 + gstPercent / 100), 2);
      preciseAmount = round(qty * preciseRate, 2);
      break;

    case 'amount':
      if (qty > 0) {
        preciseRate = round(amount / qty, 2);
        preciseInclusiveRate = round(preciseRate * (1 + gstPercent / 100), 2);
        preciseAmount = round(qty * preciseRate, 2);
      }
      break;

    case 'itemChanged':
    case 'accountChanged':
    default:
      // Recalculate based on current GST type and existing values
      preciseRate = round(rate, 2);
      preciseInclusiveRate = round(preciseRate * (1 + gstPercent / 100), 2);
      preciseAmount = round(qty * preciseRate, 2);
      break;
  }

  const displayRate = formatDecimal(preciseRate, DECIMALS.RATE);
  const displayInclusiveRate = formatDecimal(preciseInclusiveRate, DECIMALS.RATE);
  const displayAmount = formatDecimal(preciseAmount, DECIMALS.AMOUNT);

  $row.find('.rate').val(displayRate);
  $row.find('.inclusive_rate').val(displayInclusiveRate);
  $row.find('.amount').val(displayAmount);

  // Store both display and precise values
  appStore.setItem(rowId, {
    ...itemData,
    qty,
    rate: displayRate,
    inclusiveRate: displayInclusiveRate,
    amount: displayAmount,
    _preciseRate: preciseRate,
    _preciseInclusiveRate: preciseInclusiveRate,
    _preciseAmount: preciseAmount,
    cgst,
    sgst,
    igst
  });

  console.log(`Row ${rowId} recalculated (GST ${gstPercent}%)`);
  updateGSTSummary();
  calculateTotals();
}

// ========================== GST SUMMARY ==============================

function updateGSTSummary() {
  const accountData = appStore.getAccount();
  if (!accountData || !accountData.account_transaction_type) return;

  const supplierType =
    accountData.account_transaction_type === ACCOUNT_TYPE.LOCAL ? ACCOUNT_TYPE.LOCAL : ACCOUNT_TYPE.INTERSTATE;

  const gstSummary = {}; // key = gstPercent, value = { taxable, cgst, sgst, igst }

  // Loop through items using precise amounts
  Object.entries(appStore.items).forEach(([rowId, item]) => {
    if (!item) return;

    const qty = toNumber(item.qty, DECIMALS.QTY);
    const preciseRate = item._preciseRate ?? toNumber(item.rate, DECIMALS.RATE);
    const cgst = toNumber(item.cgst);
    const sgst = toNumber(item.sgst);
    const igst = toNumber(item.igst);
    const preciseAmount = qty * preciseRate;
    const gstPercent = supplierType === ACCOUNT_TYPE.LOCAL ? cgst + sgst : igst;

    if (!gstSummary[gstPercent]) {
      gstSummary[gstPercent] = { taxable: 0, cgst: 0, sgst: 0, igst: 0 };
    }

    gstSummary[gstPercent].taxable += preciseAmount;
    if (supplierType === ACCOUNT_TYPE.LOCAL) {
      gstSummary[gstPercent].cgst += (preciseAmount * cgst) / 100;
      gstSummary[gstPercent].sgst += (preciseAmount * sgst) / 100;
    } else {
      gstSummary[gstPercent].igst += (preciseAmount * igst) / 100;
    }
  });

  appStore.setGST(gstSummary);

  // --- Update Header ---
  const $header = $('#gst_header_row');
  $header.empty();
  $header.append('<div class="col text-nowrap text-dark x-small">Tax Rate</div>');
  $header.append('<div class="col text-nowrap text-dark x-small">Taxable Amt.</div>');

  if (supplierType === ACCOUNT_TYPE.LOCAL) {
    $header.append('<div class="col text-nowrap text-dark x-small">CGST</div>');
    $header.append('<div class="col text-nowrap text-dark x-small">SGST</div>');
  } else {
    $header.append('<div class="col text-nowrap text-dark x-small">IGST</div>');
  }

  // --- Update GST rows ---
  const $container = $('#gst_values_container');
  $container.empty();

  let totalTaxable = 0,
    totalCgst = 0,
    totalSgst = 0,
    totalIgst = 0;

  Object.entries(gstSummary).forEach(([rate, data]) => {
    totalTaxable += data.taxable;
    totalCgst += data.cgst;
    totalSgst += data.sgst;
    totalIgst += data.igst;

    const rateDisplay =
      supplierType === ACCOUNT_TYPE.LOCAL
        ? `${(rate / 2).toFixed(2)}% + ${(rate / 2).toFixed(2)}%`
        : `${parseFloat(rate).toFixed(2)}%`;

    let rowHtml = `
      <div class="row text-center pt-2 small">
        <div class="col text-dark x-small text-nowrap">${rateDisplay}</div>
        <div class="col text-dark x-small text-nowrap">${formatIndianNumber(data.taxable, DECIMALS.AMOUNT)}</div>`;

    if (supplierType === ACCOUNT_TYPE.LOCAL) {
      rowHtml += `
        <div class="col text-dark x-small text-nowrap">${formatIndianNumber(data.cgst, DECIMALS.AMOUNT)}</div>
        <div class="col text-dark x-small text-nowrap">${formatIndianNumber(data.sgst, DECIMALS.AMOUNT)}</div>`;
    } else {
      rowHtml += `
        <div class="col text-dark x-small text-nowrap">${formatIndianNumber(data.igst, DECIMALS.AMOUNT)}</div>`;
    }

    rowHtml += `</div>`;
    $container.append(rowHtml);
  });

  // --- Totals ---
  const $totalRow = $('#gst_total_row');
  $totalRow.empty();
  $totalRow.append('<div class="col text-dark x-small">Total</div>');
  $totalRow.append(
    `<div class="col text-dark x-small text-nowrap">${formatIndianNumber(totalTaxable, DECIMALS.AMOUNT)}</div>`
  );

  if (supplierType === ACCOUNT_TYPE.LOCAL) {
    $totalRow.append(
      `<div class="col text-dark x-small text-nowrap">${formatIndianNumber(totalCgst, DECIMALS.AMOUNT)}</div>`
    );
    $totalRow.append(
      `<div class="col text-dark x-small text-nowrap">${formatIndianNumber(totalSgst, DECIMALS.AMOUNT)}</div>`
    );
  } else {
    $totalRow.append(
      `<div class="col text-dark x-small text-nowrap">${formatIndianNumber(totalIgst, DECIMALS.AMOUNT)}</div>`
    );
  }
}

// ========================== HELPERS ==============================

function recalculateAllRows(forceFull = false) {
  const accountData = appStore.getAccount();
  if (!accountData) {
    console.warn('No account data — skipping recalculation.');
    return;
  }

  $('#item_table_body tr').each(function () {
    const $row = $(this);
    const rowId = $row.data('row-id');
    const itemData = appStore.getItem(rowId);

    // Skip rows without valid item
    if (!itemData && !forceFull) return;

    const rowCtx = {
      $row,
      rowId,
      changedField: forceFull ? 'accountChanged' : ''
    };

    calculateRow(rowCtx);
  });

  // Always refresh GST and totals
  updateGSTSummary();
  calculateTotals();
}

function getRowContext(el) {
  const $input = $(el);
  const $row = $input.closest('tr');

  let changedField = '';
  if ($input.hasClass('qty')) changedField = 'qty';
  else if ($input.hasClass('rate')) changedField = 'rate';
  else if ($input.hasClass('inclusive_rate')) changedField = 'inclusiveRate';
  else if ($input.hasClass('amount')) changedField = 'amount';

  return {
    $row,
    rowId: $row.data('row-id'),
    changedField
  };
}

function fillAccountDetails() {
  const data = appStore.getAccount();

  $('#account_id_city').html('');
  $('#account_id_type').html('');
  if (!data) return;
  let city = data.city ?? '';
  let accountTransactionType = data.account_transaction_type == ACCOUNT_TYPE.INTERSTATE ? 'OGS' : 'LOCAL';

  $('#account_id_city').html(addEllipsis(city, 20));
  $('#account_id_type').html(addEllipsis(accountTransactionType, 10));
}

function calculateTotals() {
  let totalQty = 0;
  let totalAmount = 0;

  $('#item_table_body tr').each(function () {
    const $row = $(this);
    const qty = toNumber($row.find('.qty').val(), DECIMALS.QTY);
    const amount = toNumber($row.find('.amount').val(), DECIMALS.AMOUNT);

    totalQty += qty;
    totalAmount += amount;
  });

  $('#total_qty').html(formatIndianNumber(totalQty, DECIMALS.QTY));
  $('#total_amount').html(formatIndianNumber(totalAmount, DECIMALS.AMOUNT));
}
