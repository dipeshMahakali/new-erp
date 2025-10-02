{{-- <table class="table table-bordered" id="item_table">
    <thead>
        <tr>
            <th style="min-width: 210px">Product</th>
            <th style="width: 130px">Unit</th>
            <th style="width: 260px">Condition</th>
            <th class="text-end" style="width: 150px">Qty.</th>
            <th class="text-end" style="width: 200px">Incl.Rate (Rs.)</th>
            <th class="text-end" style="width: 200px">Rate (Rs.)</th>
            <th class="text-end" style="width: 260px">Amount (Rs.)</th>
        </tr>
    </thead>
    <tbody id="item_table_body">
        <tr>
            <td style="min-width: 230px">
                <x-select name="item_id" class="item_id" :options="collect($items->pluck('name', 'id'))" />
            </td>
            <td style="min-width: 40px">
                <x-input type="text" name="unit_name" class="unit_name" value="" />
            </td>
            <td style="min-width: 230px">
                <x-select name="condition_id" class="condition_id" :options="collect($conditions->pluck('name', 'id'))" />
            </td>
            <td style="min-width: 125px"> 
                <x-input type="number" class="decimal-format text-end qty" data-decimals="3" name="qty"/>
            </td>
            <td style="min-width: 125px">
                <x-input type="number" class="decimal-format text-end inclusive_rate" data-decimals="2" name="inclusive_rate"/>
            </td>
            <td style="min-width: 125px">
                <x-input type="number" class="decimal-format text-end rate" data-decimals="2" name="rate"/>
            </td>
            <td style="min-width: 125px">
                <x-input type="number" class="decimal-format text-end amount" data-decimals="2" name="amount"/>
                </td>
        </tr>
    </tbody>
</table> --}}


<table class="table table-bordered" id="item_table">
    <!-- Colgroup to fix column widths -->
    <colgroup>
        <col style="width: 250px;">
        <col style="width: 100px;">
        <col style="width: 250px;">
        <col style="width: 160px;">
        <col style="width: 170px;">
        <col style="width: 170px;">
        <col style="width: 200px;">
    </colgroup>

    <thead>
        <tr>
            <th>Product</th>
            <th>Unit</th>
            <th>Condition</th>
            <th class="text-end">Qty.</th>
            <th class="text-end">Incl.Rate (Rs.)</th>
            <th class="text-end">Rate (Rs.)</th>
            <th class="text-end">Amount (Rs.)</th>
        </tr>
    </thead>

     <tbody id="item_table_body">
        <tr data-row="1">
            <td>
                <x-select name="item_id" class="item_id" :options="collect($items->pluck('name', 'id'))" />
            </td>
            <td>
                <x-input type="text" name="unit_name" class="unit_name" />
            </td>
            <td>
                <x-select name="condition_id" class="condition_id" :options="collect($conditions->pluck('name', 'id'))" />
            </td>
            <td>
                <x-input type="text" class="decimal-format text-end qty" data-decimals="3" name="qty" data-raw="0"/>
            </td>
            <td>
                <x-input type="text" class="decimal-format text-end inclusive_rate" data-decimals="2" name="inclusive_rate" data-raw="0"/>
            </td>
            <td>
                <x-input type="text" class="decimal-format text-end rate" data-decimals="2" name="rate" data-raw="0"/>
            </td>
            <td>
                <x-input type="text" class="decimal-format text-end amount" data-decimals="2" name="amount" data-raw="0"/>
            </td>
        </tr>
    </tbody>
</table>