<?php

namespace Database\Factories;

use App\Models\Umkm;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Umkm>
 */
class UmkmFactory extends Factory
{
    protected $model = Umkm::class;

    public function definition(): array
    {
        $name = $this->faker->company() . ' ' . $this->faker->randomElement(['Mandiri', 'Berkah', 'Sejahtera', 'Maju']);

        return [
            'manager_id'           => null,
            'name'                 => $name,
            'nagari_name'          => 'Nagari ' . $this->faker->city(),
            'slug'                 => Str::slug($name) . '-' . $this->faker->unique()->randomNumber(4),
            'tagline'              => $this->faker->sentence(6),
            'about'                => '<p>' . $this->faker->paragraphs(2, true) . '</p>',
            'vision'               => '<p>' . $this->faker->sentence(10) . '</p>',
            'mission'              => '<ul><li>' . implode('</li><li>', $this->faker->sentences(3)) . '</li></ul>',
            'values'               => '<ul><li>Integritas</li><li>Profesional</li><li>Transparan</li></ul>',
            'history'              => '<p>' . $this->faker->paragraph() . '</p>',
            'legal_entity_number'  => '00' . $this->faker->randomNumber(2) . '/UMKM/20' . $this->faker->numberBetween(18, 24),
            'established_date'     => $this->faker->dateTimeBetween('-10 years', '-1 year'),
            'notary_name'          => $this->faker->name() . ', S.H.',
            'deed_number'          => '00' . $this->faker->randomNumber(2) . '/20' . $this->faker->numberBetween(18, 24),
            'address'              => $this->faker->address(),
            'postal_code'          => $this->faker->postcode(),
            'phone'                => '0751-' . $this->faker->numerify('######'),
            'fax'                  => null,
            'email'                => $this->faker->safeEmail(),
            'website'              => 'https://www.' . Str::slug($name) . '.id',
            'facebook'             => Str::slug($name),
            'instagram'            => '@' . Str::slug($name),
            'twitter'              => null,
            'youtube'              => null,
            'tiktok'               => null,
            'whatsapp'             => '628' . $this->faker->numerify('#########'),
            'latitude'             => $this->faker->latitude(-10, 6),
            'longitude'            => $this->faker->longitude(95, 141),
            'operating_hours'      => [
                'senin'  => '08:00 - 16:00',
                'selasa' => '08:00 - 16:00',
                'rabu'   => '08:00 - 16:00',
                'kamis'  => '08:00 - 16:00',
                'jumat'  => '08:00 - 15:00',
                'sabtu'  => 'Tutup',
                'minggu' => 'Tutup',
            ],
            'is_active'            => true,
        ];
    }
}
