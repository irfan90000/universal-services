<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Money Transfer</title>
</head>
<body>
<table class="table table-hover mb-0 small">
    <thead>
    <tr>
        <th>Date</th>
        <th>USL ID</th>
        <th>ID</th>
        <th class="text-left">Sender Name</th>
        <th class="text-left">Address</th>
        <th class="text-left">TotalOutstanding</th>
    </tr>
    </thead>
    <tbody>
    @if(count($transfers) >= 1)
        @foreach($transfers as $transfer)
            <tr>
                <td>{{$transfer->date}}</td>
                <td>{{$transfer->id}}</td>
                @if(isset($transfer->customer))
                    <td>{{$transfer->customer->id}}</td>
                    <td>{{$transfer->customer->first_name . ' ' . $transfer->customer->surname}}</td>
                    <td class="text-left">
                        {{(
                        $transfer->customer->house_no !== '' &&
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
                <td>{{$transfer->total_out_standing}}</td>
            </tr>
        @endforeach
    @endif
    </tbody>
</table>
</body>
</html>