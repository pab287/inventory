<?php date_default_timezone_set("Asia/Manila"); ?>

<style>
    #printable-area {
        text-transform: uppercase;
        width: 800px;
        margin: 0 auto;
        position: relative;
    }

    .font-weight-normal {
        font-weight: normal;
    }

    .font-weight-bold {
        font-weight: 600;
    }

    .font-smaller {
        font-size: 16px;
    }

    .header {
        margin-top: 24px;
    }

    td.centered, th.centered {
        text-align: center !important;
    }

    table {
        width: 100%;
    }

    .details, .remarks {
        margin-top: 20px;
    }

    .signatory {
        margin-top: 50px;
    }

    .printed {
        margin-top: 60px;
    }

    .details td, .remarks td, .signatory td {
        font-size: 14px;
    }

    .printed td {
        font-size: 11px;
        font-style: italic;
    }

    .list {
        border: 1px solid grey;
        margin-top: 20px;
        border-collapse: collapse;
    }

    .list thead th, .list tbody td {
        text-align: left;
        padding: 4px 8px;
        font-size: 14px;
    }

    .list tr {
        border-bottom: 1px solid grey;
    }

    .list thead tr {
        border-bottom: 2px solid grey;
    }

    .list th, .list td {
        border-right: 1px solid grey;
    }

</style>

<div id="printable-area">
    <table class="header">
        <tr>
            <td class="centered font-weight-bold">
                ITEM MAX. QTY. EXTENSION HISTORY
            </td>
        </tr>
    </table>

    <table class="details">
        <tr valign="top">
            <td width="150">SKU:</td>
            <td class="font-weight-bold"><?= $item->sku ?></td>
            <td width="150">INITIAL MAX. QTY.:</td>
            <td width="50" class="font-weight-bold"><?= $item->initial_max_qty ?></td>
        </tr>
        <tr valign="top">
            <td width="150">ITEM DESCRIPTION:</td>
            <td class="font-weight-bold"><?= $item->name ?></td>
            <td width="150">CURRENT MAX. QTY.:</td>
            <td width="50" class="font-weight-bold"><?= $item->max_qty ?></td>
        </tr>
    </table>

    <table class="list" cellpadding="0" cellspacing="0">
        <thead>
        <tr>
            <th width="12%" class="centered">MAX. QTY.</th>
            <th width="12%" class="centered">ADDT'L</th>
            <th>REMARKS</th>
            <th width="25%">STATUS</th>
            <th width="25%">CREATED BY</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($history as $_history): ?>
            <tr valign="top">
                <td class="centered"><?= $_history->curr_max_qty ?></td>
                <td class="centered"><?= $_history->qty_increase ?></td>
                <td><?= $_history->remarks ?></td>
                <td>
                    <?php
                        $status = "";
                        switch (intval($_history->status)) {
                            case 1:
                                $status = "APPROVED";
                                break;
                            case 2:
                                $status = "DECLINED";
                                break;
                            case 3:
                                $status = "CANCELLED";
                                break;
                            default:
                                $status = "PENDING";
                                break;
                        }

                        if (intval($_history->status) !== 0) {
                            $status .= "<br/><span style='text-transform: none;'>by </span><span style='font-size: 12px;'>" . $_history->_confirmed_by . "</span>";
                            $status .= "<br/><span style='font-size: 12px;'>" . date("F j,Y h:i:s A", strtotime($_history->confirmed_at)) . "</span>";
                            $status .= "<br/><div style='font-size: 12px; margin-top: 8px;'> REMARKS: " . $_history->remarks . "</div>";
                        }
                        echo $status;
                    ?>
                </td>
                <td><?= $_history->_created_by . "\n <span style='font-size: 12px;'>" . date("F j,Y h:i:s A", strtotime($_history->created_at)) . "</span>" ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <table class="printed">
        <tr>
            <td width="80">Date Printed:</td>
            <td><?= date("F j, Y h:i:s A") ?></td>
        </tr>
    </table>
</div>

<script>
    setTimeout(function () {
        window.print();
        window.close();
    }, 200);
</script>