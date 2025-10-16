import {
  DateInput,
  initializeSelect2Fields,
  addEllipsis,
  formatDecimal,
  getItem,
  getAccount,
  toNumber,
  formatIndianNumber,
  appStore,
  formatDateToYMD,
  formatDateToDMY,
  calculateDueDate,
  allowDecimalInput,
  isWithinFY
} from '../utilities/index.js';

import { DECIMALS, ACCOUNT_TYPE } from '../config.js';

document.addEventListener('DOMContentLoaded', () => {
  console.log("page load");
  
  new DateInput('.date-format', FINANCIAL_YEAR_START, FINANCIAL_YEAR_END);

  $(document).on('blur', '#order_date', function () {
    let orderDate = $(this).val();
    if (!orderDate) return;
    orderDate = formatDateToYMD(orderDate);

    if (orderDate && !isWithinFY(orderDate, FINANCIAL_YEAR_START, FINANCIAL_YEAR_END)) {
      let startFormatted = formatDateToDMY(FINANCIAL_YEAR_START);
      let endFormatted = formatDateToDMY(FINANCIAL_YEAR_END);
      showNotification(
        `Order Date must be within the <u><strong>Financial year</strong><u> : <br>(${startFormatted} to ${endFormatted})`
      );

      $(this).val('');
      $('#due_date').val('');
    }
  });

  const select2FieldIds = ['broker_id', 'account_id', 'destination_id','purchase_order_id'];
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

  // --- INPUT CHANGE (quantity/rate/inclusive_rate/amount) ---
  $(document).on('blur', '.quantity, .rate, .inclusive_rate, .amount', function () {
    const rowCtx = getRowContext(this);
    calculateRow(rowCtx);
  });

  $(document).on('blur', '#order_date, #delivery_days', function () {
    let orderDate = $('#order_date').val();
    let deliveryDays = $('#delivery_days').val();
    if (orderDate && deliveryDays) {
      let dueDate = calculateDueDate(orderDate, deliveryDays);
      $('#due_date').val(dueDate);
    } else {
      $('#due_date').val('');
    }
  });

  const purchaseOrderForm = document.getElementById('purchase_order_form');
  const purchaseOrderFormValidation = FormValidation.formValidation(purchaseOrderForm, {
    fields: {
      order_date: { validators: { notEmpty: { message: 'Required Field' } } },
      account_id: { validators: { notEmpty: { message: 'Required Field' } } },
      broker_id: { validators: { notEmpty: { message: 'Required Field' } } },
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

  // Main form submit
  $('#purchase_order_form').on('submit', function (e) {
    e.preventDefault();

    const formData = $(this).serializeArray();
    // formData.push({ name: 'tax_type', value: appStore.getAccount()?.account_transaction_type ?? '' });
    // formData.push({ name: 'item_data', value: JSON.stringify(appStore.items) });

    purchaseOrderFormValidation.validate().then(function (status) {
      if (status !== 'Valid') return;

      let valid = true;

      const firstInvalidField = validateItemRows();
      if (firstInvalidField) {
        firstInvalidField.focus();
        return false;
      }

      if (!valid) {
        firstInvalidField.focus();
        return false;
      }

      let formMode = $('#form_mode').val(); // 'create' or 'edit'
      let uuid = $('#uuid').val();
      let url = formMode === 'create' ? Routes.purchaseOrder.store : billSundryUpdate(uuid);
      let method = formMode === 'create' ? 'POST' : 'PUT';

      //Order Date to YMD Format
      formData.forEach(field => {
        if (field.name === 'order_date') {
          field.value = formatDateToYMD(field.value);
        }
        if (field.name === 'due_date') {
          field.value = formatDateToYMD(field.value);
        }
      });

      //Due Date to YMD Format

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
          console.log(response.data.order_serial);

          // Assume response.data.order_no contains the new purchase order number
          Swal.fire({
            title: 'Purchase Order Saved!',
            html: `Purchase Order <strong>${response.data.order_serial}</strong> has been created successfully.`,
            icon: 'success',
            showCancelButton: true,
            confirmButtonText: 'OK',

            focusCancel: true, // focus on Cancel button
            allowOutsideClick: false, // prevent click outside modal to dismiss
            allowEscapeKey: true // pressing ESC will dismiss (and we handle it)
          }).then(result => {
            location.reload();
          });
        },
        error: function (xhr) {
          if (xhr.status === 422) {
            let errors = [];

            $.each(xhr.responseJSON.errors, function (key, messages) {
              // Convert field keys to readable labels
              let label = formatFieldLabel(key);
              errors.push(`<li><strong>${label}</strong>: ${messages[0]}</li>`);
            });

            showErrorModal(errors); // show all errors in modal
          } else {
            alert('Something went wrong. Please try again.');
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
    });
  });

  if($('#po_number')){
    $('#po_number').focus();
  }

  if($('#purchase_order_id')){
    $('#purchase_order_id').focus();
  }
  
  const purchaseOrderId = $('#purchase_order_id').val();

  if (purchaseOrderId) {
      loadPurchaseOrderData(purchaseOrderId);
  }

  $('#purchase_order_id').on('change', function() {
      const id = $(this).val();
      if (id) {
          loadPurchaseOrderData(id);
      }
  });

  function loadPurchaseOrderData(id) {
      $.ajax({
          url: Routes.purchaseOrder.edit(purchaseOrderId),
          method: 'GET',
          data: { purchase_order_id: purchaseOrderId },
          success: function(response) {
              if(response.success) {
                  // Populate form fields here
                  const data = response.data;
                  console.log(data);
                  // Example:
                  // $('#broker_id').val(data.broker_id).trigger('change');
              }
          },
          error: function(err) {
              console.error('Error loading purchase order', err);
          }
      });
  }
});

// Simple field labels
const fieldLabels = {
  uuid: 'UUID',
  account_id: 'Account',
  order_date: 'Order Date',
  due_date: 'Due Date',
  contract_number: 'Contract Number',
  broker_id: 'Broker',
  destination_id: 'Destination',
  delivery_days: 'Delivery Days',
  remarks: 'Remarks'
};

// Function to format nested array fields like items.0.unit_name
function formatFieldLabel(field) {
  if (fieldLabels[field]) {
    return fieldLabels[field];
  }

  // Check for array pattern like items.0.unit_name
  const arrayPattern = field.match(/(\w+)\.(\d+)\.(\w+)/);
  if (arrayPattern) {
    const arrayName = arrayPattern[1]; // items
    const index = parseInt(arrayPattern[2]) + 1; // 0 → 1
    const subField = arrayPattern[3]; // unit_name

    // Optional: define subField labels
    const subFieldLabels = {
      item_id: 'Item',
      quantity: 'Quantity',
      rate: 'Rate',
      unit_name: 'Unit Name',
      amount: 'Amount',
      inclusive_rate: 'Inclusive Rate',
      condition_id: 'Condition'
    };

    return `Item ${index}: ${subFieldLabels[subField] ?? subField.replace(/_/g, ' ')}`;
  }

  // Fallback for other fields
  return field.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
}
function showErrorModal(errors) {
  // Remove existing modal if any
  $('#validationErrorModal').remove();

  // Build modal HTML with improved spacing
  let errorHtml = `
    <div class="modal fade" id="validationErrorModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
          <div class="modal-header bg-danger bg-opacity-10 border-bottom border-danger border-opacity-25 py-3">
            <div class="d-flex align-items-center">
              <div class="bg-danger bg-opacity-10 rounded-circle p-2 me-2">
                <i class="fa-solid fa-circle-exclamation text-danger"></i>
              </div>
              <h6 class="modal-title fw-semibold text-danger mb-0">
                Validation Errors
              </h6>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <div class="d-flex align-items-start mb-3">
              <i class="fa-solid fa-info-circle text-muted me-2 mt-1"></i>
              <p class="text-muted small mb-0">
                Please correct the following errors before proceeding:
              </p>
            </div>
            <div class="bg-white rounded p-3 border border-danger border-opacity-10">
              ${errors
                .map(
                  (error, index) => `
                <div class="d-flex align-items-start bg-danger bg-opacity-10 rounded p-3 ${index === errors.length - 1 ? '' : 'mb-2'}">
                  <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 me-3" style="width: 24px; height: 24px;">
                    <i class="fa-solid fa-xmark text-danger" style="font-size: 0.75rem;"></i>
                  </div>
                  <span class="text-dark small">${error}</span>
                </div>
              `
                )
                .join('')}
            </div>
          </div>
          <div class="modal-footer bg-white border-top border-opacity-25 py-3">
            <button type="button" class="btn btn-danger px-4 py-2" data-bs-dismiss="modal">
              <i class="fa-solid fa-check me-2"></i>Understood
            </button>
          </div>
        </div>
      </div>
    </div>
  `;

  $('body').append(errorHtml);
  let modal = new bootstrap.Modal(document.getElementById('validationErrorModal'));
  modal.show();
}

allowDecimalInput('.decimal-format');

function validateItemRows() {
  const rows = $('#item_table tbody tr').toArray();
  for (let i = 0; i < rows.length; i++) {
    const row = $(rows[i]);
    const item = row.find('.item_id');
    const quantity = row.find('.quantity');
    const rate = row.find('.rate');

    if (!item.val()) {
      showNotification(`Row ${i + 1}: Product is required`);
      return item; // return the invalid field
    }

    if (!quantity.val() || parseFloat(quantity.val()) <= 0) {
      showNotification(`Row ${i + 1}: Quantity should be greater than 0`);
      return quantity;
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

  let quantity = toNumber($row.find('.quantity').val(), DECIMALS.QTY);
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
  quantity = Math.max(quantity, 0);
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
      preciseAmount = round(quantity * preciseRate, 2);
      break;

    case 'inclusiveRate':
      preciseInclusiveRate = round(inclusiveRate, 2);
      preciseRate = round(preciseInclusiveRate / (1 + gstPercent / 100), 2);
      preciseAmount = round(quantity * preciseRate, 2);
      break;

    case 'amount':
      if (quantity > 0) {
        preciseRate = round(amount / quantity, 2);
        preciseInclusiveRate = round(preciseRate * (1 + gstPercent / 100), 2);
        preciseAmount = round(quantity * preciseRate, 2);
      }
      break;

    case 'itemChanged':
    case 'accountChanged':
    default:
      // Recalculate based on current GST type and existing values
      preciseRate = round(rate, 2);
      preciseInclusiveRate = round(preciseRate * (1 + gstPercent / 100), 2);
      preciseAmount = round(quantity * preciseRate, 2);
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
    quantity,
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

    const quantity = toNumber(item.quantity, DECIMALS.QTY);
    const preciseRate = item._preciseRate ?? toNumber(item.rate, DECIMALS.RATE);
    const cgst = toNumber(item.cgst);
    const sgst = toNumber(item.sgst);
    const igst = toNumber(item.igst);
    const preciseAmount = quantity * preciseRate;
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
  if ($input.hasClass('quantity')) changedField = 'quantity';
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
    const quantity = toNumber($row.find('.quantity').val(), DECIMALS.QTY);
    const amount = toNumber($row.find('.amount').val(), DECIMALS.AMOUNT);

    totalQty += quantity;
    totalAmount += amount;
  });

  $('#total_qty').html(formatIndianNumber(totalQty, DECIMALS.QTY));
  $('#total_amount').html(formatIndianNumber(totalAmount, DECIMALS.AMOUNT));
}
