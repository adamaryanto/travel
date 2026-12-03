<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PackageSeeder extends Seeder
{
    /**
     * Paket awal — sama persis dengan landing page sumber
     * https://frontend-sooty-three-94.vercel.app
     */
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Ubud & Pantai Selatan',
                'location' => 'Bali',
                'country' => 'Indonesia',
                'category' => 'inbound',
                'duration_days' => 5,
                'price_per_person' => 4850000,
                'highlights' => 'Sunrise Tegalalang, kelas memasak, Uluwatu',
                'image_url' => 'https://images.unsplash.com/photo-1555400038-63f5ba517a47?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=900',
            ],
            [
                'name' => 'Pelayaran Pulau Komodo',
                'location' => 'Labuan Bajo',
                'country' => 'Indonesia',
                'category' => 'inbound',
                'duration_days' => 4,
                'price_per_person' => 6200000,
                'highlights' => 'Padar, Pink Beach, Manta Point',
                'image_url' => 'https://images.unsplash.com/photo-1657788405193-c2039edaad6b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=900',
            ],
            [
                'name' => 'Kyoto Klasik & Sakura',
                'location' => 'Kyoto',
                'country' => 'Jepang',
                'category' => 'outbound',
                'duration_days' => 7,
                'price_per_person' => 18900000,
                'highlights' => 'Fushimi Inari, Arashiyama, upacara teh',
                'image_url' => 'https://images.unsplash.com/photo-1624253321171-1be53e12f5f4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=900',
            ],
            [
                'name' => 'Oia Senja & Kepulauan',
                'location' => 'Santorini',
                'country' => 'Yunani',
                'category' => 'outbound',
                'duration_days' => 8,
                'price_per_person' => 31500000,
                'highlights' => 'Sunset Oia, wine tasting, Fira',
                'image_url' => 'https://images.unsplash.com/photo-1580502304784-8985b7eb7260?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=900',
            ],
            [
                'name' => 'Sawah Berundak & Air Terjun',
                'location' => 'Bali',
                'country' => 'Indonesia',
                'category' => 'inbound',
                'duration_days' => 3,
                'price_per_person' => 2900000,
                'highlights' => 'Jatiluwih, Sekumpul, Munduk',
                'image_url' => 'https://images.unsplash.com/photo-1558005530-a7958896ec60?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=900',
            ],
            [
                'name' => 'Kuil Merah & Danau',
                'location' => 'Kyoto',
                'country' => 'Jepang',
                'category' => 'outbound',
                'duration_days' => 6,
                'price_per_person' => 16400000,
                'highlights' => 'Nara, Osaka, Lake Biwa',
                'image_url' => 'https://images.unsplash.com/photo-1558870832-c8db4b5b47d1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=900',
            ],
            [
                'name' => 'Meeting & Incentive Jakarta',
                'location' => 'Jakarta',
                'country' => 'Indonesia',
                'category' => 'biztrip',
                'duration_days' => 3,
                'price_per_person' => 4500000,
                'highlights' => 'Ruang meeting, team building, akomodasi',
                'image_url' => 'https://images.unsplash.com/photo-1581502731280-0ae9b758faf3?ixlib=rb-4.1.0&q=85&fm=jpg&crop=entropy&cs=srgb&w=900',
            ],
            [
                'name' => 'Conference & Gala Dinner Bali',
                'location' => 'Bali',
                'country' => 'Indonesia',
                'category' => 'biztrip',
                'duration_days' => 4,
                'price_per_person' => 7800000,
                'highlights' => 'Venue konferensi, gala dinner, workshop',
                'image_url' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?ixlib=rb-4.1.0&q=85&fm=jpg&crop=entropy&cs=srgb&w=900',
            ],
            [
                'name' => 'Corporate Retreat Kyoto',
                'location' => 'Kyoto',
                'country' => 'Jepang',
                'category' => 'biztrip',
                'duration_days' => 5,
                'price_per_person' => 16500000,
                'highlights' => 'Meeting room, retreat, city tour',
                'image_url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?ixlib=rb-4.1.0&q=85&fm=jpg&crop=entropy&cs=srgb&w=900',
            ],
            [
                'name' => 'Airport Transfer & City Tour',
                'location' => 'Jakarta',
                'country' => 'Indonesia',
                'category' => 'transport',
                'duration_days' => 1,
                'price_per_person' => 350000,
                'highlights' => 'Sopir berpengalaman, mobil AC, airport pickup',
                'image_url' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.1.0&q=85&fm=jpg&crop=entropy&cs=srgb&w=900',
            ],
            [
                'name' => 'Fast Boat Labuan Bajo',
                'location' => 'Labuan Bajo',
                'country' => 'Indonesia',
                'category' => 'transport',
                'duration_days' => 1,
                'price_per_person' => 1200000,
                'highlights' => 'Fast boat, hotel pickup, penumpang & bagasi',
                'image_url' => 'https://images.unsplash.com/photo-1692726538032-101fabe2e5ac?ixlib=rb-4.1.0&q=85&fm=jpg&crop=entropy&cs=srgb&w=900',
            ],
            [
                'name' => 'Private Tour Driver Bali',
                'location' => 'Bali',
                'country' => 'Indonesia',
                'category' => 'transport',
                'duration_days' => 2,
                'price_per_person' => 850000,
                'highlights' => 'Mobil pribadi, itinerary fleksibel, lokal guide',
                'image_url' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?ixlib=rb-4.1.0&q=85&fm=jpg&crop=entropy&cs=srgb&w=900',
            ],
        ];

        foreach ($packages as $package) {
            Package::firstOrCreate(
                ['slug' => Str::slug($package['name'])],
                $package + ['is_active' => true]
            );
        }
    }
}
