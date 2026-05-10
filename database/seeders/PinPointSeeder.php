<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Route;
use App\Models\TricycleZone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PinPointSeeder extends Seeder
{
    public function run(): void
    {
        // Create Destinations
        $destinations = [
            // Key Landmarks / Terminals
            ['name' => 'Bancasi Airport', 'type' => 'Airport', 'is_popular' => true],
            ['name' => 'Ampayon Triangle Terminal', 'type' => 'Terminal', 'is_popular' => true],
            ['name' => 'Integrated Jeepney Terminal', 'type' => 'Terminal', 'is_popular' => true],
            ['name' => 'Tungao Terminal', 'type' => 'Terminal', 'is_popular' => false],
            ['name' => 'De Oro Terminal', 'type' => 'Terminal', 'is_popular' => false],
            ['name' => 'Provincial Capitol', 'type' => 'Government', 'is_popular' => true],
            ['name' => 'City Proper', 'type' => 'Area', 'is_popular' => true],
            ['name' => 'Santo Niño', 'type' => 'Area', 'is_popular' => true],
            ['name' => 'Libertad', 'type' => 'Area', 'is_popular' => true],
            ['name' => 'Libertad Overpass', 'type' => 'Landmark', 'is_popular' => false],
            ['name' => 'Malaybalay Road', 'type' => 'Road', 'is_popular' => false],
            ['name' => 'South Montilla Blvd.', 'type' => 'Road', 'is_popular' => false],
            ['name' => 'North Montilla Blvd.', 'type' => 'Road', 'is_popular' => false],
            ['name' => 'Rosales Avenue', 'type' => 'Road', 'is_popular' => false],
            ['name' => 'Surigao-Butuan Highway', 'type' => 'Highway', 'is_popular' => false],

            // Barangays
            ['name' => 'Agao', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Agusan Pequeño', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Ambago', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Amparo', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Ampayon', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Anticala', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Antongalon', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Aupagan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Baan Km 3', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Baan Riverside', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Babag', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Bading', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Bancasi', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Baobaoan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Basag', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Banza', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Bayanihan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Bilay', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Bit-os', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Bitan-agan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Bonbon', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Bobon', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Buhangin', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Bugabus', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Bugsukan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Cabcabon', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Camayahan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Dankias', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Datu Silongan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Dagohoy', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'De Oro', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Diego Silang', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Don Francisco', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Doongan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Dulag', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Dumalagan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Florida', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Fort Poyohon', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Golden Ribbon', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Holy Redeemer', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Humabon', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Imadejas', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'JP Rizal', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Kinamlutan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Lapu-Lapu', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Leon Kilat', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Limaha', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Los Angeles', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Lumbocan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Maguinda', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Mahay', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Mahogany', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Maibu', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Mandamo', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Manila de Bugabus', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Maon', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Masao', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Maug', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'New Society Village', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Nongnong', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Obrero', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Ong Yiu', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Pagatpatan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Pangabugan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Pianing', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Pigdaulan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Pinamanculan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Rajah Soliman', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Salvacion', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'San Ignacio', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'San Mateo', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'San Vicente', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Sikatuna', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Sumile', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Sumilihon', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Tagabaca', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Taguibo', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Taligaman', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Tandang Sora', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Tiniwisan', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Tungao', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Urduja', 'type' => 'Barangay', 'is_popular' => false],
            ['name' => 'Villa Kananga', 'type' => 'Barangay', 'is_popular' => false],

            // Tourist Destinations
            ['name' => 'Butuan National Museum', 'type' => 'Tourist Spot', 'is_popular' => true],
            ['name' => 'Agusan River', 'type' => 'Tourist Spot', 'is_popular' => false],
            ['name' => 'Balangay Shrine Museum', 'type' => 'Tourist Spot', 'is_popular' => false],
            ['name' => 'Magellan\'s Landing Site', 'type' => 'Tourist Spot', 'is_popular' => false],
            ['name' => 'Banza Church Ruins', 'type' => 'Tourist Spot', 'is_popular' => false],
            ['name' => 'Delta Discovery Park', 'type' => 'Tourist Spot', 'is_popular' => false],
            ['name' => 'Mt. Mayapay', 'type' => 'Tourist Spot', 'is_popular' => false],
        ];

        $destinationModels = [];
        foreach ($destinations as $dest) {
            $slug = Str::slug($dest['name']);
            $destinationModels[$dest['name']] = Destination::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $dest['name'],
                    'type' => $dest['type'],
                    'is_popular' => (bool) $dest['is_popular'],
                    'is_active' => true,
                ]
            );
        }

        // Create Routes
        $routes = [
            [
                'route_number' => 'R1',
                'name' => 'Route 1',
                'direction' => 'Both',
                'description' => 'Main route connecting key areas of Butuan City',
                'origin_terminal' => 'Integrated Jeepney Terminal',
                'destination_terminal' => 'Bancasi Airport',
                'base_fare' => 15.00,
                'stops' => ['Integrated Jeepney Terminal', 'City Proper', 'North Montilla Blvd.', 'Bancasi Airport'],
                'landmarks' => ['City Hall', 'SM City Butuan'],
            ],
            [
                'route_number' => 'R2',
                'name' => 'Route 2',
                'direction' => 'Both',
                'description' => 'Route serving the southern corridor',
                'origin_terminal' => 'Integrated Jeepney Terminal',
                'destination_terminal' => 'Bancasi Airport',
                'base_fare' => 15.00,
                'stops' => ['Integrated Jeepney Terminal', 'City Proper', 'South Montilla Blvd.', 'Bancasi Airport'],
                'landmarks' => ['Robinsons Place Butuan'],
            ],
            [
                'route_number' => 'R3',
                'name' => 'Route 3',
                'direction' => 'Both',
                'description' => 'Route connecting Ampayon and Libertad areas',
                'origin_terminal' => 'Ampayon Triangle Terminal',
                'destination_terminal' => 'Libertad Overpass',
                'base_fare' => 12.00,
                'stops' => ['Ampayon Triangle Terminal', 'City Proper', 'Libertad', 'Libertad Overpass'],
                'landmarks' => ['Butuan City Hall'],
            ],
            [
                'route_number' => 'R4',
                'name' => 'Route 4',
                'direction' => 'Both',
                'description' => 'Route serving the airport and city proper',
                'origin_terminal' => 'Integrated Jeepney Terminal',
                'destination_terminal' => 'Bancasi Airport',
                'base_fare' => 15.00,
                'stops' => ['Integrated Jeepney Terminal', 'City Proper', 'De Oro Terminal', 'Bancasi Airport'],
                'landmarks' => ['Butuan Doctors Hospital'],
            ],
            [
                'route_number' => 'R5',
                'name' => 'Route 5',
                'direction' => 'Both',
                'description' => 'Route connecting Santo Niño and integrated terminal',
                'origin_terminal' => 'Integrated Jeepney Terminal',
                'destination_terminal' => 'Santo Niño',
                'base_fare' => 10.00,
                'stops' => ['Integrated Jeepney Terminal', 'City Proper', 'Santo Niño', 'Surigao-Butuan Highway'],
                'landmarks' => ['St. Joseph Cathedral'],
            ],
            [
                'route_number' => 'R6',
                'name' => 'Route 6',
                'direction' => 'Both',
                'description' => 'Route serving Provincial Capitol area',
                'origin_terminal' => 'Ampayon Triangle Terminal',
                'destination_terminal' => 'Provincial Capitol',
                'base_fare' => 12.00,
                'stops' => ['Ampayon Triangle Terminal', 'Rosales Avenue', 'Provincial Capitol'],
                'landmarks' => ['Agusan del Norte Provincial Capitol'],
            ],
            [
                'route_number' => 'R7',
                'name' => 'Route 7',
                'direction' => 'Both',
                'description' => 'Route connecting Tungao and city areas',
                'origin_terminal' => 'Tungao Terminal',
                'destination_terminal' => 'Provincial Capitol',
                'base_fare' => 15.00,
                'stops' => ['Tungao Terminal', 'Malaybalay Road', 'South Montilla Blvd.', 'Rosales Avenue', 'Provincial Capitol'],
                'landmarks' => ['Butuan National Museum'],
            ],
        ];

        $routeModels = [];
        foreach ($routes as $routeData) {
            $route = Route::updateOrCreate(
                ['route_number' => $routeData['route_number']],
                $routeData
            );
            $routeModels[$routeData['route_number']] = $route;
        }

        // Create Route-Destination Mappings based on the provided table
        $mappings = [
            // Key Landmarks / Terminals
            'Bancasi Airport' => ['R1', 'R2', 'R4'],
            'Ampayon Triangle Terminal' => ['R3', 'R5', 'R6'],
            'Libertad Overpass' => ['R3'],
            'Integrated Jeepney Terminal' => ['R2', 'R4', 'R5'],
            'Tungao Terminal' => ['R7'],
            'Provincial Capitol' => ['R6', 'R7'],
            'City Proper' => ['R1', 'R4', 'R5'],
            'Santo Niño' => ['R5'],
            'De Oro Terminal' => ['R4'],
            'Malaybalay Road' => ['R7'],
            'South Montilla Blvd.' => ['R1', 'R2', 'R7'],
            'North Montilla Blvd.' => ['R1'],
            'Rosales Avenue' => ['R2', 'R6', 'R7'],
            'Surigao-Butuan Highway' => ['R5'],
            'Libertad' => ['R3'],

            // Barangays
            'Agao' => ['R1', 'R2'],
            'Agusan Pequeño' => ['R3', 'R5'],
            'Ambago' => ['R4', 'R5'],
            'Amparo' => ['R2', 'R6'],
            'Ampayon' => ['R3', 'R5', 'R6'],
            'Anticala' => ['R1', 'R4'],
            'Antongalon' => ['R6', 'R7'],
            'Aupagan' => ['R3'],
            'Baan Km 3' => ['R1', 'R4'],
            'Baan Riverside' => ['R2', 'R5'],
            'Babag' => ['R5'],
            'Bading' => ['R3', 'R6'],
            'Bancasi' => ['R1', 'R2', 'R4'],
            'Baobaoan' => ['R7'],
            'Basag' => ['R5', 'R6'],
            'Banza' => ['R3', 'R7'],
            'Bayanihan' => ['R1', 'R4'],
            'Bilay' => ['R2', 'R5'],
            'Bit-os' => ['R3'],
            'Bitan-agan' => ['R6', 'R7'],
            'Bonbon' => ['R4', 'R5'],
            'Bobon' => ['R1', 'R2'],
            'Buhangin' => ['R3', 'R6'],
            'Bugabus' => ['R5'],
            'Bugsukan' => ['R2', 'R4'],
            'Cabcabon' => ['R1', 'R7'],
            'Camayahan' => ['R6', 'R7'],
            'Dankias' => ['R3', 'R5'],
            'Datu Silongan' => ['R1', 'R4'],
            'Dagohoy' => ['R2', 'R7'],
            'De Oro' => ['R4', 'R5'],
            'Diego Silang' => ['R3'],
            'Don Francisco' => ['R6', 'R7'],
            'Doongan' => ['R5'],
            'Dulag' => ['R1', 'R2'],
            'Dumalagan' => ['R3', 'R6'],
            'Florida' => ['R2', 'R5'],
            'Fort Poyohon' => ['R1', 'R4'],
            'Golden Ribbon' => ['R2'],
            'Holy Redeemer' => ['R5'],
            'Humabon' => ['R3', 'R6'],
            'Imadejas' => ['R1', 'R7'],
            'JP Rizal' => ['R4', 'R5'],
            'Kinamlutan' => ['R2', 'R6'],
            'Lapu-Lapu' => ['R3'],
            'Leon Kilat' => ['R1', 'R4'],
            'Limaha' => ['R5'],
            'Los Angeles' => ['R6', 'R7'],
            'Lumbocan' => ['R1', 'R2'],
            'Maguinda' => ['R3', 'R5'],
            'Mahay' => ['R2', 'R7'],
            'Mahogany' => ['R1', 'R4'],
            'Maibu' => ['R3', 'R5'],
            'Mandamo' => ['R6', 'R7'],
            'Manila de Bugabus' => ['R2', 'R5'],
            'Maon' => ['R1', 'R4'],
            'Masao' => ['R3', 'R6'],
            'Maug' => ['R2', 'R7'],
            'New Society Village' => ['R1', 'R4'],
            'Nongnong' => ['R5', 'R6'],
            'Obrero' => ['R3', 'R7'],
            'Ong Yiu' => ['R2', 'R5'],
            'Pagatpatan' => ['R1', 'R4'],
            'Pangabugan' => ['R3', 'R6'],
            'Pianing' => ['R2', 'R7'],
            'Pigdaulan' => ['R5'],
            'Pinamanculan' => ['R1', 'R4'],
            'Rajah Soliman' => ['R3', 'R6'],
            'Salvacion' => ['R2', 'R5'],
            'San Ignacio' => ['R1', 'R7'],
            'San Mateo' => ['R3', 'R5'],
            'San Vicente' => ['R2', 'R6'],
            'Sikatuna' => ['R1', 'R4'],
            'Sumile' => ['R3', 'R7'],
            'Sumilihon' => ['R2', 'R5'],
            'Tagabaca' => ['R6', 'R7'],
            'Taguibo' => ['R1', 'R4'],
            'Taligaman' => ['R3', 'R5'],
            'Tandang Sora' => ['R2', 'R6'],
            'Tiniwisan' => ['R1', 'R7'],
            'Tungao' => ['R7'],
            'Urduja' => ['R3', 'R5'],
            'Villa Kananga' => ['R2', 'R6'],

            // Tourist Destinations
            'Butuan National Museum' => ['R1', 'R4'],
            'Agusan River' => ['R2', 'R7'],
            'Balangay Shrine Museum' => ['R3', 'R5'],
            'Magellan\'s Landing Site' => ['R6', 'R7'],
            'Banza Church Ruins' => ['R3', 'R5'],
            'Delta Discovery Park' => ['R1', 'R2', 'R6'],
            'Mt. Mayapay' => ['R4', 'R7'],
        ];

        foreach ($mappings as $destName => $routeNumbers) {
            if (isset($destinationModels[$destName])) {
                $destination = $destinationModels[$destName];
                $stopOrder = 1;
                foreach ($routeNumbers as $routeNum) {
                    if (isset($routeModels[$routeNum])) {
                        $route = $routeModels[$routeNum];
                        // Idempotent attach + ensure stop_order exists.
                        $destination->routes()->syncWithoutDetaching([
                            $route->id => ['stop_order' => $stopOrder],
                        ]);
                        $destination->routes()->updateExistingPivot($route->id, ['stop_order' => $stopOrder]);
                        $stopOrder++;
                    }
                }
            }
        }

        // Tricycle Zones (starter dataset; extend as local ordinance/zoning is finalized)
        $zones = [
            [
                'name' => 'City Proper Tricycle Zone',
                'coverage_description' => 'Covers short trips within City Proper and nearby downtown areas.',
                'fare_min' => 15.00,
                'fare_max' => 40.00,
            ],
            [
                'name' => 'Bancasi Tricycle Zone',
                'coverage_description' => 'Covers Bancasi barangay and nearby airport approach areas.',
                'fare_min' => 20.00,
                'fare_max' => 60.00,
            ],
            [
                'name' => 'Ampayon Tricycle Zone',
                'coverage_description' => 'Covers Ampayon area, including terminals and nearby barangays.',
                'fare_min' => 20.00,
                'fare_max' => 70.00,
            ],
        ];

        $zoneModels = [];
        foreach ($zones as $zone) {
            $zoneModels[$zone['name']] = TricycleZone::updateOrCreate(
                ['name' => $zone['name']],
                [
                    'coverage_description' => $zone['coverage_description'],
                    'fare_min' => $zone['fare_min'],
                    'fare_max' => $zone['fare_max'],
                    'is_active' => true,
                ]
            );
        }

        // Basic destination → tricycle zone mapping (starter)
        $tricycleMapping = [
            'City Proper Tricycle Zone' => [
                'City Proper',
                'Butuan National Museum',
                'Imadejas',
                'Obrero',
            ],
            'Bancasi Tricycle Zone' => [
                'Bancasi',
                'Bancasi Airport',
            ],
            'Ampayon Tricycle Zone' => [
                'Ampayon',
                'Ampayon Triangle Terminal',
                'Provincial Capitol',
            ],
        ];

        foreach ($tricycleMapping as $zoneName => $destNames) {
            if (!isset($zoneModels[$zoneName])) {
                continue;
            }

            $zone = $zoneModels[$zoneName];
            foreach ($destNames as $destName) {
                if (isset($destinationModels[$destName])) {
                    $destinationModels[$destName]->tricycleZones()->syncWithoutDetaching([$zone->id]);
                }
            }
        }
    }
}

