<?php
// language.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Available languages
$languages = [
    'en' => 'English',
    'hi' => 'हिन्दी',
    'mr' => 'मराठी'
];

// Set default language
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

// Change language if requested
if (isset($_GET['lang']) && array_key_exists($_GET['lang'], $languages)) {
    $_SESSION['lang'] = $_GET['lang'];
    // Redirect to remove lang from URL
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

$lang = $_SESSION['lang'];

// Language translations
$translations = [
    'en' => [
        // Navigation
        'home' => 'Home',
        'how_it_works' => 'How It Works',
        'why_choose_us' => 'Why Choose Us',
        'login' => 'Login',
        'register' => 'Register',
        'logout' => 'Logout',
        'welcome' => 'Welcome',
        
        // Hero Section
        'farm_to_market' => 'Farm to Market',
        'hero_subtitle' => 'Direct Farm-to-Market Platform. Eliminate middlemen, get fair prices, and build direct relationships between farmers and merchants.',
        'im_farmer' => 'Farmer',
        'im_merchant' => 'Merchant',
        'browse_marketplace' => 'Browse Marketplace →',
        
        // How It Works
        'how_it_works_title' => 'How KisanVyapaar Works',
        'step1_title' => 'Farmer Uploads',
        'step1_desc' => 'List crops with price, quantity, and location',
        'step2_title' => 'Merchants Browse',
        'step2_desc' => 'View products and make competitive offers',
        'step3_title' => 'Accept Best Offer',
        'step3_desc' => 'Choose the best offer from multiple buyers',
        'step4_title' => 'Direct Pickup',
        'step4_desc' => 'Merchant collects directly from farm',
        
        // Why Choose Us
        'why_choose_title' => 'Why Choose KisanVyapaar?',
        'for_farmers' => 'For Farmers',
        'farmer_benefit1' => 'Get fair prices for your produce',
        'farmer_benefit2' => 'Direct negotiation with merchants',
        'farmer_benefit3' => 'No middlemen commissions',
        'farmer_benefit4' => 'Quick and easy product listing',
        'for_merchants' => 'For Merchants',
        'merchant_benefit1' => 'Direct access to fresh products',
        'merchant_benefit2' => 'Competitive pricing through offers',
        'merchant_benefit3' => 'Reliable bulk supply',
        'merchant_benefit4' => 'Build direct farmer relationships',
        
        // Footer
        'connecting_text' => 'Connecting farmers directly with merchants for fair trade and better prices.',
        'quick_links' => 'Quick Links',
        'contact_us' => 'Contact Us',
        'email' => 'Email',
        'phone' => 'Phone',
        'address' => 'Address',
        'copyright' => '© 2025 KisanVyapaar. All rights reserved.',
        
        // Login Page
        'welcome_back' => 'Welcome Back',
        'connecting_farmers_merchants' => 'Connecting Farmers & Merchants',
        'email_label' => 'Email',
        'password_label' => 'Password',
        'enter_email' => 'Enter your email',
        'enter_password' => 'Enter your password',
        'no_account' => 'Don\'t have an account?',
        'direct_from_farm' => 'Direct from Farm to Market',
        'direct_from_farm_desc' => 'Connect directly with buyers and get the best price for your produce',
        
        // Registration Page
        'join_community' => 'Join Our Community',
        'join_as' => 'Join as',
        'full_name' => 'Full Name',
        'contact_number' => 'Contact Number',
        'location' => 'Location',
        'create_account' => 'Create Account',
        'already_have_account' => 'Already have an account?',
        
        // Dashboard
        'farmer_dashboard' => 'Farmer Dashboard',
        'merchant_dashboard' => 'Merchant Dashboard',
        'upload_products' => 'Upload Products',
        'my_products' => 'My Products',
        'browse_products' => 'Browse Products',
        'orders' => 'Orders',
        'profile' => 'Profile',
        'messages' => 'Messages',
        'select_user' => 'Select user to chat',
        'new_message' => 'New message',
        'type_message' => 'Type your message...',
        'send' => 'Send',
        'search' => 'Search',
        'product_name' => 'Product Name',
        'category' => 'Category',
        'price' => 'Price',
        'quantity' => 'Quantity',
        'description' => 'Description',
        'upload_product' => 'Upload Product',
        'available_products' => 'Available Products',
        'place_order' => 'Place Order',
        'orders_received' => 'Orders Received',
        'my_orders' => 'My Orders',
        'order_id' => 'Order #',
        'status' => 'Status',
        'total' => 'Total',
        'buyer' => 'Buyer',
        'seller' => 'Seller',
        'confirm' => 'Confirm',
        'cancel' => 'Cancel',
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'no_orders' => 'No orders found',
        'click_to_upload' => 'Click to upload product image',
        'product_description' => 'Describe your product...',
        'recent_listings' => 'Recent Listings',
        'todays_orders' => 'Today\'s Orders',
        'available_crops' => 'Available crops',
        'active_bids' => 'Your active bids',
        
        // Chatbot
        'ask_assistant' => 'Ask Farming Assistant',
        'assistant_placeholder' => 'Ask about farming, prices, weather...',
        'assistant_response' => 'AI Assistant',
    ],
    'hi' => [
        // Navigation
        'home' => 'होम',
        'how_it_works' => 'यह कैसे काम करता है',
        'why_choose_us' => 'हमें क्यों चुनें',
        'login' => 'लॉग इन',
        'register' => 'रजिस्टर',
        'logout' => 'लॉग आउट',
        'welcome' => 'स्वागत है',
        
        // Hero Section
        'farm_to_market' => 'फार्म टू मार्केट',
        'hero_subtitle' => 'डायरेक्ट फार्म-टू-मार्केट प्लेटफॉर्म। बिचौलियों को हटाएं, उचित मूल्य प्राप्त करें और किसानों और व्यापारियों के बीच सीधा संबंध बनाएं।',
        'im_farmer' => 'किसान',
        'im_merchant' => 'व्यापारी',
        'browse_marketplace' => 'बाजार देखें →',
        
        // How It Works
        'how_it_works_title' => 'किसानव्यापार कैसे काम करता है',
        'step1_title' => 'किसान अपलोड करें',
        'step1_desc' => 'मूल्य, मात्रा और स्थान के साथ फसलों की सूची बनाएं',
        'step2_title' => 'व्यापारी देखें',
        'step2_desc' => 'उत्पाद देखें और प्रतिस्पर्धी ऑफर दें',
        'step3_title' => 'सर्वोत्तम ऑफर स्वीकार करें',
        'step3_desc' => 'कई खरीदारों में से सर्वोत्तम ऑफर चुनें',
        'step4_title' => 'डायरेक्ट पिकअप',
        'step4_desc' => 'व्यापारी सीधे खेत से संग्रह करता है',
        
        // Why Choose Us
        'why_choose_title' => 'किसानव्यापार क्यों चुनें?',
        'for_farmers' => 'किसानों के लिए',
        'farmer_benefit1' => 'अपनी उपज के लिए उचित मूल्य प्राप्त करें',
        'farmer_benefit2' => 'व्यापारियों के साथ सीधी बातचीत',
        'farmer_benefit3' => 'कोई बिचौलिया कमीशन नहीं',
        'farmer_benefit4' => 'त्वरित और आसान उत्पाद लिस्टिंग',
        'for_merchants' => 'व्यापारियों के लिए',
        'merchant_benefit1' => 'ताजा उत्पादों तक सीधी पहुंच',
        'merchant_benefit2' => 'ऑफर के माध्यम से प्रतिस्पर्धी मूल्य निर्धारण',
        'merchant_benefit3' => 'विश्वसनीय थोक आपूर्ति',
        'merchant_benefit4' => 'सीधे किसान संबंध बनाएं',
        
        // Footer
        'connecting_text' => 'किसानों को सीधे व्यापारियों से जोड़ना निष्पक्ष व्यापार और बेहतर मूल्य के लिए।',
        'quick_links' => 'त्वरित लिंक',
        'contact_us' => 'संपर्क करें',
        'email' => 'ईमेल',
        'phone' => 'फोन',
        'address' => 'पता',
        'copyright' => '© 2025 किसानव्यापार। सर्वाधिकार सुरक्षित।',
        
        // Login Page
        'welcome_back' => 'वापस स्वागत है',
        'connecting_farmers_merchants' => 'किसानों और व्यापारियों को जोड़ना',
        'email_label' => 'ईमेल',
        'password_label' => 'पासवर्ड',
        'enter_email' => 'अपना ईमेल दर्ज करें',
        'enter_password' => 'अपना पासवर्ड दर्ज करें',
        'no_account' => 'खाता नहीं है?',
        'direct_from_farm' => 'सीधे खेत से बाजार तक',
        'direct_from_farm_desc' => 'खरीदारों से सीधे जुड़ें और अपनी उपज के लिए सर्वोत्तम मूल्य प्राप्त करें',
        
        // Registration Page
        'join_community' => 'हमारे समुदाय से जुड़ें',
        'join_as' => 'के रूप में शामिल हों',
        'full_name' => 'पूरा नाम',
        'contact_number' => 'संपर्क नंबर',
        'location' => 'स्थान',
        'create_account' => 'खाता बनाएं',
        'already_have_account' => 'पहले से ही खाता है?',
        
        // Dashboard
        'farmer_dashboard' => 'किसान डैशबोर्ड',
        'merchant_dashboard' => 'व्यापारी डैशबोर्ड',
        'upload_products' => 'उत्पाद अपलोड करें',
        'my_products' => 'मेरे उत्पाद',
        'browse_products' => 'उत्पाद ब्राउज़ करें',
        'orders' => 'ऑर्डर',
        'profile' => 'प्रोफाइल',
        'messages' => 'संदेश',
        'select_user' => 'चैट के लिए उपयोगकर्ता चुनें',
        'new_message' => 'नया संदेश',
        'type_message' => 'अपना संदेश लिखें...',
        'send' => 'भेजें',
        'search' => 'खोजें',
        'product_name' => 'उत्पाद का नाम',
        'category' => 'श्रेणी',
        'price' => 'मूल्य',
        'quantity' => 'मात्रा',
        'description' => 'विवरण',
        'upload_product' => 'उत्पाद अपलोड करें',
        'available_products' => 'उपलब्ध उत्पाद',
        'place_order' => 'ऑर्डर करें',
        'orders_received' => 'प्राप्त ऑर्डर',
        'my_orders' => 'मेरे ऑर्डर',
        'order_id' => 'ऑर्डर #',
        'status' => 'स्थिति',
        'total' => 'कुल',
        'buyer' => 'खरीदार',
        'seller' => 'विक्रेता',
        'confirm' => 'पुष्टि करें',
        'cancel' => 'रद्द करें',
        'pending' => 'लंबित',
        'confirmed' => 'पुष्टि हुई',
        'completed' => 'पूर्ण',
        'cancelled' => 'रद्द',
        'no_orders' => 'कोई ऑर्डर नहीं मिला',
        'click_to_upload' => 'उत्पाद छवि अपलोड करने के लिए क्लिक करें',
        'product_description' => 'अपने उत्पाद का वर्णन करें...',
        'recent_listings' => 'हाल की लिस्टिंग',
        'todays_orders' => 'आज के ऑर्डर',
        'available_crops' => 'उपलब्ध फसलें',
        'active_bids' => 'आपकी सक्रिय बोलियां',
        
        // Chatbot
        'ask_assistant' => 'कृषि सहायक से पूछें',
        'assistant_placeholder' => 'खेती, कीमतें, मौसम के बारे में पूछें...',
        'assistant_response' => 'एआई सहायक',
    ],
    'mr' => [
        // Navigation
        'home' => 'मुखपृष्ठ',
        'how_it_works' => 'हे कसे कार्य करते',
        'why_choose_us' => 'आम्हाला का निवडाल',
        'login' => 'लॉगिन',
        'register' => 'नोंदणी करा',
        'logout' => 'लॉगआउट',
        'welcome' => 'स्वागत आहे',
        
        // Hero Section
        'farm_to_market' => 'शेत ते बाजार',
        'hero_subtitle' => 'डायरेक्ट फार्म-टू-मार्केट प्लॅटफॉर्म. मध्यस्थ काढून टाका, योग्य किंमती मिळवा आणि शेतकरी आणि व्यापाऱ्यांमध्ये थेट संबंध निर्माण करा.',
        'im_farmer' => 'शेतकरी',
        'im_merchant' => 'व्यापारी',
        'browse_marketplace' => 'बाजार पहा →',
        
        // How It Works
        'how_it_works_title' => 'किसानव्यापार कसे कार्य करते',
        'step1_title' => 'शेतकरी अपलोड करतो',
        'step1_desc' => 'किंमत, प्रमाण आणि स्थानासह पिकांची यादी करा',
        'step2_title' => 'व्यापारी ब्राउझ करतात',
        'step2_desc' => 'उत्पादने पहा आणि स्पर्धात्मक ऑफर करा',
        'step3_title' => 'सर्वोत्तम ऑफर स्वीकारा',
        'step3_desc' => 'अनेक खरेदीदारांकडून सर्वोत्तम ऑफर निवडा',
        'step4_title' => 'थेट पिकअप',
        'step4_desc' => 'व्यापारी थेट शेतातून संग्रह करतो',
        
        // Why Choose Us
        'why_choose_title' => 'किसानव्यापार का निवडाल?',
        'for_farmers' => 'शेतकऱ्यांसाठी',
        'farmer_benefit1' => 'तुमच्या उत्पन्नासाठी योग्य किंमती मिळवा',
        'farmer_benefit2' => 'व्यापाऱ्यांशी थेट चर्चा',
        'farmer_benefit3' => 'मध्यस्थ कमिशन नाही',
        'farmer_benefit4' => 'जलद आणि सोपी उत्पादन यादी',
        'for_merchants' => 'व्यापाऱ्यांसाठी',
        'merchant_benefit1' => 'ताज्या उत्पादनांपर्यंत थेट प्रवेश',
        'merchant_benefit2' => 'ऑफरद्वारे स्पर्धात्मक किंमत',
        'merchant_benefit3' => 'विश्वसनीय मोठ्या प्रमाणात पुरवठा',
        'merchant_benefit4' => 'थेट शेतकरी संबंध निर्माण करा',
        
        // Footer
        'connecting_text' => 'शेतकऱ्यांना थेट व्यापाऱ्यांशी जोडणे न्याय्य व्यापार आणि चांगल्या किमतींसाठी.',
        'quick_links' => 'द्रुत लिंक्स',
        'contact_us' => 'संपर्क साधा',
        'email' => 'ईमेल',
        'phone' => 'फोन',
        'address' => 'पत्ता',
        'copyright' => '© 2025 किसानव्यापार. सर्व हक्क राखीव.',
        
        // Login Page
        'welcome_back' => 'पुन्हा स्वागत आहे',
        'connecting_farmers_merchants' => 'शेतकरी आणि व्यापाऱ्यांना जोडत आहे',
        'email_label' => 'ईमेल',
        'password_label' => 'पासवर्ड',
        'enter_email' => 'तुमचा ईमेल प्रविष्ट करा',
        'enter_password' => 'तुमचा पासवर्ड प्रविष्ट करा',
        'no_account' => 'खाते नाही?',
        'direct_from_farm' => 'थेट शेतातून बाजारात',
        'direct_from_farm_desc' => 'खरेदीदारांशी थेट संपर्क साधा आणि तुमच्या उत्पन्नासाठी सर्वोत्तम किंमत मिळवा',
        
        // Registration Page
        'join_community' => 'आमच्या समुदायात सामील व्हा',
        'join_as' => 'म्हणून सामील व्हा',
        'full_name' => 'पूर्ण नाव',
        'contact_number' => 'संपर्क क्रमांक',
        'location' => 'स्थान',
        'create_account' => 'खाते तयार करा',
        'already_have_account' => 'आधीपासून खाते आहे?',
        
        // Dashboard
        'farmer_dashboard' => 'शेतकरी डॅशबोर्ड',
        'merchant_dashboard' => 'व्यापारी डॅशबोर्ड',
        'upload_products' => 'उत्पादने अपलोड करा',
        'my_products' => 'माझी उत्पादने',
        'browse_products' => 'उत्पादने ब्राउझ करा',
        'orders' => 'ऑर्डर',
        'profile' => 'प्रोफाइल',
        'messages' => 'संदेश',
        'select_user' => 'चॅटसाठी वापरकर्ता निवडा',
        'new_message' => 'नवीन संदेश',
        'type_message' => 'तुमचा संदेश लिहा...',
        'send' => 'पाठवा',
        'search' => 'शोधा',
        'product_name' => 'उत्पादनाचे नाव',
        'category' => 'श्रेणी',
        'price' => 'किंमत',
        'quantity' => 'प्रमाण',
        'description' => 'वर्णन',
        'upload_product' => 'उत्पादन अपलोड करा',
        'available_products' => 'उपलब्ध उत्पादने',
        'place_order' => 'ऑर्डर करा',
        'orders_received' => 'प्राप्त ऑर्डर',
        'my_orders' => 'माझ्या ऑर्डर',
        'order_id' => 'ऑर्डर #',
        'status' => 'स्थिती',
        'total' => 'एकूण',
        'buyer' => 'खरेदीदार',
        'seller' => 'विक्रेता',
        'confirm' => 'पुष्टी करा',
        'cancel' => 'रद्द करा',
        'pending' => 'प्रलंबित',
        'confirmed' => 'पुष्टी केली',
        'completed' => 'पूर्ण',
        'cancelled' => 'रद्द केले',
        'no_orders' => 'कोणतीही ऑर्डर सापडली नाही',
        'click_to_upload' => 'उत्पादन प्रतिमा अपलोड करण्यासाठी क्लिक करा',
        'product_description' => 'तुमच्या उत्पादनाचे वर्णन करा...',
        'recent_listings' => 'अलीकडील यादी',
        'todays_orders' => 'आजच्या ऑर्डर',
        'available_crops' => 'उपलब्ध पिके',
        'active_bids' => 'तुमची सक्रिय बोली',
        
        // Chatbot
        'ask_assistant' => 'कृषी सहाय्यक विचारा',
        'assistant_placeholder' => 'शेती, किमती, हवामान याबद्दल विचारा...',
        'assistant_response' => 'एआय सहाय्यक',
    ]
];

function t($key) {
    global $translations, $lang;
    return isset($translations[$lang][$key]) ? $translations[$lang][$key] : $key;
}
?>