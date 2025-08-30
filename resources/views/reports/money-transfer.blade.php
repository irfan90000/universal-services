<!DOCTYPE html>
<html>
<head>
    <title>Report</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <style>
        body {
            font-size:10px;
            orientation: landscape;
            font-family:Rubik, Helvetica, Arial, serif;
        }
        table {
            border-collapse: collapse;
            border: none !important;
        }
        thead tr th, tbody tr td {
            padding-bottom: 8px;
        }
        th {
           text-align: left;
        }
        .right {
            text-align: right;
            padding-right: 10px;
        }
    </style>
</head>

<body>
<div class="landscape">
    <table width="100%">
        <thead>
            <tr>
                <th style="width: 60px;">Date</th>
                <th style="width: 50px;">USL ID</th>
                <th>ID</th>
                <th style="width: 100px; padding-left: 8px">Sender Name</th>
                <th style="width: 140px;">Receiver Name</th>
                <th style="width: 200px; margin-bottom: 20px">Address</th>
                <th class="right">£</th>
                <th class="right">Rate</th>
                <th class="right">Rs</th>
                <th style="width: 120px;">Station</th>
                <th>Supplier</th>
                <th style="width: 120px; padding-left: 8px">Pin</th>
            </tr>
        </thead>
        <tbody>

        @if(count($transfers) >= 1)
            @foreach($transfers as $transfer)
                <tr>
                    <td height="20"
                        style="vertical-align: text-top; width: 30px;">{{date("d-m-Y", strtotime($transfer->date))}}</td>
                    <td height="20"
                        style="vertical-align: text-top;">{{$transfer->id}}</td>
                    @if(isset($transfer->customer))
                        <td height="20"
                            style="vertical-align:text-top;">{{$transfer->customer->id}}</td>
                        <td height="20"
                            style="vertical-align: text-top; padding-left: 8px">{{$transfer->customer->first_name.' '.$transfer->customer->surname}}</td>
                        <td height="20"
                            style="       vertical-align: text-top; width: 140px">{{$transfer->beneficiary->first_name.' '.$transfer->beneficiary->surname.' '.$transfer->beneficiary->relation.' '.$transfer->beneficiary->rel_first_name.' '.$transfer->beneficiary->rel_surname}}</td>
                        <td height="20"
                            style="vertical-align: text-top; width: 200px">
                            {{
                            ($transfer->customer->house_no !== '' &&
                            $transfer->customer->house_no !== null ?
                            $transfer->customer->house_no:'') ." ".
                            ($transfer->customer->address1 !== '' &&
                            $transfer->customer->address1 !== 'NULL' &&
                            $transfer->customer->address1 !== null ?
                            $transfer->customer->address1:'') ."".
                            ($transfer->customer->address2 !== '' &&
                            $transfer->customer->address2 !== 'NULL' &&
                            $transfer->customer->address2 !== null ?
                            $transfer->customer->address2 :'') .", ".
                            ($transfer->customer->town !== '' &&
                            $transfer->customer->town !== 'NULL' &&
                            $transfer->customer->town !== null ?
                            $transfer->customer->town .", ":'') .
                            ($transfer->customer->county !== '' &&
                            $transfer->customer->county !== 'NULL' &&
                            $transfer->customer->county !== null ?
                            $transfer->customer->county .", " :'') .
                            ($transfer->customer->post_code !== '' &&
                            $transfer->customer->post_code !== 'NULL' &&
                            $transfer->customer->post_code !== null ?
                            $transfer->customer->post_code .". ":'')}}
                        </td>
                    @else
                        <td></td>
                        <td></td>
                        <td></td>
                    @endif
                    <td height="20"
                        style="vertical-align: text-top;" class="right">
                        £{{$transfer->amount_sent}}</td>
                    <td height="20"
                        style="vertical-align: text-top;" class="right">{{$transfer->rate}}</td>
                    <td height="20"
                        style="vertical-align: text-top;" class="right">{{ (int)$transfer->amount_rs}}</td>
                    <td height="20"
                        style="vertical-align: text-top;width: 120px;"
                    >{{$transfer->collection_station}}</td>
                    <td height="20" style="vertical-align: text-top;">{{$transfer->supplier}}</td>
                    <td height="20"
                        style="vertical-align: text-top; padding-left: 8px">{{$transfer->pins}}</td>
                </tr>
            @endforeach
            <tr>

                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>

                <td style="font-weight:bold" class="right">Total:</td>
                <td style="font-weight:bold;" class="right">
                    £{!! number_format((float)($total_amount_sent), 2) !!}</td>
                <td></td>
                <td style="font-weight:bold" class="right">{{number_format($total_amount_rs)}}</td>

                <td></td>
                <td></td>
                <td></td>
            </tr>
        @endif
        </tbody>
    </table>
</div>
</body>
</html>
