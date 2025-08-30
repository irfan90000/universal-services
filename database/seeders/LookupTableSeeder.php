<?php

namespace Database\Seeders;

use App\Models\Lookup;
use App\Services\Currencies;
use App\Services\Languages;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use League\ISO3166\ISO3166;

class LookupTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Lookup::firstOrCreate(['slug' => 'allied_bank'], [
            'type' => 'bank',
            'value' => 'Allied Bank Limited',
            'slug' => 'allied_bank',
            'order' => 1,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'allied_bank'], [
            'type' => 'bank',
            'value' => 'Allied Bank',
            'slug' => 'allied_bank',
            'order' => 1,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'abl'], [
            'type' => 'bank',
            'value' => 'ABL',
            'slug' => 'abl',
            'order' => 1,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'allied_irish_bank'], [
            'type' => 'bank',
            'value' => 'Allied Irish Bank',
            'slug' => 'allied_irish_bank',
            'order' => 2,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'albaraka_bank_pakistan_limited'], [
            'type' => 'bank',
            'value' => 'Albaraka Bank Limited (Pakistan)',
            'slug' => 'albaraka_bank_pakistan_limited',
            'order' => 3,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'nbp'], [
            'type' => 'bank',
            'value' => 'NBP',
            'slug' => 'nbp',
            'order' => 3,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);


        Lookup::firstOrCreate(['slug' => 'ubl'], [
            'type' => 'bank',
            'value' => 'UBL',
            'slug' => 'ubl',
            'order' => 3,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);


        Lookup::firstOrCreate(['slug' => 'hbl'], [
            'type' => 'bank',
            'value' => 'HBL',
            'slug' => 'hbl',
            'order' => 3,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'hbl'], [
            'type' => 'bank',
            'value' => 'HBL',
            'slug' => 'hbl',
            'order' => 3,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);


        Lookup::firstOrCreate(['slug' => 'askari_bank_limited'], [
            'type' => 'bank',
            'value' => 'Askari Bank Limited',
            'slug' => 'askari_bank_limited',
            'order' => 4,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'askari_bank'], [
            'type' => 'bank',
            'value' => 'Askari Bank',
            'slug' => 'askari_bank',
            'order' => 4,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'askri_bank'], [
            'type' => 'bank',
            'value' => ' Askri Bank',
            'slug' => 'askri_bank',
            'order' => 4,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'askari_commercial_bank'], [
            'type' => 'bank',
            'value' => 'Askari Commercial Bank',
            'slug' => 'askari_commercial_bank',
            'order' => 5,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'ajk'], [
            'type' => 'bank',
            'value' => 'AJK',
            'slug' => 'ajk',
            'order' => 6,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'axis_bank'], [
            'type' => 'bank',
            'value' => 'Axis Bank',
            'slug' => 'axis_bank',
            'order' => 7,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'js_bank_ltd'], [
            'type' => 'bank',
            'value' => 'JS Bank LTD',
            'slug' => 'js_bank_ltd',
            'order' => 7,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'js'], [
            'type' => 'bank',
            'value' => 'JS',
            'slug' => 'js',
            'order' => 7,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'alflah_ltd'], [
            'type' => 'bank',
            'value' => 'Alflah Ltd',
            'slug' => 'alflah_ltd',
            'order' => 8,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'bank_alfalah'], [
            'type' => 'bank',
            'value' => 'Bank Alfalah',
            'slug' => 'bank_alfalah',
            'order' => 8,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'alfalah_ltd'], [
            'type' => 'bank',
            'value' => 'Alfalah Ltd',
            'slug' => 'alfalah_ltd',
            'order' => 8,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'bank_of_baroda'], [
            'type' => 'bank',
            'value' => 'Bank of Baroda',
            'slug' => 'bank_of_baroda',
            'order' => 9,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'bank_of_baroda'], [
            'type' => 'bank',
            'value' => 'Bank of Baroda',
            'slug' => 'bank_of_baroda',
            'order' => 9,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'banco'], [
            'type' => 'bank',
            'value' => 'Banco',
            'slug' => 'banco',
            'order' => 10,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'banco'], [
            'type' => 'bank',
            'value' => 'Soneri Bank LTD',
            'slug' => 'soneri_bank_ltd',
            'order' => 10,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'bank_al_habib_ltd'], [
            'type' => 'bank',
            'value' => 'Bank Al Habib Limited',
            'slug' => 'bank_al_habib_ltd',
            'order' => 11,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'faisal_bank'], [
            'type' => 'bank',
            'value' => 'Faisal Bank',
            'slug' => 'faisal_bank',
            'order' => 11,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);


        Lookup::firstOrCreate(['slug' => 'bank_alhabib_ltd'], [
            'type' => 'bank',
            'value' => 'Bank Alhabib Ltd',
            'slug' => 'bank_alhabib_ltd',
            'order' => 11,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);


        Lookup::firstOrCreate(['slug' => 'bank_al_habib'], [
            'type' => 'bank',
            'value' => 'Bank Al Habib',
            'slug' => 'bank_al_habib',
            'order' => 11,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'al_habib'], [
            'type' => 'bank',
            'value' => 'Al Habib',
            'slug' => 'al_habib',
            'order' => 11,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'al_habib'], [
            'type' => 'bank',
            'value' => 'Al Habib',
            'slug' => 'al_habib',
            'order' => 11,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);


        Lookup::firstOrCreate(['slug' => 'bank_of_ireland'], [
            'type' => 'bank',
            'value' => 'Bank of Ireland',
            'slug' => 'bank_of_ireland',
            'order' => 12,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'hbl_bank'], [
            'type' => 'bank',
            'value' => 'hbl bank',
            'slug' => 'hbl_bank',
            'order' => 12,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'al_habib_lTD'], [
            'type' => 'bank',
            'value' => 'Al Habib LTD',
            'slug' => 'al_habib_lTD',
            'order' => 12,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'bank_of_india'], [
            'type' => 'bank',
            'value' => 'Bank of India',
            'slug' => 'bank_of_india',
            'order' => 13,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'bank_islami_pakistan_limited'], [
            'type' => 'bank',
            'value' => 'Bank Islami Pakistan Limited',
            'slug' => 'bank_islami_pakistan_limited',
            'order' => 14,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'bank_islami_pakistan'], [
            'type' => 'bank',
            'value' => 'Bank Islami Pakistan',
            'slug' => 'bank_islami_pakistan',
            'order' => 14,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'bank_of_punjab'], [
            'type' => 'bank',
            'value' => 'Bank of Punjab',
            'slug' => 'bank_of_punjab',
            'order' => 15,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'bank_of_scotia'], [
            'type' => 'bank',
            'value' => 'Bank Of Scotia',
            'slug' => 'bank_of_scotia',
            'order' => 16,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'bank_al_falah'], [
            'type' => 'bank',
            'value' => 'Bank Al Falah',
            'slug' => 'bank_al_falah',
            'order' => 16,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);


        Lookup::firstOrCreate(['slug' => 'canara_bank'], [
            'type' => 'bank',
            'value' => 'Canara Bank',
            'slug' => 'canara_bank',
            'order' => 17,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'habib_bank_ltd'], [
            'type' => 'bank',
            'value' => 'HABIB BANK LTD',
            'slug' => 'habib_bank_ltd',
            'order' => 17,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'bank_al_habib_ltd'], [
            'type' => 'bank',
            'value' => 'Bank Al Habib Ltd',
            'slug' => 'bank_al_habib_ltd',
            'order' => 17,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'commercial_bank_Of_ceylon_plc'], [
            'type' => 'bank',
            'value' => 'Commercial Bank Of Ceylon PLC',
            'slug' => 'commercial_bank_Of_ceylon_plc',
            'order' => 18,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'dubai_islamic_bank_pakistan_limited'], [
            'type' => 'bank',
            'value' => 'Dubai Islamic Bank Pakistan Limited',
            'slug' => 'dubai_islamic_bank_pakistan_limited',
            'order' => 19,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'dubai_islamic_bank'], [
            'type' => 'bank',
            'value' => 'DUBAI ISLAMIC BANK',
            'slug' => 'dubai_islamic_bank',
            'order' => 19,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'banco_bradesco_s.a.'], [
            'type' => 'bank',
            'value' => 'BANCO BRADESCO S.A.',
            'slug' => 'banco_bradesco_s.a.',
            'order' => 19,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'mcb_bank_limited'], [
            'type' => 'bank',
            'value' => 'MCB BANK LIMITED',
            'slug' => 'mcb_bank_limited',
            'order' => 19,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'albaraka_turk_katilim_bankasi_a,s.'], [
            'type' => 'bank',
            'value' => 'ALBARAKA TURK KATILIM BANKASI A.S.',
            'slug' => 'albaraka_turk_katilim_bankasi_a,s.',
            'order' => 19,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'allied_bank_ltd'], [
            'type' => 'bank',
            'value' => 'ALLIED BANK LTD',
            'slug' => 'allied_bank_ltd',
            'order' => 19,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'mcb_bamk'], [
            'type' => 'bank',
            'value' => 'MCB Bamk',
            'slug' => 'mcb_bamk',
            'order' => 19,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'dubai_islamic_bank_pakistan'], [
            'type' => 'bank',
            'value' => 'Dubai Islamic Bank Pakistan',
            'slug' => 'dubai_islamic_bank_pakistan',
            'order' => 19,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'faysal_bank_ltd'], [
            'type' => 'bank',
            'value' => 'Faysal Bank Limited',
            'slug' => 'faysal_bank_ltd',
            'order' => 20,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'emirates_nbd'], [
            'type' => 'bank',
            'value' => 'Emirates NBD',
            'slug' => 'emirates_nbd',
            'order' => 21,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'PK81ABPA0010057914150014'], [
            'type' => 'bank',
            'value' => 'PK81ABPA0010057914150014',
            'slug' => 'PK81ABPA0010057914150014',
            'order' => 21,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'united_bank_ltd'], [
            'type' => 'bank',
            'value' => 'UNITED BANK LTD',
            'slug' => 'united_bank_ltd',
            'order' => 21,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'habib_metropolitan_bank_ltd'], [
            'type' => 'bank',
            'value' => 'Habib Metropolitan Bank LTD',
            'slug' => 'habib_metropolitan_bank_ltd',
            'order' => 21,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'mcb_bank'], [
            'type' => 'bank',
            'value' => 'MCB BANK',
            'slug' => 'mcb_bank',
            'order' => 21,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'allied_bank_sangote_branch'], [
            'type' => 'bank',
            'value' => 'ALLIED BANK  sangote branch',
            'slug' => 'allied_bank_sangote_branch',
            'order' => 21,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'equity_bank'], [
            'type' => 'bank',
            'value' => 'Equity Bank',
            'slug' => 'equity_bank',
            'order' => 22,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'bank_aflalah_limited'], [
            'type' => 'bank',
            'value' => 'BANK ALFALAH LIMITED',
            'slug' => 'bank_aflalah_limited',
            'order' => 22,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'ishrat_tanvir'], [
            'type' => 'bank',
            'value' => 'Ishrat Tanvir',
            'slug' => 'ishrat_tanvir',
            'order' => 22,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'bank_axis_bank'], [
            'type' => 'bank',
            'value' => 'Bank Axis Bank',
            'slug' => 'bank_axis_bank',
            'order' => 22,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'icici_bank_limited'], [
            'type' => 'bank',
            'value' => 'Icici Bank Limited',
            'slug' => 'icici_bank_limited',
            'order' => 25,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'union_bank_of_india'], [
            'type' => 'bank',
            'value' => 'UNION BANK OF INDIA',
            'slug' => 'union_bank_of_india',
            'order' => 25,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'allied_bank'], [
            'type' => 'bank',
            'value' => 'ALLIED  BANK',
            'slug' => 'allied_bank',
            'order' => 25,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'muslim_islamic_bank_mib'], [
            'type' => 'bank',
            'value' => 'Muslim Islamic Bank MIB',
            'slug' => 'muslim_islamic_bank_mib',
            'order' => 25,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'icici_bank'], [
            'type' => 'bank',
            'value' => 'Icici Bank',
            'slug' => 'icici_bank',
            'order' => 25,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'icic'], [
            'type' => 'bank',
            'value' => 'ICIC',
            'slug' => 'icic',
            'order' => 25,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'ici_bank_limited'], [
            'type' => 'bank',
            'value' => 'ICICI Bank Limited',
            'slug' => 'ici_bank_limited',
            'order' => 25,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'icici_bank_ltd'], [
            'type' => 'bank',
            'value' => 'ICICI Bank LTD',
            'slug' => 'icici_bank_ltd',
            'order' => 25,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'js_bank_ltd'], [
            'type' => 'bank',
            'value' => 'JS Bank Limited',
            'slug' => 'js_bank_ltd',
            'order' => 26,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'js_bank'], [
            'type' => 'bank',
            'value' => 'JS Bank',
            'slug' => 'js_bank',
            'order' => 26,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'habib_bank_limited'], [
            'type' => 'bank',
            'value' => 'Habib Bank Limited',
            'slug' => 'habib_bank',
            'order' => 27,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'habib_bank'], [
            'type' => 'bank',
            'value' => 'Habib Bank',
            'slug' => 'habib_bank',
            'order' => 27,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'habib_metropolitan_bank_ltd'], [
            'type' => 'bank',
            'value' => 'Habib Metropolitan Bank Limited',
            'slug' => 'habib_metropolitan_bank_ltd',
            'order' => 28,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'muslim_commerical_bank_limited'], [
            'type' => 'bank',
            'value' => 'Muslim Commerical Bank Limited',
            'slug' => 'muslim_commerical_bank_limited',
            'order' => 28,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'hbl_ltd'], [
            'type' => 'bank',
            'value' => 'HBL  LTD',
            'slug' => 'hbl_ltd',
            'order' => 28,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'habib_metropolitan_bank'], [
            'type' => 'bank',
            'value' => 'Habib Metropolitan Bank',
            'slug' => 'habib_metropolitan_bank',
            'order' => 28,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'habib_metro'], [
            'type' => 'bank',
            'value' => 'Habib Metro',
            'slug' => 'habib_metro',
            'order' => 28,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'oriental_bank_of_commerce'], [
            'type' => 'bank',
            'value' => 'ORIENTAL BANK OF COMMERCE',
            'slug' => 'oriental_bank_of_commerce',
            'order' => 28,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'commercial_bank_of_ceylon_limited'], [
            'type' => 'bank',
            'value' => 'COMMERCIAL BANK OF CEYLON LIMITED',
            'slug' => 'commercial_bank_of_ceylon_limited',
            'order' => 28,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);



        //////// khurram



        /// //////// khurram













































































        Lookup::firstOrCreate(['slug' => 'gbl'], [
            'type' => 'bank',
            'value' => 'GBL',
            'slug' => 'gbl',
            'order' => 29,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'meezan'], [
            'type' => 'bank',
            'value' => 'Meezan',
            'slug' => 'meezan',
            'order' => 30,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'meezan_bank'], [
            'type' => 'bank',
            'value' => 'Meezan Bank',
            'slug' => 'meezan_bank',
            'order' => 30,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'national_bank_of_pakistan'], [
            'type' => 'bank',
            'value' => 'National Bank Of Pakistan',
            'slug' => 'national_bank_of_pakistan',
            'order' => 31,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'standard_bank_of_south_of_africa_ltd'], [
            'type' => 'bank',
            'value' => 'Standard Bank of South Africa Ltd',
            'slug' => 'standard_bank_of_south_of_africa_ltd',
            'order' => 31,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'national'], [
            'type' => 'bank',
            'value' => 'National',
            'slug' => 'national',
            'order' => 31,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);


        Lookup::firstOrCreate(['slug' => 'national_bank_pakistan'], [
            'type' => 'bank',
            'value' => 'National Bank Pakistan',
            'slug' => 'national_bank_pakistan',
            'order' => 31,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'national_bank'], [
            'type' => 'bank',
            'value' => 'National Bank',
            'slug' => 'national_bank',
            'order' => 31,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'muslim_commericail_bank'], [
            'type' => 'bank',
            'value' => 'Muslim Commericail Bank',
            'slug' => 'muslim_commericail_bank',
            'order' => 32,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'bankislami_pakistan'], [
            'type' => 'bank',
            'value' => 'BankIslami Pakistan',
            'slug' => 'bankislami_pakistan',
            'order' => 32,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'ubl_bank'], [
            'type' => 'bank',
            'value' => 'UBL BANK',
            'slug' => 'ubl_bank',
            'order' => 32,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'mcb'], [
            'type' => 'bank',
            'value' => 'MCB',
            'slug' => 'mcb',
            'order' => 32,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'muslim_commercial_bank'], [
            'type' => 'bank',
            'value' => '  Muslim Commercial Bank',
            'slug' => 'muslim_commercial_bank',
            'order' => 32,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);


        Lookup::firstOrCreate(['slug' => 'phillipnes'], [
            'type' => 'bank',
            'value' => 'Phillipnes',
            'slug' => 'phillipnes',
            'order' => 33,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'albaraka_bank_(pakistan)_limited'], [
            'type' => 'bank',
            'value' => 'ALBARAKA BANK (PAKISTAN)LIMITED',
            'slug' => 'albaraka_bank_(pakistan)_limited',
            'order' => 33,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'poste_itlaliane'], [
            'type' => 'bank',
            'value' => 'Poste Italiane S.P.A.',
            'slug' => 'poste_itlaliane',
            'order' => 34,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'pubali_bank'], [
            'type' => 'bank',
            'value' => 'Pubali Bank',
            'slug' => 'pubali_bank',
            'order' => 35,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'hbll'], [
            'type' => 'bank',
            'value' => 'HBLL',
            'slug' => 'hbll',
            'order' => 35,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'habib_metro_bank'], [
            'type' => 'bank',
            'value' => 'Habib Metro Bank',
            'slug' => 'habib_metro_bank',
            'order' => 35,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'punjab_and_maharshtra_cooperative_bank'], [
            'type' => 'bank',
            'value' => 'Punjab And Maharshtra Cooperative Bank',
            'slug' => 'punjab_and_maharshtra_cooperative_bank',
            'order' => 36,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'punjab_national_bank'], [
            'type' => 'bank',
            'value' => 'Punjab National Bank',
            'slug' => 'punjab_national_bank',
            'order' => 37,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'raiffeisen_bank_zrt'], [
            'type' => 'bank',
            'value' => 'Raiffeisen Bank Zrt',
            'slug' => 'raiffeisen_bank_zrt',
            'order' => 47,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'silk_bank'], [
            'type' => 'bank',
            'value' => 'Silk Bank',
            'slug' => 'silk_bank',
            'order' => 38,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'soneri_bank_ltd'], [
            'type' => 'bank',
            'value' => 'Soneri Bank Limited',
            'slug' => 'soneri_bank_ltd',
            'order' => 39,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'sonari_bank'], [
            'type' => 'bank',
            'value' => 'Sonari Bank',
            'slug' => 'sonari_bank',
            'order' => 40,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'summit_bank'], [
            'type' => 'bank',
            'value' => 'Summit Bank',
            'slug' => 'summit_bank',
            'order' => 41,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'hbl_nisa'], [
            'type' => 'bank',
            'value' => 'HBL Nisa',
            'slug' => 'hbl_nisa',
            'order' => 41,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'summit'], [
            'type' => 'bank',
            'value' => 'Summit',
            'slug' => 'summit',
            'order' => 41,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'standard_chartered_bank'], [
            'type' => 'bank',
            'value' => 'Standard Chartered Bank',
            'slug' => 'standard_chartered_bank',
            'order' => 42,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'standard_chartered'], [
            'type' => 'bank',
            'value' => 'Standard Chartered',
            'slug' => 'standard_chartered',
            'order' => 42,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);


        Lookup::firstOrCreate(['slug' => 'state_bank_of_india'], [
            'type' => 'bank',
            'value' => 'State Bank of India',
            'slug' => 'state_bank_of_india',
            'order' => 43,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'ntional_bank'], [
            'type' => 'bank',
            'value' => 'Ntional Bank',
            'slug' => 'ntional_bank',
            'order' => 43,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'mcb_bank_ltd'], [
            'type' => 'bank',
            'value' => 'MCB Bank LTD',
            'slug' => 'mcb_bank_ltd',
            'order' => 43,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'mezan_bank'], [
            'type' => 'bank',
            'value' => 'MEZAN BANK',
            'slug' => 'mezan_bank',
            'order' => 43,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'bandhan_bank_ltd'], [
            'type' => 'bank',
            'value' => 'Bandhan Bank Ltd',
            'slug' => 'bandhan_bank_ltd',
            'order' => 43,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'meezan_bank_limited'], [
            'type' => 'bank',
            'value' => 'MEEZAN BANK LIMITED',
            'slug' => 'meezan_bank_limited',
            'order' => 43,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'mizan_bank'], [
            'type' => 'bank',
            'value' => 'Mizan bank',
            'slug' => 'mizan_bank',
            'order' => 43,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'mezan'], [
            'type' => 'bank',
            'value' => 'MEZAN',
            'slug' => 'mezan',
            'order' => 43,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'tamilnad_mercantile_bank'], [
            'type' => 'bank',
            'value' => 'Tamilnad Mercantile Bank',
            'slug' => 'tamilnad_mercantile_bank',
            'order' => 44,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'uco_bank'], [
            'type' => 'bank',
            'value' => 'UCO Bank',
            'slug' => 'uco_bank',
            'order' => 45,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'dubai_islamic_bank_pakistan_ltd'], [
            'type' => 'bank',
            'value' => 'Dubai Islamic Bank Pakistan Ltd',
            'slug' => 'dubai_islamic_bank_pakistan_ltd',
            'order' => 45,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'faysal_bank_ltd'], [
            'type' => 'bank',
            'value' => 'Faysal Bank LTD',
            'slug' => 'faysal_bank_ltd',
            'order' => 45,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'faysal_bank'], [
            'type' => 'bank',
            'value' => 'Faysal Bank',
            'slug' => 'faysal_bank',
            'order' => 45,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'united_bank_limited'], [
            'type' => 'bank',
            'value' => 'United Bank Limited',
            'slug' => 'united_bank_limited',
            'order' => 46,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'united_bank'], [
            'type' => 'bank',
            'value' => 'United Bank',
            'slug' => 'united_bank',
            'order' => 46,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'bank'], [
            'type' => 'collection_type',
            'value' => 'BANK',
            'slug' => 'bank',
            'order' => 1,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'cash'], [
            'type' => 'collection_type',
            'value' => 'CASH',
            'slug' => 'cash',
            'order' => 2,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'buying_land'], [
            'type' => 'reason',
            'value' => 'Buying Land',
            'slug' => 'buying_land',
            'order' => 1,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'building_mosque_charity'], [
            'type' => 'reason',
            'value' => 'Building Mosque/Charity',
            'slug' => 'building_mosque_charity',
            'order' => 2,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'buying_property'], [
            'type' => 'reason',
            'value' => 'Buying Property',
            'slug' => 'buying_property',
            'order' => 3,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'bank_savings'], [
            'type' => 'reason',
            'value' => 'Bank Savings',
            'slug' => 'bank_savings',
            'order' => 4,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'family_support'], [
            'type' => 'reason',
            'value' => 'Family Support',
            'slug' => 'family_support',
            'order' => 5,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'give_to_the_poor'], [
            'type' => 'reason',
            'value' => 'Give to the Poor',
            'slug' => 'give_to_the_poor',
            'order' => 6,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'home_construction'], [
            'type' => 'reason',
            'value' => 'Home Contruction',
            'slug' => 'home_construction',
            'order' => 7,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'home_renovation'], [
            'type' => 'reason',
            'value' => 'Home Renovation',
            'slug' => 'home_renovation',
            'order' => 8,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'money'], [
            'type' => 'supplier_type',
            'value' => 'Money',
            'slug' => 'money',
            'order' => 9,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'paying_debt'], [
            'type' => 'reason',
            'value' => 'Paying Debt',
            'slug' => 'paying_debt',
            'order' => 10,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'shipping'], [
            'type' => 'supplier_type',
            'value' => 'Shipping',
            'slug' => 'shipping',
            'order' => 12,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'spending_money'], [
            'type' => 'reason',
            'value' => 'Spending Money',
            'slug' => 'spending_money',
            'order' => 11,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'travel'], [
            'type' => 'supplier_type',
            'value' => 'Travel',
            'slug' => 'travel',
            'order' => 13,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'wedding'], [
            'type' => 'reason',
            'value' => 'Wedding',
            'slug' => 'wedding',
            'order' => 14,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'other'], [
            'type' => 'reason',
            'value' => 'Other',
            'slug' => 'other',
            'order' => 11,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'dr'], [
            'type' => 'title',
            'value' => 'Dr',
            'slug' => 'dr',
            'order' => 1,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'miss'], [
            'type' => 'title',
            'value' => 'Miss',
            'slug' => 'miss',
            'order' => 4,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Lookup::firstOrCreate(['slug' => 'mr'], [
            'type' => 'title',
            'value' => 'Mr',
            'slug' => 'mr',
            'order' => 2,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        Lookup::firstOrCreate(['slug' => 'mrs'], [
            'type' => 'title',
            'value' => 'Mrs',
            'slug' => 'mrs',
            'order' => 3,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'son_of'], [
            'type' => 'relation',
            'value' => 'S/O',
            'slug' => 'son_of',
            'order' => 1,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'wife_of'], [
            'type' => 'relation',
            'value' => 'W/O',
            'slug' => 'wife_of',
            'order' => 2,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Lookup::firstOrCreate(['slug' => 'office'], [
            'type' => 'payment_type',
            'value' => 'Office',
            'slug' => 'office',
            'order' => 1,
            'enable' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $countries = new ISO3166();
        $counter = 0;
        foreach ($countries->all() as $country) {
            Lookup::firstOrCreate(['slug' => $country['alpha2']], [
                'type' => 'country',
                'value' => $country['name'],
                'slug' => $country['alpha2'],
                'order' => $counter,
                'enable' => true,
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
            $counter++;
        }

        $languages = new Languages();
        $counter = 0;
        foreach ($languages->all() as $language) {
            Lookup::firstOrCreate(['slug' => Str::slug('language ' . $language['code'], '_')], [
                'type' => 'language',
                'value' => $language['name'] . ',' . $language['code'],
                'slug' => Str::slug('language ' . $language['code'], '_'),
                'order' => $counter,
                'enable' => true,
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
            $counter++;
        }

        $currencies = new Currencies();
        $counter = 0;
        foreach ($currencies->all() as $currency) {
            Lookup::firstOrCreate(['slug' => $currency['alpha3']], [
                'type' => 'currency',
                'value' => $currency['name'],
                'slug' => $currency['alpha3'],
                'order' => $counter,
                'enable' => true,
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
            $counter++;
        }
    }
}
