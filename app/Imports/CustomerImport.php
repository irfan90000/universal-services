<?php

namespace App\Imports;

use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CustomerImport implements ToCollection, WithHeadingRow, WithChunkReading, ShouldQueue
{
    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {

            $date1 = strtr($row['dob'], '/', '-');
            $date = date('Y-m-d', strtotime($date1));
            if (!Str::of($row['mobileno'])->trim() == '') {
                if (substr(Str::of($row['mobileno'])->trim(), 0, 3) == '044') {
                    $mobile_no = '0' . substr(Str::of($row['mobileno'])->trim(), 3);
                } elseif (substr(Str::of($row['mobileno'])->trim(), 0, 2) == '44') {
                    $mobile_no = '0' . substr(Str::of($row['mobileno'])->trim(), 2);
                } else {
                    if (substr(Str::of($row['mobileno'])->trim(), 0, 1) != '0') {
                        $mobile_no = '0' . Str::of($row['mobileno'])->trim();
                    } else {
                        $mobile_no = Str::of($row['mobileno'])->trim();
                    }
                }
            }
            if (is_int($row['customerid'])) {
                Customer::updateOrCreate([
                    'id' => $row['customerid']
                ],
                    [
                        'id' => intval($row['customerid']),
                        'title' => trim($row['title']) == '' ? '' : Str::of($row['title'])->trim(),
                        'first_name' => trim($row['firstname']) == '' ? null : Str::of($row['firstname'])->trim(),
                        'middle_name' => trim($row['middlename']) == null ? null : Str::of($row['middlename'])->trim(),
                        'surname' => trim($row['surname']) == null ? null : Str::of($row['surname'])->trim(),
                        'house_no' => trim($row['houseno']) == null ? null : Str::of($row['houseno'])->trim(),
                        'address1' => trim($row['address1']) == '' ? null : Str::of($row['address1'])->trim(),
                        'address2' => trim($row['address2']) == '' ? null : Str::of($row['address2'])->trim(),
                        'town' => trim($row['town']) == '' ? null : Str::of($row['town'])->trim(),
                        'county' => trim($row['county']) == '' ? null : Str::of($row['county'])->trim(),
                        'post_code' => trim($row['postcode']) == '' ? null : Str::of($row['postcode'])->trim(),
                        'home_no' => trim($row['homeno']) == '' ? null : Str::of($row['homeno'])->trim(),
                        'mobile_no' => $mobile_no ? $mobile_no : '',
                        'work_no' => trim($row['workno']) == '' ? null : Str::of($row['workno'])->trim(),
                        'email_address' => trim($row['email_address']) == '' ? '' : Str::of($row['email_address'])->trim(),
                        'license' => trim($row['license']) == 0 ? 0 : 1,
                        'passport' => trim($row['passport']) == 0 ? 0 : 1,
                        'id_card' => trim($row['idcard']) == 0 ? 0 : 1,
                        'bill' => trim($row['bill']) == 0 ? 0 : 1,
                        'excellent' => $row['excellent'] == 0 ? 0 : 1,
                        'good' => trim($row['good']) == 0 ? 0 : 1,
                        'bad' => trim($row['bad']) == 0 ? 0 : 1,
                        'image_path1' => trim($row['imagepath1']) == 'NULL' || trim($row['imagepath1']) == '' ? null : Str::of($row['imagepath1'])->trim(),
                        'image_path2' => trim($row['imagepath2']) == 'NULL' || trim($row['imagepath2']) == '' ? null : Str::of($row['imagepath2'])->trim(),
                        'image_path3' => trim($row['imagepath3']) == 'NULL' || trim($row['imagepath3']) == '' ? null : Str::of($row['imagepath3'])->trim(),
                        'image_path4' => trim($row['imagepath4']) == 'NULL' || trim($row['imagepath4']) == '' ? null : Str::of($row['imagepath4'])->trim(),
                        'dob' => $date ? $date : '',
                        'notes' => trim($row['notes']) == 'NULL' || trim($row['notes']) == '' ? null : Str::of($row['notes'])->trim(),
                    ]);
            }
        }
    }

    public function headingRow(): int
    {
        return 1;
    }

    public function chunkSize(): int
    {
        return 500;
    }

}
