<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    public function run()
    {
        $countries = [
            ['name' => 'Afghanistan', 'phone_code' => '+93', 'currency' => 'AFN', 'currency_sign' => '؋'],
            ['name' => 'Albania', 'phone_code' => '+355', 'currency' => 'ALL', 'currency_sign' => 'Lek'],
            ['name' => 'Algeria', 'phone_code' => '+213', 'currency' => 'DZD', 'currency_sign' => 'د.ج'],
            ['name' => 'Andorra', 'phone_code' => '+376', 'currency' => 'EUR', 'currency_sign' => '€'],
            ['name' => 'Angola', 'phone_code' => '+244', 'currency' => 'AOA', 'currency_sign' => 'Kz'],
            ['name' => 'Antigua and Barbuda', 'phone_code' => '+1-268', 'currency' => 'XCD', 'currency_sign' => '$'],
            ['name' => 'Argentina', 'phone_code' => '+54', 'currency' => 'ARS', 'currency_sign' => '$'],
            ['name' => 'Armenia', 'phone_code' => '+374', 'currency' => 'AMD', 'currency_sign' => '֏'],
            ['name' => 'Australia', 'phone_code' => '+61', 'currency' => 'AUD', 'currency_sign' => '$'],
            ['name' => 'Austria', 'phone_code' => '+43', 'currency' => 'EUR', 'currency_sign' => '€'],
            ['name' => 'Azerbaijan', 'phone_code' => '+994', 'currency' => 'AZN', 'currency_sign' => '₼'],
            ['name' => 'Bahamas', 'phone_code' => '+1-242', 'currency' => 'BSD', 'currency_sign' => '$'],
            ['name' => 'Bahrain', 'phone_code' => '+973', 'currency' => 'BHD', 'currency_sign' => '.د.ب'],
            ['name' => 'Bangladesh', 'phone_code' => '+880', 'currency' => 'BDT', 'currency_sign' => '৳'],
            ['name' => 'Barbados', 'phone_code' => '+1-246', 'currency' => 'BBD', 'currency_sign' => '$'],
            ['name' => 'Belarus', 'phone_code' => '+375', 'currency' => 'BYN', 'currency_sign' => 'Br'],
            ['name' => 'Belgium', 'phone_code' => '+32', 'currency' => 'EUR', 'currency_sign' => '€'],
            ['name' => 'Belize', 'phone_code' => '+501', 'currency' => 'BZD', 'currency_sign' => '$'],
            ['name' => 'Benin', 'phone_code' => '+229', 'currency' => 'XOF', 'currency_sign' => 'CFA'],
            ['name' => 'Bhutan', 'phone_code' => '+975', 'currency' => 'BTN', 'currency_sign' => 'Nu.'],
            ['name' => 'Bolivia', 'phone_code' => '+591', 'currency' => 'BOB', 'currency_sign' => 'Bs.'],
            ['name' => 'Bosnia and Herzegovina', 'phone_code' => '+387', 'currency' => 'BAM', 'currency_sign' => 'KM'],
            ['name' => 'Botswana', 'phone_code' => '+267', 'currency' => 'BWP', 'currency_sign' => 'P'],
            ['name' => 'Brazil', 'phone_code' => '+55', 'currency' => 'BRL', 'currency_sign' => 'R$'],
            ['name' => 'Brunei', 'phone_code' => '+673', 'currency' => 'BND', 'currency_sign' => '$'],
            ['name' => 'Bulgaria', 'phone_code' => '+359', 'currency' => 'BGN', 'currency_sign' => 'лв'],
            ['name' => 'Burkina Faso', 'phone_code' => '+226', 'currency' => 'XOF', 'currency_sign' => 'CFA'],
            ['name' => 'Burundi', 'phone_code' => '+257', 'currency' => 'BIF', 'currency_sign' => 'FBu'],
            ['name' => 'Cabo Verde', 'phone_code' => '+238', 'currency' => 'CVE', 'currency_sign' => '$'],
            ['name' => 'Cambodia', 'phone_code' => '+855', 'currency' => 'KHR', 'currency_sign' => '៛'],
            ['name' => 'Cameroon', 'phone_code' => '+237', 'currency' => 'XAF', 'currency_sign' => 'CFA'],
            ['name' => 'Canada', 'phone_code' => '+1', 'currency' => 'CAD', 'currency_sign' => '$'],
            ['name' => 'Chad', 'phone_code' => '+235', 'currency' => 'XAF', 'currency_sign' => 'CFA'],
            ['name' => 'Chile', 'phone_code' => '+56', 'currency' => 'CLP', 'currency_sign' => '$'],
            ['name' => 'China', 'phone_code' => '+86', 'currency' => 'CNY', 'currency_sign' => '¥'],
            ['name' => 'Colombia', 'phone_code' => '+57', 'currency' => 'COP', 'currency_sign' => '$'],
            ['name' => 'Comoros', 'phone_code' => '+269', 'currency' => 'KMF', 'currency_sign' => 'CF'],
            ['name' => 'Congo', 'phone_code' => '+242', 'currency' => 'XAF', 'currency_sign' => 'CFA'],
            ['name' => 'Costa Rica', 'phone_code' => '+506', 'currency' => 'CRC', 'currency_sign' => '₡'],
            ['name' => 'Croatia', 'phone_code' => '+385', 'currency' => 'EUR', 'currency_sign' => '€'],
            ['name' => 'Cuba', 'phone_code' => '+53', 'currency' => 'CUP', 'currency_sign' => '$'],
            ['name' => 'Cyprus', 'phone_code' => '+357', 'currency' => 'EUR', 'currency_sign' => '€'],
            ['name' => 'Czech Republic', 'phone_code' => '+420', 'currency' => 'CZK', 'currency_sign' => 'Kč'],
            ['name' => 'Denmark', 'phone_code' => '+45', 'currency' => 'DKK', 'currency_sign' => 'kr'],
            ['name' => 'Djibouti', 'phone_code' => '+253', 'currency' => 'DJF', 'currency_sign' => 'Fdj'],
            ['name' => 'Dominica', 'phone_code' => '+1-767', 'currency' => 'XCD', 'currency_sign' => '$'],
            ['name' => 'Dominican Republic', 'phone_code' => '+1-809', 'currency' => 'DOP', 'currency_sign' => 'RD$'],
            ['name' => 'Ecuador', 'phone_code' => '+593', 'currency' => 'USD', 'currency_sign' => '$'],
            ['name' => 'Egypt', 'phone_code' => '+20', 'currency' => 'EGP', 'currency_sign' => '£'],
            ['name' => 'El Salvador', 'phone_code' => '+503', 'currency' => 'USD', 'currency_sign' => '$'],
        ];
        
        DB::table('countries')->insert($countries);
    }
}

