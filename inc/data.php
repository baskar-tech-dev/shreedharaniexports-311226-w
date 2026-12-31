<?php
declare(strict_types=1);

/**
 * Sree Dharani Exports — Verified Business Data Store
 * Source of truth: legacy shreedharaniexports.com package (preserved in /shreedharaniexports.com).
 * No unverified capacity numbers, fake staff names, or fabricated certifications.
 */

const SITE_NAME = 'Sree Dharani Exports';
const SITE_TAGLINE = 'Engineered for Fashion. Built for the World.';
const SITE_PHONE_PRIMARY = '+91 98947 20300';
const SITE_PHONE_PRIMARY_TEL = '+919894720300';
const SITE_PHONE_SECONDARY = '+91 97894 61954';
const SITE_PHONE_SECONDARY_TEL = '+919789461954';
const SITE_EMAIL = 'info@shreedharaniexports.com';
const SITE_ADDRESS = 'D.No.110/1,2&3, Kangeyam Main Road, Vijayapuram, Pallakattupudur, Tiruppur – 641606, Tamil Nadu, India.';

function get_departments(): array
{
    return [
        [
            'num' => '01',
            'slug' => 'knitting',
            'name' => 'Knitting',
            'short' => 'Circular Knit Fabrics',
            'accent' => 'blue',
            'image' => 'assets/images/knitting.jpg',
            'extra_image' => 'assets/images/banner/home-ban4.jpg',
            'summary' => 'Precision circular knitted fabric production using Rieter (published as Reiter) and Mayer & Cie machinery across a 100–400 GSM range.',
            'machines' => ['Reiter (Rieter) knitting machines', 'Mayer & Cie circular knitting machines'],
            'highlights' => ['100–400 GSM fabric weight range', 'Circular knitted fabric qualities', 'In-house fabric quality foundation'],
            'note' => 'Exact machine counts and full knit-structure catalogue pending client confirmation.',
        ],
        [
            'num' => '02',
            'slug' => 'dyeing',
            'name' => 'Softflow Dyeing',
            'short' => 'HTHP Fabric Processing',
            'accent' => 'violet',
            'image' => 'assets/images/dyeing.jpg',
            'extra_image' => 'assets/images/LIQUID---ZLD.jpg',
            'summary' => 'Ultra-modern softflow dyeing and HTHP processing for cotton, polyester, viscose, and blended fabrics using azo-free dyes referenced to OEKO-TEX standards.',
            'machines' => ['Softflow dyeing machines', 'HTHP dyeing machines'],
            'highlights' => ['Cotton, polyester, viscose & blends', 'Azo-free dyes & chemicals claimed', 'Referenced to OEKO-TEX standards'],
            'note' => 'Current dye-house capacity and effluent certificate documentation pending confirmation.',
        ],
        [
            'num' => '03',
            'slug' => 'compacting',
            'name' => 'Compacting',
            'short' => 'Dimensional Stability',
            'accent' => 'lime',
            'image' => 'assets/images/compacting.jpg',
            'extra_image' => 'assets/images/banner/home-ban5.jpg',
            'summary' => 'Controlled compacting processes built to stabilize knit dimensions, reduce post-wash shrinkage, and deliver a smooth export-ready fabric handfeel.',
            'machines' => ['Advanced fabric compacting machines'],
            'highlights' => ['Dimensional stability control', 'Shrinkage reduction before cutting', 'Smooth consistent surface finish'],
            'note' => 'Measured shrinkage tolerance ranges can be added upon client QA sheet approval.',
        ],
        [
            'num' => '04',
            'slug' => 'printing',
            'name' => 'Printing',
            'short' => 'All-Over & Placement Prints',
            'accent' => 'pink',
            'image' => 'assets/images/printing.jpg',
            'extra_image' => 'assets/images/banner/home-ban2.jpg',
            'summary' => 'All-over rotary printing on Stormac equipment plus multi-technique placement prints on Hebbecker and MHM machines.',
            'machines' => ['Stormac rotary printing machine', 'Hebbecker printing machines', 'MHM printing machines'],
            'highlights' => ['Reactive, pigment & discharge prints', 'All-over & placement printing', 'Plastisol, non-PVC, flock & glitter finishes'],
            'note' => 'Exact screen counts and print color capacity pending client confirmation.',
        ],
        [
            'num' => '05',
            'slug' => 'embroidery',
            'name' => 'Embroidery',
            'short' => 'Multi-Head & Hand Craft',
            'accent' => 'orange',
            'image' => 'assets/images/embroidery.jpg',
            'extra_image' => 'assets/images/banner/home-ban6.jpg',
            'summary' => 'Japanese Barudan computerized multi-head embroidery machines delivering chain, loop stitch, and chenille work up to 8–9 colors, plus hand embellishments.',
            'machines' => ['Barudan computerized multi-head machines (Japan)'],
            'highlights' => ['Chain, loop stitch & chenille embroidery', 'Up to 8–9 colors (published)', 'Sequins, beads, stone fixing, rhinestones & heat transfer'],
            'note' => 'Current head count and maximum frame area pending client verification.',
        ],
        [
            'num' => '06',
            'slug' => 'cutting',
            'name' => 'Cutting',
            'short' => 'Auto CAD & Band Knife',
            'accent' => 'yellow',
            'image' => 'assets/images/cutting.jpg',
            'extra_image' => 'assets/images/banner/infra-ban.jpg',
            'summary' => 'Fully automatic cutting supported by Auto CAD patterning for complex silhouettes, paired with precision band-knife cutting for babywear and kidswear.',
            'machines' => ['Fully automatic cutting machine with Auto CAD', 'Band knife cutting machine'],
            'highlights' => ['Accurate CAD pattern-to-cut workflow', 'Built for intricate garment designs', 'Sharp-edge cutting for babywear & kidswear'],
            'note' => 'Daily cutting throughput available on request.',
        ],
        [
            'num' => '07',
            'slug' => 'sewing',
            'name' => 'Sewing',
            'short' => '200 Modern Machines',
            'accent' => 'blue',
            'image' => 'assets/images/stitching.jpg',
            'extra_image' => 'assets/images/banner/home-ban3.jpg',
            'summary' => 'Dedicated garment sewing unit equipped with 200 modern sewing machines (stated on the published homepage), proper lighting, floor space, and statutory worker amenities.',
            'machines' => ['200 modern sewing machines (homepage published)'],
            'highlights' => ['Structured production floor & lighting', 'Social & statutory facility norms', 'Expanded from 30 machines (published history)'],
            'note' => 'Legacy text mentioning COVID-19 precautions retired during modernization; current line layout pending confirmation.',
        ],
        [
            'num' => '08',
            'slug' => 'checking',
            'name' => 'Checking',
            'short' => '100% Piece Inspection',
            'accent' => 'lime',
            'image' => 'assets/images/checking.jpg',
            'extra_image' => 'assets/images/quali1.jpg',
            'summary' => 'Dedicated checking teams trim loose threads and inspect garments for stains and holes, targeting 100% checking before ironing and packing.',
            'machines' => ['Manual & table-based garment inspection stations'],
            'highlights' => ['Extra thread trimming', 'Stain and hole inspection', '100% garment checking before packing (published)'],
            'note' => 'AQL 2.5 final audit follows prior to export release.',
        ],
        [
            'num' => '09',
            'slug' => 'ironing',
            'name' => 'Ironing',
            'short' => 'Automated Steam Finishing',
            'accent' => 'orange',
            'image' => 'assets/images/ironing.jpg',
            'extra_image' => 'assets/images/ironing.jpg',
            'summary' => 'Automated steam ironing lines deliver crisp, consistent presentation and act as a final visual quality checkpoint before garments move to packing.',
            'machines' => ['Automated ironing lines', 'Steam finishing tables'],
            'highlights' => ['Smooth finishing on automated lines', 'Final visual quality checkpoint', 'Shape and crease control prior to folding'],
            'note' => 'Final finishing standards aligned to buyer tech pack instructions.',
        ],
        [
            'num' => '10',
            'slug' => 'packing',
            'name' => 'Packing',
            'short' => 'Export-Ready Dispatch',
            'accent' => 'blue',
            'image' => 'assets/images/packing.jpg',
            'extra_image' => 'assets/images/packing.jpg',
            'summary' => 'Dedicated export packing stations fold, tag, polybag, and carton garments using labels, tags, and packing materials sourced from certified suppliers.',
            'machines' => ['Export packing & folding stations', 'Carton sealing & dispatch line'],
            'highlights' => ['Certified labels, tags & trims', 'Buyer-specified folding & polybagging', 'Export carton packing & dispatch readiness'],
            'note' => 'Custom carton, polybag, and sustainable packaging options available on inquiry.',
        ],
    ];
}

function get_collections(): array
{
    return [
        'mens' => [
            'slug' => 'mens',
            'page' => 'mens-wear.php',
            'title' => "Men's Wear",
            'eyebrow' => 'Collection 01',
            'accent' => 'blue',
            'accent_hex' => '#244BFF',
            'cover' => 'assets/images/products/MEN-1.jpg',
            'banner' => 'assets/images/men1.jpg',
            'legacy_thumb' => 'assets/images/men.jpg',
            'tagline' => 'Structured essentials, polos, fleece, and everyday knitwear built for volume consistency.',
            'description' => "Sree Dharani Exports manufactures men's knitted apparel engineered for comfort, durability, and repeat-order consistency across international retail programs.",
            'garments' => ['T-Shirts', 'Polo T-Shirts', 'Hoodies', 'V-Neck T-Shirts', 'Sweatshirts', 'Joggers', 'Cardigans', 'Pyjamas', 'Boxer Shorts', 'Nightwear'],
            'images' => array_map(fn ($i) => "assets/images/products/MEN-{$i}.jpg", range(1, 12)),
        ],
        'womens' => [
            'slug' => 'womens',
            'page' => 'womens-wear.php',
            'title' => "Women's Wear",
            'eyebrow' => 'Collection 02',
            'accent' => 'pink',
            'accent_hex' => '#FF3DA8',
            'cover' => 'assets/images/products/WOMEN-1.jpg',
            'banner' => 'assets/images/women1.jpg',
            'legacy_thumb' => 'assets/images/women.jpg',
            'tagline' => 'Trend-ready tops, fleece, leggings, and loungewear tailored to global fashion calendars.',
            'description' => "Our women's wear manufacturing pairs refined knitted fabric finishes with clean printing, embroidery, and garment construction.",
            'garments' => ['T-Shirts', 'Polo T-Shirts', 'Hoodies', 'Sweatshirts', 'Sweat Tops', 'Skirts', 'Jeggings', 'Leggings', 'Pyjamas', 'Sleeveless Tops', 'Slips'],
            'images' => array_map(fn ($i) => "assets/images/products/WOMEN-{$i}.jpg", range(1, 12)),
        ],
        'kids' => [
            'slug' => 'kids',
            'page' => 'kids-wear.php',
            'title' => 'Kids Wear',
            'eyebrow' => 'Collection 03',
            'accent' => 'orange',
            'accent_hex' => '#D99A24',
            'cover' => 'assets/images/products/KIDS-1.jpg',
            'banner' => 'assets/images/kids1.jpg',
            'legacy_thumb' => 'assets/images/kids.jpg',
            'tagline' => 'Comfort-first playful knitwear with soft finishes and band-knife cutting precision.',
            'description' => 'Play-ready garments crafted with soft knitted fabrics, vibrant prints, embroidery accents, and safety-minded finishing.',
            'garments' => ['T-Shirts', 'Sweatshirts', 'Rompers', 'Bermudas', 'Jumpsuits', 'Pyjama Sets', 'Sleeveless Tops'],
            'images' => array_map(fn ($i) => "assets/images/products/KIDS-{$i}.jpg", range(1, 12)),
        ],
        'children' => [
            'slug' => 'children',
            'page' => 'childrens-wear.php',
            'title' => "Children's Wear",
            'eyebrow' => 'Collection 04',
            'accent' => 'violet',
            'accent_hex' => '#6D28FF',
            'cover' => 'assets/images/products/CHILD-1.jpg',
            'banner' => 'assets/images/children1.jpg',
            'legacy_thumb' => 'assets/images/children.jpg',
            'tagline' => 'Gentle, durable styles constructed for infants and young children.',
            'description' => "Safety-focused garment construction for delicate skin, bringing together accurate band-knife cutting, certified trims where requested, and 100% piece checking.",
            'garments' => ['T-Shirts', 'Sweatshirts', 'Sleeveless Tops', 'Polo T-Shirts', 'Jackets', 'Girls Tops', 'Boys Pants', 'Beach Wear', 'Vests', 'Girl Dresses', 'Nightwear'],
            'images' => array_map(fn ($i) => "assets/images/products/CHILD-{$i}.jpg", range(1, 12)),
        ],
    ];
}

function get_quality_stages(): array
{
    return [
        [
            'step' => '01',
            'title' => 'Raw Material Testing',
            'accent' => 'blue',
            'image' => 'assets/images/knitting.jpg',
            'summary' => 'Every batch of yarn and fabric is checked for GSM, shrinkage, color fastness, and spirality before entering the cutting department.',
            'tests' => ['GSM verification', 'Shrinkage testing', 'Color fastness', 'Spirality checks'],
        ],
        [
            'step' => '02',
            'title' => 'In-Line Inspection',
            'accent' => 'orange',
            'image' => 'assets/images/stitching.jpg',
            'summary' => 'Roaming quality controllers monitor active sewing lines continuously, checking critical operations hourly to stop defects at source.',
            'tests' => ['Continuous line monitoring', 'Critical-operation checks', 'Hourly defect prevention', 'Real-time supervisor feedback'],
        ],
        [
            'step' => '03',
            'title' => 'Laboratory Validation',
            'accent' => 'violet',
            'image' => 'assets/images/quali1.jpg',
            'summary' => 'Randomly sampled garments undergo validation for dimensional stability, print durability, and chemical safety requirements.',
            'tests' => ['Dimensional stability', 'Print durability', 'Chemical safety review', 'In-house physical & chemical lab (published)'],
        ],
        [
            'step' => '04',
            'title' => 'Final Audit',
            'accent' => 'lime',
            'image' => 'assets/images/checking.jpg',
            'summary' => 'A final pre-packing audit follows AQL 2.5 standards alongside 100% garment checking for thread trim, stains, and holes.',
            'tests' => ['AQL 2.5 final audit', '100% checking before packing', 'Thread, stain & hole checks', 'Packing & dispatch release'],
        ],
    ];
}

function get_certifications(): array
{
    return [
        [
            'name' => 'SEDEX',
            'logo' => 'assets/images/sedex.jpg',
            'scope' => 'Ethical trade & social compliance logo displayed on existing website.',
            'status' => 'Client verification required',
        ],
        [
            'name' => 'Disney',
            'logo' => 'assets/images/disney.jpg',
            'scope' => 'Disney-related logo displayed on existing website.',
            'status' => 'FAMA / authorization verification required',
        ],
        [
            'name' => 'OEKO-TEX',
            'logo' => 'assets/images/oekotex.jpg',
            'scope' => 'Referenced for azo-free dyes/chemicals and labels/tags sourced from certified suppliers.',
            'status' => 'Active certificate PDF pending',
        ],
        [
            'name' => 'GOTS',
            'logo' => 'assets/images/gots.jpg',
            'scope' => 'Global Organic Textile Standard logo displayed on existing website.',
            'status' => 'Active certificate PDF pending',
        ],
        [
            'name' => 'Better Cotton / BCI',
            'logo' => 'assets/images/bci.jpg',
            'scope' => 'Better Cotton logo displayed on existing website.',
            'status' => 'Membership verification pending',
        ],
    ];
}

function get_markets(): array
{
    return [
        ['code' => 'FR', 'iso' => '250', 'name' => 'France', 'flag' => 'assets/images/france.png', 'region' => 'Western Europe', 'lon' => 2.2137, 'lat' => 46.2276, 'note' => 'Listed export destination on shreedharaniexports.com.'],
        ['code' => 'NL', 'iso' => '528', 'name' => 'Netherlands', 'flag' => 'assets/images/netherland.png', 'region' => 'Western Europe', 'lon' => 5.2913, 'lat' => 52.1326, 'note' => 'Listed export destination on shreedharaniexports.com.'],
        ['code' => 'ES', 'iso' => '724', 'name' => 'Spain', 'flag' => 'assets/images/spain.png', 'region' => 'Southern Europe', 'lon' => -3.7492, 'lat' => 40.4637, 'note' => 'Listed export destination on shreedharaniexports.com.'],
        ['code' => 'DE', 'iso' => '276', 'name' => 'Germany', 'flag' => 'assets/images/germany.png', 'region' => 'Central Europe', 'lon' => 10.4515, 'lat' => 51.1657, 'note' => 'Listed export destination on shreedharaniexports.com.'],
        ['code' => 'IT', 'iso' => '380', 'name' => 'Italy', 'flag' => 'assets/images/italy.png', 'region' => 'Southern Europe', 'lon' => 12.5674, 'lat' => 41.8719, 'note' => 'Listed export destination on shreedharaniexports.com.'],
        ['code' => 'GB', 'iso' => '826', 'name' => 'United Kingdom', 'flag' => 'assets/images/uk.png', 'region' => 'Northern Europe', 'lon' => -3.4360, 'lat' => 55.3781, 'note' => 'Listed export destination on shreedharaniexports.com.'],
        ['code' => 'DK', 'iso' => '208', 'name' => 'Denmark', 'flag' => 'assets/images/denmark.png', 'region' => 'Nordics', 'lon' => 9.5018, 'lat' => 56.2639, 'note' => 'Listed export destination on shreedharaniexports.com.'],
        ['code' => 'PL', 'iso' => '616', 'name' => 'Poland', 'flag' => 'assets/images/poland.png', 'region' => 'Central Europe', 'lon' => 19.1451, 'lat' => 51.9194, 'note' => 'Listed export destination on shreedharaniexports.com.'],
    ];
}

function get_regions(): array
{
    return [
        [
            'slug' => 'europe',
            'name' => 'Europe & UK',
            'status' => '8 Listed Markets',
            'expectations' => 'Consistent sizing, soft handfeel, traceable fabrics, and social/chemical compliance readiness.',
            'specs' => 'Circular knitted fabrics (100–400 GSM), Men’s, Women’s, Kids’, and Children’s programs.',
            'qa' => '4-stage quality control, 100% checking before packing, and AQL 2.5 final audit.',
            'docs' => 'Standard export packing list, commercial invoice, and certificate verification on request.',
            'packaging' => 'OEKO-TEX certified labels & tags sourced from certified suppliers; buyer-specific cartons.',
        ],
        [
            'slug' => 'gcc',
            'name' => 'Middle East & GCC',
            'status' => 'Open for Export Enquiries',
            'expectations' => 'Breathable everyday cotton knits, vibrant color consistency, and dependable dispatch planning.',
            'specs' => 'T-shirts, polos, loungewear, and kids’ basics developed against buyer tech packs.',
            'qa' => 'Raw material GSM, shrinkage, color fastness, and in-line sewing checks.',
            'docs' => 'Region-specific export documentation prepared to buyer instructions upon order confirmation.',
            'packaging' => 'Custom retail tagging, folding specifications, and private-label trim coordination.',
        ],
        [
            'slug' => 'east-asia',
            'name' => 'East Asia',
            'status' => 'Open for Export Enquiries',
            'expectations' => 'Refined stitch quality, sharp placement printing, and detailed embroidery craftsmanship.',
            'specs' => 'Barudan multi-head chain/loop/chenille embroidery, Stormac rotary & Hebbecker/MHM prints.',
            'qa' => 'Hourly critical-operation line checks and pre-packing 100% stain/hole inspection.',
            'docs' => 'Commercial export documents aligned with buyer import broker requirements.',
            'packaging' => 'Automated ironing line finishing and clean presentation packing.',
        ],
        [
            'slug' => 'north-america',
            'name' => 'North America',
            'status' => 'Open for Export Enquiries',
            'expectations' => 'Dimensional stability across washes, clear lab validation, and scalable sewing lines.',
            'specs' => 'Hoodies, sweatshirts, joggers, polos, tees, and infant/kidswear via band-knife cutting.',
            'qa' => 'Dimensional stability, spirality, print durability, and AQL 2.5 final audit.',
            'docs' => 'Packing, labeling, and shipment documentation coordinated per importer specs.',
            'packaging' => 'Private-label trims, barcode/hangtag options, and export carton packing.',
        ],
        [
            'slug' => 'africa',
            'name' => 'Africa',
            'status' => 'Open for Export Enquiries',
            'expectations' => 'Durable everyday apparel, competitive batch flexibility, and reliable quality checks.',
            'specs' => 'Men’s, Women’s, Kids’, and Children’s knitwear across cotton, polyester, viscose & blends.',
            'qa' => 'Consistent fabric inspection and 100% garment checking before dispatch.',
            'docs' => 'Standard export shipping documents arranged to destination port guidelines.',
            'packaging' => 'Custom polybag, bale, or carton packing built for transit protection.',
        ],
    ];
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
