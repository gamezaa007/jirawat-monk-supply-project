<?php
/** เนื้อหาสองภาษาที่ build_course_requirements.php ใช้ */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jw_categories() {
	return array(
		'pr'       => array( 'th' => array( 'ข่าวประชาสัมพันธ์', 'news-pr' ), 'en' => array( 'Announcements', 'announcements' ) ),
		'schedule' => array( 'th' => array( 'กำหนดการ', 'news-schedule' ), 'en' => array( 'Schedule', 'schedule' ) ),
		'guide'    => array( 'th' => array( 'สาระงานบุญ', 'news-guide' ), 'en' => array( 'Merit-Making Guide', 'merit-making-guide' ) ),
	);
}

/** เมนู: ไทย, อังกฤษ, หน้า/หมวด, #จุดในหน้า */
function jw_menu() {
	return array(
		array( 'หน้าแรก', 'Home', 'home' ),
		array( 'เกี่ยวกับร้าน', 'About', 'about', 'sub' => array(
			array( 'เรื่องของร้าน', 'Our Story', 'about', '#story' ),
			array( 'บทสัมภาษณ์เจ้าของร้าน', 'Owner Interview', 'about', '#interview' ),
			array( 'ผู้จัดทำเว็บไซต์', 'Website Credits', 'credits' ),
		) ),
		array( 'สินค้าและบริการ', 'Products', 'products', 'sub' => array(
			array( 'ชุดสังฆทาน', 'Sanghadana Sets', 'products', '#sangkhathan' ),
			array( 'ไตรจีวรและอัฐบริขาร', 'Robes and Requisites', 'products', '#robes' ),
			array( 'เครื่องบวชและเครื่องกฐิน', 'Ordination and Kathina', 'products', '#ordination-kathin' ),
			array( 'พระพุทธรูปและโต๊ะหมู่บูชา', 'Buddha Images and Altars', 'products', '#buddha-images' ),
			array( 'ธูป เทียน และเทียนพรรษา', 'Incense and Candles', 'products', '#incense-candles' ),
			array( 'ดอกไม้และของถวายอื่น ๆ', 'Flowers and Offerings', 'products', '#flowers' ),
			array( 'ราคาเครื่องกฐิน', 'Kathina Prices', 'products', '#price-list' ),
			array( 'บริการของร้าน', 'Our Services', 'products', '#services' ),
		) ),
		array( 'ข่าวสาร', 'News', 'news', 'sub' => array(
			array( 'ข่าวประชาสัมพันธ์', 'Announcements', 'pr' ),
			array( 'กำหนดการ', 'Schedule', 'schedule' ),
			array( 'สาระงานบุญ', 'Merit-Making Guide', 'guide' ),
		) ),
		array( 'วิดีโอ', 'Video', 'video' ),
		array( 'รายงาน', 'Report', 'report' ),
		array( 'ติดต่อเรา', 'Contact', 'contact', 'sub' => array(
			array( 'แผนที่ร้าน', 'Map', 'contact', '#map' ),
			array( 'โซเชียลมีเดีย', 'Social Media', 'contact', '#social' ),
		) ),
	);
}

/** ราคาเริ่มต้นจากใบรายการเครื่องกฐิน (ข้ามตัวเลขที่อ่านไม่ชัด) */
function jw_prices() {
	return array(
		array( 'ผ้าไตรครอง (กฐิน) ไตรเต็ม', 'Principal Kathina robe set, full set', '1,300' ),
		array( 'ผ้าไตรองค์คู่สวด ไตรเต็ม ไตรแบ่ง', 'Robe sets for the two chanting monks, full or partial set', '780' ),
		array( 'ผ้าไตรหรือสบง สำหรับพระอันดับและเณร', 'Robe sets or lower robes for attending monks and novices', '150' ),
		array( 'ผ้าอาบน้ำ', 'Bathing cloth', '70' ),
		array( 'บาตรครบชุด', 'Alms bowl, complete set', '599' ),
		array( 'ตาลปัตรและขาตั้ง', 'Ceremonial fan (talapat) and stand', '150' ),
		array( 'เพดานกฐิน', 'Kathina canopy', '700' ),
		array( 'ธงกฐิน', 'Kathina flags', '500' ),
		array( 'พานแว่นฟ้า', 'Tiered offering tray (phan waen fa)', '599' ),
		array( 'ครอบไตรและพานแว่นฟ้า', 'Robe cover (khrop trai) and tiered offering tray', '899' ),
		array( 'สัปทน', 'Ceremonial parasol (sapathon)', '1,699' ),
		array( 'ร่ม', 'Umbrella', '130' ),
		array( 'รองเท้า', 'Sandals', '79' ),
		array( 'หมอนหนุน', 'Pillow', '990' ),
		array( 'ผ้าห่มนอน', 'Blanket', '490' ),
		array( 'ผ้าเช็ดตัว ผ้าเช็ดหน้า', 'Towels and face cloths', '180' ),
	);
}

function jw_services( $l ) {
	return 'en' === $l ? array(
		array( 'hands', 'Sets made to your budget', 'Tell us your budget and occasion, and we will put together a suitable offering set.' ),
		array( 'lotus', 'Ceremony advice', 'Guidance on what to prepare for Sanghadana, ordination, Kathina and Pha Pa.' ),
		array( 'phone', 'Complete orders from your list', 'Send us the list for your ceremony and we will prepare every item on it.' ),
	) : array(
		array( 'hands', 'จัดชุดตามงบ', 'บอกงบและโอกาสที่จะถวาย ทางร้านช่วยจัดชุดที่เหมาะสมให้' ),
		array( 'lotus', 'แนะนำของใช้ในพิธี', 'ให้คำแนะนำว่างานสังฆทาน งานบวช งานกฐิน และผ้าป่าต้องเตรียมอะไรบ้าง' ),
		array( 'phone', 'จัดของครบตามรายการ', 'ส่งรายการของที่ต้องใช้ในงานมาให้ร้าน แล้วร้านจัดเตรียมให้ครบ' ),
	);
}

/** สไลด์: รูป, หัวข้อ, คำบรรยาย, ปุ่ม, ลิงก์, alt */
function jw_slides( $url ) {
	return array(
		'th' => array(
			array( 'b1', 'ครบทุกงานบุญ<br>ในร้านเดียว', 'ชุดสังฆทาน ไตรจีวร เครื่องบวช เครื่องกฐิน และของบูชา พร้อมคนช่วยจัดให้ตรงพิธีและงบของท่าน', 'ดูคลิปแนะนำร้าน', $url( 'video', 'th' ), 'หน้าร้านจิรวัสสังฆภัณฑ์ โคราช' ),
			array( 'b2', 'ชุดสังฆทาน จัดตามงบ', 'ชุดเล็กสำหรับทำบุญทั่วไป จนถึงชุดใหญ่สำหรับงานพิธี เลือกของที่พระใช้ได้จริง', 'ดูชุดสังฆทาน', $url( 'products', 'th' ) . '#sangkhathan', 'ชุดสังฆทานในถังเหลือง' ),
			array( 'b3', 'พระพุทธรูปและโต๊ะหมู่บูชา', 'พระพุทธรูปหลายปาง สำหรับบ้านและสำนักงาน เลือกชมได้ใกล้ ๆ ที่ร้าน', 'ดูพระพุทธรูป', $url( 'products', 'th' ) . '#buddha-images', 'พระพุทธรูปในตู้กระจก' ),
			array( 'b4', 'เตรียมงานบวชและงานกฐิน', 'จัดของให้ครบตามรายการ พร้อมดูราคาเริ่มต้นของเครื่องกฐินได้ในเว็บ', 'ดูราคาเครื่องกฐิน', $url( 'products', 'th' ) . '#price-list', 'สินค้าภายในร้านจิรวัสสังฆภัณฑ์' ),
		),
		'en' => array(
			array( 'b1', 'Everything for merit-making,<br>all in one shop', 'Sanghadana sets, triple robe sets, ordination and Kathina supplies, with help choosing the right items for your ceremony and budget', 'Watch our shop video', $url( 'video', 'en' ), 'Storefront of Chirawat Monk Supply, Korat' ),
			array( 'b2', 'Sanghadana Sets for Every Budget', 'From small sets for everyday merit-making to large sets for ceremonies, with items monks can really use', 'See Sanghadana sets', $url( 'products', 'en' ) . '#sangkhathan', 'Sanghadana offering sets in yellow buckets' ),
			array( 'b3', 'Buddha Images and Altar Table Sets', 'Buddha images in many postures for homes and offices, on display at the shop', 'See Buddha images', $url( 'products', 'en' ) . '#buddha-images', 'Buddha images in a glass cabinet' ),
			array( 'b4', 'Ready for Ordination and Kathina', 'We prepare everything on your list. See starting prices for Kathina items online', 'See Kathina prices', $url( 'products', 'en' ) . '#price-list', 'Products inside Chirawat Monk Supply' ),
		),
	);
}

function jw_credits( $l ) {
	$e    = 'en' === $l;
	$rows = array();
	foreach ( array(
		array( 'Polylang', 'ระบบสองภาษา ไทยและอังกฤษ', 'Thai and English versions of the site' ),
		array( 'MetaSlider', 'Banner แบบสไลด์ในหน้าแรก', 'Banner slideshow on the home page' ),
		array( 'Social Icons &amp; Sharing Buttons by WPZOOM', 'ลิงก์โซเชียลมีเดียและปุ่มแชร์', 'Social media links and share buttons' ),
		array( 'Lightbox with PhotoSwipe', 'ดูรูปขนาดเต็มเมื่อกดที่ภาพ', 'Full-size view when a photo is clicked' ),
		array( 'Simple History', 'บันทึกประวัติการแก้ไขสำหรับผู้ดูแล', 'Edit history for site administrators' ),
		array( 'Jirawat Site Setup', 'ดีไซน์ ปุ่มสลับภาษา และ Dashboard ของเว็บนี้', 'This site’s design, language switcher and dashboard' ),
	) as $x ) {
		$rows[] = array( $x[0], $x[ $e ? 2 : 1 ] );
	}
	return p( $e ? 'This website was created as a coursework project to introduce Chirawat Monk Supply, Korat' : 'เว็บไซต์นี้จัดทำเป็นโครงงานรายวิชา เพื่อแนะนำร้านจิรวัสสังฆภัณฑ์ โคราช', 'jw-lead' )
		. h( $e ? 'Design and Development' : 'ผู้ออกแบบและพัฒนาเว็บไซต์' )
		. ul( $e ? array( 'Project team for courses 1101023 and 1101033', 'School of Computer Science, Institute of Science', 'Suranaree University of Technology' ) : array( 'กลุ่มโครงงานรายวิชา 1101023 และ 1101033', 'สาขาวิทยาการคอมพิวเตอร์ สำนักวิทยาศาสตร์', 'มหาวิทยาลัยเทคโนโลยีสุรนารี' ) )
		. h( $e ? 'Photos, Video and Information' : 'ภาพ วิดีโอ และข้อมูล' )
		. p( $e ? 'Photos and video were taken at the shop. Information about the shop comes from an interview with the owner, whom we thank for their kind support.' : 'ภาพและวิดีโอถ่ายทำที่ร้าน ข้อมูลของร้านมาจากการสัมภาษณ์เจ้าของร้าน ขอขอบคุณที่ให้ความอนุเคราะห์' )
		. h( $e ? 'Tools and Plugins' : 'เครื่องมือและปลั๊กอิน' )
		. p( $e ? 'Built with WordPress and the Twenty Twenty-Four theme, using the Trirong and IBM Plex Sans Thai Looped typefaces' : 'พัฒนาด้วย WordPress และธีม Twenty Twenty-Four ใช้ฟอนต์ Trirong และ IBM Plex Sans Thai Looped' )
		. table( $e ? array( 'Plugin', 'Used for' ) : array( 'ปลั๊กอิน', 'ใช้ทำอะไร' ), $rows );
}

function jw_news( $url ) {
	return array(
		array(
			'slug'    => array( 'th' => 'website-launch', 'en' => 'new-bilingual-website' ),
			'cat'     => 'pr',
			'img'     => 'b1',
			'title'   => array( 'th' => 'เปิดตัวเว็บไซต์ร้านจิรวัสสังฆภัณฑ์ อ่านได้ 2 ภาษา', 'en' => 'Our New Website Is Here, in Two Languages' ),
			'excerpt' => array( 'th' => 'รู้จักร้าน ดูสินค้า อ่านข่าวสาร และหาเส้นทางมาร้านได้ในเว็บเดียว ทั้งภาษาไทยและอังกฤษ', 'en' => 'Get to know the shop, browse products, read the news and find your way here, in Thai or English.' ),
			'body'    => array(
				'th' => p( 'ร้านจิรวัสสังฆภัณฑ์ โคราช มีเว็บไซต์แนะนำร้านแล้ว อ่านได้ทั้งภาษาไทยและภาษาอังกฤษ กดปุ่ม TH หรือ EN ที่หัวเว็บเพื่อสลับภาษาได้ทุกหน้า' ) . h( 'ในเว็บไซต์มีอะไรบ้าง' ) . ul( array( 'ข้อมูลร้านและบทสัมภาษณ์เจ้าของร้าน', 'หมวดสินค้า ราคาเริ่มต้นของเครื่องกฐิน และบริการของร้าน', 'ข่าวสาร กำหนดการวันสำคัญ และสาระงานบุญ', 'คลิปแนะนำร้าน', 'แผนที่และช่องทางติดต่อ' ) ) . p( 'เว็บไซต์นี้จัดทำเป็นโครงงานรายวิชา 1101023 และ 1101033 มหาวิทยาลัยเทคโนโลยีสุรนารี' ),
				'en' => p( 'Chirawat Monk Supply, Korat now has a website in both Thai and English. Use the TH and EN buttons at the top of any page to switch language.' ) . h( 'What you will find' ) . ul( array( 'About the shop, with an interview with the owner', 'Product categories, starting prices for Kathina items, and our services', 'News, important dates and merit-making guides', 'A video tour of the shop', 'A map and ways to contact us' ) ) . p( 'This website was created as a project for courses 1101023 and 1101033 at Suranaree University of Technology.' ),
			),
		),
		array(
			'slug'    => array( 'th' => 'buddhist-days-2570', 'en' => 'buddhist-holy-days-2027' ),
			'cat'     => 'schedule',
			'img'     => 'b3',
			'title'   => array( 'th' => 'กำหนดการวันสำคัญทางพุทธศาสนา ปี 2570', 'en' => 'Important Buddhist Days in 2027' ),
			'excerpt' => array( 'th' => 'วันมาฆบูชา วันวิสาขบูชา และวันอาสาฬหบูชา ปี 2570 ตรงกับวันไหน', 'en' => 'When Makha Bucha, Visakha Bucha and Asalha Bucha fall in 2027.' ),
			'body'    => array(
				'th' => p( 'วันสำคัญทางพุทธศาสนาที่หลายครอบครัวเตรียมของไปทำบุญที่วัด วางแผนล่วงหน้าได้ตามตารางนี้' ) . table( array( 'วันสำคัญ', 'วันที่', 'ความสำคัญ' ), array(
					array( 'วันมาฆบูชา', 'วันอาทิตย์ที่ 21 กุมภาพันธ์ 2570', 'วันที่พระพุทธเจ้าทรงแสดงโอวาทปาติโมกข์' ),
					array( 'วันวิสาขบูชา', 'วันพฤหัสบดีที่ 20 พฤษภาคม 2570', 'วันประสูติ ตรัสรู้ และปรินิพพาน' ),
					array( 'วันอาสาฬหบูชา', 'วันอาทิตย์ที่ 18 กรกฎาคม 2570', 'วันที่ทรงแสดงปฐมเทศนา' ),
				) ) . p( 'ก่อนเดินทาง ควรตรวจสอบกำหนดพิธีกับวัดที่จะไปอีกครั้ง เพราะแต่ละวัดจัดเวลาไม่เหมือนกัน' ),
				'en' => p( 'These are days when many families prepare offerings and go to the temple. Use the table to plan ahead.' ) . table( array( 'Day', 'Date', 'Significance' ), array(
					array( 'Makha Bucha', 'Sunday 21 February 2027', 'The Buddha gave the Ovada Patimokkha teaching' ),
					array( 'Visakha Bucha', 'Thursday 20 May 2027', 'The Buddha’s birth, enlightenment and passing' ),
					array( 'Asalha Bucha', 'Sunday 18 July 2027', 'The Buddha gave his first sermon' ),
				) ) . p( 'Please check the ceremony times with your temple before you go, as each temple sets its own schedule.' ),
			),
		),
		array(
			'slug'    => array( 'th' => 'sangkhathan-guide', 'en' => 'sanghadana-guide' ),
			'cat'     => 'guide',
			'img'     => 'b2',
			'title'   => array( 'th' => 'เตรียมชุดสังฆทานอย่างไรให้พระได้ใช้จริง', 'en' => 'How to Prepare a Sanghadana Set Monks Can Really Use' ),
			'excerpt' => array( 'th' => 'เลือกของใช้ให้ตรงความจำเป็น ดูวันหมดอายุ และแยกอาหารออกจากของมีกลิ่น', 'en' => 'Choose useful items, check expiry dates, and keep food apart from strong-smelling goods.' ),
			'body'    => array(
				'th' => p( 'สังฆทานคือการถวายแก่หมู่สงฆ์โดยไม่เจาะจงพระรูปใดรูปหนึ่ง ของที่ถวายไม่จำเป็นต้องแพงหรือมีจำนวนมาก ขอให้เป็นของที่ใช้ได้จริง' ) . h( 'ของที่ควรเลือก' ) . ul( array( '<strong>ของใช้ประจำวัน</strong> เช่น สบู่ ยาสีฟัน แปรงสีฟัน ผงซักฟอก', '<strong>ยาสามัญประจำบ้าน</strong> ที่ยังไม่หมดอายุ', '<strong>เครื่องเขียนและอุปกรณ์ไฟฟ้า</strong> เช่น สมุด ปากกา ไฟฉาย หลอดไฟ', '<strong>ผ้า</strong> เช่น ผ้าอาบน้ำ ผ้าเช็ดตัว สบง' ) ) . h( 'ตรวจก่อนถวาย' ) . ul( array( 'ดูวันหมดอายุของอาหารและยาทุกชิ้น', 'แยกอาหารออกจากผงซักฟอกหรือของที่มีกลิ่นแรง', 'ถ้าจะถวายอาหาร ควรถวายก่อนเที่ยง' ) ) . p( 'ไม่แน่ใจว่าจะจัดอะไรดี บอกงบและโอกาสที่จะถวาย แล้วให้ทางร้านช่วยจัดได้' ),
				'en' => p( 'Sanghadana is an offering to the monastic community as a whole, not to one particular monk. It does not need to be expensive or large. What matters is that the items are useful.' ) . h( 'What to choose' ) . ul( array( '<strong>Daily essentials</strong> such as soap, toothpaste, toothbrushes and washing powder', '<strong>Common household medicines</strong> that have not expired', '<strong>Stationery and electrical items</strong> such as notebooks, pens, torches and light bulbs', '<strong>Cloth items</strong> such as bathing cloths, towels and lower robes (sabong)' ) ) . h( 'Check before offering' ) . ul( array( 'Look at the expiry date on all food and medicine', 'Keep food apart from washing powder and strong-smelling items', 'If you are offering food, do so before noon' ) ) . p( 'Not sure what to include? Tell us your budget and the occasion, and we can put a set together for you.' ),
			),
		),
		array(
			'slug'    => array( 'th' => 'eight-requisites', 'en' => 'the-eight-requisites' ),
			'cat'     => 'guide',
			'img'     => 'robes',
			'title'   => array( 'th' => 'อัฐบริขาร 8 อย่างมีอะไรบ้าง', 'en' => 'What Are the Eight Requisites of a Monk?' ),
			'excerpt' => array( 'th' => 'ของใช้จำเป็นของพระภิกษุที่ต้องเตรียมให้ครบก่อนงานบวช', 'en' => 'The essential items to have ready before an ordination.' ),
			'body'    => array(
				'th' => p( 'อัฐบริขารคือของใช้จำเป็น 8 อย่างของพระภิกษุ ใช้ในพิธีอุปสมบท ผู้ที่เตรียมงานบวชจึงควรตรวจให้ครบ' ) . ul( array( 'สบง (ผ้านุ่ง)', 'จีวร (ผ้าห่ม)', 'สังฆาฏิ (ผ้าซ้อนนอกหรือผ้าพาด)', 'บาตร', 'มีดโกน', 'เข็มเย็บผ้า', 'ประคดเอว (ผ้ารัดเอว)', 'กระบอกกรองน้ำ (ธมกรก)' ), true ) . p( 'สามอย่างแรกรวมกันเรียกว่า ไตรจีวร หรือผ้า 3 ผืน' ),
				'en' => p( 'The eight requisites (attha parikkhara) are the essential belongings of a Buddhist monk. They are used in the ordination ceremony, so check that the set is complete when preparing for one.' ) . ul( array( 'Lower robe (sabong)', 'Upper robe (chiwon)', 'Outer robe (sangkhati)', 'Alms bowl', 'Razor', 'Needle', 'Waistband', 'Water strainer' ), true ) . p( 'The first three together are called the triple robe (traichiwon).' ),
			),
		),
		array(
			'slug'    => array( 'th' => 'kathin-pha-pa', 'en' => 'kathina-and-pha-pa' ),
			'cat'     => 'guide',
			'img'     => 'kathin',
			'title'   => array( 'th' => 'กฐินกับผ้าป่าต่างกันอย่างไร', 'en' => 'Kathina and Pha Pa: What Is the Difference?' ),
			'excerpt' => array( 'th' => 'เทียบช่วงเวลา จำนวนครั้ง และเงื่อนไขของทั้งสองพิธี', 'en' => 'Compare the timing, frequency and conditions of the two ceremonies.' ),
			'body'    => array(
				'th' => p( 'ทั้งสองพิธีเป็นการถวายผ้าแก่พระสงฆ์ แต่ช่วงเวลาและเงื่อนไขต่างกัน' ) . table( array( 'หัวข้อ', 'กฐิน', 'ผ้าป่า' ), array(
					array( 'ช่วงเวลา', 'ภายใน 1 เดือนหลังออกพรรษา (แรม 1 ค่ำ เดือน 11 ถึงขึ้น 15 ค่ำ เดือน 12)', 'ทำได้ตลอดปี' ),
					array( 'จำนวนครั้ง', 'วัดละ 1 ครั้งต่อปี', 'ไม่จำกัด' ),
					array( 'เงื่อนไข', 'วัดต้องมีพระจำพรรษาครบตามพระวินัย และควรแจ้งจองกับวัดล่วงหน้า', 'นัดหมายกับวัดได้ตามสะดวก' ),
				) ) . p( 'ดูรายการเครื่องกฐินและราคาเริ่มต้นได้ที่<a href="' . $url( 'products', 'th' ) . '#price-list">หน้าสินค้าและบริการ</a>' ),
				'en' => p( 'Both ceremonies involve offering robes to monks, but the timing and conditions are different.' ) . table( array( 'Topic', 'Kathina', 'Pha Pa' ), array(
					array( 'When', 'Within one month after the end of Buddhist Lent', 'Any time of the year' ),
					array( 'How often', 'Once a year per temple', 'No limit' ),
					array( 'Conditions', 'Enough monks must have spent the Lent at the temple under the monastic rules, and hosts should book with the temple in advance', 'Arrange a date with the temple' ),
				) ) . p( 'See our list of Kathina items and starting prices on the <a href="' . $url( 'products', 'en' ) . '#price-list">Products and Services page</a>.' ),
			),
		),
	);
}
