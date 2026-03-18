<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Config;

class ConfigTableSeeder extends Seeder
{
    public function run()
    {
        Config::create([
            'app_name' => 'DPU Shop',
            'app_name_abv'  => 'DPU',
            'app_slogan'  => 'Dumlupınar Üniversitesi',
            'captcha'  => 'F',
            'datasitekey'  => '',
            'recaptcha_secret'  => '',
            'img_login'  => 'T',
            'caminho_img_login'  => 'img/config/logo.png',
            'tamanho_img_login'  => '40',
            'titulo_login'  => '<a href="#" ><b>DPU</b> Shop</a>',
            'layout'  => 'fixed',
            'skin'  => 'blue',
            'favicon'  => 'img/config/favicon.png',
            'default_role_id'  => '2',
            'register'  => 'T',
            'created_at' => '2022-05-15 10:00:00',
            'updated_at' => '2022-05-15 10:00:00',
        ]);
    }
}