<?php
session_start();

$conn = mysqli_connect("localhost","root","##ritika##","sajira_store");

$count = 0;
if(isset($_SESSION['cart'])){
    $count = count($_SESSION['cart']);
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])){

    $api_key = "AIzaSyC9TZAs9KmWbvfjGGkN2H_XzCSqVVBZoYw";
    $action = $_POST['action'];

    function callGemini($api_key, $prompt){
        $payload = json_encode([
            "contents" => [[
                "parts" => [["text" => $prompt]]
            ]],
            "generationConfig" => [
                "maxOutputTokens" => 600,
                "temperature" => 0.4
            ]
        ]);

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $api_key;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if($curl_error){
            return "__API_FAIL__";
        }

        if(empty($response)){
            return "__API_FAIL__";
        }

        $data = json_decode($response, true);

        if(json_last_error() !== JSON_ERROR_NONE){
            return "__API_FAIL__";
        }

        if(isset($data['candidates'][0]['content']['parts'][0]['text'])){
            return $data['candidates'][0]['content']['parts'][0]['text'];
        }

        return "__API_FAIL__";
    }

    // ============================================
    // BUILT-IN SIZE CHARTS (fallback when API fails)
    // ============================================
    function getSizeChart($category){
        $cat = strtolower($category);
        if(strpos($cat,'kurti')!==false || strpos($cat,'kurta')!==false){
            return "SIZE CHART - Kurti / Kurta\n\nSize  Bust       Length\nXS    32\" / 81cm   40\"\nS     34\" / 86cm   42\"\nM     36\" / 91cm   44\"\nL     38\" / 96cm   46\"\nXL    40\" / 102cm  48\"\nXXL   42\" / 107cm  50\"\n\nHOW TO MEASURE:\n1. Bust: Measure around the fullest part of your chest.\n2. Waist: Measure around the narrowest part of your waist.\n3. Hip: Measure around the fullest part of your hips.\n\nFIT TIP: If you are between sizes, go one size up for a relaxed, comfortable fit. Kurtis look best with a little ease.";
        }
        if(strpos($cat,'jean')!==false || strpos($cat,'denim')!==false){
            return "SIZE CHART - Jeans / Denim\n\nSize  Waist         Hip\nXS    26\" / 66cm   35\" / 89cm\nS     28\" / 71cm   37\" / 94cm\nM     30\" / 76cm   39\" / 99cm\nL     32\" / 81cm   41\" / 104cm\nXL    34\" / 86cm   43\" / 109cm\nXXL   36\" / 91cm   45\" / 114cm\n\nHOW TO MEASURE:\n1. Waist: Measure around your natural waistline.\n2. Hip: Measure around the fullest part of your hips and seat.\n3. Inseam: Measure from crotch to ankle bone.\n\nFIT TIP: Denim stretches with wear. If you are between sizes, size down for a snug fit that will loosen over time.";
        }
        if(strpos($cat,'saree')!==false || strpos($cat,'blouse')!==false){
            return "SIZE CHART - Saree Blouse\n\nSize  Bust       Back\nXS    32\" / 81cm   30\"\nS     34\" / 86cm   32\"\nM     36\" / 91cm   34\"\nL     38\" / 96cm   36\"\nXL    40\" / 102cm  38\"\nXXL   42\" / 107cm  40\"\n\nNote: Saree length is standard 5.5 meters. Blouse piece is included.\n\nHOW TO MEASURE:\n1. Bust: Measure around the fullest part of your chest.\n2. Waist: Measure around the narrowest part of your waist.\n3. Hip: Measure around the fullest part of your hips.\n\nFIT TIP: For blouses, measure your bust accurately — a well-fitted blouse is the key to a perfect saree look.";
        }
        if(strpos($cat,'foot')!==false || strpos($cat,'shoe')!==false || strpos($cat,'sandal')!==false){
            return "SIZE CHART - Footwear\n\nIndia  UK   EU   Foot Length\n4      3    36   22.5 cm\n5      4    37   23.5 cm\n6      5    38   24.5 cm\n7      6    39   25.5 cm\n8      7    41   26.5 cm\n9      8    42   27.5 cm\n10     9    43   28.5 cm\n\nHOW TO MEASURE:\n1. Place your foot on paper and trace the outline.\n2. Measure the longest distance from heel to toe.\n3. Match with the size chart above.\n\nFIT TIP: Always measure both feet and use the larger measurement. Feet can expand slightly during the day — measure in the evening for the best fit.";
        }
        if(strpos($cat,'shirt')!==false){
            return "SIZE CHART - Shirt\n\nSize  Chest          Shoulder\nXS    36\" / 91cm     16\"\nS     38\" / 96cm     17\"\nM     40\" / 102cm    18\"\nL     42\" / 107cm    19\"\nXL    44\" / 112cm    20\"\nXXL   46\" / 117cm    21\"\n\nHOW TO MEASURE:\n1. Chest: Measure around the fullest part of your chest, keeping arms relaxed.\n2. Shoulder: Measure from one shoulder seam to the other across the back.\n3. Sleeve: Measure from shoulder point to wrist.\n\nFIT TIP: Shoulder fit is the most important measurement for shirts. If the shoulder seam falls off your shoulder, the shirt is too large.";
        }
        if(strpos($cat,'dress')!==false || strpos($cat,'top')!==false){
            return "SIZE CHART - Dress / Top\n\nSize  Bust       Waist      Hip\nXS    32\" / 81cm  26\" / 66cm  35\" / 89cm\nS     34\" / 86cm  28\" / 71cm  37\" / 94cm\nM     36\" / 91cm  30\" / 76cm  39\" / 99cm\nL     38\" / 96cm  32\" / 81cm  41\" / 104cm\nXL    40\" / 102cm 34\" / 86cm  43\" / 109cm\nXXL   42\" / 107cm 36\" / 91cm  45\" / 114cm\n\nHOW TO MEASURE:\n1. Bust: Measure around the fullest part of your chest.\n2. Waist: Measure around the narrowest part of your waist.\n3. Hip: Measure around the fullest part of your hips.\n\nFIT TIP: For a flowy dress, go by bust. For a fitted dress, choose the size that fits your largest measurement.";
        }
        if(strpos($cat,'lehenga')!==false || strpos($cat,'suit')!==false){
            return "SIZE CHART - Lehenga / Suit\n\nSize  Bust       Waist      Hip\nXS    32\" / 81cm  26\" / 66cm  35\" / 89cm\nS     34\" / 86cm  28\" / 71cm  37\" / 94cm\nM     36\" / 91cm  30\" / 76cm  39\" / 99cm\nL     38\" / 96cm  32\" / 81cm  41\" / 104cm\nXL    40\" / 102cm 34\" / 86cm  43\" / 109cm\nXXL   42\" / 107cm 36\" / 91cm  45\" / 114cm\n\nHOW TO MEASURE:\n1. Bust: Measure around the fullest part of your chest.\n2. Waist: Measure your natural waistline.\n3. Hip: Measure around the fullest part of your hips.\n\nFIT TIP: Lehenga skirts are usually flared and adjustable. Focus on waist size for the blouse and hip for the skirt.";
        }
        // Generic fallback
        return "SIZE CHART - General Clothing\n\nSize  Bust/Chest     Waist      Hip\nXS    32\" / 81cm    26\" / 66cm  35\" / 89cm\nS     34\" / 86cm    28\" / 71cm  37\" / 94cm\nM     36\" / 91cm    30\" / 76cm  39\" / 99cm\nL     38\" / 96cm    32\" / 81cm  41\" / 104cm\nXL    40\" / 102cm   34\" / 86cm  43\" / 109cm\nXXL   42\" / 107cm   36\" / 91cm  45\" / 114cm\n\nHOW TO MEASURE:\n1. Bust/Chest: Measure around the fullest part of your chest, tape parallel to floor.\n2. Waist: Measure around the narrowest part of your torso.\n3. Hip: Measure around the fullest part of your hips.\n\nFIT TIP: When between two sizes, go up for a relaxed fit or down if you prefer a more fitted look.";
    }

    // ============================================
    // FEATURE 1 — Product Search
    // ============================================
    if($action == 'search_products'){
        $query = strtolower(trim($_POST['query']));
        $safe = mysqli_real_escape_string($conn, $query);

        $colors = ['black','white','red','blue','green','yellow','pink','purple','orange','brown','grey','gray','beige','maroon','navy','golden','cream','peach','coral','teal','rose','olive','mint','silver'];
        $found_color = '';
        foreach($colors as $c){
            if(strpos($query,$c) !== false){ $found_color = $c; break; }
        }

        $types = ['ethnic','casual','formal','western','partywear','denim','footwear','kurti','saree','shirt','jeans','dress','top','kurta','suit','lehenga','palazzo','skirt','shoes','sandal'];
        $found_type = '';
        foreach($types as $t){
            if(strpos($query,$t) !== false){ $found_type = $t; break; }
        }

        if($found_color && $found_type){
            $sql = "SELECT id, name, price, image, category, description FROM products WHERE (LOWER(name) LIKE '%$found_color%' OR LOWER(description) LIKE '%$found_color%') OR (LOWER(name) LIKE '%$found_type%' OR LOWER(category) LIKE '%$found_type%') LIMIT 6";
        } elseif($found_color){
            $sql = "SELECT id, name, price, image, category, description FROM products WHERE LOWER(name) LIKE '%$found_color%' OR LOWER(description) LIKE '%$found_color%' LIMIT 6";
        } elseif($found_type){
            $sql = "SELECT id, name, price, image, category, description FROM products WHERE LOWER(name) LIKE '%$found_type%' OR LOWER(category) LIKE '%$found_type%' LIMIT 6";
        } else {
            $sql = "SELECT id, name, price, image, category, description FROM products WHERE LOWER(name) LIKE '%$safe%' OR LOWER(category) LIKE '%$safe%' OR LOWER(description) LIKE '%$safe%' LIMIT 6";
        }

        $result = mysqli_query($conn, $sql);
        $products = [];
        while($row = mysqli_fetch_assoc($result)){
            $cat = strtolower(str_replace(' ','_',$row['category']));
            $row['page_link'] = $cat . '.php';
            $products[] = $row;
        }

        if(empty($products)){
            $words = explode(' ', $safe);
            foreach($words as $word){
                if(strlen($word) > 2){
                    $r = mysqli_query($conn,"SELECT id, name, price, image, category FROM products WHERE LOWER(name) LIKE '%$word%' OR LOWER(category) LIKE '%$word%' LIMIT 6");
                    while($row = mysqli_fetch_assoc($r)){
                        $cat = strtolower(str_replace(' ','_',$row['category']));
                        $row['page_link'] = $cat . '.php';
                        $products[] = $row;
                    }
                    if(!empty($products)) break;
                }
            }
        }

        $product_list = '';
        foreach($products as $p){
            $product_list .= "- {$p['name']} | Category: {$p['category']} | Price: Rs.{$p['price']}\n";
        }

        if(!empty($products)){
            $prompt = "You are Sajira clothing store assistant. Customer searched for '$query'. These REAL products are in our store:\n$product_list\nWrite 1-2 friendly lines about these results. Mention count. Do not make up any products. Be warm and helpful.";
        } else {
            $prompt = "You are Sajira clothing store assistant. Customer searched '$query' but no products found. Politely say no results found and suggest trying different keywords or browsing categories. Keep it short and friendly.";
        }

        $ai_text = callGemini($api_key, $prompt);
        if($ai_text === '__API_FAIL__'){
            $ai_text = !empty($products) ? "Found " . count($products) . " product(s) matching your search for '$query'! Here they are:" : "No products found for '$query'. Try searching with different keywords!";
        }

        echo json_encode([
            "type" => "products",
            "message" => $ai_text,
            "products" => $products
        ]);
        exit;
    }

    // ============================================
    // FEATURE 2 — Skin Tone
    // ============================================
    if($action == 'skin_tone'){
        $skin = strtolower(trim($_POST['skin_type']));

        $rules = [
            'fair' => [
                'label' => 'Fair',
                'best' => ['Pastel Pink','Sky Blue','Lavender','Mint Green','Peach','Soft Yellow','Baby Blue','Light Purple'],
                'avoid' => ['Neon Yellow','Pale Beige','Off White'],
                'tip' => 'Fair skin glows beautifully in soft pastels and cool light tones!'
            ],
            'wheatish' => [
                'label' => 'Wheatish',
                'best' => ['Orange','Coral','Mustard Yellow','Teal','Royal Blue','Maroon','Rust','Olive Green'],
                'avoid' => ['Pale Pink','Light Beige','Very Light Colors'],
                'tip' => 'Wheatish skin looks stunning in warm earthy and vibrant tones!'
            ],
            'medium' => [
                'label' => 'Medium',
                'best' => ['Deep Red','Emerald Green','Purple','Cobalt Blue','Magenta','Golden Yellow','Burnt Orange'],
                'avoid' => ['Nude','Light Peach','Washed Out Colors'],
                'tip' => 'Medium skin tone looks gorgeous in rich jewel tones!'
            ],
            'dusky' => [
                'label' => 'Dusky',
                'best' => ['Bright Red','Hot Pink','Electric Blue','Lime Green','Gold','White','Fuchsia','Orange'],
                'avoid' => ['Dark Brown','Dark Maroon','Very Dark Shades'],
                'tip' => 'Dusky skin shines beautifully in bold and bright colors!'
            ],
            'dark' => [
                'label' => 'Dark',
                'best' => ['White','Gold','Electric Blue','Hot Pink','Lime Green','Red','Fuchsia','Bright Yellow'],
                'avoid' => ['Dark Navy','Black','Very Dark Shades'],
                'tip' => 'Dark skin tone looks absolutely stunning in bright and metallic colors!'
            ]
        ];

        $matched = 'medium';
        if(strpos($skin,'fair')!==false || strpos($skin,'light')!==false) $matched='fair';
        elseif(strpos($skin,'wheat')!==false || strpos($skin,'golden')!==false) $matched='wheatish';
        elseif(strpos($skin,'medium')!==false || strpos($skin,'tan')!==false) $matched='medium';
        elseif(strpos($skin,'dusky')!==false || strpos($skin,'brown')!==false) $matched='dusky';
        elseif(strpos($skin,'dark')!==false || strpos($skin,'deep')!==false) $matched='dark';

        $rule = $rules[$matched];

        $products = [];
        foreach($rule['best'] as $color){
            $c = mysqli_real_escape_string($conn, strtolower(explode(' ',$color)[count(explode(' ',$color))-1]));
            if(strlen($c) > 3){
                $r = mysqli_query($conn,"SELECT id, name, price, image, category FROM products WHERE LOWER(name) LIKE '%$c%' OR LOWER(description) LIKE '%$c%' LIMIT 2");
                while($row = mysqli_fetch_assoc($r)){
                    $cat = strtolower(str_replace(' ','_',$row['category']));
                    $row['page_link'] = $cat . '.php';
                    $products[] = $row;
                }
            }
        }

        echo json_encode([
            "type" => "skin_tone",
            "label" => $rule['label'],
            "best_colors" => $rule['best'],
            "avoid_colors" => $rule['avoid'],
            "tip" => $rule['tip'],
            "products" => array_slice($products, 0, 6)
        ]);
        exit;
    }

    // ============================================
    // FEATURE 3 — Order Help
    // ============================================
    if($action == 'order_help'){
        $message = trim($_POST['message']);
        $sub_action = trim($_POST['sub_action'] ?? '');
        $order_info = '';
        $items_info = '';

        if($sub_action == 'my_orders_step1'){
            echo json_encode([
                "type" => "steps",
                "title" => "📋 How to View My Orders",
                "steps" => [
                    ["num"=>"1","icon"=>"🔑","title"=>"Login to Your Account","desc"=>"Go to Sajira website and click on the Login button. Enter your registered email and password."],
                    ["num"=>"2","icon"=>"👤","title"=>"Go to My Account","desc"=>"After logging in, click on your name or the Profile icon in the top right corner."],
                    ["num"=>"3","icon"=>"📦","title"=>"Click on My Orders","desc"=>"In your account dashboard, find and click on 'My Orders' or 'Order History' section."],
                    ["num"=>"4","icon"=>"📋","title"=>"View All Orders","desc"=>"You will see a list of all your past and current orders with their status, date, and amount."],
                    ["num"=>"5","icon"=>"🖱️","title"=>"Click on Any Order","desc"=>"Click on any order to see its full details including items, quantity, price, and delivery address."]
                ],
                "note" => "💡 Tip: You can also type your Order ID here (e.g. 'order 12') and I will check the status for you directly!"
            ]);
            exit;
        }

        if($sub_action == 'track_order_step1'){
            echo json_encode([
                "type" => "steps",
                "title" => "📍 How to Track Your Order",
                "steps" => [
                    ["num"=>"1","icon"=>"📩","title"=>"Check Your Email","desc"=>"After placing the order, you receive a confirmation email with your Order ID. Note it down."],
                    ["num"=>"2","icon"=>"🔑","title"=>"Login to Sajira","desc"=>"Open Sajira website and log in with your email and password."],
                    ["num"=>"3","icon"=>"📦","title"=>"Go to My Orders","desc"=>"Click on your profile icon, then My Orders. Find the order you want to track."],
                    ["num"=>"4","icon"=>"📍","title"=>"Check Order Status","desc"=>"Click on the order. The current status will show: Pending, Processing, Shipped, or Delivered."],
                    ["num"=>"5","icon"=>"💬","title"=>"Track via Chatbot","desc"=>"You can also type your Order ID here (e.g. 'track order 15') and I will show you the live status instantly!"]
                ],
                "note" => "📦 Estimated delivery: 3 to 5 business days after order is placed."
            ]);
            exit;
        }

        if($sub_action == 'return_step1'){
            echo json_encode([
                "type" => "steps",
                "title" => "↩️ How to Return a Product",
                "steps" => [
                    ["num"=>"1","icon"=>"📅","title"=>"Check Return Window","desc"=>"Returns are accepted within 7 days of delivery. Make sure the product is unused, unwashed, and has original tags."],
                    ["num"=>"2","icon"=>"🔑","title"=>"Login to Your Account","desc"=>"Go to Sajira and login with your registered email and password."],
                    ["num"=>"3","icon"=>"📦","title"=>"Go to My Orders","desc"=>"Click on Profile, then My Orders, then select the order you want to return."],
                    ["num"=>"4","icon"=>"↩️","title"=>"Click Return/Exchange","desc"=>"Inside the order details, click on 'Return Item' or 'Request Return' button."],
                    ["num"=>"5","icon"=>"📝","title"=>"Select Reason","desc"=>"Choose a reason for return (wrong size, defective, not as described, etc.) and submit the request."],
                    ["num"=>"6","icon"=>"🚚","title"=>"Pack and Handover","desc"=>"Our pickup team will contact you. Pack the item properly and hand it over to the delivery agent."],
                    ["num"=>"7","icon"=>"💰","title"=>"Refund Initiated","desc"=>"Once we receive the item, refund will be processed within 5 to 7 business days to your original payment method."]
                ],
                "note" => "📌 Need help? Email us at sajira@email.com or type your order ID here for direct support."
            ]);
            exit;
        }

        if($sub_action == 'cancel_step1'){
            echo json_encode([
                "type" => "steps",
                "title" => "❌ How to Cancel Your Order",
                "steps" => [
                    ["num"=>"1","icon"=>"⏰","title"=>"Check Cancel Window","desc"=>"Orders can only be cancelled within 24 hours of placing. After that, cancellation may not be possible."],
                    ["num"=>"2","icon"=>"🔑","title"=>"Login to Sajira","desc"=>"Go to Sajira website and login with your email and password."],
                    ["num"=>"3","icon"=>"📦","title"=>"Open My Orders","desc"=>"Click on your profile, then My Orders. Find the order you want to cancel."],
                    ["num"=>"4","icon"=>"❌","title"=>"Click Cancel Order","desc"=>"Inside the order, click the 'Cancel Order' button. This button is only visible within the 24-hour window."],
                    ["num"=>"5","icon"=>"✅","title"=>"Confirm Cancellation","desc"=>"A confirmation popup will appear. Click 'Yes, Cancel' to confirm."],
                    ["num"=>"6","icon"=>"💰","title"=>"Refund Process","desc"=>"If you paid online, refund will be processed within 5 to 7 business days. COD orders have no refund."]
                ],
                "note" => "⚠️ Order already shipped? Contact us at sajira@email.com immediately."
            ]);
            exit;
        }

        if($sub_action == 'refund_step1'){
            echo json_encode([
                "type" => "steps",
                "title" => "💰 How to Get a Refund",
                "steps" => [
                    ["num"=>"1","icon"=>"🔄","title"=>"Initiate Return or Cancellation","desc"=>"Refund is processed after a successful return or cancellation. First complete those steps."],
                    ["num"=>"2","icon"=>"📬","title"=>"Wait for Pickup","desc"=>"For returns, our team will pick up the product from your address within 2 to 3 days."],
                    ["num"=>"3","icon"=>"🔍","title"=>"Quality Check","desc"=>"Once we receive the item, our team does a quality check (1 to 2 days)."],
                    ["num"=>"4","icon"=>"✅","title"=>"Refund Approved","desc"=>"After the check, refund is approved and initiated to your original payment method."],
                    ["num"=>"5","icon"=>"🏦","title"=>"Amount Credited","desc"=>"Refund reaches your bank account, UPI, or card within 5 to 7 business days after approval."],
                    ["num"=>"6","icon"=>"📩","title"=>"Confirmation Email","desc"=>"You will receive an email confirmation once the refund is successfully processed."]
                ],
                "note" => "💡 Note: COD (Cash on Delivery) orders are not eligible for cash refunds. Store credit may be offered."
            ]);
            exit;
        }

        preg_match_all('/\b([0-9]+)\b/', $message, $matches);
        $order_ids = $matches[1] ?? [];

        foreach($order_ids as $oid){
            $oid = mysqli_real_escape_string($conn, $oid);
            $r = mysqli_query($conn,
                "SELECT o.id, o.total_amount, o.order_date, o.status, o.user_id,
                        u.name as customer_name, u.email
                 FROM orders o
                 LEFT JOIN users u ON o.user_id = u.id
                 WHERE o.id = '$oid'
                 LIMIT 1"
            );

            if($r && mysqli_num_rows($r) > 0){
                $o = mysqli_fetch_assoc($r);
                $status = ucfirst(strtolower($o['status']));

                $status_desc = [
                    'Pending'    => 'Your order has been received and is being processed.',
                    'Processing' => 'Your order is being packed and will be shipped soon.',
                    'Shipped'    => 'Your order is on the way! Expected delivery in 2-3 days.',
                    'Delivered'  => 'Your order has been delivered successfully.',
                    'Cancelled'  => 'Your order has been cancelled.',
                ];
                $status_info = $status_desc[$status] ?? "Status: $status";

                $order_info = "Order ID: #{$o['id']} | Customer: {$o['customer_name']} | Status: $status | $status_info | Total Amount: Rs.{$o['total_amount']} | Order Date: {$o['order_date']}";

                $ir = mysqli_query($conn,
                    "SELECT oi.quantity, oi.price, p.name as product_name, p.category
                     FROM order_items oi
                     LEFT JOIN products p ON oi.product_id = p.id
                     WHERE oi.order_id = '$oid'"
                );

                if($ir && mysqli_num_rows($ir) > 0){
                    $items_info = "\nItems in this order:\n";
                    while($item = mysqli_fetch_assoc($ir)){
                        $items_info .= "- {$item['product_name']} ({$item['category']}) x{$item['quantity']} @ Rs.{$item['price']}\n";
                    }
                }
                break;
            }
        }

        if(empty($order_info) && isset($_SESSION['user_id'])){
            $uid = mysqli_real_escape_string($conn, $_SESSION['user_id']);
            $r = mysqli_query($conn,
                "SELECT id, total_amount, order_date, status
                 FROM orders
                 WHERE user_id = '$uid'
                 ORDER BY order_date DESC
                 LIMIT 5"
            );
            if($r && mysqli_num_rows($r) > 0){
                $order_info = "Customer recent orders:\n";
                while($row = mysqli_fetch_assoc($r)){
                    $status = ucfirst(strtolower($row['status']));
                    $order_info .= "Order #{$row['id']} | Status: $status | Amount: Rs.{$row['total_amount']} | Date: {$row['order_date']}\n";
                }
            }
        }

        if(!empty($order_info)){
            $prompt = "You are Sajira clothing store friendly order support assistant.\n\nReal order data:\n$order_info\n$items_info\n\nCustomer message: '$message'\n\nRespond naturally and helpfully based on this real data only. Be warm and friendly. Keep it 3-4 lines.\n\nStore Policies:\n- Delivery: 3-5 business days\n- Free delivery above Rs.999\n- Returns within 7 days of delivery\n- Refund processed in 5-7 business days\n- Order can be cancelled within 24 hours of placing";
        } else {
            $prompt = "You are Sajira clothing store friendly order support assistant. Customer says: '$message'\n\nNo order found in database. Respond naturally:\n- No order found with that ID\n- Ask them to double check order number\n- They can login to see their orders\n- Contact support at sajira@email.com\n\nBe warm and friendly. Keep it short.";
        }

        $reply = callGemini($api_key, $prompt);
        if($reply === '__API_FAIL__'){
            $reply = empty($order_info)
                ? "I couldn't find an order with that ID. Please double-check the order number, or login to view your orders. You can also contact us at sajira@email.com for help!"
                : "I found your order details! " . $order_info;
        }

        echo json_encode([
            "type" => "order",
            "message" => $reply,
            "order_found" => !empty($order_info)
        ]);
        exit;
    }

    // ============================================
    // FEATURE 4 — Style Advice
    // ============================================
    if($action == 'style_advice'){
        $occasion = trim($_POST['occasion']);
        $gender = trim($_POST['gender'] ?? 'women');

        $cats = [];
        $r = mysqli_query($conn,"SELECT DISTINCT category FROM products WHERE category IS NOT NULL ORDER BY category");
        while($row = mysqli_fetch_assoc($r)) $cats[] = $row['category'];
        $category_list = implode(', ', $cats);

        $prompt = "You are a professional Indian fashion stylist for Sajira Clothing Store. Customer needs outfit advice for: '$occasion'. Gender preference: $gender.\n\nAvailable categories in our store: $category_list\n\nGive specific outfit recommendations from these categories. Include:\n1. What to wear (top + bottom or full outfit)\n2. Best colors for this occasion\n3. Accessories tip\n4. One quick styling tip\n\nBe specific, fashionable and reference Indian fashion context where relevant. Keep it under 120 words. Use plain text with line breaks only, no markdown symbols.";

        $reply = callGemini($api_key, $prompt);

        if($reply === '__API_FAIL__'){
            $occasion_tips = [
                'wedding'       => "For a wedding, women can wear a silk saree, lehenga choli, or anarkali suit in rich jewel tones like deep red, royal blue, or emerald green. Accessorize with gold jewellery and heels. Men can opt for a sherwani or bandhgala suit.",
                'festival'      => "For festivals, choose a bright kurta or salwar suit with vibrant colors like orange, yellow, or pink. Pair with traditional jewellery and juttis. Men look great in a cotton kurta-pyjama set.",
                'office work'   => "For office, go with a well-fitted kurti with palazzo pants, or a formal shirt with straight-cut trousers. Stick to neutral tones like navy, grey, white, or pastels. Keep accessories minimal.",
                'party'         => "For a party, a stylish western dress or a trendy crop top with high-waist jeans works great. Go bold with colors like hot pink, cobalt blue, or black. Add statement earrings and block heels.",
                'casual outing' => "For a casual outing, pair a printed kurti with denim jeans, or a casual top with palazzos. Go with comfortable flats or sneakers. Light colors and fun prints work best.",
                'college'       => "For college, jeans with a casual shirt or kurta are always a safe bet. Opt for comfortable footwear like sneakers or flats. Go with fresh, vibrant colors like sky blue, white, or coral.",
                'date'          => "For a date, a flowy dress or a stylish kurti with fitted pants creates a perfect look. Choose romantic colors like rose pink, ivory, or coral. Subtle accessories and block heels complete the look.",
                'beach vacation'=> "For a beach vacation, go with light cotton kurtis, maxi dresses, or linen trousers. Bright tropical colors like turquoise, yellow, or white are perfect. Comfortable sandals are a must!",
            ];
            $reply = $occasion_tips[$occasion] ?? "For $occasion, choose comfortable and stylish clothing from our range of kurtis, dresses, and casual wear. Visit our shop to explore all available options!";
        }

        $keywords = explode(' ', strtolower($occasion));
        $products = [];
        foreach($keywords as $kw){
            if(strlen($kw) > 3){
                $kw = mysqli_real_escape_string($conn, $kw);
                $r = mysqli_query($conn,"SELECT id, name, price, image, category FROM products WHERE LOWER(category) LIKE '%$kw%' OR LOWER(name) LIKE '%$kw%' LIMIT 4");
                while($row = mysqli_fetch_assoc($r)){
                    $cat = strtolower(str_replace(' ','_',$row['category']));
                    $row['page_link'] = $cat . '.php';
                    $products[] = $row;
                }
            }
        }

        echo json_encode([
            "type" => "style_advice",
            "message" => $reply,
            "products" => array_slice($products, 0, 6)
        ]);
        exit;
    }

    // ============================================
    // FEATURE 5 — Size Guide (FIXED)
    // ============================================
    if($action == 'size_guide'){
        $category = trim($_POST['category'] ?? 'clothing');
        $measurements = trim($_POST['measurements'] ?? '');

        if(empty($category)) $category = 'clothing';

        // Try Gemini first with a simple plain-text prompt
        $meas_text = !empty($measurements) ? " Customer measurements: $measurements." : "";
        $prompt = "You are a sizing expert for Sajira Indian Clothing Store. Provide a size guide for: $category.$meas_text\n\nInclude:\n1. A size chart with sizes XS to XXL showing measurements in inches and cm\n2. Three steps on how to measure at home\n3. One fit tip for this category\n\nWrite in plain text only. Do not use asterisks, hash symbols, or any markdown. Use simple dashes or spaces for alignment.";

        $reply = callGemini($api_key, $prompt);

        // If API fails or returns error, use built-in chart
        if($reply === '__API_FAIL__' || empty(trim($reply))){
            $reply = getSizeChart($category);
        }

        echo json_encode([
            "type" => "size_guide",
            "message" => $reply,
            "category" => $category
        ]);
        exit;
    }

    // ============================================
    // GENERAL CHAT
    // ============================================
    if($action == 'chat'){
        $message = trim($_POST['message']);
        $sub_action = trim($_POST['sub_action'] ?? '');

        $faqs = [
            'store_hours' => [
                "icon" => "🕐",
                "title" => "Store Hours",
                "answer" => "Sajira Online Store is open <strong>24/7</strong> — you can shop anytime, from anywhere! Our customer support team is available Monday to Saturday, 10 AM to 7 PM."
            ],
            'payment_methods' => [
                "icon" => "💳",
                "title" => "Payment Methods",
                "answer" => "We accept all major payment methods:<br>• 💳 <strong>Credit/Debit Cards</strong> (Visa, Mastercard, RuPay)<br>• 📱 <strong>UPI</strong> (GPay, PhonePe, Paytm)<br>• 🏦 <strong>Net Banking</strong><br>• 💵 <strong>Cash on Delivery (COD)</strong><br>• 🛒 <strong>EMI</strong> options available on cards"
            ],
            'delivery_info' => [
                "icon" => "🚚",
                "title" => "Delivery Information",
                "answer" => "• Standard delivery: <strong>3–5 business days</strong><br>• <strong>FREE delivery</strong> on orders above ₹999<br>• Delivery charges: ₹49 for orders below ₹999<br>• We deliver across India 🇮🇳<br>• You'll receive tracking updates via SMS & email"
            ],
            'return_policy' => [
                "icon" => "↩️",
                "title" => "Return Policy",
                "answer" => "• Returns accepted within <strong>7 days</strong> of delivery<br>• Item must be unused, unwashed, with original tags<br>• Defective or wrong items — free pickup arranged<br>• Refund processed in <strong>5–7 business days</strong><br>• Go to Orders tab for step-by-step return guide"
            ],
            'about_sajira' => [
                "icon" => "🏪",
                "title" => "About Sajira",
                "answer" => "Sajira is a trendy Indian fashion store offering ethnic, casual, western, and fusion clothing for men and women. We have <strong>hundreds of products</strong> across categories like Kurtis, Sarees, Jeans, Dresses, Footwear and more — all at affordable prices starting from ₹799!"
            ],
            'contact_us' => [
                "icon" => "📞",
                "title" => "Contact Us",
                "answer" => "📧 <strong>Email:</strong> sajira@email.com<br>💬 <strong>Chat:</strong> Right here with me!<br>📱 <strong>WhatsApp:</strong> Available on request<br>⏰ <strong>Support Hours:</strong> Mon–Sat, 10 AM – 7 PM<br><br>We usually respond within 2–4 hours on working days."
            ],
        ];

        if(isset($faqs[$sub_action])){
            $faq = $faqs[$sub_action];
            echo json_encode([
                "type" => "faq",
                "icon" => $faq['icon'],
                "title" => $faq['title'],
                "answer" => $faq['answer']
            ]);
            exit;
        }

        $cats = [];
        $r = mysqli_query($conn,"SELECT DISTINCT category FROM products WHERE category IS NOT NULL ORDER BY category");
        while($row = mysqli_fetch_assoc($r)) $cats[] = $row['category'];

        $pr = mysqli_fetch_assoc(mysqli_query($conn,"SELECT MIN(price) as min_p, MAX(price) as max_p, COUNT(*) as total FROM products"));
        $category_list = implode(', ', $cats);
        $min_p = $pr['min_p'] ?? 799;
        $max_p = $pr['max_p'] ?? 4999;
        $total = $pr['total'] ?? 0;

        $prompt = "You are a friendly, knowledgeable shopping assistant for Sajira Clothing Store, a trendy Indian fashion store.\n\nStore facts:\n- Total products: $total items\n- Categories: $category_list\n- Price range: Rs.$min_p to Rs.$max_p\n- Delivery: 3-5 business days\n- Free delivery above Rs.999\n- Returns: 7 days from delivery\n- Refund: 5-7 business days after return\n- Cancel: within 24 hours of placing order\n- Payment: UPI, Cards, Net Banking, COD available\n\nCustomer says: $message\n\nRespond naturally like a real shop assistant. Be warm, enthusiastic and helpful. Keep response to 2-4 lines max.";

        $reply = callGemini($api_key, $prompt);
        if($reply === '__API_FAIL__'){
            $reply = "Welcome to Sajira! We have a wide range of ethnic, casual, western, and fusion clothing starting from Rs.799. How can I help you today?";
        }

        echo json_encode(["type"=>"chat","message"=>$reply]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sajira AI Assistant</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{ margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
body{ background:linear-gradient(135deg,#fff5eb 0%,#ffe8d6 50%,#ffddc1 100%); min-height:100vh; }

.navbar{
    background:#111;
    padding:16px 0;
    text-align:center;
    position:sticky;
    top:0;
    z-index:100;
    box-shadow:0 2px 20px rgba(0,0,0,0.3);
}
.navbar a{
    color:#fff;
    text-decoration:none;
    margin:0 22px;
    font-size:14px;
    font-weight:500;
    letter-spacing:0.5px;
    transition:color 0.3s;
    position:relative;
}
.navbar a::after{
    content:'';
    position:absolute;
    bottom:-3px;
    left:0;
    width:0;
    height:2px;
    background:linear-gradient(90deg,#ff6a00,#ffb347);
    transition:width 0.3s;
}
.navbar a:hover{ color:#ffb347; }
.navbar a:hover::after{ width:100%; }

.page-header{ text-align:center; padding:35px 20px 15px 20px; }
.page-header .badge{
    display:inline-block;
    background:linear-gradient(90deg,#ff6a00,#ffb347);
    color:white;
    font-size:11px;
    font-weight:700;
    letter-spacing:2px;
    padding:4px 16px;
    border-radius:20px;
    margin-bottom:12px;
    text-transform:uppercase;
}
.page-header h2{ font-size:30px; font-weight:800; color:#111; letter-spacing:-0.5px; }
.page-header h2 span{
    background:linear-gradient(90deg,#ff6a00,#ffb347);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}
.page-header p{ color:#777; font-size:13px; margin-top:6px; font-weight:400; }

.feature-tabs{
    width:92%;
    max-width:780px;
    margin:18px auto 0;
    display:flex;
    gap:8px;
    justify-content:center;
    flex-wrap:wrap;
}
.tab-btn{
    padding:9px 18px;
    border:2px solid #ffb347;
    border-radius:30px;
    background:white;
    color:#ff6a00;
    font-size:12px;
    font-weight:600;
    cursor:pointer;
    transition:all 0.25s;
    font-family:'Poppins',sans-serif;
    box-shadow:0 2px 8px rgba(255,106,0,0.1);
}
.tab-btn.active,.tab-btn:hover{
    background:linear-gradient(45deg,#ff6a00,#ffb347);
    color:white;
    border-color:transparent;
    box-shadow:0 4px 15px rgba(255,106,0,0.35);
    transform:translateY(-1px);
}

.chat-container{
    width:92%;
    max-width:780px;
    margin:16px auto 50px;
    background:white;
    border-radius:24px;
    box-shadow:0 20px 60px rgba(255,106,0,0.15), 0 4px 20px rgba(0,0,0,0.08);
    overflow:hidden;
}

.chat-header{
    background:linear-gradient(135deg,#ff6a00 0%,#ff8c00 50%,#ffb347 100%);
    padding:18px 24px;
    display:flex;
    align-items:center;
    gap:14px;
    position:relative;
    overflow:hidden;
}
.chat-header::before{
    content:'';
    position:absolute;
    top:-20px;right:-20px;
    width:100px;height:100px;
    background:rgba(255,255,255,0.08);
    border-radius:50%;
}
.hav{
    width:46px;height:46px;
    background:white;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:22px;
    box-shadow:0 3px 10px rgba(0,0,0,0.15);
    flex-shrink:0;
    position:relative;
    z-index:1;
}
.chat-header .info{ position:relative; z-index:1; }
.chat-header .info h3{ color:white; font-size:16px; font-weight:700; letter-spacing:0.2px; }
.chat-header .info p{ color:rgba(255,255,255,0.88); font-size:11.5px; margin-top:2px; }
.online-dot{
    width:8px;height:8px;
    background:#00ff88;
    border-radius:50%;
    display:inline-block;
    margin-right:5px;
    animation:blink 1.5s infinite;
}
@keyframes blink{ 0%,100%{opacity:1} 50%{opacity:0.3} }
.header-features{ margin-left:auto; display:flex; gap:6px; flex-shrink:0; position:relative; z-index:1; }
.feat-pill{
    background:rgba(255,255,255,0.2);
    border:1px solid rgba(255,255,255,0.3);
    color:white;
    font-size:10px;
    font-weight:600;
    padding:3px 10px;
    border-radius:15px;
    backdrop-filter:blur(4px);
}

.chat-box{
    height:430px;
    overflow-y:auto;
    padding:20px;
    display:flex;
    flex-direction:column;
    gap:14px;
    background:linear-gradient(180deg,#fafafa 0%,#fff8f5 100%);
}
.chat-box::-webkit-scrollbar{ width:4px; }
.chat-box::-webkit-scrollbar-thumb{ background:linear-gradient(#ff6a00,#ffb347); border-radius:10px; }

.message{ display:flex; align-items:flex-end; gap:9px; animation:fadeUp 0.3s ease forwards; }
@keyframes fadeUp{ from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }
.message.bot{ justify-content:flex-start; }
.message.user{ justify-content:flex-end; }
.msg-av{
    width:30px;height:30px;
    border-radius:50%;
    background:linear-gradient(45deg,#ff6a00,#ffb347);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:14px;
    flex-shrink:0;
    box-shadow:0 2px 8px rgba(255,106,0,0.3);
}
.bubble{ max-width:73%; padding:12px 16px; border-radius:18px; font-size:13px; line-height:1.65; }
.message.bot .bubble{
    background:white;
    color:#2d2d2d;
    border-bottom-left-radius:4px;
    box-shadow:0 2px 12px rgba(0,0,0,0.07);
    border:1px solid #f0e8e0;
}
.message.user .bubble{
    background:linear-gradient(135deg,#ff6a00,#ffb347);
    color:white;
    border-bottom-right-radius:4px;
    box-shadow:0 3px 12px rgba(255,106,0,0.3);
}

.product-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:8px; margin-top:10px; }
.pcard{
    background:linear-gradient(135deg,#fff8f2,#fff3e8);
    border-radius:12px;
    padding:8px;
    text-align:center;
    border:1px solid #ffe0c0;
    transition:all 0.25s;
    cursor:pointer;
    text-decoration:none;
    display:block;
}
.pcard:hover{ transform:translateY(-4px); box-shadow:0 8px 20px rgba(255,106,0,0.25); border-color:#ff6a00; }
.pcard img{ width:100%; height:70px; object-fit:contain; border-radius:8px; margin-bottom:5px; }
.pcard .pname{ font-size:9.5px; font-weight:600; color:#333; margin-bottom:2px; line-height:1.3; }
.pcard .pprice{ font-size:11px; color:#ff6a00; font-weight:700; margin-bottom:3px; }
.pcard .plink{ font-size:9px; color:white; font-weight:600; background:linear-gradient(90deg,#ff6a00,#ffb347); padding:2px 8px; border-radius:8px; display:inline-block; }

.skin-badge{ display:inline-block; padding:4px 16px; border-radius:20px; background:linear-gradient(90deg,#ff6a00,#ffb347); color:white; font-size:11.5px; font-weight:700; margin-bottom:8px; }
.color-chips{ display:flex; flex-wrap:wrap; gap:5px; margin:6px 0 10px 0; }
.chip{ padding:3px 11px; border-radius:15px; font-size:10.5px; font-weight:600; color:white; text-shadow:0 1px 3px rgba(0,0,0,0.4); box-shadow:0 1px 4px rgba(0,0,0,0.15); }
.avoid-chip{ padding:3px 11px; border-radius:15px; font-size:10.5px; font-weight:600; background:#ffe8e8; color:#cc0000; border:1px solid #ffb3b3; }
.skin-tip{ font-size:12px; color:#555; font-style:italic; margin-top:6px; padding:8px 12px; background:linear-gradient(90deg,#fff8f0,#fff3e8); border-radius:8px; border-left:3px solid #ffb347; }

.style-card{ background:linear-gradient(135deg,#fff8f0,#fff3e8); border-radius:14px; padding:14px; border:1px solid #ffe0b2; margin-top:8px; white-space:pre-line; font-size:12.5px; line-height:1.7; color:#333; }
.style-title{ font-weight:700; color:#ff6a00; font-size:13px; margin-bottom:8px; display:flex; align-items:center; gap:6px; }

.steps-card{
    background:linear-gradient(135deg,#fff8f0,#fff3e8);
    border-radius:14px;
    padding:14px;
    border:1px solid #ffe0b2;
    margin-top:6px;
}
.steps-title{
    font-weight:700;
    color:#ff6a00;
    font-size:13.5px;
    margin-bottom:12px;
}
.step-item{
    display:flex;
    gap:10px;
    align-items:flex-start;
    margin-bottom:11px;
    padding-bottom:11px;
    border-bottom:1px dashed #ffe0c0;
}
.step-item:last-child{ border-bottom:none; margin-bottom:0; padding-bottom:0; }
.step-num{
    min-width:26px;
    height:26px;
    background:linear-gradient(135deg,#ff6a00,#ffb347);
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:11px;
    font-weight:800;
    flex-shrink:0;
}
.step-icon{ font-size:16px; flex-shrink:0; margin-top:2px; }
.step-content .step-t{ font-size:12px; font-weight:700; color:#333; margin-bottom:2px; }
.step-content .step-d{ font-size:11.5px; color:#666; line-height:1.5; }
.steps-note{
    margin-top:10px;
    padding:8px 12px;
    background:rgba(255,106,0,0.08);
    border-radius:8px;
    font-size:11.5px;
    color:#b35000;
    border-left:3px solid #ffb347;
}

.faq-card{
    background:linear-gradient(135deg,#fff8f0,#fff3e8);
    border-radius:14px;
    padding:14px 16px;
    border:1px solid #ffe0b2;
    margin-top:4px;
}
.faq-title{
    font-weight:700;
    color:#ff6a00;
    font-size:13px;
    margin-bottom:8px;
}
.faq-body{ font-size:12.5px; line-height:1.9; color:#333; }

.typing{ display:none; align-items:flex-end; gap:9px; }
.typing .msg-av{ width:30px;height:30px; border-radius:50%; background:linear-gradient(45deg,#ff6a00,#ffb347); display:flex; justify-content:center; align-items:center; font-size:14px; box-shadow:0 2px 8px rgba(255,106,0,0.3); }
.typing-bubble{ background:white; padding:12px 16px; border-radius:18px; border-bottom-left-radius:4px; box-shadow:0 2px 8px rgba(0,0,0,0.07); display:flex; gap:5px; align-items:center; border:1px solid #f0e8e0; }
.typing-bubble span{ width:7px;height:7px; background:#ffb347; border-radius:50%; animation:ta 1s infinite; }
.typing-bubble span:nth-child(2){ animation-delay:0.2s; }
.typing-bubble span:nth-child(3){ animation-delay:0.4s; }
@keyframes ta{ 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }

.quick-replies{ padding:10px 18px; display:flex; flex-wrap:wrap; gap:7px; border-top:1px solid #f5ece4; background:#fffaf6; }
.qbtn{
    padding:6px 13px;
    background:white;
    border:1.5px solid #ffb347;
    border-radius:20px;
    font-size:11.5px;
    color:#ff6a00;
    cursor:pointer;
    transition:all 0.2s;
    font-family:'Poppins',sans-serif;
    font-weight:500;
    box-shadow:0 1px 4px rgba(255,106,0,0.1);
}
.qbtn:hover{ background:linear-gradient(45deg,#ff6a00,#ffb347); color:white; border-color:transparent; transform:translateY(-1px); box-shadow:0 3px 10px rgba(255,106,0,0.3); }

.input-area{ padding:14px 18px; display:flex; gap:9px; border-top:1px solid #f5ece4; background:white; align-items:center; }
.input-area input{ flex:1; padding:11px 18px; border:2px solid #f0e8e0; border-radius:30px; font-size:13px; font-family:'Poppins',sans-serif; outline:none; transition:all 0.3s; background:#fafafa; color:#333; }
.input-area input:focus{ border-color:#ffb347; background:white; box-shadow:0 0 0 3px rgba(255,179,71,0.15); }
.input-area input::placeholder{ color:#bbb; }
.send-btn{ width:44px;height:44px; background:linear-gradient(135deg,#ff6a00,#ffb347); border:none; border-radius:50%; cursor:pointer; display:flex; justify-content:center; align-items:center; transition:all 0.25s; flex-shrink:0; box-shadow:0 3px 12px rgba(255,106,0,0.35); }
.send-btn:hover{ transform:scale(1.08); box-shadow:0 5px 18px rgba(255,106,0,0.5); }
.send-btn svg{ width:17px;height:17px;fill:white; }

.modal-overlay{ display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:999; justify-content:center; align-items:center; backdrop-filter:blur(4px); }
.modal-overlay.show{ display:flex; }
.modal{ background:white; border-radius:20px; padding:28px; width:92%; max-width:420px; box-shadow:0 20px 60px rgba(0,0,0,0.2); animation:modalIn 0.3s ease; }
@keyframes modalIn{ from{opacity:0;transform:scale(0.9)} to{opacity:1;transform:scale(1)} }
.modal h3{ font-size:18px; font-weight:700; color:#111; margin-bottom:6px; }
.modal p{ font-size:12px; color:#888; margin-bottom:18px; }
.modal label{ font-size:12px; font-weight:600; color:#444; display:block; margin-bottom:6px; }
.modal select, .modal input[type=text]{ width:100%; padding:10px 14px; border:2px solid #f0e8e0; border-radius:12px; font-size:13px; font-family:'Poppins',sans-serif; outline:none; margin-bottom:14px; transition:border-color 0.3s; }
.modal select:focus, .modal input[type=text]:focus{ border-color:#ffb347; }
.modal-btns{ display:flex; gap:10px; margin-top:5px; }
.modal-btn{ flex:1; padding:11px; border-radius:12px; font-size:13px; font-weight:600; cursor:pointer; transition:all 0.2s; border:none; font-family:'Poppins',sans-serif; }
.modal-btn.primary{ background:linear-gradient(45deg,#ff6a00,#ffb347); color:white; box-shadow:0 3px 12px rgba(255,106,0,0.3); }
.modal-btn.primary:hover{ transform:translateY(-1px); box-shadow:0 5px 16px rgba(255,106,0,0.4); }
.modal-btn.secondary{ background:#f5f5f5; color:#666; }
.modal-btn.secondary:hover{ background:#eee; }

.footer{ background:#111; color:#888; text-align:center; padding:14px; font-size:12px; letter-spacing:0.3px; }
.footer span{ color:#ffb347; font-weight:600; }

@media(max-width:600px){
    .product-grid{ grid-template-columns:repeat(2,1fr); }
    .feature-tabs{ gap:6px; }
    .tab-btn{ font-size:11px; padding:7px 12px; }
    .chat-header .header-features{ display:none; }
    .page-header h2{ font-size:24px; }
}
</style>
</head>
<body>

<div class="navbar">
    <a href="home.php">Home</a>
    <a href="shop.php">Shop</a>
    <a href="cart.php">&#128722; Cart (<?php echo $count; ?>)</a>
</div>

<div class="page-header">
    <div class="badge">&#10024; AI Powered</div>
    <h2>Sajira <span>AI Assistant</span></h2>
    <p>Your smart fashion guide — search, style advice, orders &amp; more!</p>
</div>

<div class="feature-tabs">
    <button class="tab-btn active" onclick="switchTab('chat')" id="tab-chat">&#128172; Chat</button>
    <button class="tab-btn" onclick="switchTab('search')" id="tab-search">&#128269; Find Products</button>
    <button class="tab-btn" onclick="switchTab('skin')" id="tab-skin">&#127912; Skin Tone</button>
    <button class="tab-btn" onclick="switchTab('style')" id="tab-style">&#128247; Style Advice</button>
    <button class="tab-btn" onclick="switchTab('size')" id="tab-size">&#128207; Size Guide</button>
    <button class="tab-btn" onclick="switchTab('order')" id="tab-order">&#128230; Orders</button>
</div>

<div class="chat-container">
    <div class="chat-header">
        <div class="hav" id="headerEmoji">🛍️</div>
        <div class="info">
            <h3 id="headerTitle">Sajira Shopping Assistant</h3>
            <p><span class="online-dot"></span><span id="headerSub">Online — Here to help you shop!</span></p>
        </div>
        <div class="header-features">
            <span class="feat-pill">AI Powered</span>
            <span class="feat-pill">Always Online</span>
        </div>
    </div>

    <div class="chat-box" id="chatBox">
        <div class="message bot">
            <div class="msg-av">🤖</div>
            <div class="bubble">
                👋 Hi! Welcome to <strong>Sajira</strong> — your fashion destination!<br><br>
                I can help you with:<br>
                🔍 <strong>Find Products</strong> — Search any style or category<br>
                🎨 <strong>Skin Tone Advice</strong> — Best colors for your skin<br>
                👗 <strong>Style Advice</strong> — Outfit ideas for any occasion<br>
                📏 <strong>Size Guide</strong> — Find your perfect fit<br>
                📦 <strong>Order Help</strong> — Track &amp; manage orders<br><br>
                What can I help you with today? ✨
            </div>
        </div>
        <div class="typing" id="typing">
            <div class="msg-av">🤖</div>
            <div class="typing-bubble"><span></span><span></span><span></span></div>
        </div>
    </div>

    <div class="quick-replies" id="quickReplies">
        <button class="qbtn" onclick="faqChat('About Sajira Store','about_sajira')">🏪 About Store</button>
        <button class="qbtn" onclick="faqChat('Delivery Information','delivery_info')">🚚 Delivery</button>
        <button class="qbtn" onclick="faqChat('Payment Methods','payment_methods')">💳 Payments</button>
        <button class="qbtn" onclick="faqChat('Return Policy','return_policy')">↩️ Returns</button>
        <button class="qbtn" onclick="faqChat('Contact Us','contact_us')">📞 Contact</button>
        <button class="qbtn" onclick="faqChat('Store Hours','store_hours')">🕐 Store Hours</button>
    </div>

    <div class="input-area">
        <input type="text" id="userInput"
            placeholder="Ask me anything about Sajira..."
            onkeypress="handleKey(event)">
        <button class="send-btn" onclick="handleSend()">
            <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        </button>
    </div>
</div>

<!-- Style Modal -->
<div class="modal-overlay" id="styleModal">
    <div class="modal">
        <h3>👗 Style Advice</h3>
        <p>Tell us the occasion and we'll suggest the perfect outfit!</p>
        <label>Occasion / Event</label>
        <select id="occasionSelect">
            <option value="wedding">💍 Wedding / Shaadi</option>
            <option value="casual outing">☀️ Casual Outing</option>
            <option value="office work">💼 Office / Work</option>
            <option value="festival">🎊 Festival / Pooja</option>
            <option value="party">🎉 Party / Night Out</option>
            <option value="date">💕 Date / Dinner</option>
            <option value="college">🎓 College / Campus</option>
            <option value="beach vacation">🏖️ Beach / Vacation</option>
        </select>
        <label>Preference</label>
        <select id="genderSelect">
            <option value="women">👩 Women</option>
            <option value="men">👨 Men</option>
            <option value="unisex">🧑 Unisex</option>
        </select>
        <div class="modal-btns">
            <button class="modal-btn secondary" onclick="closeModal('styleModal')">Cancel</button>
            <button class="modal-btn primary" onclick="submitStyleAdvice()">✨ Get Advice</button>
        </div>
    </div>
</div>

<!-- Size Modal -->
<div class="modal-overlay" id="sizeModal">
    <div class="modal">
        <h3>📏 Size Guide</h3>
        <p>Get accurate size recommendations for any category.</p>
        <label>Clothing Category</label>
        <select id="sizeCategory">
            <option value="kurti">Kurti / Kurta</option>
            <option value="saree">Saree / Blouse</option>
            <option value="jeans">Jeans / Denim</option>
            <option value="dress">Dress / Top</option>
            <option value="lehenga">Lehenga / Suit</option>
            <option value="shirt">Shirt</option>
            <option value="footwear">Footwear / Shoes</option>
        </select>
        <label>Your Measurements (optional)</label>
        <input type="text" id="sizeMeasurements" placeholder="e.g. Bust 36, Waist 30, Hip 38">
        <div class="modal-btns">
            <button class="modal-btn secondary" onclick="closeModal('sizeModal')">Cancel</button>
            <button class="modal-btn primary" onclick="submitSizeGuide()">📏 Get Guide</button>
        </div>
    </div>
</div>

<div class="footer">© 2026 <span>Sajira Clothing Store</span> · Powered by AI</div>

<script>
let currentTab = 'chat';

const colorMap = {
    'black':'#222','white':'#e0e0e0','red':'#e74c3c','blue':'#3498db',
    'green':'#27ae60','yellow':'#f1c40f','pink':'#e91e8c','purple':'#9b59b6',
    'orange':'#e67e22','brown':'#795548','grey':'#95a5a6','gray':'#95a5a6',
    'beige':'#d4b483','maroon':'#800000','navy':'#001f5b','coral':'#ff6b6b',
    'teal':'#009688','gold':'#ffd700','cream':'#f5f5dc','peach':'#ffcba4',
    'lavender':'#967bb6','olive':'#808000','mint':'#98ff98','rose':'#ff007f',
    'pastel pink':'#ffb3c6','sky blue':'#87ceeb','mint green':'#98ff98',
    'soft yellow':'#fffff0','baby blue':'#89cff0','light purple':'#d8b4fe',
    'mustard yellow':'#ffdb58','royal blue':'#4169e1','rust':'#b7410e',
    'olive green':'#6b8e23','deep red':'#8b0000','emerald green':'#50c878',
    'cobalt blue':'#0047ab','burnt orange':'#cc5500','magenta':'#ff00ff',
    'golden yellow':'#ffd700','hot pink':'#ff69b4','electric blue':'#7df9ff',
    'lime green':'#32cd32','fuchsia':'#ff00ff','bright yellow':'#ffff00',
    'bright red':'#ff0000','bright orange':'#ff4500'
};

function switchTab(tab){
    currentTab = tab;
    document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
    document.getElementById('tab-'+tab).classList.add('active');

    const h = {
        chat:   {e:'🛍️', t:'Sajira Assistant',    s:'Online — Ask me anything!'},
        search: {e:'🔍', t:'Find Products',        s:'Search from our full collection'},
        skin:   {e:'🎨', t:'Skin Tone Advisor',    s:'Discover colors that suit you'},
        style:  {e:'👗', t:'Style Advisor',        s:'Outfit ideas for every occasion'},
        size:   {e:'📏', t:'Size Guide',           s:'Find your perfect fit'},
        order:  {e:'📦', t:'Order Support',        s:'Track and manage your orders'}
    };
    document.getElementById('headerEmoji').textContent = h[tab].e;
    document.getElementById('headerTitle').textContent = h[tab].t;
    document.getElementById('headerSub').textContent   = h[tab].s;

    const qr  = document.getElementById('quickReplies');
    const inp = document.getElementById('userInput');

    if(tab === 'chat'){
        qr.innerHTML = `
            <button class="qbtn" onclick="faqChat('About Sajira Store','about_sajira')">🏪 About Store</button>
            <button class="qbtn" onclick="faqChat('Delivery Information','delivery_info')">🚚 Delivery</button>
            <button class="qbtn" onclick="faqChat('Payment Methods','payment_methods')">💳 Payments</button>
            <button class="qbtn" onclick="faqChat('Return Policy','return_policy')">↩️ Returns</button>
            <button class="qbtn" onclick="faqChat('Contact Us','contact_us')">📞 Contact</button>
            <button class="qbtn" onclick="faqChat('Store Hours','store_hours')">🕐 Store Hours</button>
        `;
        inp.placeholder = 'Ask about the store, policies, delivery...';
    }
    else if(tab === 'search'){
        qr.innerHTML = `
            <button class="qbtn" onclick="searchProducts('ethnic')">🎊 Ethnic</button>
            <button class="qbtn" onclick="searchProducts('casual')">👕 Casual</button>
            <button class="qbtn" onclick="searchProducts('formal')">👔 Formal</button>
            <button class="qbtn" onclick="searchProducts('western')">🌟 Western</button>
            <button class="qbtn" onclick="searchProducts('partywear')">🎉 Party Wear</button>
            <button class="qbtn" onclick="searchProducts('denim')">👖 Denim</button>
            <button class="qbtn" onclick="searchProducts('footwear')">👟 Footwear</button>
        `;
        inp.placeholder = 'Search e.g. "blue kurti", "casual shirt", "ethnic wear"...';
    }
    else if(tab === 'skin'){
        qr.innerHTML = `
            <button class="qbtn" onclick="skinTone('fair')">🤍 Fair</button>
            <button class="qbtn" onclick="skinTone('wheatish')">🌾 Wheatish</button>
            <button class="qbtn" onclick="skinTone('medium')">🌗 Medium</button>
            <button class="qbtn" onclick="skinTone('dusky')">🌘 Dusky</button>
            <button class="qbtn" onclick="skinTone('dark')">🌙 Dark</button>
        `;
        inp.placeholder = 'Type your skin tone: fair, wheatish, medium, dusky, dark...';
    }
    else if(tab === 'style'){
        qr.innerHTML = `
            <button class="qbtn" onclick="openStyleModal('wedding','women')">💍 Wedding</button>
            <button class="qbtn" onclick="openStyleModal('festival','women')">🎊 Festival</button>
            <button class="qbtn" onclick="openStyleModal('office work','women')">💼 Office</button>
            <button class="qbtn" onclick="openStyleModal('party','women')">🎉 Party</button>
            <button class="qbtn" onclick="openStyleModal('casual outing','men')">👨 Men Casual</button>
            <button class="qbtn" onclick="openStyleModal('college','unisex')">🎓 College</button>
        `;
        inp.placeholder = 'Describe occasion e.g. "wedding outfit for women"...';
        document.getElementById('styleModal').classList.add('show');
    }
    else if(tab === 'size'){
        qr.innerHTML = `
            <button class="qbtn" onclick="openSizeModal('kurti')">👗 Kurti</button>
            <button class="qbtn" onclick="openSizeModal('jeans')">👖 Jeans</button>
            <button class="qbtn" onclick="openSizeModal('saree')">🪭 Saree</button>
            <button class="qbtn" onclick="openSizeModal('footwear')">👟 Footwear</button>
            <button class="qbtn" onclick="openSizeModal('shirt')">👔 Shirt</button>
            <button class="qbtn" onclick="openSizeModal('dress')">💃 Dress</button>
        `;
        inp.placeholder = 'Ask e.g. "size guide for kurtis" or "I am 34 bust"...';
        document.getElementById('sizeModal').classList.add('show');
    }
    else if(tab === 'order'){
        qr.innerHTML = `
            <button class="qbtn" onclick="orderSteps('View My Orders','my_orders_step1')">📋 My Orders</button>
            <button class="qbtn" onclick="orderSteps('Track My Order','track_order_step1')">📍 Track Order</button>
            <button class="qbtn" onclick="orderSteps('Return a Product','return_step1')">↩️ Return Item</button>
            <button class="qbtn" onclick="orderSteps('Cancel My Order','cancel_step1')">❌ Cancel Order</button>
            <button class="qbtn" onclick="orderSteps('Get a Refund','refund_step1')">💰 Refund</button>
        `;
        inp.placeholder = 'Type order ID e.g. "order 12" to check status...';
    }
}

function handleKey(e){ if(e.key==='Enter') handleSend(); }

function handleSend(){
    let inp = document.getElementById('userInput');
    let msg = inp.value.trim();
    if(!msg) return;
    if(currentTab === 'search')       searchProducts(msg);
    else if(currentTab === 'order')   orderHelp(msg);
    else if(currentTab === 'skin')    skinTone(msg);
    else if(currentTab === 'style')   handleStyleText(msg);
    else if(currentTab === 'size')    handleSizeText(msg);
    else                              generalChat(msg);
    inp.value = '';
}

function post(body){
    return fetch('chatbot.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body: body
    }).then(r => r.json());
}
function enc(s){ return encodeURIComponent(s); }

function faqChat(label, sub_action){
    addMsg(label, 'user');
    showTyping();
    post('action=chat&message='+enc(label)+'&sub_action='+enc(sub_action))
    .then(d=>{
        hideTyping();
        if(d.type === 'faq'){
            addBotHTML(`<div class="faq-card"><div class="faq-title">${d.icon} ${d.title}</div><div class="faq-body">${d.answer}</div></div>`);
        } else {
            addMsg(d.message,'bot');
        }
    })
    .catch(()=>{ hideTyping(); addMsg('Something went wrong. Please try again!','bot'); });
}

function searchProducts(query){
    addMsg(query,'user');
    showTyping();
    post('action=search_products&query='+enc(query))
    .then(d=>{
        hideTyping();
        let html = d.message + '<br>';
        if(d.products && d.products.length > 0){
            html += '<div class="product-grid">';
            d.products.forEach(p=>{
                let link = p.page_link || 'shop.php';
                html += `<a class="pcard" href="${link}"><img src="images/${p.image}" onerror="this.src='images/placeholder.jpg'" alt="${p.name}"><div class="pname">${p.name}</div><div class="pprice">&#8377;${p.price}</div><div class="plink">View &rarr;</div></a>`;
            });
            html += '</div>';
        }
        addBotHTML(html);
    })
    .catch(()=>{ hideTyping(); addMsg('Something went wrong. Please try again!','bot'); });
}

function skinTone(type){
    addMsg('My skin tone is ' + type,'user');
    showTyping();
    post('action=skin_tone&skin_type='+enc(type))
    .then(d=>{
        hideTyping();
        let html = `<div class="skin-badge">🎨 ${d.label} Skin Tone</div><br>`;
        html += `<strong>✅ Best Colors for You:</strong><div class="color-chips">`;
        d.best_colors.forEach(c=>{
            let bg = colorMap[c.toLowerCase()] || '#ffb347';
            html += `<span class="chip" style="background:${bg}">${c}</span>`;
        });
        html += `</div><strong>❌ Colors to Avoid:</strong><div class="color-chips">`;
        d.avoid_colors.forEach(c=>{ html += `<span class="avoid-chip">🚫 ${c}</span>`; });
        html += `</div><div class="skin-tip">💡 ${d.tip}</div>`;
        if(d.products && d.products.length > 0){
            html += `<br><strong>🛍️ Matching Products:</strong><div class="product-grid">`;
            d.products.forEach(p=>{
                let link = p.page_link || 'shop.php';
                html += `<a class="pcard" href="${link}"><img src="images/${p.image}" onerror="this.src='images/placeholder.jpg'" alt="${p.name}"><div class="pname">${p.name}</div><div class="pprice">&#8377;${p.price}</div><div class="plink">View &rarr;</div></a>`;
            });
            html += '</div>';
        }
        addBotHTML(html);
    })
    .catch(()=>{ hideTyping(); addMsg('Something went wrong. Please try again!','bot'); });
}

function orderSteps(label, sub_action){
    addMsg(label, 'user');
    showTyping();
    post('action=order_help&message='+enc(label)+'&sub_action='+enc(sub_action))
    .then(d=>{
        hideTyping();
        if(d.type === 'steps'){
            let html = `<div class="steps-card"><div class="steps-title">${d.title}</div>`;
            d.steps.forEach(s=>{
                html += `<div class="step-item"><div class="step-num">${s.num}</div><div class="step-icon">${s.icon}</div><div class="step-content"><div class="step-t">${s.title}</div><div class="step-d">${s.desc}</div></div></div>`;
            });
            if(d.note) html += `<div class="steps-note">${d.note}</div>`;
            html += `</div>`;
            addBotHTML(html);
        } else {
            addMsg(d.message,'bot');
        }
    })
    .catch(()=>{ hideTyping(); addMsg('Something went wrong. Please try again!','bot'); });
}

function orderHelp(msg){
    addMsg(msg,'user');
    showTyping();
    post('action=order_help&message='+enc(msg))
    .then(d=>{ hideTyping(); addMsg(d.message,'bot'); })
    .catch(()=>{ hideTyping(); addMsg('Something went wrong. Please try again!','bot'); });
}

function openStyleModal(occasion, gender){
    if(occasion){
        document.getElementById('occasionSelect').value = occasion;
        document.getElementById('genderSelect').value = gender;
    }
    document.getElementById('styleModal').classList.add('show');
}

function submitStyleAdvice(){
    let occasion = document.getElementById('occasionSelect').value;
    let gender   = document.getElementById('genderSelect').value;
    closeModal('styleModal');
    const labels = {'wedding':'Wedding','casual outing':'Casual Outing','office work':'Office','festival':'Festival','party':'Party','date':'Date','college':'College','beach vacation':'Beach Vacation'};
    let display = labels[occasion] || occasion;
    addMsg(`Get outfit advice for ${display} (${gender})`, 'user');
    showTyping();
    post('action=style_advice&occasion='+enc(occasion)+'&gender='+enc(gender))
    .then(d=>{
        hideTyping();
        let html = `<div class="style-title">✨ Outfit Advice: ${display}</div><div class="style-card">${d.message.replace(/\n/g,'<br>')}</div>`;
        if(d.products && d.products.length > 0){
            html += `<br><strong>🛍️ Suggested Products:</strong><div class="product-grid">`;
            d.products.forEach(p=>{
                let link = p.page_link || 'shop.php';
                html += `<a class="pcard" href="${link}"><img src="images/${p.image}" onerror="this.src='images/placeholder.jpg'" alt="${p.name}"><div class="pname">${p.name}</div><div class="pprice">&#8377;${p.price}</div><div class="plink">View &rarr;</div></a>`;
            });
            html += '</div>';
        }
        addBotHTML(html);
    })
    .catch(()=>{ hideTyping(); addMsg('Something went wrong. Please try again!','bot'); });
}

function handleStyleText(msg){
    addMsg(msg,'user');
    showTyping();
    post('action=style_advice&occasion='+enc(msg)+'&gender=women')
    .then(d=>{
        hideTyping();
        let html = `<div class="style-title">✨ Style Advice</div><div class="style-card">${d.message.replace(/\n/g,'<br>')}</div>`;
        if(d.products && d.products.length > 0){
            html += '<br><div class="product-grid">';
            d.products.forEach(p=>{
                let link = p.page_link || 'shop.php';
                html += `<a class="pcard" href="${link}"><img src="images/${p.image}" onerror="this.src='images/placeholder.jpg'"><div class="pname">${p.name}</div><div class="pprice">&#8377;${p.price}</div><div class="plink">View &rarr;</div></a>`;
            });
            html += '</div>';
        }
        addBotHTML(html);
    })
    .catch(()=>{ hideTyping(); addMsg('Something went wrong. Please try again!','bot'); });
}

function openSizeModal(category){
    if(category) document.getElementById('sizeCategory').value = category;
    document.getElementById('sizeModal').classList.add('show');
}

function submitSizeGuide(){
    let cat  = document.getElementById('sizeCategory').value;
    let meas = document.getElementById('sizeMeasurements').value.trim();
    closeModal('sizeModal');
    document.getElementById('sizeMeasurements').value = '';
    addMsg(`Size guide for ${cat}${meas ? ' — measurements: '+meas : ''}`, 'user');
    showTyping();
    post('action=size_guide&category='+enc(cat)+'&measurements='+enc(meas))
    .then(d=>{
        hideTyping();
        let html = `<div class="style-title">📏 Size Guide: ${d.category || cat}</div><div class="style-card">${d.message.replace(/\n/g,'<br>')}</div>`;
        addBotHTML(html);
    })
    .catch(()=>{ hideTyping(); addMsg('Something went wrong. Please try again!','bot'); });
}

function handleSizeText(msg){
    addMsg(msg,'user');
    showTyping();
    let cat = 'clothing';
    if(/kurti|kurta/i.test(msg))             cat = 'kurti';
    else if(/jean|denim/i.test(msg))         cat = 'jeans';
    else if(/saree|blouse/i.test(msg))       cat = 'saree';
    else if(/shoe|footwear|sandal/i.test(msg)) cat = 'footwear';
    else if(/shirt/i.test(msg))              cat = 'shirt';
    else if(/dress|top/i.test(msg))          cat = 'dress';
    else if(/lehenga|suit/i.test(msg))       cat = 'lehenga';
    post('action=size_guide&category='+enc(cat)+'&measurements='+enc(msg))
    .then(d=>{
        hideTyping();
        let html = `<div class="style-title">📏 Size Guide</div><div class="style-card">${d.message.replace(/\n/g,'<br>')}</div>`;
        addBotHTML(html);
    })
    .catch(()=>{ hideTyping(); addMsg('Something went wrong. Please try again!','bot'); });
}

function generalChat(msg){
    addMsg(msg,'user');
    showTyping();
    post('action=chat&message='+enc(msg))
    .then(d=>{
        hideTyping();
        if(d.type === 'faq'){
            addBotHTML(`<div class="faq-card"><div class="faq-title">${d.icon} ${d.title}</div><div class="faq-body">${d.answer}</div></div>`);
        } else {
            addMsg(d.message,'bot');
        }
    })
    .catch(()=>{ hideTyping(); addMsg('Something went wrong. Please try again!','bot'); });
}

function closeModal(id){ document.getElementById(id).classList.remove('show'); }
document.querySelectorAll('.modal-overlay').forEach(overlay=>{
    overlay.addEventListener('click', function(e){ if(e.target===this) this.classList.remove('show'); });
});

function addMsg(text, sender){
    let box=document.getElementById('chatBox'), typing=document.getElementById('typing');
    let div=document.createElement('div');
    div.className='message '+sender;
    div.innerHTML = sender==='bot'
        ? `<div class="msg-av">🤖</div><div class="bubble">${text}</div>`
        : `<div class="bubble">${text}</div>`;
    box.insertBefore(div, typing);
    box.scrollTop=box.scrollHeight;
}
function addBotHTML(html){
    let box=document.getElementById('chatBox'), typing=document.getElementById('typing');
    let div=document.createElement('div');
    div.className='message bot';
    div.innerHTML=`<div class="msg-av">🤖</div><div class="bubble">${html}</div>`;
    box.insertBefore(div, typing);
    box.scrollTop=box.scrollHeight;
}
function showTyping(){ document.getElementById('typing').style.display='flex'; document.getElementById('chatBox').scrollTop=document.getElementById('chatBox').scrollHeight; }
function hideTyping(){ document.getElementById('typing').style.display='none'; }
</script>
</body>
</html>