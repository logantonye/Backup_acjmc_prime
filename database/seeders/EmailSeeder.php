<?php

namespace Database\Seeders;

use stdClass;
use GuzzleHttp\Client;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class EmailSeeder extends Seeder
{

    protected $url = "https://mail.riversstateacjmc.org/api/v1/add/mailbox";

    protected Client $client;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting Email Creation....');
        // $this->client = new Client(config: [
        //     'headers' => [
        //         'Content-Type' => 'application/json',
        //         'X-API-Key' => config('app.mail_server_key'),
        //     ]
        // ]);
        // $this->command->withProgressBar(
        //     totalSteps: json_decode(file_get_contents(database_path('seeders/json/users.json')), associative: false),
        //     callback: function ($user) {
        //         $response = $this->client->post($this->url, [
        //             'json' => [
        //                 "active" => "1",
        //                 "domain" => "riversstateacjmc.org",
        //                 "local_part" => Str::of($user->email)->explode('@')->first(),
        //                 "name" => $user->name,
        //                 "password" => "password",
        //                 "password2" => "password",
        //                 "quota" => "1024",
        //                 "force_pw_update" => "1",
        //                 "tls_enforce_in" => "1",
        //                 "tls_enforce_out" => "1",
        //             ]
        //         ]);
        //         logger()->info($response->getBody()->getContents());
        //     }
        // );
        // file_put_contents(database_path('seeders/json/account_details.json'), json_encode(collect(json_decode(file_get_contents(database_path('seeders/json/users.json')), associative: false))
        //     ->map(function ($user) {
        //         $class = new stdClass;
        //         $class->email = $user->email;
        //         $class->password = '1';
        //         $class->name = Str::of($user->name)->title()->explode('-')->implode(' ');
        //         $class->role = split_by_capitals(Str::of(DatabaseSeeder::$rolesMap[$user->role])->explode("\\")->last());
        //         return $class;
        //     }), JSON_PRETTY_PRINT));
        // file_put_contents(database_path('seeders/json/users_1.json'), json_encode(collect(json_decode(file_get_contents(database_path('seeders/json/users.json')), associative: false))
        //     ->map(function ($user) {
        //         $class = new stdClass;
        //         $class->email = $user->email;
        //         $class->name = Str::of($user->name)->title()->explode('-')->implode(' ');
        //         $class->role = $user->role;
        //         return $class;
        //     }), JSON_PRETTY_PRINT));
        // file_put_contents(database_path('seeders/json/account_details.txt'), str_replace(['"', '{', '}', ',', '[', ']'], '', file_get_contents(database_path('seeders/json/account_details.json'))));
        $this->command->info('🌱 Done....');
    }
}
