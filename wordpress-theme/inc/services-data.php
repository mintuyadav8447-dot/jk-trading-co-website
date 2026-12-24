<?php
/**
 * Single source of truth for J K Trading Co. business details,
 * scrap service categories, gallery photos, Gurgaon service areas, and FAQs.
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve business details (overridable via WordPress Customizer).
 */
function jkt_get_company_info() {
	$phone_display = get_theme_mod( 'jkt_phone_display', '+91-8750157508' );
	$phone_digits  = preg_replace( '/\D+/', '', get_theme_mod( 'jkt_phone_raw', '918750157508' ) );
	$whatsapp_num  = preg_replace( '/\D+/', '', get_theme_mod( 'jkt_whatsapp', '918750157508' ) );

	return array(
		'name'          => 'J K Trading Co.',
		'alt_name'      => 'JK Trading Company',
		'street'        => get_theme_mod( 'jkt_address', 'PLOT NO-100, Sarhaul, Sector 18, Sarhol' ),
		'city'          => 'Gurugram',
		'state'         => 'Haryana',
		'postal_code'   => '122015',
		'country'       => 'IN',
		'full_address'  => get_theme_mod( 'jkt_full_address', 'PLOT NO-100, Sarhaul, Sector 18, Sarhol, Gurugram, Haryana 122015' ),
		'phone_display' => $phone_display,
		'phone_tel'     => 'tel:+' . $phone_digits,
		'whatsapp_num'  => $whatsapp_num,
		'whatsapp_url'  => 'https://wa.me/' . $whatsapp_num . '?text=' . rawurlencode( 'Hello J K Trading Co., I would like a quote for scrap pickup in Gurgaon.' ),
		'email'         => get_theme_mod( 'jkt_email', 'Jktradingco@gmail.com' ),
		'hours'         => get_theme_mod( 'jkt_hours', 'Mon – Sun: 8:00 AM – 8:00 PM' ),
		'maps_embed'    => get_theme_mod( 'jkt_maps_embed', 'https://maps.google.com/maps?q=PLOT%20NO-100%20Sarhaul%20Sector%2018%20Gurugram%20Haryana%20122015&t=&z=15&ie=UTF8&iwloc=&output=embed' ),
		'maps_link'     => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'PLOT NO-100, Sarhaul, Sector 18, Sarhol, Gurugram, Haryana 122015' ),
	);
}

/**
 * Gurgaon / Gurugram localities served.
 */
function jkt_get_service_areas() {
	return array(
		'Sarhaul',
		'Sector 18',
		'Udyog Vihar Phase 1–5',
		'Cyber City',
		'DLF Phase 1–5',
		'MG Road',
		'Golf Course Road',
		'Golf Course Extension',
		'Sohna Road',
		'Sushant Lok 1–3',
		'Palam Vihar',
		'Sector 14',
		'Sector 17',
		'Sector 29',
		'Sector 37',
		'Sector 44',
		'Sector 48',
		'Sector 56',
		'Hero Honda Chowk',
		'IMT Manesar',
		'South City 1 & 2',
		'Jharsa & Badshahpur',
	);
}

/**
 * All 7 scrap service categories with full SEO content and FAQs.
 */
function jkt_get_services() {
	return array(
		'copper-scrap-buyer-gurgaon' => array(
			'slug'             => 'copper-scrap-buyer-gurgaon',
			'short_title'      => 'Copper Scrap',
			'title'            => 'Copper Scrap Buyer in Gurgaon',
			'h1'               => 'Copper Scrap Buyers in Gurgaon — Best Market Rates',
			'meta_title'       => 'Copper Scrap Buyer in Gurgaon | J K Trading Co.',
			'meta_description' => 'Sell copper wires, cables, coils, pipes & motor copper in Gurgaon to J K Trading Co. Fair digital weighing, instant payment & same-day pickup across Gurugram.',
			'image'            => 'copper-scrap.jpg',
			'image_alt'        => 'Bright bare copper wire and coiled copper pipe scrap bought by J K Trading Co. in Gurgaon',
			'tagline'          => 'High-value bare bright copper, insulated cables, coils, pipes, and electrical armature copper.',
			'hero_lead'        => 'Get transparent, market-linked rates for all grades of industrial, electrical, and domestic copper scrap across Gurugram with accurate digital weighing and immediate payment.',
			'overview'         => array(
				'Copper is among the most valuable non-ferrous recyclable metals, and accurate grading makes a major difference to the payout you receive. At J K Trading Co., our team evaluates copper wire, stripped cables, coils, busbars, pipes, and motor winding copper transparently right at your site in Gurgaon.',
				'Whether you are clearing leftover electrical cabling from a commercial fit-out in Cyber City, winding scrap from a workshop in Udyog Vihar, or bulk industrial copper offcuts in IMT Manesar, we arrange prompt pickup from our Sarhaul, Sector 18 yard with instant UPI, bank transfer, or cash settlement.',
			),
			'accepted_items'   => array(
				'Bright bare stripped copper wire (Armature / Millberry grade)',
				'Insulated PVC copper cables & power wiring lots',
				'Copper coils, heat-exchanger tubes & AC piping',
				'Electric motor, transformer & generator winding copper',
				'Copper sheets, busbars, strips & industrial punchings',
				'Burnt, tinned & mixed electrical copper scrap',
			),
			'pricing_factors'  => array(
				array( 'label' => 'Purity & Grade', 'desc' => 'Bare bright copper yields higher rates than insulated, tinned, or burnt copper wire.' ),
				array( 'label' => 'Insulation Recovery', 'desc' => 'Cable thickness and copper-to-PVC ratio determine net recoverable weight.' ),
				array( 'label' => 'Lot Quantity', 'desc' => 'Sorted bulk electrical and factory lots qualify for efficient doorstep pickup and competitive pricing.' ),
				array( 'label' => 'Daily Metal Market', 'desc' => 'Rates track prevailing domestic copper market trends — call us for today’s live quote.' ),
			),
			'typical_sellers'  => array(
				'Electrical Contractors',
				'Factories & CNC Units',
				'IT Parks & Office Fit-Outs',
				'Motor Rewinding Workshops',
				'Builders & Demolition Teams',
				'HVAC Service Companies',
			),
			'related'          => array( 'ac-scrap-buyer-gurgaon', 'aluminum-scrap-buyer-gurgaon', 'machinery-scrap-buyer-gurgaon' ),
			'faqs'             => array(
				array(
					'q' => 'Do you buy both stripped and insulated copper wire in Gurgaon?',
					'a' => 'Yes. We buy bright bare stripped copper wire as well as insulated PVC electrical cables, armored power cables, and burnt copper lots across all Gurugram sectors.',
				),
				array(
					'q' => 'How are copper scrap rates decided at J K Trading Co.?',
					'a' => 'Copper scrap pricing depends on purity grade, copper recovery percentage (for insulated wires), total weight, and current daily market conditions. Contact +91-8750157508 for today’s live quote.',
				),
				array(
					'q' => 'Is on-site digital weighing available for copper scrap pickup?',
					'a' => 'Yes. Because copper is high-value, we use accurate digital weighing scales in your presence before finalizing payment via cash, UPI, or bank transfer.',
				),
			),
		),
		'ac-scrap-buyer-gurgaon' => array(
			'slug'             => 'ac-scrap-buyer-gurgaon',
			'short_title'      => 'AC Scrap',
			'title'            => 'AC Scrap Buyer in Gurgaon',
			'h1'               => 'Old AC Scrap Buyers in Gurgaon — Residential & Commercial',
			'meta_title'       => 'Old AC Scrap Buyer in Gurgaon | Split & Window AC Dealer',
			'meta_description' => 'Sell old split ACs, window ACs, cassette units, VRV systems, chillers & compressors in Gurgaon. Safe dismantling, best market rates & quick pickup in Gurugram.',
			'image'            => 'old-ac-scrap-1.jpg',
			'image_alt'        => 'Old split and window AC units collected for scrap recycling in Gurgaon',
			'tagline'          => 'Old split ACs, window ACs, cassette units, VRV/VRF systems, chillers, and faulty compressors.',
			'hero_lead'        => 'Upgrading home, office, or commercial cooling units? J K Trading Co. buys single and bulk old air conditioners across Gurgaon with safe handling and instant payout.',
			'overview'         => array(
				'Air conditioners contain valuable copper coils, aluminum fins, steel casings, and compressor assemblies that should be recovered responsibly rather than discarded haphazardly. J K Trading Co. purchases working, non-working, damaged, and condemned AC units from homes, corporate offices, hotels, and factories.',
				'From single window or split AC replacements in DLF Phase 1–5 and Sushant Lok to bulk office VRV/VRF and chiller clearance across Cyber City, Udyog Vihar, and MG Road, our pickup team handles loading smoothly and pays instantly on-site.',
			),
			'accepted_items'   => array(
				'Old Split AC indoor & outdoor units (1 Ton to 2+ Ton)',
				'Window ACs (working, non-working, or rusty cabinets)',
				'Cassette ACs, tower ACs & ductable cooling units',
				'Commercial VRV / VRF systems & industrial chillers',
				'Used AC compressors, copper condenser coils & aluminum radiators',
				'Bulk office renovation & hotel AC replacement lots',
			),
			'pricing_factors'  => array(
				array( 'label' => 'Coil Material', 'desc' => 'Copper-coil AC units typically fetch higher scrap value than aluminum-coil models.' ),
				array( 'label' => 'Tonnage & Weight', 'desc' => '1.5 Ton, 2 Ton, cassette, and commercial systems contain more recoverable metal.' ),
				array( 'label' => 'Completeness', 'desc' => 'Complete indoor + outdoor sets with intact compressors earn stronger quotes.' ),
				array( 'label' => 'Volume & Access', 'desc' => 'Multiple office or society units streamline pickup logistics across Gurugram.' ),
			),
			'typical_sellers'  => array(
				'Homeowners & Tenants',
				'Corporate Offices & IT Parks',
				'Hotels, Cafes & Showrooms',
				'HVAC Contractors',
				'Housing Societies (RWAs)',
				'Warehouses & Plants',
			),
			'related'          => array( 'copper-scrap-buyer-gurgaon', 'aluminum-scrap-buyer-gurgaon', 'inverter-battery-scrap-buyer-gurgaon' ),
			'faqs'             => array(
				array(
					'q' => 'Do you buy non-working and broken AC scrap in Gurgaon?',
					'a' => 'Yes. We purchase faulty, dead, leaking, and dismantled split, window, cassette, and commercial ACs as well as standalone compressors and coils.',
				),
				array(
					'q' => 'Can you pick up bulk AC scrap from offices or commercial buildings?',
					'a' => 'Yes. We regularly clear bulk office and showroom AC replacement lots across Cyber City, Udyog Vihar, Golf Course Road, MG Road, and Sector 18.',
				),
				array(
					'q' => 'How do I get a quick quote for my old AC?',
					'a' => 'Simply WhatsApp a clear photo of your indoor/outdoor AC units along with tonnage and Gurgaon sector to +91-8750157508 for an immediate market quote.',
				),
			),
		),
		'inverter-battery-scrap-buyer-gurgaon' => array(
			'slug'             => 'inverter-battery-scrap-buyer-gurgaon',
			'short_title'      => 'Inverter Battery Scrap',
			'title'            => 'Inverter Battery Scrap Buyer in Gurgaon',
			'h1'               => 'Inverter & Car Battery Scrap Buyers in Gurgaon',
			'meta_title'       => 'Inverter Battery Scrap Buyer in Gurgaon | J K Trading Co.',
			'meta_description' => 'Sell old inverter, UPS, solar & car lead-acid battery scrap in Gurgaon. Safe handling, transparent digital weighing, best market value & doorstep pickup in Gurugram.',
			'image'            => 'car-battery-scrap-1.jpg',
			'image_alt'        => 'Stacked used inverter and car lead-acid battery scrap at J K Trading Co. Gurgaon',
			'tagline'          => 'Old inverter batteries, UPS banks, automotive lead-acid batteries, and society backup lots.',
			'hero_lead'        => 'Dispose of heavy, dead inverter, UPS, and automotive batteries safely while earning top prevailing market rates anywhere in Gurugram.',
			'overview'         => array(
				'Spent lead-acid batteries are heavy to move and must never be dumped with regular trash due to lead and electrolyte content. J K Trading Co. offers responsible pickup and fair pricing for dead inverter batteries, SMF/UPS battery banks, and automotive batteries across Gurgaon.',
				'Whether you are replacing a single household inverter battery in Palam Vihar or decommissioning an entire server room UPS bank in Sector 44 or Cyber City, we bring proper transport and weighing equipment for a clean, hassle-free exchange.',
			),
			'accepted_items'   => array(
				'Tubular & flat-plate home inverter batteries (100Ah – 220Ah+)',
				'Commercial UPS & data-center SMF battery banks',
				'Old car, SUV, truck, tractor & generator starter batteries',
				'Solar power backup lead-acid battery banks',
				'Dead, bulging, or unserviceable industrial traction batteries',
				'Housing society lift & backup battery replacement lots',
			),
			'pricing_factors'  => array(
				array( 'label' => 'Battery Weight & Ah Rating', 'desc' => 'Higher amp-hour batteries carry more recoverable lead content and higher value.' ),
				array( 'label' => 'Battery Type', 'desc' => 'Tubular, SMF/VRLA, flat-plate, and automotive batteries are graded differently.' ),
				array( 'label' => 'Physical Integrity', 'desc' => 'Intact casings prevent leakage and ensure safer handling and better pricing.' ),
				array( 'label' => 'Bulk Count', 'desc' => 'Office UPS bank clearances and society swaps receive competitive batch quotes.' ),
			),
			'typical_sellers'  => array(
				'Homeowners & Apartments',
				'IT Companies & Server Rooms',
				'Auto Workshops & Fleet Owners',
				'Battery Dealers & Distributors',
				'Housing Societies (RWAs)',
				'Schools & Hospitals',
			),
			'related'          => array( 'ac-scrap-buyer-gurgaon', 'industrial-material-scrap-buyer-gurgaon', 'iron-scrap-buyer-gurgaon' ),
			'faqs'             => array(
				array(
					'q' => 'What types of old batteries do you purchase?',
					'a' => 'We buy tubular and flat-plate inverter batteries, UPS/SMF batteries, solar backup batteries, and car/commercial vehicle lead-acid batteries.',
				),
				array(
					'q' => 'Do you pick up single home inverter batteries or only bulk lots?',
					'a' => 'We handle both residential inverter batteries (based on Gurgaon location and pickup route) and bulk commercial UPS or automotive battery lots.',
				),
				array(
					'q' => 'How should I store a dead battery until pickup?',
					'a' => 'Keep the battery upright on a dry, non-metallic surface away from heat or children, and let our team handle the heavy lifting at pickup time.',
				),
			),
		),
		'aluminum-scrap-buyer-gurgaon' => array(
			'slug'             => 'aluminum-scrap-buyer-gurgaon',
			'short_title'      => 'Aluminum Scrap',
			'title'            => 'Aluminum Scrap Buyer in Gurgaon',
			'h1'               => 'Aluminum Scrap Buyers in Gurgaon — Sheets, Extrusions & Cables',
			'meta_title'       => 'Aluminum Scrap Buyer in Gurgaon | Best Aluminium Rates',
			'meta_description' => 'Top rates for aluminum sheets, silver extrusions, window frames, cables, castings & industrial aluminium scrap in Gurgaon. Accurate weighing & instant payout.',
			'image'            => 'silver-aluminum-bales.jpg',
			'image_alt'        => 'Compressed silver aluminum scrap bales bought by J K Trading Co. in Gurugram',
			'tagline'          => 'Silver aluminum sheets, extrusions, window sections, cables, castings, and industrial bales.',
			'hero_lead'        => 'Turn lightweight aluminum offcuts, baled extrusions, cables, and fabrication scrap into instant cash or bank transfer with Gurgaon’s dependable scrap trading team.',
			'overview'         => array(
				'Aluminum is infinitely recyclable and widely used in construction, facade glazing, automotive manufacturing, and electrical cabling across Gurgaon. J K Trading Co. buys all grades of clean and mixed aluminum scrap with clear separation so you receive accurate value for each grade.',
				'From gleaming silver aluminum strip offcuts and electrical wire bundles to baled structural profiles and cast parts, we serve fabricators, factories, builders, and offices across Sector 18, Udyog Vihar, Hero Honda Chowk, and IMT Manesar.',
			),
			'accepted_items'   => array(
				'Silver aluminum sheet offcuts, plates & roofing coils',
				'Aluminum window frames, door sections & glazing extrusions',
				'Aluminum electrical cables, conductor wires & ACSR scrap',
				'Baled / compressed aluminum scrap & press-shop punchings',
				'Cast aluminum engine housings, machinery covers & utensils',
				'Mixed aluminum turnings, borings & factory rejection lots',
			),
			'pricing_factors'  => array(
				array( 'label' => 'Grade & Separation', 'desc' => 'Clean silver extrusions and wire grade higher than painted or iron-attached profiles.' ),
				array( 'label' => 'Attachments / Contaminants', 'desc' => 'Rubber gaskets, glass, screws, or oil residue affect net recoverable weight.' ),
				array( 'label' => 'Form & Density', 'desc' => 'Baled sheets and heavy castings are faster to load and transport than loose turnings.' ),
				array( 'label' => 'Market Demand', 'desc' => 'Pricing reflects prevailing aluminum recycling rates — contact us for today’s quote.' ),
			),
			'typical_sellers'  => array(
				'Aluminium Fabricators',
				'Builders & Interior Fit-Outs',
				'Auto Component Plants',
				'Electrical Contractors',
				'Sheet Metal Workshops',
				'Warehouses & Packaging Units',
			),
			'related'          => array( 'copper-scrap-buyer-gurgaon', 'iron-scrap-buyer-gurgaon', 'industrial-material-scrap-buyer-gurgaon' ),
			'faqs'             => array(
				array(
					'q' => 'Do you buy aluminum window frames with screws or rubber strips?',
					'a' => 'Yes. We buy both clean stripped aluminum extrusions and mixed window/door sections, transparently accounting for any non-aluminum attachments during inspection.',
				),
				array(
					'q' => 'Can you arrange scheduled pickups for factory aluminum offcuts?',
					'a' => 'Yes. We partner with fabrication workshops and industrial units in Sector 18, Udyog Vihar, Sector 37, and Manesar for recurring scrap clearance.',
				),
				array(
					'q' => 'Do you buy aluminum electrical cables and wires?',
					'a' => 'Yes. Both bare aluminum conductor wires and insulated aluminum armored cables are accepted across Gurugram.',
				),
			),
		),
		'industrial-material-scrap-buyer-gurgaon' => array(
			'slug'             => 'industrial-material-scrap-buyer-gurgaon',
			'short_title'      => 'Industrial Material Scrap',
			'title'            => 'Industrial Material Scrap Buyer in Gurgaon',
			'h1'               => 'Industrial Material Scrap Buyers in Gurgaon — Factory Clearance',
			'meta_title'       => 'Industrial Material Scrap Buyer Gurgaon | Factory Clearance',
			'meta_description' => 'Sell industrial surplus, tin scrap, sheet metal offcuts, computer/e-waste lots, cables & warehouse scrap in Gurgaon. Bulk pickup & instant settlement across Gurugram.',
			'image'            => 'tin-scrap.jpg',
			'image_alt'        => 'Industrial tin and sheet metal scrap lot handled by J K Trading Co. in Gurgaon',
			'tagline'          => 'Factory surplus, tin scrap, sheet offcuts, electrical/computer scrap, drums, and warehouse lots.',
			'hero_lead'        => 'Clear valuable floor space quickly with reliable industrial scrap liquidation and warehouse clearance services tailored for Gurgaon manufacturing and corporate hubs.',
			'overview'         => array(
				'Industrial operations and corporate offices generate mixed material streams during production runs, shutdowns, relocations, and warehouse audits. J K Trading Co. simplifies industrial scrap disposal by purchasing tin scrap, sheet metal offcuts, surplus spares, obsolete IT/computer equipment, cables, and mixed plant materials in one coordinated pickup.',
				'Positioned right in Sarhaul, Sector 18 — minutes from Udyog Vihar, Cyber City, and NH-48 — we respond rapidly to site visits, provide itemized digital weight slips, and settle payments transparently upon loading.',
			),
			'accepted_items'   => array(
				'Tin scrap plates, containers, metal drums & stamping offcuts',
				'Factory surplus, rejected stock & mixed production scrap',
				'Old office computers, CPU towers, servers, keyboards & IT e-waste lots',
				'Industrial cables, switchgear, panels & electrical surplus',
				'Warehouse racking, shelving, pallets & steel storage bins',
				'Demolition & corporate interior relocation scrap clearances',
			),
			'pricing_factors'  => array(
				array( 'label' => 'Material Composition', 'desc' => 'Ferrous, non-ferrous, tin, and electronic scrap lots are evaluated separately for fair value.' ),
				array( 'label' => 'Sorting Level', 'desc' => 'Pre-segregated material categories typically attract stronger rates than unsorted mixed heaps.' ),
				array( 'label' => 'Load Volume', 'desc' => 'Full-truck industrial clearances benefit from efficient loading and logistics.' ),
				array( 'label' => 'Dismantling Scope', 'desc' => 'Easy ground-floor access vs. dismantling heavy racks or partitions is factored during site visit.' ),
			),
			'typical_sellers'  => array(
				'Manufacturing Plants',
				'Logistics & Warehouses',
				'IT Parks & BPO Offices',
				'Print & Packaging Units',
				'Auto Ancillaries',
				'Facility Management Firms',
			),
			'related'          => array( 'machinery-scrap-buyer-gurgaon', 'iron-scrap-buyer-gurgaon', 'aluminum-scrap-buyer-gurgaon' ),
			'faqs'             => array(
				array(
					'q' => 'Can J K Trading Co. handle full factory or warehouse scrap clearance?',
					'a' => 'Yes. We conduct an on-site survey, provide a transparent category-wise quote, deploy our own loading team and transport, and clear the site cleanly.',
				),
				array(
					'q' => 'Do you buy old office computer CPUs, IT towers, and tin scrap?',
					'a' => 'Yes. Our industrial scrap division accepts tin plates, sheet metal offcuts, as well as bulk office computer and electronic equipment scrap.',
				),
				array(
					'q' => 'How quickly can you visit a plant in Udyog Vihar or IMT Manesar?',
					'a' => 'Being headquartered at Sarhaul, Sector 18, Gurugram, we can typically schedule a same-day or next-day inspection across Gurgaon and nearby industrial belts.',
				),
			),
		),
		'iron-scrap-buyer-gurgaon' => array(
			'slug'             => 'iron-scrap-buyer-gurgaon',
			'short_title'      => 'Iron Scrap',
			'title'            => 'Iron Scrap Buyer in Gurgaon',
			'h1'               => 'Iron & Steel Scrap Buyers in Gurgaon — Bulk & Demolition Lots',
			'meta_title'       => 'Iron Scrap Dealer in Gurgaon | TMT Saria & Steel Scrap Buyer',
			'meta_description' => 'Sell iron rods (Saria/TMT), structural steel, beams, pipes, GI sheets & heavy melting iron scrap in Gurgaon. Accurate weighing, prompt pickup & best rates.',
			'image'            => 'iron-rod-scrap-1.jpg',
			'image_alt'        => 'Iron rod TMT Saria and steel scrap pile ready for recycling in Gurgaon',
			'tagline'          => 'Iron rods (Saria/TMT), structural beams, MS pipes, HMS steel, GI sheets, and demolition scrap.',
			'hero_lead'        => 'From construction site TMT rod cut-pieces to heavy industrial structural steel and demolition iron, get honest weighbridge accuracy and fast pickup across Gurugram.',
			'overview'         => array(
				'Iron and structural steel account for the largest volume of recyclable scrap from construction, infrastructure, fabrication, and factory demolition across Gurgaon. J K Trading Co. purchases both light and heavy melting iron scrap with transparent weighing — either via portable digital scales for smaller loads or certified weighbridge slips for truckload consignments.',
				'Whether you are a contractor wrapping up a project on Golf Course Extension Road or Sohna Road, or a fabrication unit in Sector 37 or IMT Manesar clearing steel offcuts, we provide punctual loading vehicles and prompt payment.',
			),
			'accepted_items'   => array(
				'Iron rods, TMT bars & Saria construction cut-pieces',
				'Structural steel beams, angles, channels, columns & girders',
				'Heavy Melting Scrap (HMS), plate cut-outs & cast iron blocks',
				'MS pipes, scaffolding tubes, gates, grills & shutters',
				'GI roofing sheets, ductwork & light gauge steel offcuts',
				'Demolition site iron, workshop shavings & turning scrap',
			),
			'pricing_factors'  => array(
				array( 'label' => 'Thickness & Grade', 'desc' => 'Heavy melting steel (HMS), TMT rods, and beams fetch higher rates than thin rusty sheets.' ),
				array( 'label' => 'Cleanliness', 'desc' => 'Free from concrete chunks, plastic, wood, or heavy paint helps maximize net iron weight.' ),
				array( 'label' => 'Total Tonnage', 'desc' => 'Bulk construction and demolition truckloads optimize freight costs for stronger pricing.' ),
				array( 'label' => 'Market Steel Index', 'desc' => 'Iron scrap follows local steel mill demand — call for today’s current per-kg quote.' ),
			),
			'typical_sellers'  => array(
				'Builders & Civil Contractors',
				'Demolition Agencies',
				'Steel Fabrication Yards',
				'Industrial Sheds & Warehouses',
				'Workshops & Garages',
				'Renovating Property Owners',
			),
			'related'          => array( 'machinery-scrap-buyer-gurgaon', 'industrial-material-scrap-buyer-gurgaon', 'aluminum-scrap-buyer-gurgaon' ),
			'faqs'             => array(
				array(
					'q' => 'Do you buy construction site Saria / TMT iron rod scrap?',
					'a' => 'Yes. We buy surplus and cut-piece TMT iron rods, binding steel, scaffolding pipes, beams, and demolition steel from sites across Gurgaon.',
				),
				array(
					'q' => 'How do you weigh large truckloads of iron scrap?',
					'a' => 'For bulk loads we conduct empty-and-loaded weighing at an authorized weighbridge (Dharam Kanta) in your representative’s presence, ensuring complete transparency.',
				),
				array(
					'q' => 'Do you provide labor and vehicles for loading heavy iron?',
					'a' => 'Yes. We arrange suitable pickup vehicles (tempo, truck, or hydraulic loader where required) along with experienced loading staff.',
				),
			),
		),
		'machinery-scrap-buyer-gurgaon' => array(
			'slug'             => 'machinery-scrap-buyer-gurgaon',
			'short_title'      => 'Machinery Scrap',
			'title'            => 'Machinery Scrap Buyer in Gurgaon',
			'h1'               => 'Old Machinery Scrap Buyers in Gurgaon — Plants & Heavy Equipment',
			'meta_title'       => 'Machinery Scrap Buyer in Gurgaon | DG Sets, Motors & Plants',
			'meta_description' => 'Sell obsolete factory machinery, DG sets, electric motors, transformers, lathes & industrial equipment scrap in Gurgaon. Dismantling, hauling & instant payment.',
			'image'            => 'machinery-scrap.jpg',
			'image_alt'        => 'Obsolete industrial machinery, electric motors, gears, lathe and DG set scrap in Gurgaon',
			'tagline'          => 'Obsolete factory machines, DG sets, electric motors, transformers, lathes, and plant dismantling.',
			'hero_lead'        => 'Decommissioning old production lines, heavy motors, or DG sets? J K Trading Co. buys heavy machinery scrap across Gurgaon with safe dismantling, hauling, and transparent valuation.',
			'overview'         => array(
				'Obsolete machinery occupies costly industrial floor space while locking up significant recoverable iron, cast steel, copper winding, and aluminum. J K Trading Co. evaluates heavy equipment carefully — factoring in both structural metal weight and valuable internal non-ferrous components like copper motor coils.',
				'We work directly with factory owners, plant engineers, and commercial facilities across Sector 18, Udyog Vihar, Sector 37, Hero Honda Chowk, and IMT Manesar to schedule safe dismantling and full-site clearance without disrupting active operations.',
			),
			'accepted_items'   => array(
				'Old DG sets (diesel generators), alternators & acoustic canopies',
				'Heavy electric motors, gearboxes, pumps & compressors',
				'Obsolete lathes, milling machines, presses & CNC frames',
				'Power & distribution transformers, switchgear & LT/HT panels',
				'Conveyors, boilers, HVAC plants & industrial chillers',
				'Complete factory line decommissioning & machinery lots',
			),
			'pricing_factors'  => array(
				array( 'label' => 'Copper & Non-Ferrous Content', 'desc' => 'Motors, alternators, and transformers contain valuable internal copper windings.' ),
				array( 'label' => 'Heavy Metal Weight', 'desc' => 'Total cast-iron and steel tonnage drives baseline machinery scrap valuation.' ),
				array( 'label' => 'Dismantling & Rigging Needs', 'desc' => 'Crane access, gas-cutting scope, and floor clearance affect pickup planning.' ),
				array( 'label' => 'Completeness of Units', 'desc' => 'Unstripped complete machines and DG sets typically receive more accurate lump-sum quotes.' ),
			),
			'typical_sellers'  => array(
				'Manufacturing Factories',
				'Commercial Complexes & Malls',
				'Printing & Textile Mills',
				'Engineering Workshops',
				'Industrial Liquidators',
				'Power & Utility Contractors',
			),
			'related'          => array( 'copper-scrap-buyer-gurgaon', 'iron-scrap-buyer-gurgaon', 'industrial-material-scrap-buyer-gurgaon' ),
			'faqs'             => array(
				array(
					'q' => 'Can you buy an entire decommissioned factory or DG set in Gurgaon?',
					'a' => 'Yes. Our team inspects the machinery on-site, offers either a transparent lump-sum or per-kg valuation, and coordinates dismantling and hauling.',
				),
				array(
					'q' => 'How do you value electric motors and old transformers?',
					'a' => 'Motors and transformers are assessed based on both their overall heavy steel/cast weight and estimated internal copper winding recovery.',
				),
				array(
					'q' => 'Do you serve industrial zones outside central Gurgaon?',
					'a' => 'Yes. Along with Sarhaul, Sector 18, Udyog Vihar, and Sector 37, we regularly serve IMT Manesar and surrounding Gurugram industrial belts.',
				),
			),
		),
	);
}

/**
 * All 12 real uploaded scrap photos + generated Copper/Machinery showcase items for Gallery.
 */
function jkt_get_gallery_items() {
	return array(
		array(
			'file'     => 'old-ac-scrap-1.jpg',
			'category' => 'ac',
			'cat_label'=> 'AC Scrap',
			'title'    => 'Split & Window AC Scrap Lot',
			'caption'  => 'Old split AC indoor units and window AC cabinets collected for copper coil and metal recycling in Gurgaon.',
			'alt'      => 'Old split and window AC scrap units collected in Gurgaon by J K Trading Co.',
		),
		array(
			'file'     => 'old-ac-scrap-2.jpg',
			'category' => 'ac',
			'cat_label'=> 'AC Scrap',
			'title'    => 'Commercial AC Condenser Units',
			'caption'  => 'Bulk office and showroom AC outdoor and indoor units cleared from commercial properties in Gurugram.',
			'alt'      => 'Bulk old AC condenser units ready for scrap recycling in Gurugram',
		),
		array(
			'file'     => 'car-battery-scrap-1.jpg',
			'category' => 'battery',
			'cat_label'=> 'Battery Scrap',
			'title'    => 'Lead-Acid Car & Inverter Batteries',
			'caption'  => 'Stacked used automotive and inverter lead-acid batteries handled safely for responsible recycling.',
			'alt'      => 'Used car and inverter battery scrap stack in Gurgaon',
		),
		array(
			'file'     => 'car-battery-scrap-2.jpg',
			'category' => 'battery',
			'cat_label'=> 'Battery Scrap',
			'title'    => 'Bulk Backup Battery Collection',
			'caption'  => 'Sorted commercial and automotive battery scrap lot received from Gurugram workshops and societies.',
			'alt'      => 'Bulk old lead-acid battery scrap lot bought in Gurugram',
		),
		array(
			'file'     => 'silver-aluminum-sheets.jpg',
			'category' => 'aluminum',
			'cat_label'=> 'Aluminum Scrap',
			'title'    => 'Silver Aluminum Sheet Offcuts',
			'caption'  => 'Clean silver aluminum strip and sheet offcuts sourced from fabrication units in Sector 18 and Udyog Vihar.',
			'alt'      => 'Clean silver aluminum sheet offcuts scrap in Gurgaon',
		),
		array(
			'file'     => 'silver-aluminum-wire.jpg',
			'category' => 'aluminum',
			'cat_label'=> 'Aluminum Scrap',
			'title'    => 'Aluminum Wire & Conductor Coils',
			'caption'  => 'Stripped aluminum electrical cable and stranded wire bundles sorted for high-grade recycling.',
			'alt'      => 'Aluminum wire and conductor coil scrap in Gurugram',
		),
		array(
			'file'     => 'silver-aluminum-bales.jpg',
			'category' => 'aluminum',
			'cat_label'=> 'Aluminum Scrap',
			'title'    => 'Compressed Silver Aluminum Bales',
			'caption'  => 'High-density baled silver aluminum scrap prepared for industrial remelting.',
			'alt'      => 'Baled silver aluminum extrusion scrap at J K Trading Co. Gurgaon',
		),
		array(
			'file'     => 'iron-rod-scrap-1.jpg',
			'category' => 'iron',
			'cat_label'=> 'Iron Scrap',
			'title'    => 'TMT Iron Rod (Saria) Scrap',
			'caption'  => 'Construction site iron rod cut-pieces and steel rebar scrap collected across Gurgaon project sites.',
			'alt'      => 'TMT iron rod Saria scrap pile in Gurgaon',
		),
		array(
			'file'     => 'iron-rod-scrap-2.jpg',
			'category' => 'iron',
			'cat_label'=> 'Iron Scrap',
			'title'    => 'Structural Steel & Rebar Lot',
			'caption'  => 'Heavy iron rod and structural steel scrap ready for weighbridge dispatch.',
			'alt'      => 'Steel rebar and iron rod demolition scrap in Gurugram',
		),
		array(
			'file'     => 'tin-scrap.jpg',
			'category' => 'industrial',
			'cat_label'=> 'Tin & Industrial',
			'title'    => 'Industrial Tin Sheet Scrap',
			'caption'  => 'Sorted square tin and sheet metal scrap plates from industrial manufacturing lines.',
			'alt'      => 'Industrial tin scrap metal plates in Gurgaon',
		),
		array(
			'file'     => 'computer-scrap-1.jpg',
			'category' => 'computer',
			'cat_label'=> 'Computer / E-Scrap',
			'title'    => 'Mixed Office Computer & Keyboard Scrap',
			'caption'  => 'Decommissioned office IT peripherals and computer scrap lots cleared from Gurgaon corporate offices.',
			'alt'      => 'Office computer and keyboard e-waste scrap lot in Gurgaon',
		),
		array(
			'file'     => 'computer-scrap-2.jpg',
			'category' => 'computer',
			'cat_label'=> 'Computer / E-Scrap',
			'title'    => 'Stacked CPU Towers & IT Hardware',
			'caption'  => 'Bulk desktop CPU chassis and IT hardware cleared during office upgrades across Cyber City and Gurugram.',
			'alt'      => 'Stacked desktop CPU tower computer scrap in Gurugram',
		),
		array(
			'file'     => 'copper-scrap.jpg',
			'category' => 'copper',
			'cat_label'=> 'Copper Scrap',
			'title'    => 'Bright Copper Wire & Coils',
			'caption'  => 'Representative high-grade stripped copper cables and coiled copper tubing bought at live market rates.',
			'alt'      => 'High-grade bare copper wire and pipe scrap buyer in Gurgaon',
		),
		array(
			'file'     => 'machinery-scrap.jpg',
			'category' => 'machinery',
			'cat_label'=> 'Machinery Scrap',
			'title'    => 'Industrial Motors, Lathe & DG Set Scrap',
			'caption'  => 'Representative heavy machinery lot including electric motors, gearboxes, steel gears, and DG set units.',
			'alt'      => 'Heavy obsolete industrial machinery and electric motor scrap in Gurugram',
		),
	);
}

/**
 * Gallery filter categories.
 */
function jkt_get_gallery_filters() {
	return array(
		'all'        => 'All Scrap',
		'ac'         => 'AC Scrap',
		'battery'    => 'Battery Scrap',
		'aluminum'   => 'Aluminum Scrap',
		'iron'       => 'Iron Scrap',
		'industrial' => 'Tin & Industrial',
		'computer'   => 'Computer / E-Scrap',
		'copper'     => 'Copper Scrap',
		'machinery'  => 'Machinery Scrap',
	);
}

/**
 * Home page FAQs.
 */
function jkt_get_home_faqs() {
	return array(
		array(
			'q' => 'Which areas of Gurgaon do you cover for scrap pickup?',
			'a' => 'We cover all of Gurgaon (Gurugram) from our Sarhaul, Sector 18 hub — including Udyog Vihar, Cyber City, DLF Phase 1–5, MG Road, Golf Course Road, Sohna Road, Sushant Lok, Palam Vihar, Sector 14, 29, 37, 44, 48, 56, Hero Honda Chowk, and nearby IMT Manesar industrial areas.',
		),
		array(
			'q' => 'How do I get today’s scrap rates from J K Trading Co.?',
			'a' => 'Scrap metal prices fluctuate daily with the market. Call or WhatsApp us on +91-8750157508 with your scrap category, approximate weight, and photos to receive a competitive live quote right away.',
		),
		array(
			'q' => 'Is there a minimum quantity required for doorstep pickup?',
			'a' => 'We welcome both small-to-medium residential loads (such as old ACs or inverter batteries) and bulk commercial, office, or factory scrap clearances. Share your location and items so we can confirm the fastest pickup slot.',
		),
		array(
			'q' => 'What payment modes do you offer?',
			'a' => 'Payment is made immediately after inspection and transparent digital weighing. You can choose Cash, UPI, IMPS/NEFT, or RTGS bank transfer according to your preference and applicable transaction norms.',
		),
		array(
			'q' => 'Do you handle factory, warehouse, and corporate office scrap clearances?',
			'a' => 'Yes. We regularly work with factories, IT parks, contractors, auto workshops, hotels, and facility management teams for one-time clearance lots, obsolete machinery removal, and recurring scheduled scrap pickups.',
		),
		array(
			'q' => 'How do you ensure honest and accurate weighing?',
			'a' => 'All scrap is weighed right in front of you or your authorized staff using calibrated digital scales for smaller/high-value items (like copper) or certified weighbridge slips (Dharam Kanta) for full truckload iron and machinery scrap.',
		),
	);
}
