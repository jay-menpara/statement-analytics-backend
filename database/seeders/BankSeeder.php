<?php

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Seeder;

class BankSeeder extends Seeder
{
    /**
     * Indian banks to seed.
     *
     * Format: [name, short_name, code]
     * country defaults to 'IN', currency to 'INR', status to 'active'.
     */
    private array $banks = [
        ['State Bank of India',   'SBI',       'SBI'],
        ['HDFC Bank',             'HDFC',      'HDFC'],
        ['ICICI Bank',            'ICICI',     'ICICI'],
        ['Axis Bank',             'AXIS',      'AXIS'],
        ['Kotak Mahindra Bank',   'Kotak',     'KMB'],
        ['Bank of Baroda',        'BOB',       'BOB'],
        ['Punjab National Bank',  'PNB',       'PNB'],
        ['Canara Bank',           'Canara',    'CNB'],
        ['Union Bank of India',   'Union Bank','UBI'],
        ['IndusInd Bank',         'IndusInd',  'IIB'],
        ['Yes Bank',              'Yes Bank',  'YES'],
        ['IDFC FIRST Bank',       'IDFC First','IDFC'],
        ['AU Small Finance Bank', 'AU SFB',    'AUSFB'],
        ['Federal Bank',          'Federal',   'FED'],
    ];

    public function run(): void
    {
        foreach ($this->banks as [$name, $shortName, $code]) {
            Bank::firstOrCreate(
                ['code' => $code],
                [
                    'name'       => $name,
                    'short_name' => $shortName,
                    'logo'       => null,
                    'country'    => 'IN',
                    'currency'   => 'INR',
                    'status'     => 'active',
                ]
            );
        }

        $this->command->info('✅ ' . count($this->banks) . ' Indian banks seeded.');
    }
}
