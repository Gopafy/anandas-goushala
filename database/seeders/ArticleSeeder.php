<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('articles')->delete();

        $articles = $this->getArticles();

        foreach ($articles as $article) {
            DB::table('articles')->insert($article);
        }

        $this->command->info('✓ ' . count($articles) . ' articles seeded.');
    }

    private function getArticles(): array
    {
        $content1 = <<<HTML
<p>In Sanatan Dharma, the cow — reverently called <strong>Gau Mata</strong> (Mother Cow) — holds a place of profound sanctity that transcends mere cultural symbolism. From the Vedic period to the present day, the cow has been a living embodiment of nurturing, abundance, and divinity.</p>
<h2>Why the Cow is Sacred</h2>
<p>Ancient scriptures describe the cow as a dwelling place for the 33 crore (330 million) deities of the Hindu pantheon. The <em>Atharva Veda</em> declares the cow as <em>Devi</em> (goddess), while the <em>Mahabharata</em> glorifies Gau Seva as one of the most meritorious acts a human being can perform. Lord Krishna himself was a <em>Govinda</em> — the protector of cows — spending his divine childhood in Vrindavan caring for calves and herds.</p>
<h2>The Five Products of the Cow — Panchagavya</h2>
<p>The five gifts of Gau Mata — milk, curd, ghee, cow urine (gomutra), and dung (gobar) — collectively known as <strong>Panchagavya</strong>, have been used for millennia in religious rituals, Ayurvedic medicine, and organic farming. These are not merely agricultural by-products; they are considered purifying substances that cleanse body, mind, and environment.</p>
<h2>The Act of Gau Seva</h2>
<p>Serving a cow — feeding it, caring for it, and ensuring it lives with dignity — is believed to wash away sins and generate immense spiritual merit. Ancient texts state that caring for cows brings prosperity, health, and liberation (<em>moksha</em>). At Ananda's Seva Sadana Trust, we live this belief daily.</p>
<p>Every morning, our dedicated sevaks begin the day with prayers and the first feeding, treating each animal with the reverence she deserves. This is not a task — it is a sacred offering.</p>
<blockquote><em>"Gavo vishwasya maatarah" — The cows are the mothers of the universe. — Mahabharata</em></blockquote>
HTML;

        $content2 = <<<HTML
<p>At Ananda's Seva Sadana Trust, we believe that true sustainability means working in harmony with nature. Our <strong>150 Trees Green Mission</strong> is one of the most impactful programs we have launched — an initiative to plant 150 fruit-bearing trees within and around our Goushala premises.</p>
<h2>Why Fruit Trees?</h2>
<p>Fruit trees serve a dual purpose. First, they provide natural, nutritious supplementary food for our cows and other animals. Fallen mangoes, guavas, and bananas are a natural delight for cattle and provide essential vitamins. Second, the trees create natural shade, dramatically reducing heat stress on animals during Karnataka's intense summers.</p>
<h2>Trees We Are Planting</h2>
<ul>
<li><strong>Mango (Aam)</strong> — 50 trees. Provides shade and fruit rich in Vitamin C and A for cows and humans alike.</li>
<li><strong>Guava (Amrood)</strong> — 40 trees. Fast-growing, drought-resistant, and produces fruit year-round.</li>
<li><strong>Banana (Kela)</strong> — 30 trees. Every part of the banana plant — from fruit to leaves to trunk — is useful for cow feeding.</li>
<li><strong>Indian Gooseberry (Amla)</strong> — 20 trees. Sacred in Indian culture and a powerhouse of nutrients.</li>
<li><strong>Neem (Azadirachta Indica)</strong> — 10 trees. Natural pest repellent and medicinal, keeping the Goushala environment healthy.</li>
</ul>
<h2>How You Can Participate</h2>
<p>For just <strong>Rs 1,001</strong>, you can sponsor the planting of one fruit tree in the name of a loved one, an ancestor, or for your own spiritual merit. You will receive a personalized certificate with the tree GPS location and can follow its growth on our annual updates.</p>
<p>This is not just an environmental act — it is an act of <em>dharma</em>, of giving life to nature so that nature may give back to all living beings.</p>
HTML;

        $content3 = <<<HTML
<p><strong>Saswatha Pooja</strong> (also spelled Shaswata Puja) is a deeply significant annual ritual in the Vaishnava and Vedic traditions that invokes divine blessings for permanent (<em>shaswata</em> means "eternal" or "permanent") wellbeing upon the sponsoring family.</p>
<h2>The Rituals Included</h2>
<p>At Ananda's Seva Sadana Trust, our Saswatha Pooja package encompasses a full day of sacred activities performed by qualified Vedic priests (Purohits):</p>
<ul>
<li><strong>Sankalpa</strong> — A formal vow taken in the name of the sponsor family, invoking blessings for health, prosperity, and spiritual progress.</li>
<li><strong>Gow Pooja</strong> — Direct worship of the sacred cow with flowers, turmeric, kumkum, and sacred threads.</li>
<li><strong>Gau Aarti</strong> — The ceremonial waving of lamps before Gau Mata, with chanting of Vedic hymns in her praise.</li>
<li><strong>Havana (Homa)</strong> — A sacred fire ritual with offerings of ghee, sesame, and sacred herbs, purifying the atmosphere.</li>
<li><strong>Prasad Distribution</strong> — Blessed food distributed to all cows, staff, and visitors on the day of the pooja.</li>
</ul>
<h2>Spiritual Benefits</h2>
<p>It is said in the Puranas that sponsoring a Saswatha Pooja at a legitimate Goushala grants the sponsor freedom from ancestral debts (<em>Pitru Dosha</em>), removal of planetary afflictions (<em>Grahadosha</em>), and the accumulation of immense positive karma that benefits the entire family lineage for seven generations.</p>
<h2>How to Sponsor</h2>
<p>The annual Saswatha Pooja sponsorship is available at <strong>Rs 25,000 per year</strong>. This covers all ritual materials, priest fees, and includes sending you a detailed photo report of the pooja performed in your name.</p>
HTML;

        $content4 = <<<HTML
<p>At Ananda's Seva Sadana Trust, financial transparency is a core principle. When you sponsor our <strong>Yearly Gau Seva</strong> programme, you deserve to know exactly how your contribution makes an impact. Here is a detailed, honest breakdown.</p>
<h2>Monthly Cost of Caring for One Cow</h2>
<table>
<tr><th>Item</th><th>Monthly Cost</th></tr>
<tr><td>Green fodder (grass, hay, silage)</td><td>Rs 800</td></tr>
<tr><td>Dry feed (straw, bran, pulses)</td><td>Rs 600</td></tr>
<tr><td>Supplementary nutrition (salt blocks, minerals)</td><td>Rs 200</td></tr>
<tr><td>Veterinary checkups and medicines</td><td>Rs 300</td></tr>
<tr><td>Water supply and maintenance</td><td>Rs 100</td></tr>
<tr><td>Shelter cleaning and bedding</td><td>Rs 100</td></tr>
<tr><td><strong>Total Monthly</strong></td><td><strong>Rs 2,100</strong></td></tr>
</table>
<h2>Annual Total: Rs 25,200</h2>
<p>Your <strong>Rs 25,000 annual contribution</strong> covers approximately the complete yearly cost of caring for one cow — from daily feeding to emergency medical care. This is the most direct, impactful way you can engage in Gau Seva without visiting the Goushala in person.</p>
<h2>What You Receive as a Sponsor</h2>
<ul>
<li>A personalized digital certificate of Gau Seva in your name</li>
<li>Quarterly photo updates of your sponsored cow</li>
<li>A blessed prasad package from the Goushala (delivered by post)</li>
<li>Mention in the Trust annual report as a Gau Seva guardian</li>
<li>Eligible for 80G income tax exemption for donations above Rs 10,000</li>
</ul>
HTML;

        $content5 = <<<HTML
<p>Long before modern medicine, ancient India developed an extraordinary healing system based in large part on the five sacred products of the cow, collectively called <strong>Panchagavya</strong> (Pancha = five, Gavya = from cow). These products form the cornerstone of Ayurveda, organic farming, and Vedic rituals.</p>
<h2>The Five Elements</h2>
<h3>1. Cow Milk (Ksheera)</h3>
<p>Described in Ayurveda as the most sattvic (pure) food available to humans, cow milk — particularly from the indigenous Desi breeds like Gir, Sahiwal, and Hallikar — contains A2 beta-casein proteins, which are significantly easier to digest than the A1 proteins found in crossbred cattle. It is considered <em>Ojas</em>-building, strengthening immunity and mental clarity.</p>
<h3>2. Curd/Yogurt (Dadhi)</h3>
<p>Rich in natural probiotics, cow curd supports gut health, aids digestion, and is used in ritual offerings (especially in the Navratri period). Charaka Samhita extensively documents its curative properties.</p>
<h3>3. Clarified Butter (Ghrita/Ghee)</h3>
<p>Perhaps the most celebrated of the five, ghee is considered liquid gold in Ayurveda. It lubricates joints, supports brain function, and when used in Homa (fire rituals), is said to purify the surrounding environment and atmosphere.</p>
<h3>4. Cow Urine (Gomutra)</h3>
<p>Extensively studied in modern pharmacological research, Gomutra contains over 24 active beneficial compounds, including urea, creatinine, phenols, and minerals. It is used in Ayurvedic formulations for liver disorders, skin diseases, and as a bioenhancer that increases the absorption of herbal medicines.</p>
<h3>5. Cow Dung (Gobar)</h3>
<p>Gobar-based biogas is a clean, renewable energy source. Gobar plaster applied to walls acts as a natural insecticide and radiation shield. As organic fertilizer, it contains 3% nitrogen, 2% phosphorus, and 1% potassium — perfect for soil enrichment without harmful chemicals.</p>
<h2>Panchagavya at Our Goushala</h2>
<p>At Ananda's Seva Sadana Trust, we are planning a dedicated Panchagavya production unit where these five sacred products will be processed and distributed to those in need, creating a closed-loop sustainable ecosystem.</p>
HTML;

        $content6 = <<<HTML
<p>One of the proudest milestones in our journey at Ananda's Seva Sadana Trust is the planning and construction of our <strong>Biogas Digester</strong>. This single infrastructure investment transforms what most see as waste into an extraordinary resource.</p>
<h2>The Problem We Are Solving</h2>
<p>A single cow produces approximately 10 to 12 kg of dung per day. With our growing herd, that amounts to hundreds of kilograms of organic matter daily. Without proper management, this poses environmental and hygiene challenges. With the right infrastructure, it becomes an asset.</p>
<h2>How the Biogas Plant Works</h2>
<p>Cow dung mixed with water in a specific ratio is fed into a sealed underground digester tank. Naturally occurring anaerobic bacteria break down the organic matter over 20 to 30 days, producing <strong>methane-rich biogas</strong> that can be directly used for cooking, and generating <strong>slurry</strong> that is an excellent liquid fertilizer for our fruit trees.</p>
<h2>Our Impact Numbers</h2>
<ul>
<li>Daily biogas production: Estimated 2 to 3 cubic metres per day once fully operational</li>
<li>Equivalent to: Replacing 1 to 2 LPG cylinders per month for our kitchen</li>
<li>Organic fertilizer: 500+ litres of nutrient-rich liquid fertilizer per month for our plantation</li>
<li>Reduced carbon footprint compared to LPG by over 70%</li>
</ul>
<h2>The Circular Economy Vision</h2>
<p>Our long-term vision is a perfectly circular system: the cows graze on grass grown from our compost, their dung powers our kitchen and fertilizes our fruit trees, whose fruits feed our cows, whose milk nourishes our community. This is the ancient Indian model of sustainable living — <em>Vasudhaiva Kutumbakam</em> — the Earth is one family.</p>
HTML;

        $content7 = <<<HTML
<p>We are overjoyed to announce a major milestone in our mission: the near-completion of our <strong>New Extended Cow Shed</strong> at Ananda's Seva Sadana Trust Goushala, Hallgur/Argur, Channapatna.</p>
<h2>About the New Facility</h2>
<p>The new shed has been designed with the health and comfort of our cows as the primary priority. Key features include:</p>
<ul>
<li><strong>Capacity:</strong> 50 additional cows in individual stalls with proper spacing</li>
<li><strong>Flooring:</strong> Anti-slip rubber flooring to prevent joint injuries</li>
<li><strong>Ventilation:</strong> Cross-ventilation design for natural airflow, keeping temperatures 5 to 8 degrees cooler than traditional sheds</li>
<li><strong>Drainage:</strong> Underground drainage system for hygienic waste removal</li>
<li><strong>Feeding troughs:</strong> Stainless steel troughs that are easy to clean and prevent food contamination</li>
<li><strong>Medical bay:</strong> A dedicated isolation and treatment area for sick cows</li>
</ul>
<h2>Inauguration Details</h2>
<p>The grand inauguration will be performed with a traditional <em>Bhoomi Pooja</em> and Gau Aarti. All our donors, volunteers, and community members are warmly invited. Stay tuned for the exact date announcement on our website and social media.</p>
<p>This facility would not have been possible without the generous contributions of our Gau Seva sponsors. <strong>Your kindness built this home.</strong></p>
HTML;

        return [
            [
                'title'            => 'The Sacred Significance of Gau Mata in Hindu Tradition',
                'slug'             => 'sacred-significance-gau-mata-hindu-tradition',
                'short_description'=> 'Discover why the cow holds the most revered place in Sanatan Dharma and why Gau Seva is considered one of the highest acts of devotion.',
                'content'          => $content1,
                'featured_image'   => null,
                'category'         => 'Spirituality',
                'tags'             => json_encode(['Gau Mata', 'Hinduism', 'Seva', 'Panchagavya', 'Dharma']),
                'meta_title'       => 'Why the Cow is Sacred in Hinduism | Anandas Goushala',
                'meta_description' => 'Explore the deep spiritual and scriptural significance of Gau Mata in Hindu tradition.',
                'og_image'         => null,
                'status'           => 'published',
                'published_at'     => Carbon::now()->subDays(30),
                'created_at'       => Carbon::now()->subDays(30),
                'updated_at'       => Carbon::now()->subDays(30),
            ],
            [
                'title'            => 'Our 150 Trees Green Mission: Planting Hope One Tree at a Time',
                'slug'             => '150-trees-green-mission-planting-hope',
                'short_description'=> 'Learn about our ambitious fruit tree plantation initiative — how planting mango, guava, and banana trees creates a self-sustaining ecosystem for our cows and community.',
                'content'          => $content2,
                'featured_image'   => null,
                'category'         => 'Sustainability',
                'tags'             => json_encode(['Green Mission', 'Tree Plantation', 'Sustainability', 'Eco-Friendly', 'Fruit Trees']),
                'meta_title'       => '150 Trees Green Mission | Plant a Tree at Anandas Goushala',
                'meta_description' => 'Sponsor a fruit tree planting at our Goushala for Rs 1,001 and create a sustainable ecosystem.',
                'og_image'         => null,
                'status'           => 'published',
                'published_at'     => Carbon::now()->subDays(22),
                'created_at'       => Carbon::now()->subDays(22),
                'updated_at'       => Carbon::now()->subDays(22),
            ],
            [
                'title'            => 'What is Saswatha Pooja? A Complete Guide to This Annual Divine Seva',
                'slug'             => 'what-is-saswatha-pooja-complete-guide',
                'short_description'=> 'A detailed guide to Saswatha Pooja — the annual divine ritual performed at our Goushala for your family wellbeing, prosperity, and the blessings of Gomata.',
                'content'          => $content3,
                'featured_image'   => null,
                'category'         => 'Spirituality',
                'tags'             => json_encode(['Saswatha Pooja', 'Gow Pooja', 'Aarti', 'Annual Ritual', 'Sankalpa']),
                'meta_title'       => 'What is Saswatha Pooja? | Anandas Goushala',
                'meta_description' => 'Learn about Saswatha Pooja — an annual sacred ritual for your family wellbeing at our Goushala.',
                'og_image'         => null,
                'status'           => 'published',
                'published_at'     => Carbon::now()->subDays(15),
                'created_at'       => Carbon::now()->subDays(15),
                'updated_at'       => Carbon::now()->subDays(15),
            ],
            [
                'title'            => 'How Your Rs 25,000 Yearly Gau Seva Donation Transforms Lives',
                'slug'             => 'how-yearly-gau-seva-donation-transforms-lives',
                'short_description'=> 'A transparent breakdown of how your yearly sponsorship of Rs 25,000 is used to provide food, medical care, and shelter for a cow throughout the year.',
                'content'          => $content4,
                'featured_image'   => null,
                'category'         => 'Donations',
                'tags'             => json_encode(['Donation Impact', 'Yearly Sponsorship', 'Gau Seva', 'Transparency', 'Cow Care']),
                'meta_title'       => 'How Your Yearly Gau Seva Donation Helps | Anandas Goushala',
                'meta_description' => 'See the transparent breakdown of how your Rs 25,000 yearly Gau Seva donation is spent.',
                'og_image'         => null,
                'status'           => 'published',
                'published_at'     => Carbon::now()->subDays(10),
                'created_at'       => Carbon::now()->subDays(10),
                'updated_at'       => Carbon::now()->subDays(10),
            ],
            [
                'title'            => 'The Ayurvedic Power of Panchagavya: Ancient Healing from the Sacred Cow',
                'slug'             => 'ayurvedic-power-panchagavya-ancient-healing',
                'short_description'=> 'Explore the five sacred products of the cow — milk, curd, ghee, gomutra, and gobar — and their profound medicinal, spiritual, and agricultural applications.',
                'content'          => $content5,
                'featured_image'   => null,
                'category'         => 'Ayurveda & Health',
                'tags'             => json_encode(['Panchagavya', 'Ayurveda', 'Cow Ghee', 'Gomutra', 'Desi Cow', 'Health']),
                'meta_title'       => 'Ayurvedic Power of Panchagavya | Anandas Goushala',
                'meta_description' => 'Discover the five sacred products of the cow and their healing and spiritual properties.',
                'og_image'         => null,
                'status'           => 'published',
                'published_at'     => Carbon::now()->subDays(5),
                'created_at'       => Carbon::now()->subDays(5),
                'updated_at'       => Carbon::now()->subDays(5),
            ],
            [
                'title'            => 'Building a Biogas Pit: Our Journey Towards a Zero-Waste Goushala',
                'slug'             => 'building-biogas-pit-zero-waste-goushala-journey',
                'short_description'=> 'How we are converting cow dung from our Goushala into clean, free cooking gas and organic compost — our zero-waste circular economy model.',
                'content'          => $content6,
                'featured_image'   => null,
                'category'         => 'Sustainability',
                'tags'             => json_encode(['Biogas', 'Zero Waste', 'Sustainability', 'Cow Dung', 'Green Energy']),
                'meta_title'       => 'Building a Biogas Plant at Our Goushala | Anandas Goushala',
                'meta_description' => 'How we are converting cow dung into biogas and organic fertilizer for a zero-waste model.',
                'og_image'         => null,
                'status'           => 'published',
                'published_at'     => Carbon::now()->subDays(2),
                'created_at'       => Carbon::now()->subDays(2),
                'updated_at'       => Carbon::now()->subDays(2),
            ],
            [
                'title'            => 'Upcoming: Grand Inauguration of Our New Cow Shed',
                'slug'             => 'upcoming-grand-inauguration-new-cow-shed',
                'short_description'=> 'We are thrilled to announce the upcoming inauguration of our expanded, modern cow shed that can house 50 more rescued cows in comfort and dignity.',
                'content'          => $content7,
                'featured_image'   => null,
                'category'         => 'News & Events',
                'tags'             => json_encode(['New Facility', 'Cow Shed', 'Inauguration', 'Expansion', 'Goushala News']),
                'meta_title'       => 'New Cow Shed Inauguration | Anandas Goushala',
                'meta_description' => 'Exciting news — we are inaugurating a new expanded cow shed that will house 50 more rescued cows.',
                'og_image'         => null,
                'status'           => 'draft',
                'published_at'     => null,
                'created_at'       => Carbon::now()->subDay(),
                'updated_at'       => Carbon::now()->subDay(),
            ],
        ];
    }
}
