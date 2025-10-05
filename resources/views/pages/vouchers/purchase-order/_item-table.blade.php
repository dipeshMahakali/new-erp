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
                <x-select  name="items[0][item_id]" class="item_id" :options="collect($items->pluck('name', 'id'))" />
            </td>
            <td>
                <x-input type="text" name="items[0][unit_name]" class="unit_name" readonly/>
            </td>
            <td>
                <x-select name="condition_id" class="condition_id " :options="collect($conditions->pluck('name', 'id'))" />
            </td>
            <td>
                <x-input type="text" name="items[0][qty]" class="decimal-format text-end qty"  data-raw="0"/>
            </td>
            <td>
                <x-input type="text" class="decimal-format text-end inclusive_rate" name="inclusive_rate" data-raw="0"/>
            </td>
            <td>
                <x-input type="text" class="decimal-format text-end rate" name="rate" data-raw="0"/>
            </td>
            <td>
                <x-input type="text" class="decimal-format text-end amount non-selectable" name="amount" data-raw="0"/>
            </td>
        </tr>
    </tbody>
</table>