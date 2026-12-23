<?php
/**
 * MithraAds.com - India Hierarchical Locations Seed Data
 * Country -> States (28 States + 8 UTs) -> Districts -> Cities -> Localities
 */

function getAllIndianStatesAndUTs(): array {
    return [
        ['code' => 'AN', 'name' => 'Andaman and Nicobar Islands'],
        ['code' => 'AP', 'name' => 'Andhra Pradesh'],
        ['code' => 'AR', 'name' => 'Arunachal Pradesh'],
        ['code' => 'AS', 'name' => 'Assam'],
        ['code' => 'BR', 'name' => 'Bihar'],
        ['code' => 'CH', 'name' => 'Chandigarh'],
        ['code' => 'CG', 'name' => 'Chhattisgarh'],
        ['code' => 'DN', 'name' => 'Dadra and Nagar Haveli and Daman and Diu'],
        ['code' => 'DL', 'name' => 'Delhi'],
        ['code' => 'GA', 'name' => 'Goa'],
        ['code' => 'GJ', 'name' => 'Gujarat'],
        ['code' => 'HR', 'name' => 'Haryana'],
        ['code' => 'HP', 'name' => 'Himachal Pradesh'],
        ['code' => 'JK', 'name' => 'Jammu and Kashmir'],
        ['code' => 'JH', 'name' => 'Jharkhand'],
        ['code' => 'KA', 'name' => 'Karnataka'],
        ['code' => 'KL', 'name' => 'Kerala'],
        ['code' => 'LA', 'name' => 'Ladakh'],
        ['code' => 'LD', 'name' => 'Lakshadweep'],
        ['code' => 'MP', 'name' => 'Madhya Pradesh'],
        ['code' => 'MH', 'name' => 'Maharashtra'],
        ['code' => 'MN', 'name' => 'Manipur'],
        ['code' => 'ML', 'name' => 'Meghalaya'],
        ['code' => 'MZ', 'name' => 'Mizoram'],
        ['code' => 'NL', 'name' => 'Nagaland'],
        ['code' => 'OD', 'name' => 'Odisha'],
        ['code' => 'PY', 'name' => 'Puducherry'],
        ['code' => 'PB', 'name' => 'Punjab'],
        ['code' => 'RJ', 'name' => 'Rajasthan'],
        ['code' => 'SK', 'name' => 'Sikkim'],
        ['code' => 'TN', 'name' => 'Tamil Nadu'],
        ['code' => 'TS', 'name' => 'Telangana'],
        ['code' => 'TR', 'name' => 'Tripura'],
        ['code' => 'UP', 'name' => 'Uttar Pradesh'],
        ['code' => 'UK', 'name' => 'Uttarakhand'],
        ['code' => 'WB', 'name' => 'West Bengal'],
    ];
}

function getDefaultDistrictsByStateCode(): array {
    return [
        'TN' => [
            'Tenkasi', 'Tirunelveli', 'Thoothukudi', 'Kanniyakumari', 'Virudhunagar',
            'Madurai', 'Chennai', 'Coimbatore', 'Salem', 'Tiruchirappalli',
            'Chengalpattu', 'Tiruvallur', 'Kancheepuram', 'Vellore', 'Ranipet',
            'Tirupattur', 'Tiruvannamalai', 'Villupuram', 'Kallakurichi', 'Cuddalore',
            'Ariyalur', 'Perambalur', 'Thanjavur', 'Tiruvarur', 'Nagapattinam',
            'Mayiladuthurai', 'Pudukkottai', 'Sivaganga', 'Ramanathapuram', 'Theni',
            'Dindigul', 'Karur', 'Namakkal', 'Erode', 'Tiruppur', 'Nilgiris',
            'Dharmapuri', 'Krishnagiri'
        ],
        'KL' => ['Thiruvananthapuram', 'Kollam', 'Kochi / Ernakulam', 'Kozhikode', 'Thrissur', 'Palakkad'],
        'KA' => ['Bengaluru Urban', 'Mysuru', 'Mangaluru', 'Hubballi-Dharwad', 'Belagavi'],
        'MH' => ['Mumbai City', 'Mumbai Suburban', 'Pune', 'Nagpur', 'Nashik', 'Thane'],
        'DL' => ['Central Delhi', 'New Delhi', 'South Delhi', 'North Delhi', 'East Delhi', 'West Delhi'],
        'TS' => ['Hyderabad', 'Rangareddy', 'Warangal', 'Nizamabad'],
        'AP' => ['Visakhapatnam', 'Vijayawada / NTR', 'Guntur', 'Tirupati'],
        'GJ' => ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot'],
        'RJ' => ['Jaipur', 'Udaipur', 'Jodhpur', 'Kota'],
        'UP' => ['Lucknow', 'Noida / Gautam Buddha Nagar', 'Ghaziabad', 'Varanasi', 'Kanpur Nagar'],
        'WB' => ['Kolkata', 'Howrah', 'Siliguri / Darjeeling'],
        'PB' => ['Ludhiana', 'Amritsar', 'Chandigarh / Mohali', 'Jalandhar'],
        'HR' => ['Gurugram', 'Faridabad', 'Panipat'],
        'MP' => ['Indore', 'Bhopal', 'Gwalior'],
        'BR' => ['Patna', 'Gaya', 'Muzaffarpur'],
        'OR' => ['Khordha / Bhubaneswar', 'Cuttack'],
        'GA' => ['North Goa', 'South Goa'],
        'PY' => ['Puducherry', 'Karaikal'],
    ];
}

function getDefaultCitiesAndLocalities(): array {
    return [
        'Tenkasi' => [
            'Tenkasi' => [
                ['name' => 'New Bus Stand', 'postal_code' => '627811'],
                ['name' => 'Courtallam Junction', 'postal_code' => '627811'],
                ['name' => 'Main Bazaar', 'postal_code' => '627811'],
                ['name' => 'Railway Station Road', 'postal_code' => '627811'],
                ['name' => 'Mathalamparai', 'postal_code' => '627814'],
                ['name' => 'Ilanji', 'postal_code' => '627805'],
                ['name' => 'NGO Colony', 'postal_code' => '627811'],
            ],
            'Courtallam' => [
                ['name' => 'Main Falls Road', 'postal_code' => '627802'],
                ['name' => 'Five Falls Road', 'postal_code' => '627802'],
                ['name' => 'Old Courtallam', 'postal_code' => '627814'],
            ],
            'Surandai' => [
                ['name' => 'Surandai Main Road', 'postal_code' => '627859'],
                ['name' => 'Bus Stand Area', 'postal_code' => '627859'],
            ],
            'Shenkottai' => [
                ['name' => 'Border Road', 'postal_code' => '627809'],
                ['name' => 'Puliyarai Road', 'postal_code' => '627809'],
            ],
            'Pavoorchatram' => [
                ['name' => 'Market Junction', 'postal_code' => '627808'],
            ],
            'Kadayanallur' => [
                ['name' => 'Highway Junction', 'postal_code' => '627751'],
            ],
            'Sankarankovil' => [
                ['name' => 'Sankarankovil Bazaar', 'postal_code' => '627756'],
            ],
            'Alangulam' => [
                ['name' => 'Alangulam Main Road', 'postal_code' => '627851'],
            ],
        ],
        'Tirunelveli' => [
            'Tirunelveli' => [
                ['name' => 'Palayamkottai', 'postal_code' => '627002'],
                ['name' => 'Tirunelveli Junction', 'postal_code' => '627001'],
                ['name' => 'Vannarpettai', 'postal_code' => '627003'],
            ],
        ],
        'Thoothukudi' => [
            'Thoothukudi' => [
                ['name' => 'Bryant Nagar', 'postal_code' => '628008'],
                ['name' => 'Millerpuram', 'postal_code' => '628008'],
            ],
        ],
        'Madurai' => [
            'Madurai' => [
                ['name' => 'Anna Nagar', 'postal_code' => '625020'],
                ['name' => 'KK Nagar', 'postal_code' => '625020'],
            ],
        ],
        'Chennai' => [
            'Chennai' => [
                ['name' => 'T Nagar', 'postal_code' => '600017'],
                ['name' => 'Velachery', 'postal_code' => '600042'],
                ['name' => 'Anna Nagar', 'postal_code' => '600040'],
                ['name' => 'Tambaram', 'postal_code' => '600045'],
            ],
        ],
        'Coimbatore' => [
            'Coimbatore' => [
                ['name' => 'RS Puram', 'postal_code' => '641002'],
                ['name' => 'Gandhipuram', 'postal_code' => '641012'],
                ['name' => 'Peelamedu', 'postal_code' => '641004'],
            ],
        ],
        'Bengaluru Urban' => [
            'Bengaluru' => [
                ['name' => 'Indiranagar', 'postal_code' => '560038'],
                ['name' => 'Whitefield', 'postal_code' => '560066'],
                ['name' => 'Koramangala', 'postal_code' => '560034'],
            ],
        ],
        'Mumbai City' => [
            'Mumbai' => [
                ['name' => 'Andheri West', 'postal_code' => '400053'],
                ['name' => 'Bandra', 'postal_code' => '400050'],
            ],
        ],
        'Hyderabad' => [
            'Hyderabad' => [
                ['name' => 'Madhapur', 'postal_code' => '500081'],
                ['name' => 'Gachibowli', 'postal_code' => '500032'],
            ],
        ],
        'New Delhi' => [
            'New Delhi' => [
                ['name' => 'Connaught Place', 'postal_code' => '110001'],
                ['name' => 'Dwarka', 'postal_code' => '110075'],
            ],
        ],
    ];
}
