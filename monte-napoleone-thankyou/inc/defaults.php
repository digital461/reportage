<?php
/**
 * Default content — taken from the original design. Every value here can be
 * overridden from Appearance → Customize (texts, images, lists, colors).
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL of an image bundled with the theme.
 */
function mn_asset( $file ) {
	return get_template_directory_uri() . '/assets/img/' . $file;
}

/**
 * All theme_mod defaults (scalar values and list values as PHP arrays).
 */
function mn_defaults() {
	static $d = null;
	if ( null !== $d ) {
		return $d;
	}

	$d = array(
		/* General */
		'accent_color'       => '#FFC226',
		'accent_hover'       => '#FFD466',
		'accent_dark'        => '#B07F00',
		'whatsapp_number'    => '201286375493',
		'whatsapp_message'   => 'مرحبًا، أرغب في معرفة المزيد عن مشروع مونتي نابوليوني من ريبورتاج.',
		'whatsapp_btn_text'  => 'تواصل معنا عبر واتساب',
		'register_btn_text'  => 'سجل الآن',
		'show_whatsapp_fab'  => true,
		'header_logo'        => mn_asset( 'logo-reportage.png' ),
		'nav_items'          => array(
			array( 'label' => 'نبذة عن المشروع', 'url' => '#overview' ),
			array( 'label' => 'المميزات', 'url' => '#features' ),
			array( 'label' => 'الموقع', 'url' => '#location' ),
			array( 'label' => 'الوحدات', 'url' => '#units' ),
			array( 'label' => 'خطط السداد', 'url' => '#payment' ),
			array( 'label' => 'المعرض', 'url' => '#gallery' ),
		),

		/* Hero */
		'hero_bg'            => mn_asset( 'hero-pool.jpg' ),
		'hero_logo'          => mn_asset( 'logo-monte-napoleone.png' ),
		'hero_kicker'        => 'من تطوير ريبورتاج مصر',
		'hero_title'         => 'مونتي نابوليوني',
		'hero_subtitle'      => 'مدينة المستقبل',
		'hero_text'          => 'شقق ودوبلكس وتاون هاوس متشطبة بالكامل، بأسعار تبدأ من 6 مليون جنيه، مقدم يبدأ من 5% وتقسيط يصل إلى 12 سنة.',
		'hero_facts'         => array(
			array( 'label' => 'الموقع', 'value' => 'مدينة المستقبل' ),
			array( 'label' => 'أنواع الوحدات', 'value' => 'شقق، دوبلكس، تاون هاوس' ),
			array( 'label' => 'أسعار تبدأ من', 'value' => '6 مليون جنيه' ),
			array( 'label' => 'مقدم يبدأ من', 'value' => '5%' ),
			array( 'label' => 'تقسيط يصل إلى', 'value' => '12 سنة' ),
		),

		/* Overview */
		'overview_show'        => true,
		'overview_num'         => '01',
		'overview_eyebrow'     => 'نبذة عن المشروع',
		'overview_title_bold'  => 'فصل جديد من حياتك،',
		'overview_title_light' => 'يبدأ في مونتي نابوليوني',
		'overview_text'        => 'مشروع مونتي نابوليوني من تطوير شركة <strong>ريبورتاج الإماراتية</strong>، صاحبة سابقة أعمال تضم أكثر من 60 مشروعًا في أكثر من 20 دولة حول العالم.',
		'overview_stats'       => array(
			array( 'num' => '+60', 'label' => 'مشروعًا' ),
			array( 'num' => '+20', 'label' => 'دولة حول العالم' ),
		),
		'overview_img_main'      => mn_asset( 'facade-day.jpg' ),
		'overview_img_secondary' => mn_asset( 'facade-night.jpg' ),

		/* Features */
		'features_show'        => true,
		'features_num'         => '02',
		'features_eyebrow'     => 'مميزات المشروع',
		'features_title_bold'  => 'كل ما تحتاجه،',
		'features_title_light' => 'على بُعد خطوات من بيتك',
		'features'             => array(
			array( 'icon' => 'finish', 'title' => 'المشروع متشطب بالكامل', 'text' => 'وحدات تُسلَّم بتشطيب كامل.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'keys', 'title' => 'استلام خلال أقل من سنتين', 'text' => 'استلم وحدتك في وقت قريب.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'percent', 'title' => 'خصم على الكاش يصل إلى 40%', 'text' => 'عند الدفع كاش.', 'highlight' => true, 'image' => '' ),
			array( 'icon' => 'kids', 'title' => 'Kids Area', 'text' => 'منطقة مخصصة للأطفال.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'community', 'title' => 'Community Center', 'text' => 'مركز مجتمعي لسكان المشروع.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'swim', 'title' => 'Swimming', 'text' => 'مساحات للسباحة والاسترخاء.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'gym', 'title' => 'Gym فوق كل مبنى', 'text' => 'صالة رياضية على سطح كل مبنى.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'wifi', 'title' => 'إنترنت فائق السرعة', 'text' => 'خدمة إنترنت عالية السرعة.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'parking', 'title' => 'أماكن انتظار خاصة', 'text' => 'أماكن مخصصة لسيارات السكان.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'car', 'title' => 'أماكن انتظار خارجية', 'text' => 'أماكن انتظار مفتوحة للسيارات.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'clubhouse', 'title' => 'كلوب هاوس', 'text' => 'نادٍ اجتماعي لسكان المشروع.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'mall', 'title' => 'مول تجاري', 'text' => 'منطقة تجارية للمحلات والخدمات.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'shield', 'title' => 'نظام أمن ومراقبة', 'text' => 'أنظمة أمن ومراقبة للمشروع.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'gate', 'title' => 'بوابات إلكترونية', 'text' => 'دخول منظم عبر بوابات إلكترونية.', 'highlight' => false, 'image' => '' ),
			array( 'icon' => 'fire', 'title' => 'نظام إطفاء الحريق', 'text' => 'أنظمة إنذار وإطفاء الحريق.', 'highlight' => false, 'image' => '' ),
		),

		/* Location */
		'location_show'        => true,
		'location_num'         => '03',
		'location_eyebrow'     => 'الموقع',
		'location_title_bold'  => 'في مدينة المستقبل،',
		'location_title_light' => 'قريب من كل ما يهمك',
		'distances'            => array(
			array( 'num' => '5', 'unit' => 'دقائق', 'place' => 'من مدينتي' ),
			array( 'num' => '10', 'unit' => 'دقائق', 'place' => 'من العاصمة الإدارية الجديدة' ),
			array( 'num' => '20', 'unit' => 'دقيقة', 'place' => 'من شارع التسعين' ),
			array( 'num' => '20', 'unit' => 'دقيقة', 'place' => 'من الجامعة الأمريكية' ),
		),
		'location_map'         => mn_asset( 'location-map.png' ),
		'location_map_alt'     => 'خريطة موقع مونتي نابوليوني في مدينة المستقبل بالقرب من مدينتي والعاصمة الإدارية الجديدة والقاهرة الجديدة',
		'location_map_link'    => '',

		/* Units */
		'units_show'           => true,
		'units_num'            => '04',
		'units_eyebrow'        => 'الوحدات المتاحة',
		'units_title_bold'     => 'اختر المساحة',
		'units_title_light'    => 'التي تناسب قصتك',
		'units_price_label'    => 'تبدأ الأسعار من',
		'units_currency'       => 'جنيه',
		'units'                => array(
			array( 'type' => 'شقق', 'price' => '6,000,000', 'image' => mn_asset( 'facade-day.jpg' ) ),
			array( 'type' => 'دوبلكس', 'price' => '13,000,000', 'image' => mn_asset( 'facade-night.jpg' ) ),
			array( 'type' => 'تاون هاوس', 'price' => '15,600,000', 'image' => mn_asset( 'hero-pool.jpg' ) ),
		),
		'units_note'           => 'مقدم يبدأ من 5% وتقسيط يصل إلى 12 سنة.',

		/* Payment */
		'payment_show'         => true,
		'payment_num'          => '05',
		'payment_eyebrow'      => 'خطط السداد',
		'payment_title_bold'   => 'امتلك وحدتك',
		'payment_title_light'  => 'بخطة تناسبك',
		'plans'                => array(
			array( 'pre' => 'مقدم يبدأ من', 'big' => '5%', 'label' => 'من قيمة الوحدة' ),
			array( 'pre' => 'أقساط تصل إلى', 'big' => '12', 'label' => 'سنة' ),
			array( 'pre' => 'خصم على الكاش يصل إلى', 'big' => '40%', 'label' => 'عند الدفع كاش' ),
		),

		/* Gallery */
		'gallery_show'         => true,
		'gallery_num'          => '06',
		'gallery_eyebrow'      => 'معرض الصور',
		'gallery_title_bold'   => 'جولة في',
		'gallery_title_light'  => 'مونتي نابوليوني',
		'gallery_autoplay'     => 6,
		'gallery'              => array(
			array( 'image' => mn_asset( 'hero-pool.jpg' ), 'caption' => 'حمام السباحة والمساحات الخضراء', 'fit' => 'cover' ),
			array( 'image' => mn_asset( 'facade-day.jpg' ), 'caption' => 'واجهات المباني نهارًا', 'fit' => 'cover' ),
			array( 'image' => mn_asset( 'facade-night.jpg' ), 'caption' => 'واجهات المباني ليلًا', 'fit' => 'cover' ),
			array( 'image' => mn_asset( 'location-map.png' ), 'caption' => 'موقع المشروع', 'fit' => 'contain' ),
		),

		/* Register section */
		'register_show'        => true,
		'register_num'         => '07',
		'register_eyebrow'     => 'سجّل اهتمامك',
		'register_alt_text'    => 'تفضّل المحادثة؟',

		/* Footer */
		'footer_logo'          => mn_asset( 'logo-reportage.png' ),
		'footer_tagline'       => 'OWN YOUR STORY',
		'footer_copyright'     => '© {year} ريبورتاج مصر. جميع الحقوق محفوظة.',
	);

	return $d;
}

/**
 * Default form definitions (managed in "Landing Forms" admin page).
 */
function mn_default_forms() {
	$consent = 'بإرسال بياناتك، توافق على تواصل ريبورتاج مصر معك بخصوص مشروع مونتي نابوليوني.';
	return array(
		'register' => array(
			'label'          => 'Main registration form (section)',
			'title'          => 'احصل على الأسعار وخطط السداد',
			'intro'          => 'اترك بياناتك وسيتواصل معك أحد مستشارينا.',
			'button'         => 'سجل الآن',
			'consent'        => $consent,
			'success_title'  => 'شكرًا لك، {first_name}',
			'success_text'   => 'تم استلام بياناتك، وسيتواصل معك أحد مستشارينا قريبًا.',
			'again_text'     => 'إرسال طلب آخر',
			'recipients'     => '',
			'cc'             => '',
			'bcc'            => '',
			'subject'        => 'طلب تسجيل جديد — مونتي نابوليوني — {name}',
			'autoreply'      => false,
			'autoreply_subject' => 'شكرًا لتسجيلك في مونتي نابوليوني',
			'autoreply_body' => "مرحبًا {first_name}،\n\nشكرًا لاهتمامك بمشروع مونتي نابوليوني. تم استلام بياناتك وسيتواصل معك أحد مستشارينا قريبًا.\n\nريبورتاج مصر",
			'redirect'       => '',
			'fields'         => array(
				array( 'label' => 'الاسم بالكامل', 'name' => 'name', 'type' => 'text', 'required' => true, 'placeholder' => 'اكتب اسمك بالكامل', 'options' => '', 'width' => 'full' ),
				array( 'label' => 'رقم الموبايل', 'name' => 'phone', 'type' => 'tel', 'required' => true, 'placeholder' => '', 'options' => '', 'width' => 'full' ),
				array( 'label' => 'نوع الوحدة المفضلة', 'name' => 'unit_type', 'type' => 'select', 'required' => false, 'placeholder' => 'اختر نوع الوحدة', 'options' => "شقق\nدوبلكس\nتاون هاوس", 'width' => 'full' ),
			),
		),
		'popup'    => array(
			'label'          => 'Popup form (all “سجل الآن” buttons)',
			'title'          => 'سجل الآن',
			'intro'          => 'اترك بياناتك وسيتواصل معك أحد مستشارينا بالأسعار وخطط السداد.',
			'button'         => 'سجل الآن',
			'consent'        => $consent,
			'success_title'  => 'شكرًا لك، {first_name}',
			'success_text'   => 'تم استلام بياناتك، وسيتواصل معك أحد مستشارينا قريبًا.',
			'again_text'     => 'إغلاق',
			'recipients'     => '',
			'cc'             => '',
			'bcc'            => '',
			'subject'        => 'طلب تسجيل جديد (نافذة منبثقة) — مونتي نابوليوني — {name}',
			'autoreply'      => false,
			'autoreply_subject' => 'شكرًا لتسجيلك في مونتي نابوليوني',
			'autoreply_body' => "مرحبًا {first_name}،\n\nشكرًا لاهتمامك بمشروع مونتي نابوليوني. تم استلام بياناتك وسيتواصل معك أحد مستشارينا قريبًا.\n\nريبورتاج مصر",
			'redirect'       => '',
			'fields'         => array(
				array( 'label' => 'الاسم بالكامل', 'name' => 'name', 'type' => 'text', 'required' => true, 'placeholder' => 'اكتب اسمك بالكامل', 'options' => '', 'width' => 'full' ),
				array( 'label' => 'رقم الموبايل', 'name' => 'phone', 'type' => 'tel', 'required' => true, 'placeholder' => '', 'options' => '', 'width' => 'full' ),
			),
		),
	);
}
