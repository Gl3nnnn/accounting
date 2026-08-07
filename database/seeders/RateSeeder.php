<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RateSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Read the rates data from the SQL file
        $filePath = base_path('db/rates_data.sql');
        
        if (!file_exists($filePath)) {
            $this->command->error('rates_data.sql not found');
            return;
        }
        
        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $count = 0;
        
        foreach ($lines as $line) {
            if (strpos($line, 'INSERT INTO') === 0) {
                // Extract values from INSERT statement
                // Format: INSERT INTO rates (id, as_of, dollar_rate) VALUES ('uuid', 'date', rate);
                if (preg_match("/VALUES\s*\(\s*'([^']+)',\s*'([^']+)',\s*([0-9.]+)\)/", $line, $matches)) {
                    DB::table('rates')->insert([
                        'id' => $matches[1],
                        'as_of' => $matches[2],
                        'dollar_rate' => $matches[3],
                    ]);
                    $count++;
                }
            }
        }
        
        $this->command->info("Imported $count exchange rates");
    }
}