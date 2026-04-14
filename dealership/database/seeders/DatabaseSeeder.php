<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Brand;
use App\Models\Car;
use App\Models\Feature;
use App\Models\CarOption;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Создаем марки автомобилей (Brands)
        $brands = [
            ['brand_name' => 'Toyota', 'country' => 'Japan'],
            ['brand_name' => 'BMW', 'country' => 'Germany'],
            ['brand_name' => 'Mercedes-Benz', 'country' => 'Germany'],
            ['brand_name' => 'Ford', 'country' => 'USA'],
            ['brand_name' => 'Honda', 'country' => 'Japan'],
            ['brand_name' => 'Audi', 'country' => 'Germany'],
            ['brand_name' => 'Nissan', 'country' => 'Japan'],
            ['brand_name' => 'Chevrolet', 'country' => 'USA'],
            ['brand_name' => 'Volkswagen', 'country' => 'Germany'],
            ['brand_name' => 'Hyundai', 'country' => 'South Korea'],
        ];

        foreach ($brands as $brandData) {
            Brand::create($brandData);
        }

        // Получаем все бренды для создания автомобилей
        $allBrands = Brand::all();

        // Создаем автомобили (Cars) - не менее 10 записей
        $carsData = [
            ['model' => 'Camry', 'manufacture_year' => 2023, 'price' => 25000.00, 'foto' => 'toyota_camry.jpg'],
            ['model' => 'X5', 'manufacture_year' => 2024, 'price' => 65000.00, 'foto' => 'bmw_x5.jpg'],
            ['model' => 'C-Class', 'manufacture_year' => 2023, 'price' => 45000.00, 'foto' => 'mercedes_c_class.jpg'],
            ['model' => 'Mustang', 'manufacture_year' => 2022, 'price' => 35000.00, 'foto' => 'ford_mustang.jpg'],
            ['model' => 'Civic', 'manufacture_year' => 2023, 'price' => 22000.00, 'foto' => 'honda_civic.jpg'],
            ['model' => 'A4', 'manufacture_year' => 2024, 'price' => 40000.00, 'foto' => 'audi_a4.jpg'],
            ['model' => 'Altima', 'manufacture_year' => 2022, 'price' => 24000.00, 'foto' => 'nissan_altima.jpg'],
            ['model' => 'Malibu', 'manufacture_year' => 2023, 'price' => 23000.00, 'foto' => 'chevrolet_malibu.jpg'],
            ['model' => 'Passat', 'manufacture_year' => 2023, 'price' => 28000.00, 'foto' => 'vw_passat.jpg'],
            ['model' => 'Sonata', 'manufacture_year' => 2024, 'price' => 26000.00, 'foto' => 'hyundai_sonata.jpg'],
            ['model' => 'Corolla', 'manufacture_year' => 2022, 'price' => 20000.00, 'foto' => 'toyota_corolla.jpg'],
            ['model' => '3 Series', 'manufacture_year' => 2024, 'price' => 42000.00, 'foto' => 'bmw_3series.jpg'],
        ];

        $cars = [];
        foreach ($carsData as $index => $carData) {
            $carData['brand_id'] = $allBrands[$index % $allBrands->count()]->brand_id;
            $cars[] = Car::create($carData);
        }

        // Создаем дополнительные опции (Features)
        $featuresData = [
            ['feature_name' => 'Кожаный салон', 'description' => 'Сиденья и панели из натуральной кожи'],
            ['feature_name' => 'Камера 360', 'description' => 'Система кругового обзора автомобиля'],
            ['feature_name' => 'Люк', 'description' => 'Электрический люк на крыше'],
            ['feature_name' => 'Подогрев руля', 'description' => 'Подогрев рулевого колеса в зимний период'],
            ['feature_name' => 'Навигация', 'description' => 'Встроенная GPS-навигационная система'],
            ['feature_name' => 'Климат-контроль', 'description' => 'Автоматическая система кондиционирования'],
            ['feature_name' => 'Парктроник', 'description' => 'Система помощи при парковке'],
            ['feature_name' => 'Круиз-контроль', 'description' => 'Система поддержания постоянной скорости'],
        ];

        $features = [];
        foreach ($featuresData as $featureData) {
            $features[] = Feature::create($featureData);
        }

        // Создаем связи между автомобилями и опциями (CarOptions) - M:N связь
        // Добавляем разные опции к разным автомобилям
        $allCars = Car::all();
        $allFeatures = Feature::all();

        $carOptionsData = [
            ['car_index' => 0, 'feature_index' => 0, 'installation_price' => 1500.00], // Camry + Кожаный салон
            ['car_index' => 0, 'feature_index' => 2, 'installation_price' => 800.00],  // Camry + Люк
            ['car_index' => 1, 'feature_index' => 0, 'installation_price' => 2000.00], // X5 + Кожаный салон
            ['car_index' => 1, 'feature_index' => 1, 'installation_price' => 1200.00], // X5 + Камера 360
            ['car_index' => 1, 'feature_index' => 4, 'installation_price' => 500.00],  // X5 + Навигация
            ['car_index' => 2, 'feature_index' => 3, 'installation_price' => 300.00],  // C-Class + Подогрев руля
            ['car_index' => 2, 'feature_index' => 5, 'installation_price' => 700.00],  // C-Class + Климат-контроль
            ['car_index' => 3, 'feature_index' => 2, 'installation_price' => 800.00],  // Mustang + Люк
            ['car_index' => 3, 'feature_index' => 7, 'installation_price' => 400.00],  // Mustang + Круиз-контроль
            ['car_index' => 4, 'feature_index' => 6, 'installation_price' => 350.00],  // Civic + Парктроник
            ['car_index' => 5, 'feature_index' => 0, 'installation_price' => 1800.00], // A4 + Кожаный салон
            ['car_index' => 5, 'feature_index' => 4, 'installation_price' => 500.00],  // A4 + Навигация
            ['car_index' => 6, 'feature_index' => 3, 'installation_price' => 300.00],  // Altima + Подогрев руля
            ['car_index' => 7, 'feature_index' => 5, 'installation_price' => 700.00],  // Malibu + Климат-контроль
            ['car_index' => 8, 'feature_index' => 1, 'installation_price' => 1200.00], // Passat + Камера 360
            ['car_index' => 9, 'feature_index' => 6, 'installation_price' => 350.00],  // Sonata + Парктроник
            ['car_index' => 10, 'feature_index' => 7, 'installation_price' => 400.00], // Corolla + Круиз-контроль
            ['car_index' => 11, 'feature_index' => 0, 'installation_price' => 2000.00],// 3 Series + Кожаный салон
        ];

        foreach ($carOptionsData as $optionData) {
            CarOption::create([
                'car_id' => $allCars[$optionData['car_index']]->car_id,
                'feature_id' => $allFeatures[$optionData['feature_index']]->feature_id,
                'installation_price' => $optionData['installation_price'],
            ]);
        }
    }
}
