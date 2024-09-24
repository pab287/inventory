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

    .list th, .list td {
        border-right: 1px solid grey;
    }

    @media print {
        body {-webkit-print-color-adjust: exact;}
    }
</style>

<div id="printable-area">
    <table class="header">
        <tr>
            <td class="centered font-weight-bold">
                <span>Physical Inventory</span>
                <?= !empty($core_data) ? " - " . $core_data->site_name : "" ?>
            </td>
        </tr>
    </table>

    <table class="details">
        <tr>
            <td width="130">Reference No:</td>
            <td><?= $data->main->ref_no ?></td>
            <td width="80">Date:</td>
            <td width="200"><?= date("M j,Y h:i A", strtotime($data->main->created_at)) ?></td>
        </tr>
        <tr>
            <td>Created By:</td>
            <td><?= $data->main->created_by_name ?></td>
            <td>Status:</td>
            <td>
                <?php
                    switch ((int)$data->main->status) {
                        case 0:
                            echo "Pending";
                            break;
                        case 1:
                            echo "Verified";
                            break;
                        case 2:
                            echo "Cancelled";
                            break;
                        default:
                            echo "Void";
                            break;
                    }
                ?>
            </td>
        </tr>
    </table>

    <table class="list" cellpadding="0" cellspacing="0">
        <thead>
        <tr>
            <th width="13%">SKU</th>
            <th>ITEM DESCRIPTION</th>
            <th width="10%" class="centered">QTY</th>
            <th width="20%" class="centered">PHYSICAL COUNT</th>
            <th width="12%" class="centered">VARIANCE</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($data->contents as $content): ?>
            <tr style="<?= ($content->status === 'invalid') ? 'background-color: #e0e0e0;' : '' ?>">
                <td><?= $content->sku ?></td>
                <td><?= $content->name ?></td>
                <td class="centered"><?= $content->qty ?></td>
                <td class="centered"><?= $content->count ?></td>
                <td class="centered"><?= $content->variance ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <table class="remarks">
        <tr>
            <td class="font-weight-bold" width="80">REMARKS:</td>
            <td><?= $data->main->remarks ?></td>
        </tr>
    </table>

    <table class="signatory">
        <?php if ((int)$data->main->status !== 0 && (int)$data->main->status !== 3): ?>
            <tr>
                <td width="10%"></td>
                <td class="centered font-weight-bold" style="border-bottom: 1px solid grey !important; border-bottom: 6px;">
                    <?= $data->main->created_by_name ?>
                </td>
                <td width="30%"></td>
                <td class="centered font-weight-bold" style="border-bottom: 1px solid grey !important; border-bottom: 6px;">
                    <?= $data->main->_confirmed_by ?>
                </td>
                <td width="10%"></td>
            </tr>
            <tr>
                <td width="10%"></td>
                <td class="centered" style="font-size: 12px;">CREATED BY</td>
                <td width="30%"></td>
                <td class="centered" style="font-size: 12px;">
                    <?= (int)$data->main->status === 1 ? "Verified By" : "Cancelled By" ?>
                </td>
                <td width="10%"></td>
            </tr>
        <?php else: ?>
            <tr>
                <td width="35%"></td>
                <td class="centered font-weight-bold" style="border-bottom: 1px solid grey !important; border-bottom: 6px;">
                    <?= $data->main->created_by_name ?>
                </td>
                <td width="35%"></td>
            </tr>
            <tr>
                <td width="35%"></td>
                <td class="centered" style="font-size: 12px;">CREATED BY</td>
                <td width="35%"></td>
            </tr>
        <?php endif; ?>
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