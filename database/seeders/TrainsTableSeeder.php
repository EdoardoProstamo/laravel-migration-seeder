<?php

namespace Database\Seeders;

use App\Models\Train;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


// Faker
use Faker\Generator as Faker;

class TrainsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        // $newTrain = new Train();

        // $newTrain->azienda = "Trenitalia";
        // $newTrain->Stazione_di_partenza = "Roma";
        // $newTrain->Stazione_di_arrivo = "Milano";
        // $newTrain->Orario_di_partenza = "10:00:00";
        // $newTrain->Orario_di_arrivo = "14:00:00";
        // $newTrain->Codice_Treno = "AOL6798";
        // $newTrain->Totale_Carrozze = 12;
        // $newTrain->In_orario = 0;
        // $newTrain->Cancellato = 0;

        // $newTrain->save();


        for ($i = 0; $i < 10; $i++) {

            $newTrain = new Train();

            $newTrain->azienda = $faker->company;
            $newTrain->Stazione_di_partenza = $faker->city;
            $newTrain->Stazione_di_arrivo = $faker->city;
            $newTrain->Orario_di_partenza = $faker->time;
            $newTrain->Orario_di_arrivo = $faker->time;
            $newTrain->Codice_Treno = $faker->bothify('???####');
            $newTrain->Totale_Carrozze = $faker->numberBetween(1, 12);
            $newTrain->In_orario = $faker->boolean;
            $newTrain->Cancellato = $faker->boolean;

            $newTrain->save();
        }
    }
}
