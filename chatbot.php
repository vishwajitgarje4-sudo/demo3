
<?php
// chatbot.php
require_once 'config.php';
require_once 'language.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$question = trim($_POST['question'] ?? '');

if (empty($question)) {
    echo json_encode(['success' => false, 'message' => 'Please ask a question']);
    exit();
}

// Simple AI response system (can be enhanced with actual AI API)
function getAIResponse($question, $lang) {
    $question = strtolower($question);
    
    // Price related queries
    if (strpos($question, 'price') !== false || strpos($question, 'cost') !== false || 
        strpos($question, 'rate') !== false || strpos($question, 'मूल्य') !== false) {
        if ($lang == 'hi') {
            return "टमाटर: ₹25-35/kg, आलू: ₹15-25/kg, प्याज: ₹20-30/kg, गेहूं: ₹25-30/kg। बाजार भाव स्थान और मौसम के अनुसार बदलते हैं।";
        } elseif ($lang == 'mr') {
            return "टोमॅटो: ₹25-35/kg, बटाटा: ₹15-25/kg, कांदा: ₹20-30/kg, गहू: ₹25-30/kg। बाजारभाव स्थान आणि हंगामानुसार बदलतात।";
        } else {
            return "Current market rates: Tomatoes ₹25-35/kg, Potatoes ₹15-25/kg, Onions ₹20-30/kg, Wheat ₹25-30/kg. Prices vary by location and season.";
        }
    }
    
    // Weather related
    if (strpos($question, 'weather') !== false || strpos($question, 'rain') !== false || 
        strpos($question, 'मौसम') !== false || strpos($question, 'हवामान') !== false) {
        if ($lang == 'hi') {
            return "अगले 5 दिनों में हल्की बारिश की संभावना है। खेतों में नमी बनाए रखें और कीट नियंत्रण का ध्यान रखें।";
        } elseif ($lang == 'mr') {
            return "पुढील 5 दिवसात हलका पाऊस होण्याची शक्यता आहे. शेतात ओलावा टिकवून ठेवा आणि कीड नियंत्रणाची काळजी घ्या.";
        } else {
            return "Light rainfall expected in the next 5 days. Maintain soil moisture and watch for pest control.";
        }
    }
    
    // Fertilizer advice
    if (strpos($question, 'fertilizer') !== false || strpos($question, 'खाद') !== false || 
        strpos($question, 'खत') !== false) {
        if ($lang == 'hi') {
            return "गेहूं के लिए: यूरिया (120 किग्रा/हेक्टेयर), DAP (60 किग्रा/हेक्टेयर), MOP (40 किग्रा/हेक्टेयर)। मिट्टी परीक्षण के बाद ही प्रयोग करें।";
        } elseif ($lang == 'mr') {
            return "गहूसाठी: युरिया (120 किग्रॅ/हेक्टर), DAP (60 किग्रॅ/हेक्टर), MOP (40 किग्रॅ/हेक्टर). माती परीक्षणानंतरच वापर करा.";
        } else {
            return "For wheat: Urea (120 kg/hectare), DAP (60 kg/hectare), MOP (40 kg/hectare). Apply after soil testing.";
        }
    }
    
    // Crop disease
    if (strpos($question, 'disease') !== false || strpos($question, 'रोग') !== false || 
        strpos($question, 'कीटक') !== false) {
        if ($lang == 'hi') {
            return "पौधों में पीले धब्बे दिख रहे हैं तो फफूंदनाशक का छिड़काव करें। प्रभावित पत्तियों को हटा दें और जैविक कीटनाशकों का प्रयोग करें।";
        } elseif ($lang == 'mr') {
            return "झाडांवर पिवळे डाग दिसत असल्यास बुरशीनाशक फवारणी करा. प्रभावित पाने काढून टाका आणि सेंद्रिय कीटकनाशके वापरा.";
        } else {
            return "If you see yellow spots on plants, spray fungicide. Remove affected leaves and use organic pesticides.";
        }
    }
    
    // Default responses
    if ($lang == 'hi') {
        return "मैं आपकी कृषि संबंधी सहायता के लिए यहां हूं। फसल, कीमत, मौसम या खाद के बारे में पूछें।";
    } elseif ($lang == 'mr') {
        return "मी तुमच्या कृषी संबंधित मदतीसाठी येथे आहे. पीक, किंमत, हवामान किंवा खत याबद्दल विचारा.";
    } else {
        return "I'm here to help with your farming queries. Ask about crops, prices, weather, or fertilizers.";
    }
}

$response = getAIResponse($question, $lang);

echo json_encode([
    'success' => true,
    'response' => $response,
    'timestamp' => date('h:i A')
]);
?>