<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

/**
 * Winter packages (December-February) for the Uttarakhand tour site.
 *
 * Run once:  php artisan db:seed --class=WinterPackagesSeeder
 *
 * Packages are created INACTIVE (status = false) with price 0, because the
 * price depends on your hotel/cab cost. In Admin > Packages, set the price,
 * upload a clean thumbnail photo, then switch the package ON to show it on
 * the website. Running the seeder again only updates these three packages,
 * it never creates duplicates.
 */
class WinterPackagesSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'package_name' => 'Auli Snow Trip',
                'destination' => 'Auli, Joshimath',
                'duration' => 4,
                'max_person' => 12,
                'description' => 'Ski slopes, ropeway aur Nanda Devi ke saamne subah ki chai. '
                    . 'Auli un logo ke liye hai jo sach me barf dekhna chahte hain, sirf thand nahi. '
                    . 'Joshimath se ropeway lekar upar jaao, din bhar slopes par raho, shaam ko garam khana aur jaldi so jao - pahad par yahi routine sabse achha lagta hai. '
                    . 'January me snow ke chances sabse zyada rehte hain.',
                'includes' => "Hotel stay (3 nights)\nDaily breakfast\nPrivate cab for transfers\nRopeway tickets (Joshimath-Auli, subject to weather)",
                'excludes' => "Ski equipment and instructor charges\nLunch and dinner\nPersonal expenses",
                'itinerary' => "Day 1 - Rishikesh/Haridwar to Joshimath\nDrive up through Devprayag and Rudraprayag, chai stops on the way. Evening at leisure in Joshimath.\n"
                    . "Day 2 - Auli by ropeway\nTake the ropeway up to Auli. Snow activities and beginner skiing, depending on weather and snow conditions.\n"
                    . "Day 3 - Auli, at your pace\nFree day on the slopes. If you feel like it, a short walk towards Gorson Bugyal.\n"
                    . "Day 4 - Drive back\nBreakfast, then drive back to Rishikesh/Haridwar.",
            ],
            [
                'package_name' => 'Mussoorie + Dhanaulti Weekend',
                'destination' => 'Mussoorie, Dhanaulti',
                'duration' => 3,
                'max_person' => 10,
                'description' => 'Delhi se sabse paas wala pahad break, bina lambi drive ke. '
                    . 'Friday shaam niklo, Saturday Landour ki shaant galiyon me ghumo, Sunday Dhanaulti ke deodar jungle tak jaakar wapas. '
                    . 'Mussoorie me December me din saaf aur thanda rehta hai, Winterline sunset dekhna mat bhoolna. '
                    . 'Snow mile to bonus samjho - Dhanaulti me chance Mussoorie se zyada hota hai.',
                'includes' => "Hotel stay (2 nights)\nDaily breakfast\nPrivate cab for transfers and Dhanaulti day trip",
                'excludes' => "Lunch and dinner\nEntry tickets\nPersonal expenses",
                'itinerary' => "Day 1 - Dehradun to Mussoorie\nDrive up to Mussoorie, check in and spend the evening on Mall Road.\n"
                    . "Day 2 - Landour and Dhanaulti\nMorning in Landour and Lal Tibba, then a day trip to Dhanaulti's deodar forests. Back by evening for the Winterline sunset.\n"
                    . "Day 3 - Drive back\nBreakfast, then drive back to Dehradun.",
            ],
            [
                'package_name' => 'Nainital Family Trip',
                'destination' => 'Nainital',
                'duration' => 3,
                'max_person' => 12,
                'description' => 'Jheel, Mall Road aur bachcho ke liye aaram wala pahad. '
                    . 'Family ke saath pehli pahad trip ke liye Nainital sabse easy hai - zyada chadhai nahi, khana har jagah mil jata hai, '
                    . 'aur subah jheel par kohra dekhna apne aap me ek experience hai. Ek din Bhimtal ya Sattal bhi jod sakte ho agar bheed kam chahiye.',
                'includes' => "Hotel stay (2 nights)\nDaily breakfast\nPrivate cab for transfers",
                'excludes' => "Boating and entry tickets\nLunch and dinner\nPersonal expenses",
                'itinerary' => "Day 1 - Kathgodam/Haldwani to Nainital\nDrive up to Nainital, check in and spend the evening on Mall Road.\n"
                    . "Day 2 - Naini Lake and Snow View\nBoating on Naini Lake, Snow View point and Naina Devi temple.\n"
                    . "Day 3 - Drive back via Bhimtal\nBreakfast, then drive back via Bhimtal.",
            ],
        ];

        foreach ($packages as $data) {
            Package::updateOrCreate(
                ['package_name' => $data['package_name']],
                array_merge($data, [
                    // Set your price in Admin, then switch status ON.
                    'price' => 0,
                    'discount_price' => null,
                    'thumbnail' => null,
                    'featured' => true,
                    'status' => false,
                ])
            );
        }

        $this->command?->info('Winter packages ready in Admin > Packages (inactive). Set price + photo, then switch ON.');
    }
}
