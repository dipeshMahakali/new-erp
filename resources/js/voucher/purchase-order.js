import {
  DateInput,
  initializeSelect2Fields,
  addEllipsis,
  formatDecimal,
  getItem,
  getAccount
} from '../utilities/index.js';

const dataStore = [];

document.addEventListener('DOMContentLoaded', () => {
  new DateInput('.date-format', fiscalYearStart, fiscalYearEnd);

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
      const { data } = await getAccount({ accountId, route: getAccountRoute });
      fillAccountDetails(data);
    } catch (err) {
      console.error(err);
    }
  });

  //   console.log(getAccount({
  //     accountId: 1,
  //     route: getAccountRoute
  //   },
  // ));

  $('#po_number').focus();
});

// Row-wise calculation
function calculateRow($row) {
  let qty = parseFloat($row.find('.qty').val()) || 0;
  let rate = parseFloat($row.find('.rate').val()) || 0;
  let inclusive_rate = parseFloat($row.find('.inclusive_rate').val()) || 0;

  // If rate changes, calculate amount
  let amount = qty * rate;
  $row.find('.amount').val(formatDecimal(amount, $row.find('.amount').data('decimals')));

  // If inclusive_rate is entered, update rate
  if (inclusive_rate > 0) {
    // Assuming GST is 18% (change accordingly)
    let gst_percent = 5;
    rate = inclusive_rate / (1 + gst_percent / 100);
    $row.find('.rate').val(formatDecimal(rate, $row.find('.rate').data('decimals')));
    amount = qty * rate;
    $row.find('.amount').val(formatDecimal(amount, $row.find('.amount').data('decimals')));
  }
}

function fillAccountDetails(data) {
  $('#account_id_city').html('');
  $('#account_id_type').html('');
  if (!data) return;

  $('#account_id_city').html(addEllipsis(data.city ?? '', 20));
  $('#account_id_type').html(addEllipsis(data.account_transaction_type ?? '', 10));
}

// Event delegation for dynamically added rows
$(document).on('blur', '.qty, .rate, .inclusive_rate', function () {
  let $row = $(this).closest('tr');
  calculateRow($row);
});

// Optional: calculate totals
function calculateTotals() {
  let totalAmount = 0;
  $('#item_table_body tr').each(function () {
    let amount = parseFloat($(this).find('.amount').val()) || 0;
    totalAmount += amount;
  });
  console.log('Total Amount:', totalAmount.toFixed(2));
}
// //Rate Without Tax(GST)
// function rateWithoutTax(row) {
//     const currentRow = $(row).closest(".table-row");
//     const igst = parseFloat($(currentRow).find(".igst").val()) || 0;
//     const cgst = parseFloat($(currentRow).find(".cgst").val()) || 0;
//     const sgst = parseFloat($(currentRow).find(".sgst").val()) || 0;
//     const incltaxrate =
//         parseFloat($(currentRow).find(".incltaxrate").val()) || 0;
//     const rateField = $(currentRow).find(".rate");
//     let updatedRate;
//     // console.log("currUrl",currUrl);

//     var arr = currUrl.split("/");
//     var lastPart = arr[arr.length - 1];

//     if (igst > 0) {
//         if(lastPart == 'purchase-invoice'){
//          $("#tigst").val(igst);
//          $("#tcgst").val("");
//          $("#tsgst").val("");
//         }
//         updatedRate = incltaxrate / (1 + igst / 100);
//     } else if (cgst > 0 && sgst > 0) {
//         if(lastPart == 'purchase-invoice'){
//             $("#tcgst").val(cgst);
//             $("#tsgst").val(sgst);
//             $("#igst").val("0.000");
//            }
//         const gst = parseFloat(cgst) + parseFloat(sgst);
//         updatedRate = incltaxrate * (igst / 100) + incltaxrate;
//         updatedRate = updatedRate / (1 + gst / 100);
//     } else {
//         updatedRate = incltaxrate;
//     }
//     rateField.val(updatedRate.toFixed(2));
//     calculateTotal(row);
// }

// //Include Tax Rate(GST)
// function includeTaxRate(row) {
//     const currentRow = $(row).closest(".table-row");
//     const igst = parseFloat($(currentRow).find(".igst").val()) || 0;
//     const cgst = parseFloat($(currentRow).find(".cgst").val()) || 0;
//     const sgst = parseFloat($(currentRow).find(".sgst").val()) || 0;
//     const rate = parseFloat($(currentRow).find(".rate").val()) || 0;
//     const inclusiveRateField = $(currentRow).find(".incltaxrate");
//     let updatedInclusiveRate;

//     var arr = currUrl.split("/");
//     var lastPart = arr[arr.length - 1];

//     if (igst > 0) {
//         updatedInclusiveRate = rate * (igst / 100) + rate;
//           if (lastPart == "purchase-invoice") {
//               $("#tigst").val(igst);
//               $("#tcgst").val("");
//               $("#tsgst").val("");
//           }
//     } else if (cgst > 0 && sgst > 0) {
//         let gst = parseFloat(cgst) + parseFloat(sgst);
//         updatedInclusiveRate = rate * (gst / 100) + rate;
//           if (lastPart == "purchase-invoice") {
//               $("#tcgst").val(cgst);
//               $("#tsgst").val(sgst);
//               $("#igst").val("");
//           }
//     } else {
//         updatedInclusiveRate = rate;
//     }
//     inclusiveRateField.val(updatedInclusiveRate.toFixed(2));
//     calculateTotal(row);
// }

// Example GST rates
const gstRates = [5]; // 9% and 18% for example

function updateGSTSummary(supplierType = 'inter-state') {
  let gstData = {}; // { rate: {taxable:0, cgst:0, sgst:0, igst:0} }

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

// Call after row calculation
$(document).on('blur', '.qty, .rate, .inclusive_rate', function () {
  updateGSTSummary();
});
