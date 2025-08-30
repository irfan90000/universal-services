<!DOCTYPE html>
<html>
<head>
    <title>Page Title</title>
</head>
<body>
<div style="text-align:center">
    <div class="col-6 d-flex justify-content-end">
        <h2>Universal Services</h2>
        {{--<img src="https://dev.saudi-visas.com//img/logo.png" alt="logo">--}}
    </div>
</div>
<hr style="border: 1px solid black;border-collapse: collapse;width: 100%;">
<table style="width:100%; padding-bottom: 20px !important;">
    <tr>
        <td style="vertical-align: text-top !important;">
            <div class="mb-1">
                <span
                        style="font-size:15px !important;font-weight:bold; padding-bottom: 5px !important;">Customer Info</span><br>
                <span style="font-size:13px !important;font-weight:bold">Name:</span>
                <span style="font-size:13px !important;">
                    {{$transfer->customer->first_name." ".$transfer->customer->surname}}
                    {{$transfer->dob ? "(".$transfer->dob.")":''}}
                </span>
            </div>
            <div class="mb-1">
                <span style="font-size:13px !important; font-weight:bold">Address:</span>
                <span style="font-size:13px !important;">
                    {{($transfer->customer->house_no ?
                      $transfer->customer->house_no:'') ." ".
                      ($transfer->customer->address1 ?
                      $transfer->customer->address1 && !$transfer->customer->address2 ? $transfer->customer->address1.", " :
                      $transfer->customer->address1." " :'') .
                      ($transfer->customer->address2 ?
                      $transfer->customer->address2 . ", ":'') .
                      ($transfer->customer->town ?
                      $transfer->customer->town && ($transfer->customer->county || $transfer->customer->post_code) ? $transfer->customer->town .", "
                      :$transfer->customer->town :'').
                       ($transfer->customer->county ?
                        $transfer->customer->county && $transfer->customer->post_code ? $transfer->customer->county . ", " : $transfer->customer->county
                               :'')
                        . ($transfer->customer->post_code ?
                        $transfer->customer->post_code:'')}}
                </span>
            </div>
            <div class="mb-1">
                <span style="font-size:13px !important; font-weight:bold">Contact Info:</span>
                <span style="font-size:13px !important;">
                    {{($transfer->customer->mobile_no ?
                       "Mobile# ".$transfer->customer->mobile_no. ' ':'')
                        .($transfer->customer->email_address ?
                        "Email# ".$transfer->customer->email_address:'')}}
                </span>
            </div>
        </td>
        <td style="vertical-align: text-top !important;">
            <div class="">
                <span style="font-size:15px !important;font-weight:bold;">Baneficiary Info</span><br>
                <span style="font-size:13px !important;font-weight:bold">Name:</span>
                <span style="font-size:13px !important;">
                    {{$transfer->first_name." ".$transfer->surname}}
                </span>
            </div>
            <div class="mb-1">
                <span style="font-size:13px !important; font-weight:bold">Supplier:</span>
                <span style="font-size:13px !important;">
                    {{($transfer->supplier ? $transfer->supplier:'')}}
                </span>
            </div>
            @isset($transfer->receiver_tel)
                <div class="mb-1">
                    <span style="font-size:13px !important; font-weight:bold">Contact Info:</span>
                    <span style="font-size:13px !important;">
                    {{($transfer->receiver_tel ?
                       "Mobile#"." ".$transfer->receiver_tel:'')
                      }}
                </span>
                </div>
            @endisset
        </td>
    </tr>
</table>
<div style="font-size:15px !important; font-weight:bold;">Transaction Detail</div>
<table style="width:100%; border: 1px solid black;border-collapse: collapse;">
    <tr>
        <th style="padding-left: 5px; border: 1px solid black;border-collapse: collapse; text-align: left">ID
        </th>
        <th style="padding-left: 5px; border: 1px solid black; border-collapse: collapse; text-align: left">Amount sent
        </th>
        <th style="padding-left: 5px; border: 1px solid black;border-collapse: collapse; text-align: left">Type
        </th>
        <th style="padding-left: 5px; border: 1px solid black;border-collapse: collapse; text-align: left">Rate
        </th>
        <th style="padding-left: 5px; border: 1px solid black;border-collapse: collapse; text-align: left">
            Local Currency
        </th>
        <th style="padding-left: 5px; border: 1px solid black;border-collapse: collapse; text-align: left">Created at
        </th>
    </tr>
    <tr>
        <td style="padding-left: 5px; border: 1px solid black;border-collapse: collapse;">
            {{$transfer->id}}
        </td>
        <td style="padding-left: 5px; border: 1px solid black;border-collapse: collapse;">
            {{$transfer->amount_sent}}
        </td>
        <td style="padding-left: 5px; border: 1px solid black;border-collapse: collapse;">
            {{$transfer->type}}
        </td>

        <td style="padding-left: 5px; border: 1px solid black;border-collapse: collapse;">
            {{--            {{\Illuminate\Support\Str::of($transfer->status)->replace('_', ' ')->title()}}--}}
            {{$transfer->rate}}
        </td>
        <td style="padding-left: 5px; border: 1px solid black;border-collapse: collapse;">
            {{$transfer->amount_rs}}
        </td>
        <td style="padding-left: 5px; border: 1px solid black;border-collapse: collapse;">
            {{$transfer->created_at->format('d/m/Y')}}
        </td>
    </tr>
</table>
</body>
</html>



