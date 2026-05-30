<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ContactEnquirySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('contact_enquiries')->delete();

        $enquiries = [
            [
                'name'          => 'Anand Iyengar',
                'email'         => 'anand.iyengar@gmail.com',
                'phone'         => '+91 9845001122',
                'subject'       => 'Want to Sponsor a Cow for the Full Year',
                'message'       => 'Namaste. I am very much interested in your Yearly Gau Seva Sponsorship programme. I would like to sponsor one cow for the entire year. Can you please send me the bank details for direct transfer and the 80G certificate process? I would also like to visit the Goushala if possible.',
                'is_responded'  => true,
                'responded_at'  => Carbon::now()->subDays(58),
                'admin_notes'   => 'Responded with bank details and 80G documentation process. Donor confirmed visit for next month.',
                'created_at'    => Carbon::now()->subDays(60),
                'updated_at'    => Carbon::now()->subDays(58),
            ],
            [
                'name'          => 'Lakshmi Narasimhan',
                'email'         => 'lnarasimhan@outlook.com',
                'phone'         => '+91 9900223344',
                'subject'       => 'Saswatha Pooja Booking - Our Family Annual Ritual',
                'message'       => 'We have been doing Gau Seva poojas for the past 10 years at various Goushalas. We are looking for a reliable place for our annual Saswatha Pooja near Channapatna. Can you confirm the dates available and the exact procedure? We are a family of 12 and would like to attend in person.',
                'is_responded'  => true,
                'responded_at'  => Carbon::now()->subDays(45),
                'admin_notes'   => 'Confirmed pooja for next Ekadashi. Sent detailed pooja package PDF. Family confirmed booking.',
                'created_at'    => Carbon::now()->subDays(47),
                'updated_at'    => Carbon::now()->subDays(45),
            ],
            [
                'name'          => 'Ravi Kiran Prasad',
                'email'         => 'ravikiran.prasad@yahoo.in',
                'phone'         => '+91 9632145870',
                'subject'       => 'Tree Plantation – Dedicating in Memory of My Father',
                'message'       => 'My father passed away last year and he was a great devotee of Gau Mata. I want to plant a fruit tree in his memory as a tribute. The Rs 1,001 option seems perfect. Can you confirm what happens after I donate? Will I get a photo of the tree planted in his name?',
                'is_responded'  => true,
                'responded_at'  => Carbon::now()->subDays(35),
                'admin_notes'   => 'Sent confirmation process details. He donated online. Tree planted — sent photo with dedication plate. He was very emotional and grateful.',
                'created_at'    => Carbon::now()->subDays(38),
                'updated_at'    => Carbon::now()->subDays(35),
            ],
            [
                'name'          => 'Bhavana Hegde',
                'email'         => 'bhavana.hegde@gmail.com',
                'phone'         => '+91 9741258036',
                'subject'       => 'Volunteering – Can I Help on Weekends?',
                'message'       => 'I am a software engineer in Bengaluru and I have been wanting to do meaningful volunteer work. I read about your Goushala and I am deeply moved by your mission. Can I come and help on weekends? I can do anything — feeding the cows, cleaning, helping with admin, or even website/social media work if needed.',
                'is_responded'  => false,
                'responded_at'  => null,
                'admin_notes'   => null,
                'created_at'    => Carbon::now()->subDays(20),
                'updated_at'    => Carbon::now()->subDays(20),
            ],
            [
                'name'          => 'Dr. Nagaraja Bhat',
                'email'         => 'dr.nagbhat@clinic.in',
                'phone'         => '+91 9845765432',
                'subject'       => 'Offering Free Veterinary Services',
                'message'       => 'I am a qualified veterinarian with 15 years of experience, currently practising in Mandya. I would like to offer my services free of charge to your Goushala for monthly checkups and emergency care. Please let me know if this is something you would be interested in and how we can coordinate.',
                'is_responded'  => true,
                'responded_at'  => Carbon::now()->subDays(14),
                'admin_notes'   => 'Excellent! Dr. Bhat has been registered as our honorary vet. First visit scheduled for next month. Truly a blessing.',
                'created_at'    => Carbon::now()->subDays(18),
                'updated_at'    => Carbon::now()->subDays(14),
            ],
            [
                'name'          => 'Sunita Devi Agarwal',
                'email'         => 'sunita.agarwal@business.com',
                'phone'         => '+91 8055123123',
                'subject'       => 'Corporate CSR – Bulk Donation and Partnership',
                'message'       => 'I am the CSR head at Agarwal Enterprises, Bangalore. We are looking to partner with genuine, impactful non-profits for our annual CSR initiative. Your Goushala aligns perfectly with our values. Can we schedule a call to discuss a potential partnership and bulk donation of ₹2,00,000 for this financial year?',
                'is_responded'  => true,
                'responded_at'  => Carbon::now()->subDays(8),
                'admin_notes'   => 'Very promising partnership. Sent trust documents, 80G certificate, and annual report. Call scheduled for Friday.',
                'created_at'    => Carbon::now()->subDays(10),
                'updated_at'    => Carbon::now()->subDays(8),
            ],
            [
                'name'          => 'Mohan Krishnaswamy',
                'email'         => 'mohan.k@gmail.com',
                'phone'         => '+91 9743216540',
                'subject'       => 'Reporting an Injured Cow Near Channapatna Bus Stand',
                'message'       => 'There is an injured cow near the old Channapatna bus stand. She appears to have a broken leg and has been lying there for 2 days. Nobody is helping her. I saw your number and wanted to inform you immediately. Can your team come and rescue her?',
                'is_responded'  => true,
                'responded_at'  => Carbon::now()->subDays(4),
                'admin_notes'   => 'Emergency rescue team dispatched immediately. Cow brought to Goushala. Currently under treatment for fractured leg. Expected recovery in 6–8 weeks. Named her "Lakshmi".',
                'created_at'    => Carbon::now()->subDays(5),
                'updated_at'    => Carbon::now()->subDays(4),
            ],
            [
                'name'          => 'Pooja Ramachandran',
                'email'         => 'pooja.rc@student.edu',
                'phone'         => '+91 9876001234',
                'subject'       => 'School Visit – Nature and Gau Seva Awareness Trip',
                'message'       => 'I am a teacher at a private school in Mysuru. We organise annual educational trips for our students in Classes 6 to 8. We would love to bring 40 students to your Goushala to teach them about animal care, sustainability, and our cultural heritage. Can you accommodate such a group visit?',
                'is_responded'  => false,
                'responded_at'  => null,
                'admin_notes'   => null,
                'created_at'    => Carbon::now()->subDays(1),
                'updated_at'    => Carbon::now()->subDays(1),
            ],
        ];

        foreach ($enquiries as $enquiry) {
            DB::table('contact_enquiries')->insert($enquiry);
        }

        $this->command->info('✓ ' . count($enquiries) . ' contact enquiries seeded (6 responded, 2 new/pending).');
    }
}
