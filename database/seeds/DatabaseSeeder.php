<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UserSeeder::class);
        // $this->call('CitiesTableSeeder');
        // $this->command->info('city table seeded!');

        // $this->call('StreetsTableSeeder');
        // $this->command->info('street table seeded!');

        // $this->call('CarsTableSeeder');
        // $this->command->info('cars table seeded!');

        // $this->call('HousesTableSeeder');
        // $this->command->info('Houses table seeded!');
        
        $this->call('PeopleTableSeeder');
         $this->command->info('People table seeded!');

        // $this->command->info('People table seeded!');

    }
}

