<?php

namespace Database\Seeders;

use GuzzleHttp\Client;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use stdClass;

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
        $this->client = new Client(config: [
            'headers' => [
                'Content-Type' => 'application/json',
                'X-API-Key' => config('app.mail_server_key'),
            ]
        ]);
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
        file_put_contents(database_path('seeders/json/emails.json'), json_encode(collect(json_decode(file_get_contents(database_path('seeders/json/users.json')), associative: false))
            ->map(function ($user) {
                $class = new stdClass;
                $class->email = $user->email;
                $class->password = 'password';
                $class->name = $user->name;
                return $class;
            }), JSON_PRETTY_PRINT));
        $this->command->info('🌱 Done....');
    }
}
