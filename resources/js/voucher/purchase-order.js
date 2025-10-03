import {
  DateInput,
  initializeSelect2Fields,
  addEllipsis,
  formatDecimal,
  getItem,
  getAccount
} from '../utilities/index.js';

import { DECIMALS, ACCOUNT_TYPE } from '../config.js';

document.addEventListener('DOMContentLoaded', () => {
  new DateInput('.date-format', FINANCIAL_YEAR_START, FINANCIAL_YEAR_END);

  const select2FieldIds = ['broker_id', 'account_id', 'destination_id'];
  const select2FieldClasses = ['item_id', 'condition_id'];

  initializeSelect2Fields(select2FieldIds, '#');
  initializeSelect2Fields(select2FieldClasses, '.');

  $(document).on('blur', '.decimal-format', function () {
    $(this).val(formatDecimal($(this).val(), $(this).data('decimals')));
  });

  // Call calculateTotals after each row calculation
  $(document).on('blur', '.qty, .rate, .inclusive_rate', function () {
    calculateTotals();
  });

  $(document).on('change', '#account_id', async function () {
    const accountId = $(this).val();
    if (!accountId) return;

    try {
      const { data } = await getAccount({ accountId, route: Routes.lookup.account });
      appStore.setAccount(data);
      fillAccountDetails();
      setGstSummaryColumns();
    } catch (err) {
      console.error(err);
      appStore.setAccount(null);
      console.warn('Account data cleared due to error');
    }
  });

  $(document).on('change', '.item_id', async function () {
    const itemId = $(this).val();
    if (!itemId) return;

    try {
      const { data } = await getItem({ itemId, route: Routes.lookup.item });
      appStore.setItem(data);
      appStore.setGST({cgst: data.cgst, sgst: data.sgst, igst: data.igst});
      const $row = $(this).closest('tr');
      $row.find('.unit_name').val(data.unit_name || '');
    } catch (err) {
      appStore.setItem(null);

      console.warn('Item data cleared due to error');
    }
  });

  //   console.log(getAccount({
  //     accountId: 1,
  //     route: getAccountRoute
  //   },
  // ));

  $('#po_number').focus();

  // Event delegation for dynamically added rows
  $(document).on('blur', '.qty, .rate, .inclusive_rate, .amount', function () {
    let $row = $(this).closest('tr');
    calculateRow($row);
  });

  // // Call after row calculation
  // $(document).on('blur', '.qty, .rate, .inclusive_rate', function () {
  //   updateGSTSummary();
  // });
});

class Store {
  constructor() {
    this.gstData = {};
    this.accountData = {};
    this.items = {}; // key = rowId, value = itemData
  }

  // GST
  setGST(gstData) {
    this.gstData = gstData;
  }
  getGST() {
    return this.gstData;
  }

  // Item
  setItem(rowId, itemData) {
    this.items[rowId] = itemData;
  }
  getItem(rowId) {
    return this.items[rowId] || null;
  }
  deleteItem(rowId) {
    delete this.items[rowId];
  }
  getAllItems() {
    return Object.values(this.items);
  }

  // Account
  setAccount(accountData) {
    this.accountData = accountData;
  }
  getAccount() {
    return this.accountData;
  }
}


const appStore = new Store(); // Global store instance

function calculateRow($row) {
  let qty = parseFloat($row.find('.qty').val()) || 0;
  let rate = parseFloat($row.find('.rate').val()) || 0;
  let inclusiveRate = parseFloat($row.find('.inclusive_rate').val()) || 0;
  let amount = parseFloat($row.find('.amount').val()) || 0;

  const itemData = appStore.getItem();
  const accountData = appStore.getAccount();

  if (!itemData || !accountData) return;

  let accountType = accountData.account_transaction_type ?? ACCOUNT_TYPE.LOCAL;
  let cgst = itemData.cgst || 0;
  let sgst = itemData.sgst || 0;
  let igst = itemData.igst || 0;

  let gstPercent = 0;
  if (accountType === ACCOUNT_TYPE.LOCAL) gstPercent = cgst + sgst;
  else if (accountType === ACCOUNT_TYPE.INTERSTATE) gstPercent = igst;

  // CASE 1: Only qty and amount provided
  console.log("qty", qty, "rate", rate, "inclusiveRate", inclusiveRate, "amount", amount);
  
  if (qty > 0 && rate === 0 && inclusiveRate === 0 && amount > 0) {
      rate = amount / qty;
      inclusiveRate = rate * (1 + gstPercent / 100);

      $row.find('.rate').val(formatDecimal(rate, DECIMALS.RATE));
      $row.find('.inclusive_rate').val(formatDecimal(inclusiveRate, DECIMALS.RATE));
      $row.find('.amount').val(formatDecimal(amount, DECIMALS.AMOUNT));
      
  }

  // CASE 2: Inclusive rate is given
  if (inclusiveRate > 0) {
      console.log("case2");
      
    
      rate = inclusiveRate / (1 + gstPercent / 100);
      $row.find('.rate').val(formatDecimal(rate, DECIMALS.RATE));
      amount = qty * rate;
      $row.find('.amount').val(formatDecimal(amount, DECIMALS.AMOUNT));
  } 
  // CASE 3: Rate is given
  else if (rate > 0) {
      inclusiveRate = rate * (1 + gstPercent / 100);
      $row.find('.inclusive_rate').val(formatDecimal(inclusiveRate, DECIMALS.RATE));
      amount = qty * rate;
      $row.find('.amount').val(formatDecimal(amount, DECIMALS.AMOUNT));
  }
}



function updateGSTSummary() {
  let accountData = appStore.getAccount();
  let gstData = appStore.getGST();

  if (!accountData || !accountData.account_transaction_type) return;
  let supplierType = accountData.account_transaction_type === ACCOUNT_TYPE.LOCAL ? ACCOUNT_TYPE.LOCAL : ACCOUNT_TYPE.INTERSTATE;

  $('#item_table_body tr').each(function () {
    let $row = $(this);
    let amount = parseFloat($row.find('.amount').val()) || 0;

    // Example GST percent per row (can be dynamic based on product)
    let gstPercent = parseFloat($row.find('.rate').data('gst') || 5);

    if (!gstData[gstPercent]) gstData[gstPercent] = { taxable: 0, cgst: 0, sgst: 0, igst: 0 };

    gstData[gstPercent].taxable += amount;

    if (supplierType === 'local') {
      gstData[gstPercent].cgst += (amount * gstPercent) / 2 / 100;
      gstData[gstPercent].sgst += (amount * gstPercent) / 2 / 100;
    } else {
      // interstate
      gstData[gstPercent].igst += (amount * gstPercent) / 100;
    }
  });

  // Update header dynamically
  let $header = $('#gst_header_row');
  $header.empty();
  $header.append('<div class="col text-nowrap text-dark x-small">Tax Rate</div>');
  $header.append('<div class="col text-nowrap text-dark x-small">Taxable Amt.</div>');
  if (supplierType === 'local') {
    $header.append('<div class="col text-nowrap text-dark x-small">CGST</div>');
    $header.append('<div class="col text-nowrap text-dark x-small">SGST</div>');
  } else {
    $header.append('<div class="col text-nowrap text-dark x-small">IGST</div>');
  }

  // Update values
  let $container = $('#gst_values_container');
  $container.empty();

  let totalTaxable = 0,
    totalCgst = 0,
    totalSgst = 0,
    totalIgst = 0;

  for (let rate in gstData) {
    let data = gstData[rate];
    totalTaxable += data.taxable;
    totalCgst += data.cgst;
    totalSgst += data.sgst;
    totalIgst += data.igst;
    let rateDisplay = supplierType === 'local' ? `${rate / 2}% + ${rate / 2}%` : `${rate}%`;
    let rowHtml = `<div class="row text-center pt-2 small">
            <div class="col text-dark x-small">${rateDisplay}</div>
            <div class="col text-dark x-small">${data.taxable.toFixed(2)}</div>`;

    if (supplierType === 'local') {
      rowHtml += `<div class="col text-dark x-small">${data.cgst.toFixed(2)}</div>
                        <div class="col text-dark x-small">${data.sgst.toFixed(2)}</div>`;
    } else {
      rowHtml += `<div class="col text-dark x-small">${data.igst.toFixed(2)}</div>`;
    }

    rowHtml += `</div>`;
    $container.append(rowHtml);
  }

  // Update totals row
  let $totalRow = $('#gst_total_row');
  $totalRow.empty();
  $totalRow.append('<div class="col text-dark x-small">Total</div>');
  $totalRow.append(`<div class="col text-dark x-small">${totalTaxable.toFixed(2)}</div>`);
  if (supplierType === 'local') {
    $totalRow.append(`<div class="col text-dark x-small">${totalCgst.toFixed(2)}</div>`);
    $totalRow.append(`<div class="col text-dark x-small">${totalSgst.toFixed(2)}</div>`);
  } else {
    $totalRow.append(`<div class="col text-dark x-small">${totalIgst.toFixed(2)}</div>`);
  }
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

function setGstSummaryColumns() {
  let $header = $('#gst_header_row');
  let $totalRow = $('#gst_total_row');

  $header.empty();
  $totalRow.empty();


  // Common columns
  $header.append('<div class="col text-nowrap text-dark x-small">Tax Rate</div>');
  $header.append('<div class="col text-nowrap text-dark x-small">Taxable Amt.</div>');

  $totalRow.append('<div class="col text-dark x-small">Total</div>');
  $totalRow.append(`<div class="col text-dark x-small" id="gst_summary_taxable_value">0.00</div>`);

  const accountData = appStore.getAccount();
  
  if (!accountData) return;
  if(!accountData.account_transaction_type) return;
  const accountType = accountData.account_transaction_type === ACCOUNT_TYPE.LOCAL ? ACCOUNT_TYPE.LOCAL : ACCOUNT_TYPE.INTERSTATE;
  if (!accountType) return;

  // Local → CGST + SGST
  if (accountType === ACCOUNT_TYPE.LOCAL) {
    $header.append('<div class="col text-nowrap text-dark x-small">CGST</div>');
    $header.append('<div class="col text-nowrap text-dark x-small">SGST</div>');

    $totalRow.append(`<div class="col text-dark x-small" id="gst_summary_cgst">0.00</div>`);
    $totalRow.append(`<div class="col text-dark x-small" id="gst_summary_sgst">0.00</div>`);
  }
  // Interstate → IGST
  else {
    $header.append('<div class="col text-nowrap text-dark x-small">IGST</div>');

    $totalRow.append(`<div class="col text-dark x-small" id="gst_summary_igst">0.00</div>`);
  }
}


// Optional: calculate totals
function calculateTotals() {
  let totalAmount = 0;
  $('#item_table_body tr').each(function () {
    let amount = parseFloat($(this).find('.amount').val()) || 0;
    totalAmount += amount;
  });
}