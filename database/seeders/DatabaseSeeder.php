<?php
namespace Database\Seeders;

use App\Models\{User, Route, Fare, Report};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create users
        User::create(['name'=>'Admin User','email'=>'admin@admin.com','password'=>Hash::make('password'),'role'=>'admin']);
        User::create(['name'=>'Moderator User','email'=>'mod@mod.com','password'=>Hash::make('password'),'role'=>'moderator']);
        User::create(['name'=>'John Doe','email'=>'user@user.com','password'=>Hash::make('password'),'role'=>'user']);

        // Create routes
        $routes = [
            ['route_id'=>'101','start_location'=>'Central Station','end_location'=>'Airport Terminal','number_of_stops'=>4,'type'=>'Express Bus','status'=>'active'],
            ['route_id'=>'205','start_location'=>'University Campus','end_location'=>'Downtown Mall','number_of_stops'=>7,'type'=>'Regular Bus','status'=>'active'],
            ['route_id'=>'312','start_location'=>'Beach Road','end_location'=>'Hospital District','number_of_stops'=>6,'type'=>'Metro','status'=>'active'],
            ['route_id'=>'405','start_location'=>'North Terminal','end_location'=>'South Terminal','number_of_stops'=>12,'type'=>'Light Rail','status'=>'active'],
            ['route_id'=>'518','start_location'=>'Tech Park','end_location'=>'Shopping Center','number_of_stops'=>5,'type'=>'Regular Bus','status'=>'inactive'],
        ];

        foreach ($routes as $r) {
            $route = Route::create($r);
            Fare::create([
                'route_id'       => $route->id,
                'base_fare'      => [2.50, 1.50, 3.20, 4.00, 2.00][array_search($r, $routes)],
                'peak_surcharge' => [0.50, 0.30, 0.40, 0.75, 0.25][array_search($r, $routes)],
                'weekend_rate'   => [0.30, 0.00, 0.30, 0.50, 0.00][array_search($r, $routes)],
            ]);
        }

        // Sample reports
        Report::create(['user_id'=>3,'issue_type'=>'Delay','description'=>'Bus was 15 minutes late','name'=>'John Doe','status'=>'pending']);
        Report::create(['user_id'=>3,'issue_type'=>'Fare Issue','description'=>'Card reader not working at Station B','name'=>'Jane Smith','status'=>'pending']);
    }
}
