<?php

namespace App\Imports;

use App\Models\Beneficiary;
use App\Models\BeneficiaryAccount;
use App\Models\CollectionStation;
use App\Models\MoneyTransfer;
use App\Models\Pin;
use App\Models\Supplier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MoneyTransferImport implements ToCollection, WithHeadingRow, WithChunkReading, ShouldQueue
{
    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $date = str_replace('/', '-', $row['date']);
            $newDate = date("Y-m-d", strtotime($date));


            if (is_int($row['customerid'])) {
                $beneficiaryData = [
                    'customer_id' => $row['customerid'] == 'NULL' || $row['customerid'] == '' ? null : Str::of($row['customerid'])->trim(),
                    'title' => trim($row['title']) == 'NULL' || trim($row['title']) == '' ? null : Str::of($row['title'])->trim(),
                    'type' => $row['type'] == 'NULL' || $row['type'] == '' ? null : Str::of($row['type'])->trim(),
                    'first_name' => $row['firstname'] == 'NULL' || $row['firstname'] == '' ? null : Str::of($row['firstname'])->trim(),
                    'middle_name' => $row['middlename'] == 'NULL' || $row['middlename'] == '' ? null : Str::of($row['middlename'])->trim(),
                    'surname' => $row['surname'] == 'NULL' || $row['surname'] == '' ? null : Str::of($row['surname'])->trim(),
                    'relation' => trim($row['relation']) == 'NULL' || trim($row['relation']) == '' ? null : Str::of($row['relation'])->trim(),
                    'rel_title' => trim($row['reltitle']) == 'NULL' || trim($row['reltitle']) == '' ? null : Str::of($row['reltitle'])->trim(),
                    'rel_first_name' => $row['relfirstname'] == 'NULL' || $row['relfirstname'] == '' ? null : Str::of($row['relfirstname'])->trim(),
                    'rel_middle_name' => $row['relmiddlename'] == 'NULL' || $row['relmiddlename'] == '' ? null : Str::of($row['relmiddlename'])->trim(),
                    'rel_surname' => $row['relsurname'] == 'NULL' || $row['relsurname'] == '' ? null : Str::of($row['relsurname'])->trim(),
                ];
            }
            $beneficiary = Beneficiary::updateOrCreate(
                ['customer_id' => $beneficiaryData['customer_id'], 'first_name' => $beneficiaryData['first_name'], 'surname' => $beneficiaryData['surname']],
                $beneficiaryData
            );

            if ($row['type'] == 'BANK') {
                if ($row['accountno']) {
                    BeneficiaryAccount::updateOrCreate(
                        ['account_no' => $row['accountno']],
                        [
                            'account_no' => $row['accountno'],
                            'beneficiary_id' => $beneficiary->id,
                            'customer_id' => $row['customerid'] == 'NULL' || $row['customerid'] == '' ? null : Str::of($row['customerid'])->trim(),
                            'type' => $row['type'] == 'NULL' || $row['type'] == '' ? null : Str::of($row['type'])->trim(),
                            'bank' => trim($row['bank']) == 'NULL' || trim($row['bank']) == '' ? null : Str::of($row['bank'])->trim(),
                            'branch' => $row['branch'] == 'NULL' || $row['branch'] == '' ? null : Str::of($row['branch'])->trim(),
                            'sort_code' => $row['sortcode'] == 'NULL' || $row['sortcode'] == '' ? null : Str::of($row['sortcode'])->trim(),
                            'collection_station' => $row['collectionstation'] == 'NULL' || $row['collectionstation'] == '' ? null : Str::of($row['collectionstation'])->trim(),
                        ]);
                }
            }

        }
        if ($beneficiary == 'CASH') {
            BeneficiaryAccount::updateOrCreate(
                ['beneficiary_id' => $beneficiary->id, 'type' => $row['type'], 'collection_station' => $row['collectionstation']],
                [
                    'beneficiary_id' => $beneficiary->id,
                    'type' => $row['type'] == 'NULL' || $row['type'] == '' ? null : Str::of($row['type'])->trim(),
                    'customer_id' => $row['customerid'] == 'NULL' || $row['customerid'] == '' ? null : Str::of($row['customerid'])->trim(),
                    'collection_station' => $row['collectionstation'] == 'NULL' || $row['collectionstation'] == '' ? null : Str::of($row['collectionstation'])->trim(),
                ]);
        }

        if (is_int($row['tranid'])) {
            $data = [
                'id' => $row['tranid'] == 'NULL' || $row['tranid'] == '' ? null : Str::of($row['tranid'])->trim(),
                'customer_id' => $row['customerid'] == 'NULL' || $row['customerid'] == '' ? null : Str::of($row['customerid'])->trim(),
                'beneficiary_id' => $beneficiary->id,
                'amount_sent' => $row['amountsent'] == 'NULL' || $row['amountsent'] == '' ? null : Str::of($row['amountsent'])->trim(),
                'inc_charge' => $row['inccharge'] == 'NULL' || $row['inccharge'] == '' ? null : Str::of($row['inccharge'])->trim(),
                'rate' => $row['rate'] == 'NULL' || $row['rate'] == '' ? null : Str::of($row['rate'])->trim(),
                'type' => trim($row['type']) == 'NULL' || trim($row['type']) == '' ? null : Str::of($row['type'])->trim(),
                'title' => trim($row['title']) == 'NULL' || trim($row['title']) == '' ? null : Str::of($row['title'])->trim(),
                'first_name' => $row['firstname'] == 'NULL' || $row['firstname'] == '' ? null : Str::of($row['firstname'])->trim(),
                'middle_name' => $row['middlename'] == 'NULL' || $row['middlename'] == '' ? null : Str::of($row['middlename'])->trim(),
                'surname' => $row['surname'] == 'NULL' || $row['surname'] == '' ? null : Str::of($row['surname'])->trim(),
                'relation' => trim($row['relation']) == 'NULL' || trim($row['relation']) == '' ? null : Str::of($row['relation'])->trim(),
                'rel_title' => trim($row['reltitle']) == 'NULL' || trim($row['reltitle']) == '' ? null : Str::of($row['reltitle'])->trim(),
                'rel_first_name' => $row['relfirstname'] == 'NULL' || $row['relfirstname'] == '' ? null : Str::of($row['relfirstname'])->trim(),
                'rel_middle_name' => $row['relmiddlename'] == 'NULL' || $row['relmiddlename'] == '' ? null : Str::of($row['relmiddlename'])->trim(),
                'rel_surname' => $row['relsurname'] == 'NULL' || $row['relsurname'] == '' ? null : Str::of($row['relsurname'])->trim(),
                'bank' => trim($row['bank']) == 'NULL' || trim($row['bank']) == '' ? null : Str::of($row['bank'])->trim(),
                'branch' => $row['branch'] == 'NULL' || $row['branch'] == '' ? null : Str::of($row['branch'])->trim(),
                'sort_code' => $row['sortcode'] == 'NULL' || $row['sortcode'] == '' ? null : Str::of($row['sortcode'])->trim(),
                'account_no' => $row['accountno'] == 'NULL' || $row['accountno'] == '' ? null : Str::of($row['accountno'])->trim(),
                'collection_station' => $row['collectionstation'] == 'NULL' || $row['collectionstation'] == '' ? null : Str::of($row['collectionstation'])->trim(),
                'receiver_tel' => $row['receivertel'] == 'NULL' || $row['receivertel'] == '' ? null : Str::of($row['receivertel'])->trim(),
                'amount_rs' => $row['amountrs'] == 'NULL' || $row['amountrs'] == '' ? null : Str::of($row['amountrs'])->trim(),
                'reason' => trim($row['reason']) == 'NULL' || trim($row['reason']) == '' ? null : Str::of($row['reason'])->trim(),
                'special_instructions' => $row['specialinstructions'] == 'NULL' || $row['specialinstructions'] == '' ? null : Str::of($row['specialinstructions'])->trim(),
                'date' => $newDate ? $newDate : '',
                'cash_in_office' => $row['cashinoffice'] == 'NULL' || $row['cashinoffice'] == '' ? null : Str::of($row['cashinoffice'])->trim(),
                'cash_in_bank' => $row['cashinbank'] == 'NULL' || $row['cashinbank'] == '' ? null : Str::of($row['cashinbank'])->trim(),
                'bank_tranfer' => $row['banktransfer'] == 'NULL' || $row['banktransfer'] == '' ? null : Str::of($row['banktransfer'])->trim(),
                'cheque' => $row['cheque'] == 'NULL' || $row['cheque'] == '' ? null : Str::of($row['cheque'])->trim(),
                'total_out_standing' => $row['totaloutstanding'] == 'NULL' || $row['totaloutstanding'] == null ? null : Str::of($row['totaloutstanding'])->trim(),
                'regular' => $row['regular'] == 'NULL' || $row['regular'] == 0 ? 0 : 1,
                'nxt_day' => $row['nxtday'] == 'NULL' || $row['nxtday'] == 0 ? 0 : 1,
                'nxt_day_charge' => $row['nxtdaycharge'] == 'NULL' || $row['nxtdaycharge'] == '' ? null : Str::of($row['nxtdaycharge'])->trim(),
                'supplier' => $row['supplier'] == 'NULL' || $row['supplier'] == '' ? null : Str::of($row['supplier'])->trim(),
                'method' => $row['method'] == 'NULL' || $row['method'] == '' ? null : Str::of($row['method'])->trim(),
                'pins' => $row['pins'] == 'NULL' || $row['pins'] == '' ? null : Str::of($row['pins'])->trim(),
                'supplier_rate' => $row['supplierrate'] == 'NULL' || $row['supplierrate'] == '' ? null : Str::of($row['supplierrate'])->trim(),
            ];

            $data['status'] = $this->status($data['cash_in_office'] ? doubleval($data['cash_in_office']->__toString()) : 0, $data['cash_in_bank'] ? doubleval($data['cash_in_bank']->__toString()) : 0, $data['bank_tranfer'] ? doubleval($data['bank_tranfer']->__toString()) : 0, $data['cheque'] ? doubleval($data['cheque']->__toString()) : 0, $data['amount_sent'] ? doubleval($data['amount_sent']->__toString()) : 0, $data['inc_charge'] ? doubleval($data['inc_charge']->__toString()) : 0);
            $moneyTransfer = MoneyTransfer::updateOrCreate(
                ['id' => $row['tranid']],
                $data
            );
            if ($row['pins']) {
                Pin::updateOrCreate(
                    ['pin' => $row['pins']],
                    [
                        'pin' => $row['pins'],
                        'cust_id' => $row['customerid'] == 'NULL' || $row['customerid'] == '' ? null : Str::of($row['customerid'])->trim(),
                        'tran_id' => $moneyTransfer ? $moneyTransfer->id : "",
                    ]);
            }
        }

    }

    public function headingRow(): int
    {
        return 1;
    }

    /**
     * @param $cashInOffice
     * @param $cashInBank
     * @param $bankTransfer
     * @param $cheque
     * @param $amountSent
     * @param $incCharge
     * @return \Illuminate\Support\Stringable
     */
    public function status($cashInOffice, $cashInBank, $bankTransfer, $cheque, $amountSent, $incCharge)
    {
        if ($cashInOffice + $cashInBank + $bankTransfer + $cheque == 0) {
            return Str::of('un_paid')->trim();
        } elseif ($amountSent + $incCharge > $cashInOffice + $cashInBank + $bankTransfer + $cheque) {
            return Str::of('partially_paid')->trim();
        } else {
            return Str::of('paid')->trim();
        }
    }

    /**
     * @return int
     */
    public function chunkSize(): int
    {
        return 500;
    }
}
