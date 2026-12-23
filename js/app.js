/**
 * mithraads.com - Web App Engine
 * MithraAds Marketplace Web App Engine
 * Full Responsive Classifieds Portal & Mobile Layout
 */

// --- 1. Bilingual Localized Strings (Tamil & English) ---
const I18N = {
  ta: {
    app_title: 'mithraads.com',
    app_tagline: 'mithraads.com',
    search_placeholder: 'கார், மொபைல், பைக், வீடு, வேலை தேடுங்கள்...',
    location_default: 'தென்காசி, தமிழ்நாடு',
    verify_title: 'பயன்படுத்தாத பொருட்களை உடனே விற்று பணமாக்குங்கள்!',
    verify_subtitle: 'கார், பைக், மொபைல், டிவி, வீடு, வேலைவாய்ப்பு — 100% இலவச விளம்பரம் & நேரடி Chat',
    verify_cta: '+ இலவச விளம்பரம் போடுங்க',
    sec_categories: 'அனைத்து பிரிவுகள் (Browse Categories)',
    sec_all: 'அனைத்து பிரிவுகள்',
    sec_featured: 'சிறப்பு விளம்பரங்கள் (Featured Ads)',
    sec_hot: 'FEATURED',
    sec_nearby: 'அருகிலுள்ளவை',
    sec_latest: 'புதிய பரிந்துரைகள் (Fresh recommendations)',
    sec_available: 'கிடைப்பவை',
    sec_show_all: 'அனைத்தும் காட்டு',
    sec_no_props: 'இந்த பிரிவில் விளம்பரங்கள் எதுவும் இல்லை',
    nav_home: 'முகப்பு',
    nav_chats: 'உரையாடல்',
    nav_favs: 'விருப்பங்கள்',
    nav_post: 'பதிவிடு',
    nav_needs: 'தேவைகள்',
    nav_account: 'கணக்கு',
    call_now: 'அழைக்கவும்',
    whatsapp: 'வாட்ஸ்அப்',
    verified_badge: 'சரிபார்க்கப்பட்டது',
    unit_cent: 'சென்ட்',
    unit_kuzhi: 'குழி',
    unit_acre: 'ஏக்கர்',
    unit_sqft: 'ச.அடி',
    post_ad_title: 'SELL',
    post_success_msg: 'விளம்பரம் வெற்றிகரமாக வெளியிடப்பட்டது!',
    cat_cars: 'கார்கள்',
    cat_properties: 'சொத்துக்கள்',
    cat_mobiles: 'மொபைல்கள்',
    cat_jobs: 'வேலைவாய்ப்பு',
    cat_bikes: 'பைக் & ஸ்கூட்டர்',
    cat_electronics: 'எலக்ட்ரானிக்ஸ்',
    cat_commercial: 'வணிக வாகனங்கள்',
    cat_furniture: 'பர்னிச்சர்',
    cat_fashion: 'ஃபேஷன்',
    cat_hobbies: 'புத்தகம் & விளையாட்டு',
    cat_pets: 'செல்லப்பிராணிகள்',
    cat_services: 'சேவைகள்',
    cat_house: 'வீடு / வில்லா',
    cat_land: 'நிலம் / மனை',
    cat_farmland: 'தோட்டம்',
    cat_shop: 'கடை / வணிகம்',
    cat_apartment: 'அபார்ட்மெண்ட்',
    cat_rental: 'வாடகைக்கு',
    footer_loc_title: 'பிரபலமான இடங்கள் (Locations)',
    footer_cat_title: 'பிரபல பிரிவுகள் (Categories)',
    footer_tools_title: 'சேவைகள் & சட்டம்',
    fcat_cars: 'கார்கள் (Used Cars)',
    fcat_mobiles: 'மொபைல்கள் (Mobiles & Tablets)',
    fcat_bikes: 'பைக் & ஸ்கூட்டர்',
    fcat_properties: 'சொத்துக்கள் & வாடகை',
    fcat_electronics: 'எலக்ட்ரானிக்ஸ் & டிவி',
    fcat_jobs: 'வேலைவாய்ப்பு (Jobs)',
    ftool_chat: 'எனது உரையாடல்கள் (My Chats)',
    ftool_demands: 'மக்களின் தேவை (Buyer Demands)',
    ftool_calc: 'நில அளவை மாற்றி (Land Calculator)',
    ftool_legal: 'லீகல் அட்வைஸ் (Legal Advice)',
    ftool_terms: 'விதிமுறைகள் (Terms)',
    ftool_privacy: 'தனியுரிமைக் கொள்கை (Privacy)',
    ftool_refund: 'ரீஃபண்ட் கொள்கை (Refund)',
    footer_about_desc: 'கார், பைக், மொபைல், எலக்ட்ரானிக்ஸ், பர்னிச்சர், வீடு, நிலம், வேலைவாய்ப்பு என அனைத்தையும் அருகிலேயே வாங்க விற்க நம்பகமான உள்ளூர் சந்தை.',
    ad_back_btn: 'பட்டியலுக்குத் திரும்பு',
    ad_details_heading: 'முக்கிய விவரங்கள் (Details & Specifications)',
    ad_desc_heading: 'முழு விவரம் (Description)',
    ad_chat_seller_btn: 'விற்பனையாளருடன் உரையாடு (Chat with Seller)',
    related_ads_title: 'தொடர்புடைய விளம்பரங்கள் (Related Ads)'
  },
  en: {
    app_title: 'mithraads.com',
    app_tagline: 'mithraads.com',
    search_placeholder: 'Find Cars, Mobile Phones, Bikes, Properties and more...',
    location_default: 'Tenkasi, Tamil Nadu',
    verify_title: 'Have something to sell? Post for FREE!',
    verify_subtitle: 'Cars, Bikes, Mobiles, Electronics, Properties & Jobs — Direct Chat with Buyers',
    verify_cta: '+ SELL NOW',
    sec_categories: 'Browse Categories',
    sec_all: 'ALL CATEGORIES',
    sec_featured: 'Featured Ads',
    sec_hot: 'FEATURED',
    sec_nearby: 'Nearby Ads',
    sec_latest: 'Fresh recommendations',
    sec_available: 'Ads Available',
    sec_show_all: 'Show All',
    sec_no_props: 'No ads found matching your filter',
    nav_home: 'Home',
    nav_chats: 'Chats',
    nav_favs: 'My Ads',
    nav_post: 'Sell',
    nav_needs: 'Demands',
    nav_account: 'Account',
    call_now: 'Call Now',
    whatsapp: 'WhatsApp',
    verified_badge: 'Verified',
    unit_cent: 'Cent',
    unit_kuzhi: 'Kuzhi',
    unit_acre: 'Acre',
    unit_sqft: 'sq.ft',
    post_ad_title: 'SELL',
    post_success_msg: 'Ad Posted Successfully!',
    cat_cars: 'Cars',
    cat_properties: 'Properties',
    cat_mobiles: 'Mobiles',
    cat_jobs: 'Jobs',
    cat_bikes: 'Bikes',
    cat_electronics: 'Electronics',
    cat_commercial: 'Commercial Vehicles',
    cat_furniture: 'Furniture',
    cat_fashion: 'Fashion',
    cat_hobbies: 'Books & Sports',
    cat_pets: 'Pets',
    cat_services: 'Services',
    cat_house: 'House / Villa',
    cat_land: 'Land / Plots',
    cat_farmland: 'Farm / Thottam',
    cat_shop: 'Shop / Commercial',
    cat_apartment: 'Apartment',
    cat_rental: 'Rental / Lease',
    footer_loc_title: 'Popular Locations',
    footer_cat_title: 'Trending Categories',
    footer_tools_title: 'Services & Legal',
    fcat_cars: 'Used Cars',
    fcat_mobiles: 'Mobiles & Tablets',
    fcat_bikes: 'Bikes & Scooters',
    fcat_properties: 'Properties & Rentals',
    fcat_electronics: 'Electronics & Appliances',
    fcat_jobs: 'Jobs',
    ftool_chat: 'My Chats',
    ftool_demands: 'Buyer Demands',
    ftool_calc: 'Land Unit Calculator',
    ftool_legal: 'Legal Advice',
    ftool_terms: 'Terms & Conditions',
    ftool_privacy: 'Privacy Policy',
    ftool_refund: 'Refund Policy',
    footer_about_desc: 'Trusted local classifieds marketplace to buy & sell Cars, Bikes, Mobiles, Electronics, Furniture, Properties & Jobs near you.',
    ad_back_btn: 'Back to Listings',
    ad_details_heading: 'Details & Specifications',
    ad_desc_heading: 'Description',
    ad_chat_seller_btn: 'Chat with Seller',
    related_ads_title: 'Related Ads'
  }
};

// 12 Full Marketplace Categories
const CATEGORIES = [
  { id: 'cars', nameEn: 'Cars', nameTa: 'கார்கள்', icon: '🚗', img: 'assets/images/cat_car.jpg', apiType: 'Cars', subTa: 'Hatchback, Sedan, SUV', subcategories: ['Maruti Suzuki', 'Hyundai', 'Tata', 'Mahindra', 'Toyota', 'Honda'] },
  { id: 'properties', nameEn: 'Properties', nameTa: 'சொத்துக்கள்', icon: '🏠', img: 'assets/images/cat_house.png', apiType: 'House', subTa: 'Houses, Plots, Shops, Rentals', subcategories: ['House', 'Land', 'Farmland', 'Shop', 'Apartment', 'Rental'] },
  { id: 'mobiles', nameEn: 'Mobiles', nameTa: 'மொபைல்கள்', icon: '📱', img: 'assets/images/cat_mobile.jpg', apiType: 'Mobiles', subTa: 'Smartphones, Tablets', subcategories: ['Mobile Phones', 'Apple iPhone', 'Samsung', 'Tablets', 'Mobile Accessories'] },
  { id: 'jobs', nameEn: 'Jobs', nameTa: 'வேலைவாய்ப்பு', icon: '💼', img: 'assets/images/cat_jobs.jpg', apiType: 'Jobs', subTa: 'Full Time, Part Time, Driver', subcategories: ['Data Entry & Back Office', 'Sales & Marketing', 'Driver / Delivery', 'IT & Software', 'Technician'] },
  { id: 'bikes', nameEn: 'Bikes & Scooters', nameTa: 'பைக் & ஸ்கூட்டர்', icon: '🏍️', img: 'assets/images/cat_bike.jpg', apiType: 'Bikes', subTa: 'Motorcycles, Scooters, Cycles', subcategories: ['Motorcycles', 'Scooters', 'Royal Enfield', 'Electric Scooters', 'Bicycles'] },
  { id: 'electronics', nameEn: 'Electronics', nameTa: 'எலக்ட்ரானிக்ஸ்', icon: '💻', img: 'assets/images/cat_electronics.jpg', apiType: 'Electronics', subTa: 'TV, Laptop, AC, Fridge', subcategories: ['Computers & Laptops', 'TVs, Video & Audio', 'AC & Coolers', 'Kitchen & Home Appliances', 'Cameras & Lenses'] },
  { id: 'commercial', nameEn: 'Commercial Vehicles', nameTa: 'வணிக வாகனங்கள்', icon: '🚚', img: 'assets/images/cat_commercial.jpg', apiType: 'Commercial Vehicles', subTa: 'Pickup, Auto, Tractor', subcategories: ['Commercial & Other Vehicles', 'Tata Ace / Pickup', 'Auto Rickshaw', 'Spare Parts'] },
  { id: 'furniture', nameEn: 'Furniture', nameTa: 'பர்னிச்சர்', icon: '🛋️', img: 'assets/images/cat_furniture.jpg', apiType: 'Furniture', subTa: 'Sofa, Dining, Beds, Office', subcategories: ['Sofa & Dining', 'Beds & Wardrobes', 'Home Decor & Garden', 'Office Furniture'] },
  { id: 'fashion', nameEn: 'Fashion', nameTa: 'ஃபேஷன்', icon: '⌚', img: 'assets/images/cat_fashion.jpg', apiType: 'Fashion', subTa: 'Men, Women, Watches, Shoes', subcategories: ['Men', 'Women', 'Kids', 'Watches & Footwear'] },
  { id: 'hobbies', nameEn: 'Books & Sports', nameTa: 'புத்தகம் & விளையாட்டு', icon: '🎸', img: 'assets/images/cat_hobbies.jpg', apiType: 'Books & Sports', subTa: 'Books, Gym, Music, Sports', subcategories: ['Books & Study', 'Gym & Fitness', 'Musical Instruments', 'Sports Equipment'] },
  { id: 'pets', nameEn: 'Pets', nameTa: 'செல்லப்பிராணிகள்', icon: '🐾', img: 'assets/images/cat_pets.jpg', apiType: 'Pets', subTa: 'Dogs, Birds, Aquarium', subcategories: ['Dogs', 'Birds', 'Fishes & Aquarium', 'Pet Accessories'] },
  { id: 'services', nameEn: 'Services', nameTa: 'சேவைகள்', icon: '🛠️', img: 'assets/images/cat_services.jpg', apiType: 'Services', subTa: 'AC Repair, Movers, Legal', subcategories: ['Electronics & Appliance Repair', 'Home Renovation & Painting', 'Packers & Movers', 'Legal & Document Services'] }
];

let CUSTOM_FIELDS_BY_CATEGORY = {};

async function fetchDynamicCategorySchemas() {
  try {
    const res = await fetch('api/categories.php');
    const data = await res.json();
    if (data && data.success) {
      if (data.customFieldsByCategory && typeof data.customFieldsByCategory === 'object') {
        CUSTOM_FIELDS_BY_CATEGORY = data.customFieldsByCategory;
      }
      if (Array.isArray(data.categories) && data.categories.length > 0) {
        data.categories.forEach(srvCat => {
          const idx = CATEGORIES.findIndex(c => c.id === srvCat.id);
          if (idx >= 0) {
            if (srvCat.nameEn) CATEGORIES[idx].nameEn = srvCat.nameEn;
            if (srvCat.nameTa) CATEGORIES[idx].nameTa = srvCat.nameTa;
            if (srvCat.icon) CATEGORIES[idx].icon = srvCat.icon;
            if (srvCat.image) CATEGORIES[idx].img = srvCat.image;
            if (Array.isArray(srvCat.subcategories) && srvCat.subcategories.length) {
              CATEGORIES[idx].subcategories = srvCat.subcategories;
            }
          } else {
            CATEGORIES.push({
              id: srvCat.id,
              nameEn: srvCat.nameEn || srvCat.id,
              nameTa: srvCat.nameTa || srvCat.nameEn || srvCat.id,
              icon: srvCat.icon || '📦',
              img: srvCat.image || 'assets/images/cat_house.png',
              apiType: srvCat.nameEn || srvCat.id,
              subTa: srvCat.badge || '',
              subcategories: Array.isArray(srvCat.subcategories) ? srvCat.subcategories : []
            });
          }
        });
        if (typeof renderCategories === 'function') renderCategories();
        if (typeof renderSellCategoryPicker === 'function') renderSellCategoryPicker();
      }
    }
  } catch (_) {}
}

// English-only mode across web & Android app
if (typeof localStorage !== 'undefined') {
  localStorage.setItem('mithra_lang', 'en');
  if (!localStorage.getItem('mithra_lang_default_v2')) {
    localStorage.removeItem('mithra_footer_locations');
    localStorage.setItem('mithra_lang_default_v2', '1');
  }
}

// App State
let state = {
  lang: 'en',
  activeCategory: 'all',
  activeSubCategory: 'all',
  priceFilter: 'all',
  sortBy: 'newest',
  onlyFavorites: false,
  searchQuery: '',
  selectedLocation: localStorage.getItem('mithra_selected_location_label') || '',
  locationFilter: localStorage.getItem('mithra_selected_location_filter') || 'all',
  gpsCoords: JSON.parse(localStorage.getItem('mithra_gps_coords') || 'null'),
  properties: [],
  favorites: JSON.parse(localStorage.getItem('tenkasi_favs') || '[]'),
  requirements: [],
  user: JSON.parse(localStorage.getItem('tenkasi_user') || 'null'),
  unlockedProperties: JSON.parse(localStorage.getItem('tenkasi_unlocked_props') || '[]'),
  freeContactsUsed: parseInt(localStorage.getItem('tenkasi_free_contacts_used') || '0', 10),
  pendingUnlockPropId: null,
  sellUploadedPhotos: [],
  activeChatConvId: null,
  activeChatProp: null,
  paymentConfig: {
    razorpayKeyId: 'rzp_test_TeE2LFCxmmioPq',
    razorpayAccountId: 'acc_Tdw7B4Z0zFh95x',
    unlockPrice: 30,
    freeLimit: 3
  }
};

// --- Initialization & PWA App Install ---
let deferredPwaPrompt = null;
if (typeof window !== 'undefined') {
  window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPwaPrompt = e;
  });
  if (typeof navigator !== 'undefined' && 'serviceWorker' in navigator) {
    navigator.serviceWorker.register('sw.js').catch(() => {});
  }
}

async function triggerPwaInstall() {
  if (deferredPwaPrompt) {
    deferredPwaPrompt.prompt();
    try { await deferredPwaPrompt.userChoice; } catch (_) {}
    deferredPwaPrompt = null;
  } else {
    alert(state.lang === 'ta'
      ? 'உங்கள் Chrome browser menu (⋮) -> "Add to Home screen" / "Install app" மூலம் உடனே App-ஆக install செய்யலாம்.'
      : 'Tap your browser menu (⋮) and choose "Add to Home screen" / "Install app" to launch mithraads fullscreen.');
  }
}

document.addEventListener('DOMContentLoaded', () => {
  applyInitialUrlQueryParams();
  initUI();
  handleGoogleRedirectHash();
  initGoogleOneTap();
  fetchSiteBranding();
  fetchPaymentConfig();
  fetchDynamicCategorySchemas();
  applySiteCustomCodeFallback();
  if (isAdDetailPage()) {
    initAdDetailPage();
  } else {
    fetchProperties();
  }
  fetchRequirements();
  initCalculator();
  initSearch();
});

function t(key) {
  const dict = I18N[state.lang] || I18N.ta;
  return dict[key] || key;
}

function escapeHtml(str) {
  if (str === null || str === undefined) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function setLanguage() {
  state.lang = 'en';
  if (typeof localStorage !== 'undefined') {
    localStorage.setItem('mithra_lang', 'en');
  }
  if (typeof document !== 'undefined' && document.documentElement) {
    document.documentElement.lang = 'en';
  }
  updateStaticTexts();
  renderFooterLocations();
  updateUserAuthUI();
  renderCategories();
  renderMegaMenu();
  renderSubcategoryChips();
  renderProperties();
  if (isAdDetailPage()) hydrateAdDetailPage();
}

function toggleLanguage() {
  setLanguage();
}

function initUI() {
  if (typeof document !== 'undefined' && document.documentElement) {
    document.documentElement.lang = state.lang;
  }
  updateStaticTexts();
  renderFooterLocations();
  updateUserAuthUI();
  renderCategories();
  renderMegaMenu();
  renderSubcategoryChips();
  document.querySelectorAll('.ribbon-link').forEach(link => {
    const linkCat = link.getAttribute('data-cat');
    link.classList.toggle('active', Boolean(linkCat && linkCat === state.activeCategory));
  });
  const favHeaderBtn = document.getElementById('headerFavBtn');
  if (favHeaderBtn) favHeaderBtn.classList.toggle('active', Boolean(state.onlyFavorites));
  autoSyncGrantedGps();
  document.addEventListener('click', (e) => {
    const mega = document.getElementById('categoryMegaMenu');
    const trigger = document.querySelector('.ribbon-all-btn');
    if (mega && mega.classList.contains('open') && !mega.contains(e.target) && (!trigger || !trigger.contains(e.target))) {
      mega.classList.remove('open');
    }
    if (e.target && e.target.classList && e.target.classList.contains('modal-overlay')) {
      e.target.classList.remove('active');
    }
  });
}

function updateStaticTexts() {
  const isTa = state.lang === 'ta';
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    el.textContent = t(key);
  });
  const searchInput = document.getElementById('searchInput');
  if (searchInput) {
    searchInput.placeholder = 'Search "Cars"';
  }
  document.querySelectorAll('.lang-toggle-btn').forEach(btn => btn.remove());
  const headerLoc = document.getElementById('headerLocation');
  if (headerLoc) {
    const rawLoc = (state.selectedLocation || '').trim();
    if (!rawLoc || rawLoc === 'தென்காசி' || rawLoc === 'Tenkasi') {
      headerLoc.textContent = isTa ? 'தென்காசி' : 'Tenkasi';
    } else {
      headerLoc.textContent = rawLoc;
    }
  }
  const pf = document.getElementById('priceFilterSelect');
  if (pf && pf.options && pf.options.length >= 5) {
    pf.options[0].textContent = isTa ? '💰 அனைத்து விலை (All Prices)' : '💰 All Prices';
    pf.options[1].textContent = isTa ? '₹10,000-க்கு கீழ்' : 'Under ₹10,000';
    pf.options[2].textContent = '₹10,000 - ₹1 Lakh';
    pf.options[3].textContent = '₹1 Lakh - ₹10 Lakh';
    pf.options[4].textContent = isTa ? '₹10 Lakh-க்கு மேல்' : 'Above ₹10 Lakh';
  }
  const sf = document.getElementById('sortFilterSelect');
  if (sf && sf.options && sf.options.length >= 3) {
    sf.options[0].textContent = isTa ? '🕒 புதியவை முதலில்' : '🕒 Newest First';
    sf.options[1].textContent = isTa ? '⬆️ விலை: குறைவு → அதிகம்' : '⬆️ Price: Low to High';
    sf.options[2].textContent = isTa ? '⬇️ விலை: அதிகம் → குறைவு' : '⬇️ Price: High to Low';
  }
  const bdBtn = document.getElementById('buyerDemandsBtn');
  if (bdBtn) bdBtn.textContent = isTa ? '📋 மக்கள் தேவைகள்' : '📋 Buyer Demands';
  const cfBtn = document.getElementById('clearFiltersBtn');
  if (cfBtn) cfBtn.textContent = isTa ? '✕ வடிகட்டலை நீக்கு' : '✕ Clear Filters';
}

const LOCATION_ALIASES = {
  tenkasi: ['tenkasi', 'thenkasi', 'தென்காசி'],
  courtallam: ['courtallam', 'குற்றாலம்', 'kuttalam'],
  surandai: ['surandai', 'சுரண்டை'],
  shenkottai: ['shenkottai', 'sengottai', 'செங்கோட்டை'],
  pavoorchatram: ['pavoorchatram', 'pavoor', 'பாவூர்சத்திரம்'],
  kadayanallur: ['kadayanallur', 'கடையநல்லூர்'],
  sankarankovil: ['sankarankovil', 'சங்கரன்கோவில்'],
  tirunelveli: ['tirunelveli', 'nellai', 'திருநெல்வேலி']
};

function matchesLocationFilter(p, filterKey) {
  if (!filterKey || filterKey === 'all') return true;
  const f = filterKey.toLowerCase().trim();
  const hay = `${p.location || ''} ${p.city || ''} ${p.title || ''}`.toLowerCase();
  const terms = [f];
  for (const group of Object.values(LOCATION_ALIASES)) {
    if (group.some(term => f.includes(term) || term.includes(f))) {
      terms.push(...group);
    }
  }
  return terms.some(t => t && hay.includes(t));
}

function openLocationPickerModal() {
  const modal = document.getElementById('locationPickerModal');
  const input = document.getElementById('locationCustomInput');
  const statusBox = document.getElementById('gpsStatusBox');
  if (input) input.value = (state.locationFilter && state.locationFilter !== 'all') ? state.locationFilter : '';
  if (statusBox) {
    if (state.gpsCoords && state.gpsCoords.lat) {
      statusBox.style.display = 'block';
      statusBox.style.background = '#ECFDF5';
      statusBox.style.color = '#065F46';
      statusBox.innerHTML = `📍 GPS: ${state.selectedLocation || 'Detected'} (<a href="https://maps.google.com/?q=${state.gpsCoords.lat},${state.gpsCoords.lng}" target="_blank" style="color:#1D4ED8; text-decoration:underline;">Google Maps</a>)`;
    } else {
      statusBox.style.display = 'none';
    }
  }
  if (modal) modal.classList.add('active');
}

const DEFAULT_FOOTER_LOCATIONS = [
  { label: 'Tenkasi', labelTa: 'தென்காசி (Tenkasi)', key: 'Tenkasi' },
  { label: 'Courtallam', labelTa: 'குற்றாலம் (Courtallam)', key: 'Courtallam' },
  { label: 'Surandai', labelTa: 'சுரண்டை (Surandai)', key: 'Surandai' },
  { label: 'Shenkottai', labelTa: 'செங்கோட்டை (Shenkottai)', key: 'Shenkottai' },
  { label: 'Sankarankovil', labelTa: 'சங்கரன்கோவில் (Sankarankovil)', key: 'Sankarankovil' },
  { label: 'Tirunelveli', labelTa: 'திருநெல்வேலி (Tirunelveli)', key: 'Tirunelveli' }
];

const REGIONAL_FOOTER_HUBS = {
  chennai: [
    { label: 'Chennai', labelTa: 'சென்னை (Chennai)', key: 'Chennai' },
    { label: 'Anna Nagar', labelTa: 'அண்ணா நகர் (Anna Nagar)', key: 'Anna Nagar' },
    { label: 'Velachery', labelTa: 'வேளச்சேரி (Velachery)', key: 'Velachery' },
    { label: 'Tambaram', labelTa: 'தாம்பரம் (Tambaram)', key: 'Tambaram' },
    { label: 'Porur', labelTa: 'போரூர் (Porur)', key: 'Porur' },
    { label: 'OMR', labelTa: 'ஓஎம்ஆர் (OMR)', key: 'OMR' }
  ],
  madurai: [
    { label: 'Madurai', labelTa: 'மதுரை (Madurai)', key: 'Madurai' },
    { label: 'Anna Nagar', labelTa: 'அண்ணா நகர் (Anna Nagar)', key: 'Anna Nagar' },
    { label: 'Thiruparankundram', labelTa: 'திருப்பரங்குன்றம் (Thiruparankundram)', key: 'Thiruparankundram' },
    { label: 'Melur', labelTa: 'மேலூர் (Melur)', key: 'Melur' },
    { label: 'Thirumangalam', labelTa: 'திருமங்கலம் (Thirumangalam)', key: 'Thirumangalam' },
    { label: 'Mattuthavani', labelTa: 'மாட்டுத்தாவணி (Mattuthavani)', key: 'Mattuthavani' }
  ],
  coimbatore: [
    { label: 'Coimbatore', labelTa: 'கோயம்புத்தூர் (Coimbatore)', key: 'Coimbatore' },
    { label: 'RS Puram', labelTa: 'ஆர்.எஸ்.புரம் (RS Puram)', key: 'RS Puram' },
    { label: 'Peelamedu', labelTa: 'பீளமேடு (Peelamedu)', key: 'Peelamedu' },
    { label: 'Saravanampatti', labelTa: 'சரவணம்பட்டி (Saravanampatti)', key: 'Saravanampatti' },
    { label: 'Pollachi', labelTa: 'பொள்ளாச்சி (Pollachi)', key: 'Pollachi' },
    { label: 'Tiruppur', labelTa: 'திருப்பூர் (Tiruppur)', key: 'Tiruppur' }
  ],
  trichy: [
    { label: 'Tiruchirappalli', labelTa: 'திருச்சி (Tiruchirappalli)', key: 'Tiruchirappalli' },
    { label: 'Srirangam', labelTa: 'ஸ்ரீரங்கம் (Srirangam)', key: 'Srirangam' },
    { label: 'Thillai Nagar', labelTa: 'தில்லை நகர் (Thillai Nagar)', key: 'Thillai Nagar' },
    { label: 'KK Nagar', labelTa: 'கே.கே.நகர் (KK Nagar)', key: 'KK Nagar' },
    { label: 'Manapparai', labelTa: 'மணப்பாறை (Manapparai)', key: 'Manapparai' },
    { label: 'Thanjavur', labelTa: 'தஞ்சாவூர் (Thanjavur)', key: 'Thanjavur' }
  ],
  salem: [
    { label: 'Salem', labelTa: 'சேலம் (Salem)', key: 'Salem' },
    { label: 'Fairlands', labelTa: 'ஃபேர்லேண்ட்ஸ் (Fairlands)', key: 'Fairlands' },
    { label: 'Hasthampatti', labelTa: 'அஸ்தம்பட்டி (Hasthampatti)', key: 'Hasthampatti' },
    { label: 'Attur', labelTa: 'ஆத்தூர் (Attur)', key: 'Attur' },
    { label: 'Mettur', labelTa: 'மேட்டூர் (Mettur)', key: 'Mettur' },
    { label: 'Namakkal', labelTa: 'நாமக்கல் (Namakkal)', key: 'Namakkal' }
  ],
  kanyakumari: [
    { label: 'Nagercoil', labelTa: 'நாகர்கோவில் (Nagercoil)', key: 'Nagercoil' },
    { label: 'Kanyakumari', labelTa: 'கன்னியாகுமரி (Kanyakumari)', key: 'Kanyakumari' },
    { label: 'Marthandam', labelTa: 'மார்த்தாண்டம் (Marthandam)', key: 'Marthandam' },
    { label: 'Colachel', labelTa: 'குளச்சல் (Colachel)', key: 'Colachel' },
    { label: 'Valliyoor', labelTa: 'வள்ளியூர் (Valliyoor)', key: 'Valliyoor' },
    { label: 'Tirunelveli', labelTa: 'திருநெல்வேலி (Tirunelveli)', key: 'Tirunelveli' }
  ],
  thoothukudi: [
    { label: 'Thoothukudi', labelTa: 'தூத்துக்குடி (Thoothukudi)', key: 'Thoothukudi' },
    { label: 'Kovilpatti', labelTa: 'கோவில்பட்டி (Kovilpatti)', key: 'Kovilpatti' },
    { label: 'Tiruchendur', labelTa: 'திருச்செந்தூர் (Tiruchendur)', key: 'Tiruchendur' },
    { label: 'Srivaikuntam', labelTa: 'ஸ்ரீவைகுண்டம் (Srivaikuntam)', key: 'Srivaikuntam' },
    { label: 'Sathankulam', labelTa: 'சாத்தான்குளம் (Sathankulam)', key: 'Sathankulam' },
    { label: 'Tirunelveli', labelTa: 'திருநெல்வேலி (Tirunelveli)', key: 'Tirunelveli' }
  ]
};

function getFooterLocationsList() {
  try {
    const saved = JSON.parse(localStorage.getItem('mithra_footer_locations') || 'null');
    if (Array.isArray(saved) && saved.length > 0) return saved;
  } catch (_) {}
  return DEFAULT_FOOTER_LOCATIONS;
}

function updateFooterLocationsFromPlace(place) {
  if (!place) return;
  const candidates = [place.shortName, place.locality, place.city, place.district, ...(place.nearby || [])]
    .map(s => (s || '').trim())
    .filter(Boolean);
  const joined = candidates.join(' ').toLowerCase();

  // Check if in Tenkasi / Tirunelveli default region
  const isTenkasiRegion = ['tenkasi', 'thenkasi', 'courtallam', 'surandai', 'shenkottai', 'sengottai', 'sankarankovil', 'tirunelveli', 'pavoor', 'kadayanallur', 'alangulam']
    .some(k => joined.includes(k));

  let list = [];
  if (isTenkasiRegion) {
    list = [...DEFAULT_FOOTER_LOCATIONS];
    if (place.shortName && !list.some(item => matchesLocationFilter({ location: item.key, city: item.key, title: item.label }, place.shortName))) {
      list.unshift({ label: `📍 ${place.shortName}`, key: place.shortName });
      list = list.slice(0, 6);
    }
  } else {
    // Check regional hub presets
    for (const [hubKey, hubList] of Object.entries(REGIONAL_FOOTER_HUBS)) {
      if (joined.includes(hubKey) || (hubKey === 'kanyakumari' && joined.includes('nagercoil')) || (hubKey === 'trichy' && joined.includes('tiruchirappalli'))) {
        list = [...hubList];
        break;
      }
    }
    // Build dynamic list from geocoder hierarchy if not in preset hubs
    const seen = new Set(list.map(i => i.key.toLowerCase()));
    const dynamicFront = [];
    for (const name of candidates) {
      const lower = name.toLowerCase();
      if (lower === 'india' || lower === 'tamil nadu' || seen.has(lower)) continue;
      seen.add(lower);
      dynamicFront.push({ label: name, key: name });
    }
    list = [...dynamicFront, ...list];
    if (list.length === 0) {
      list = [...DEFAULT_FOOTER_LOCATIONS];
    } else {
      for (const fallback of DEFAULT_FOOTER_LOCATIONS) {
        if (list.length >= 6) break;
        if (!seen.has(fallback.key.toLowerCase())) {
          seen.add(fallback.key.toLowerCase());
          list.push(fallback);
        }
      }
      list = list.slice(0, 6);
    }
  }

  localStorage.setItem('mithra_footer_locations', JSON.stringify(list));
  renderFooterLocations(list);
}

function renderFooterLocations(customList) {
  const ul = document.getElementById('footerLocationsList');
  if (!ul) return;
  const isTa = state.lang === 'ta';
  const items = Array.isArray(customList) && customList.length ? customList : getFooterLocationsList();
  ul.innerHTML = items.map(item => {
    const safeKey = String(item.key || '').replace(/'/g, "\\'");
    const displayLabel = isTa ? (item.labelTa || item.label || item.key) : (item.key || item.label);
    return `<li><a onclick="filterByLocation('${safeKey}')">${displayLabel}</a></li>`;
  }).join('');
}

async function autoSyncGrantedGps() {
  if (!navigator.geolocation || !navigator.permissions || !navigator.permissions.query) return;
  try {
    const perm = await navigator.permissions.query({ name: 'geolocation' });
    if (perm && perm.state === 'granted') {
      navigator.geolocation.getCurrentPosition(
        async (pos) => {
          const lat = pos.coords.latitude;
          const lng = pos.coords.longitude;
          state.gpsCoords = { lat, lng };
          localStorage.setItem('mithra_gps_coords', JSON.stringify(state.gpsCoords));
          const place = await reverseGeocodeCoords(lat, lng);
          updateFooterLocationsFromPlace(place);
          if (!localStorage.getItem('mithra_selected_location_label')) {
            state.selectedLocation = place.shortName;
            const headerLoc = document.getElementById('headerLocation');
            if (headerLoc) headerLoc.textContent = place.shortName;
          }
        },
        () => {},
        { maximumAge: 300000, timeout: 8000 }
      );
    }
  } catch (_) {}
}

function selectHeaderLocation(displayLabel, filterKey, placeInfo) {
  state.selectedLocation = displayLabel;
  state.locationFilter = filterKey || 'all';
  localStorage.setItem('mithra_selected_location_label', state.selectedLocation);
  localStorage.setItem('mithra_selected_location_filter', state.locationFilter);

  const headerLoc = document.getElementById('headerLocation');
  if (headerLoc) headerLoc.textContent = displayLabel;

  if (placeInfo) {
    updateFooterLocationsFromPlace(placeInfo);
  } else if (filterKey === 'all') {
    localStorage.setItem('mithra_footer_locations', JSON.stringify(DEFAULT_FOOTER_LOCATIONS));
    renderFooterLocations(DEFAULT_FOOTER_LOCATIONS);
  } else if (filterKey) {
    updateFooterLocationsFromPlace({ shortName: filterKey, city: filterKey });
  }

  // If filter yields 0 listings (e.g., user is browsing from another city), keep label but show all listings
  if (state.locationFilter !== 'all' && state.properties.length > 0) {
    const hasMatch = state.properties.some(p => (p.status || 'active').toLowerCase() === 'active' && matchesLocationFilter(p, state.locationFilter));
    if (!hasMatch) {
      state.locationFilter = 'all';
      localStorage.setItem('mithra_selected_location_filter', 'all');
    }
  }

  renderProperties();
  closeModal('locationPickerModal');
}

function applyCustomLocationSearch(event) {
  if (event) event.preventDefault();
  const input = document.getElementById('locationCustomInput');
  const val = (input ? input.value : '').trim();
  if (!val) {
    selectHeaderLocation(state.lang === 'ta' ? 'தென்காசி' : 'Tenkasi', 'all');
    return;
  }
  selectHeaderLocation(val, val);
}

async function reverseGeocodeCoords(lat, lng) {
  try {
    const res = await fetch(`https://api-bdc.io/data/reverse-geocode-client?latitude=${encodeURIComponent(lat)}&longitude=${encodeURIComponent(lng)}&localityLanguage=en`);
    const data = await res.json();
    const city = data.city || data.locality || data.principalSubdivision || '';
    const locality = data.locality || '';
    const adminList = (data.localityInfo && Array.isArray(data.localityInfo.administrative))
      ? data.localityInfo.administrative.map(a => a.name).filter(Boolean).reverse()
      : [];
    const area = locality && city && locality !== city ? `${locality}, ${city}` : city;
    if (city) {
      return {
        shortName: locality || city,
        fullName: area || city,
        locality: locality,
        city: city,
        district: adminList.find(n => n.toLowerCase().includes('district')) || adminList[1] || '',
        nearby: adminList
      };
    }
  } catch (_) {}

  try {
    const res2 = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&accept-language=en`);
    const d2 = await res2.json();
    const addr = d2.address || {};
    const town = addr.town || addr.village || addr.city || addr.suburb || addr.state_district || '';
    if (town) {
      return {
        shortName: town,
        fullName: d2.display_name || town,
        locality: addr.suburb || addr.village || addr.town || '',
        city: addr.city || addr.town || '',
        district: addr.state_district || addr.county || '',
        nearby: [addr.suburb, addr.town, addr.village, addr.city, addr.county, addr.state_district].filter(Boolean)
      };
    }
  } catch (_) {}

  return { shortName: `${lat.toFixed(3)}, ${lng.toFixed(3)}`, fullName: `${lat.toFixed(4)}, ${lng.toFixed(4)}`, nearby: [] };
}

function detectGpsLocation() {
  const isTa = state.lang === 'ta';
  const btn = document.getElementById('gpsDetectBtn');
  const statusBox = document.getElementById('gpsStatusBox');
  if (!navigator.geolocation) {
    alert(isTa ? 'உங்கள் உலாவியில் GPS வசதி இல்லை.' : 'Geolocation is not supported in this browser.');
    return;
  }

  if (btn) {
    btn.disabled = true;
    btn.innerHTML = isTa ? '<span>⏳</span><span>GPS இடம் கண்டறியப்படுகிறது...</span>' : '<span>⏳</span><span>Detecting GPS location...</span>';
  }
  if (statusBox) {
    statusBox.style.display = 'block';
    statusBox.style.background = '#EFF6FF';
    statusBox.style.color = '#1E40AF';
    statusBox.textContent = isTa ? '📡 GPS சிக்னல் பெறப்படுகிறது... அனுமதி (Allow) வழங்கவும்.' : '📡 Requesting GPS signal... Please allow location permission.';
  }

  navigator.geolocation.getCurrentPosition(
    async (pos) => {
      const lat = pos.coords.latitude;
      const lng = pos.coords.longitude;
      state.gpsCoords = { lat, lng };
      localStorage.setItem('mithra_gps_coords', JSON.stringify(state.gpsCoords));

      const place = await reverseGeocodeCoords(lat, lng);
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = isTa ? '<span>📡</span><span>தற்போதைய GPS இடத்தைக் கண்டறி</span>' : '<span>📡</span><span>Use Current GPS Location</span>';
      }
      if (statusBox) {
        statusBox.style.display = 'block';
        statusBox.style.background = '#ECFDF5';
        statusBox.style.color = '#065F46';
        statusBox.innerHTML = `${isTa ? '✅ கண்டறியப்பட்டது:' : '✅ Detected:'} <b>${place.shortName}</b> (<a href="https://maps.google.com/?q=${lat},${lng}" target="_blank" style="color:#1D4ED8; text-decoration:underline;">Google Map</a>)`;
      }
      selectHeaderLocation(place.shortName, place.shortName, place);
    },
    (err) => {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = isTa ? '<span>📡</span><span>தற்போதைய GPS இடத்தைக் கண்டறி</span>' : '<span>📡</span><span>Use Current GPS Location</span>';
      }
      if (statusBox) {
        statusBox.style.display = 'block';
        statusBox.style.background = '#FEF2F2';
        statusBox.style.color = '#991B1B';
        statusBox.textContent = err.code === 1
          ? (isTa ? '⚠️ Location அனுமதி மறுக்கப்பட்டது. Browser Settings-ல் Allow செய்யவும்.' : '⚠️ Location permission denied. Please enable it in browser settings.')
          : (isTa ? '⚠️ GPS இடம் கிடைக்கவில்லை. கீழே உள்ள பகுதியைத் தேர்ந்தெடுக்கவும்.' : '⚠️ Could not detect GPS location. Select an area below.');
      }
    },
    { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
  );
}

function fillPostAdGpsLocation() {
  const input = document.getElementById('postAdLocationInput');
  const btn = document.getElementById('postAdGpsBtn');
  if (!navigator.geolocation || !input) {
    alert('Geolocation is not supported in this browser.');
    return;
  }
  if (btn) {
    btn.disabled = true;
    btn.textContent = '⏳...';
  }
  navigator.geolocation.getCurrentPosition(
    async (pos) => {
      const lat = pos.coords.latitude;
      const lng = pos.coords.longitude;
      const place = await reverseGeocodeCoords(lat, lng);
      input.value = `${place.fullName} (GPS: ${lat.toFixed(5)}, ${lng.toFixed(5)})`;
      if (btn) {
        btn.disabled = false;
        btn.textContent = '✓ GPS';
      }
    },
    () => {
      alert(state.lang === 'ta' ? 'GPS இடம் பெற முடியவில்லை. Location அனுமதியை Allow செய்யவும்.' : 'Unable to fetch GPS location. Please allow location permission.');
      if (btn) {
        btn.disabled = false;
        btn.textContent = '📍 GPS';
      }
    },
    { enableHighAccuracy: true, timeout: 10000 }
  );
}

// --- 2. 12 Categories Strip, Mega Menu & Subcategory Filter Chips ---
function renderCategories() {
  const container = document.getElementById('categoryGrid');
  if (!container) return;

  container.innerHTML = CATEGORIES.map(cat => {
    const isActive = state.activeCategory === cat.id;
    const label = state.lang === 'ta' ? cat.nameTa : cat.nameEn;
    return `
      <div class="cat-box ${isActive ? 'active' : ''}" onclick="selectCategory('${cat.id}')">
        <div class="cat-box-img-wrap">
          <img src="${cat.img}" alt="${label}" onerror="this.src='assets/images/cat_car.jpg'">
        </div>
        <div class="cat-box-label">${cat.icon} ${label}</div>
      </div>
    `;
  }).join('');
}

function renderMegaMenu() {
  const grid = document.getElementById('categoryMegaMenuGrid');
  if (!grid) return;

  grid.innerHTML = CATEGORIES.map(cat => {
    const title = state.lang === 'ta' ? `${cat.nameTa} (${cat.nameEn})` : cat.nameEn;
    const subs = (cat.subcategories || []).map(s => `
      <li><a onclick="selectCategory('${cat.id}', '${s.replace(/'/g, "\\'")}'); closeMegaMenu();">${s}</a></li>
    `).join('');
    return `
      <div>
        <div class="mega-col-title" onclick="selectCategory('${cat.id}'); closeMegaMenu();">
          <span>${cat.icon}</span>
          <span>${title}</span>
        </div>
        <ul class="mega-sub-list">${subs}</ul>
      </div>
    `;
  }).join('');
}

function toggleMegaMenu(e) {
  if (e) e.stopPropagation();
  const mega = document.getElementById('categoryMegaMenu');
  if (!mega) return;
  mega.classList.toggle('open');
}

function closeMegaMenu() {
  const mega = document.getElementById('categoryMegaMenu');
  if (mega) mega.classList.remove('open');
}

function renderSubcategoryChips() {
  const row = document.getElementById('subcategoryChipsRow');
  if (!row) return;
  if (state.activeCategory === 'all') {
    row.style.display = 'none';
    row.innerHTML = '';
    return;
  }

  const realEstateCat = ['house', 'land', 'farmland', 'shop', 'apartment', 'rental'].includes(state.activeCategory);
  const catObj = CATEGORIES.find(c => c.id === (realEstateCat ? 'properties' : state.activeCategory));
  if (!catObj) {
    row.style.display = 'none';
    return;
  }

  let chips = `<button class="subcat-chip ${state.activeSubCategory === 'all' ? 'active' : ''}" onclick="selectCategory('${catObj.id}', 'all')">All ${catObj.nameEn}</button>`;
  (catObj.subcategories || []).forEach(sub => {
    const isAct = state.activeSubCategory.toLowerCase() === sub.toLowerCase();
    chips += `<button class="subcat-chip ${isAct ? 'active' : ''}" onclick="selectCategory('${catObj.id}', '${sub.replace(/'/g, "\\'")}')">${sub}</button>`;
  });

  if (catObj.id === 'properties') {
    chips += `<button class="subcat-chip" style="background:#ECFDF5; border-color:#10B981; color:#065F46;" onclick="openCalculatorModal()">📐 Land Calculator</button>`;
    chips += `<button class="subcat-chip" style="background:#FEF3C7; border-color:#F59E0B; color:#92400E;" onclick="openLegalAdviceModal()">⚖️ Legal Advice</button>`;
  }

  row.innerHTML = chips;
  row.style.display = 'flex';
}

function matchesCategory(p, catId, subCat = 'all') {
  const type = (p.propertyType || '').toLowerCase();
  if (!catId || catId === 'all') return true;

  let catMatched = false;
  if (catId === 'properties' || catId === 'property') {
    catMatched = ['house', 'villa', 'land', 'plot', 'farm', 'thottam', 'shop', 'office', 'apartment', 'flat', 'rental', 'lease', 'propert'].some(k => type.includes(k)) || type === 'commercial';
  } else if (catId === 'cars') {
    catMatched = type === 'cars' || type === 'car';
  } else if (catId === 'bikes') {
    catMatched = type.includes('bike') || type.includes('scooter') || type.includes('motorcycle') || type.includes('cycle');
  } else if (catId === 'mobiles') {
    catMatched = type.includes('mobile') || type.includes('phone') || type.includes('tablet');
  } else if (catId === 'electronics') {
    catMatched = type.includes('electronic') || type.includes('appliance') || type.includes('laptop') || type.includes('tv');
  } else if (catId === 'commercial') {
    catMatched = type.includes('commercial vehicle') || type.includes('truck') || type.includes('pickup') || type.includes('tractor');
  } else if (catId === 'furniture') {
    catMatched = type.includes('furniture') || type.includes('sofa');
  } else if (catId === 'fashion') {
    catMatched = type.includes('fashion');
  } else if (catId === 'hobbies') {
    catMatched = type.includes('book') || type.includes('sport') || type.includes('hobbi');
  } else if (catId === 'pets') {
    catMatched = type.includes('pet');
  } else if (catId === 'services') {
    catMatched = type.includes('service');
  } else if (catId === 'jobs') {
    catMatched = type.includes('job');
  } else {
    catMatched = type.includes(catId);
  }

  if (!catMatched) return false;
  if (!subCat || subCat === 'all') return true;

  const s = subCat.toLowerCase();
  const hay = `${p.propertyType || ''} ${p.rentalSubType || ''} ${p.title || ''} ${p.landmark || ''} ${(p.landFeatures || []).join(' ')}`.toLowerCase();
  return hay.includes(s);
}

function selectCategory(catId, subCat = 'all') {
  if (isAdDetailPage()) {
    const qs = `category=${encodeURIComponent(catId || 'all')}${subCat && subCat !== 'all' ? `&sub=${encodeURIComponent(subCat)}` : ''}`;
    window.location.href = `index.html?${qs}`;
    return;
  }
  state.onlyFavorites = false;
  if (state.activeCategory === catId && subCat === 'all' && state.activeSubCategory === 'all') {
    state.activeCategory = 'all';
    state.activeSubCategory = 'all';
  } else {
    state.activeCategory = catId;
    state.activeSubCategory = subCat || 'all';
  }
  const favBtn = document.getElementById('headerFavBtn');
  if (favBtn) favBtn.classList.toggle('active', Boolean(state.onlyFavorites));
  renderCategories();
  renderSubcategoryChips();
  renderProperties();
  
  // Highlight active category in ribbon
  document.querySelectorAll('.ribbon-link').forEach(link => {
    const linkCat = link.getAttribute('data-cat');
    link.classList.toggle('active', linkCat && linkCat === state.activeCategory);
  });
}

function applyFeedFilters() {
  const pf = document.getElementById('priceFilterSelect');
  const sf = document.getElementById('sortFilterSelect');
  if (pf) state.priceFilter = pf.value;
  if (sf) state.sortBy = sf.value;
  renderProperties();
}

function showAllCategories() {
  state.onlyFavorites = false;
  state.activeCategory = 'all';
  state.activeSubCategory = 'all';
  state.priceFilter = 'all';
  state.sortBy = 'newest';
  state.searchQuery = '';
  state.locationFilter = 'all';
  localStorage.setItem('mithra_selected_location_filter', 'all');
  const sInput = document.getElementById('searchInput');
  if (sInput) sInput.value = '';
  const pf = document.getElementById('priceFilterSelect');
  if (pf) pf.value = 'all';
  const sf = document.getElementById('sortFilterSelect');
  if (sf) sf.value = 'newest';
  const locEl = document.getElementById('headerLocation');
  if (locEl) locEl.textContent = state.lang === 'ta' ? 'தென்காசி' : 'Tenkasi';
  document.querySelectorAll('.ribbon-link').forEach(link => link.classList.remove('active'));
  const favBtn = document.getElementById('headerFavBtn');
  if (favBtn) favBtn.classList.toggle('active', Boolean(state.onlyFavorites));
  renderCategories();
  renderSubcategoryChips();
  renderProperties();
}

function scrollToFeedSection() {
  const target = document.querySelector('.main-feed-section') || document.getElementById('latestGrid');
  if (target && typeof target.scrollIntoView === 'function') {
    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  } else if (typeof window !== 'undefined' && typeof window.scrollTo === 'function') {
    window.scrollTo({ top: 700, behavior: 'smooth' });
  }
}

function selectFooterCategory(catId) {
  if (isAdDetailPage()) {
    window.location.href = `index.html?category=${encodeURIComponent(catId || 'all')}`;
    return;
  }
  state.onlyFavorites = false;
  state.activeCategory = catId || 'all';
  state.activeSubCategory = 'all';
  document.querySelectorAll('.ribbon-link').forEach(link => {
    const linkCat = link.getAttribute('data-cat');
    link.classList.toggle('active', Boolean(linkCat && linkCat === state.activeCategory));
  });
  const favBtn = document.getElementById('headerFavBtn');
  if (favBtn) favBtn.classList.toggle('active', false);
  renderCategories();
  renderSubcategoryChips();
  renderProperties();
  scrollToFeedSection();
}

function filterByLocation(loc) {
  if (isAdDetailPage()) {
    window.location.href = `index.html?location=${encodeURIComponent(loc || 'all')}`;
    return;
  }
  state.onlyFavorites = false;
  const favBtn = document.getElementById('headerFavBtn');
  if (favBtn) favBtn.classList.toggle('active', false);
  selectHeaderLocation(loc, loc);
  scrollToFeedSection();
}

// --- 3. Property Data Fetching & Rendering ---
async function fetchProperties() {
  try {
    const res = await fetch('api/properties.php');
    const data = await res.json();
    if (data.success && data.properties) {
      state.properties = data.properties;
    } else {
      loadFallbackProperties();
    }
  } catch (err) {
    console.warn('API error, using local fallback:', err);
    loadFallbackProperties();
  }
  renderProperties();
}

function loadFallbackProperties() {
  const now = Date.now();
  const iso = (daysAgo = 0) => new Date(now - daysAgo * 86400000).toISOString();
  state.properties = [
    {
      id: 'fb_ad_1',
      title: 'Maruti Suzuki Swift VXi 2021 • Single Owner',
      propertyType: 'Cars',
      rentalSubType: 'Maruti Suzuki',
      price: 545000,
      location: 'Tenkasi New Bus Stand, Tenkasi',
      landmark: '2021 • 28,400 km • Petrol',
      furnishingStatus: 'Like New',
      landFeatures: ['Single Owner', 'ABS & Airbags', 'Comprehensive Insurance'],
      imageUrls: ['/assets/images/cat_car.jpg'],
      isVerified: true,
      isFeatured: true,
      postedDate: iso(0),
      status: 'active',
      agent: { name: 'Karthik Motors', phone: '+91 99421 01990' }
    },
    {
      id: 'fb_ad_2',
      title: 'Apple iPhone 15 Pro 256GB (Blue Titanium)',
      propertyType: 'Mobiles',
      rentalSubType: 'Apple iPhone',
      price: 78500,
      location: 'Main Bazaar, Tenkasi',
      landmark: '256 GB • Battery 96% • Bill & Box',
      furnishingStatus: 'Like New',
      landFeatures: ['Under Warranty', 'Original Box & Cable', 'No Scratches'],
      imageUrls: ['/assets/images/cat_mobile.jpg'],
      isVerified: true,
      isFeatured: true,
      postedDate: iso(0),
      status: 'active',
      agent: { name: 'Arjun Mobile Zone', phone: '+91 98421 55678' }
    },
    {
      id: 'fb_ad_3',
      title: 'Royal Enfield Classic 350 Dual Channel 2022',
      propertyType: 'Bikes',
      rentalSubType: 'Royal Enfield',
      price: 168000,
      location: 'Courtallam Road, Tenkasi',
      landmark: '2022 • 14,200 km • Signals Edition',
      furnishingStatus: 'Good',
      landFeatures: ['Dual Channel ABS', 'Showroom Service', 'TN 76 Reg'],
      imageUrls: ['/assets/images/cat_bike.jpg'],
      isVerified: true,
      isFeatured: true,
      postedDate: iso(1),
      status: 'active',
      agent: { name: 'Suresh Rider', phone: '+91 94431 22334' }
    },
    {
      id: 'fb_ad_4',
      title: 'Dell XPS 13 Core i7 16GB RAM + Sony 55" 4K Smart TV',
      propertyType: 'Electronics',
      rentalSubType: 'Computers & Laptops',
      price: 46500,
      location: 'Surandai, Tenkasi',
      landmark: 'Intel i7 • 16GB / 512GB SSD',
      furnishingStatus: 'Used - Excellent',
      landFeatures: ['16GB RAM', '512GB NVMe SSD', 'Original Charger'],
      imageUrls: ['/assets/images/cat_electronics.jpg'],
      isVerified: true,
      isFeatured: false,
      postedDate: iso(1),
      status: 'active',
      agent: { name: 'TechCare Systems', phone: '+91 97890 11223' }
    },
    {
      id: 'prop_1',
      title: '3 BHK Modern Independent Luxury Villa',
      propertyType: 'House',
      price: 8800000,
      location: 'Surandai Road, Tenkasi',
      areaSqFt: 2150,
      landUnitValue: 5,
      landUnit: 'Cent',
      facing: 'North-East',
      imageUrls: ['assets/images/rec_house.png'],
      isVerified: true,
      isFeatured: true,
      postedDate: iso(2),
      status: 'active',
      agent: { name: 'Rajesh Kumar', phone: '+91 98401 23456' }
    },
    {
      id: 'prop_2',
      title: 'Prime 10 Cents DTCP Residential Plot',
      propertyType: 'Land',
      price: 2500000,
      location: 'Courtallam Main Road, Tenkasi',
      areaSqFt: 4360,
      landUnitValue: 10,
      landUnit: 'Cent',
      facing: 'East',
      imageUrls: ['assets/images/rec_land.png'],
      isVerified: true,
      isFeatured: false,
      postedDate: iso(2),
      status: 'active',
      agent: { name: 'Murugan', phone: '+91 99421 01990' }
    },
    {
      id: 'fb_ad_5',
      title: 'Solid Teak Wood 6-Seater L-Shape Sofa Set',
      propertyType: 'Furniture',
      rentalSubType: 'Sofa & Dining',
      price: 28000,
      location: 'Sankarankovil Road, Tenkasi',
      landmark: 'Pure Teak Wood • 1 Year Old',
      furnishingStatus: 'Like New',
      landFeatures: ['6 Seater', 'Center Table Included'],
      imageUrls: ['/assets/images/cat_furniture.jpg'],
      isVerified: true,
      isFeatured: false,
      postedDate: iso(3),
      status: 'active',
      agent: { name: 'Lakshmi Furnitures', phone: '+91 99421 01990' }
    },
    {
      id: 'fb_ad_6',
      title: 'Office Accountant & Billing Executive (Full Time)',
      propertyType: 'Jobs',
      rentalSubType: 'Data Entry & Back Office',
      price: 22000,
      location: 'Tenkasi Town, Tenkasi',
      landmark: 'Full Time • Tally & Excel Required',
      approvalType: 'Immediate Joining',
      landFeatures: ['Day Shift', 'PF + ESI Bonus'],
      imageUrls: ['/assets/images/cat_jobs.jpg'],
      isVerified: true,
      isFeatured: false,
      postedDate: iso(1),
      status: 'active',
      agent: { name: 'Mithra Traders HR', phone: '+91 99421 01990' }
    }
  ];
}

function isMonthlyListing(p) {
  const type = (p && p.propertyType ? p.propertyType : '').toLowerCase();
  return type.includes('rental') || type.includes('lease') || type.includes('job') || type.includes('வாடகை');
}

function isRealEstateListing(p) {
  const type = (p && p.propertyType ? p.propertyType : '').toLowerCase();
  if (type.includes('commercial vehicle')) return false;
  return ['house', 'villa', 'land', 'plot', 'farm', 'thottam', 'shop', 'office', 'apartment', 'flat', 'rental', 'lease'].some(k => type.includes(k)) || type === 'commercial';
}

function formatPrice(amount, isMonthly = false) {
  if (!amount || isNaN(amount) || Number(amount) <= 0) {
    return state.lang === 'ta' ? 'விலை பேசலாம்' : 'Price on Call';
  }
  const num = Math.round(Number(amount));
  const suffix = isMonthly ? (state.lang === 'ta' ? '/மாதம்' : '/mo') : '';
  return `₹ ${num.toLocaleString('en-IN')}${suffix}`;
}

function getAreaDisplay(p) {
  if (p.landUnitValue && p.landUnit) {
    const unitName = state.lang === 'ta' && p.landUnit.toLowerCase() === 'cent' ? 'சென்ட்' : p.landUnit;
    return `${p.landUnitValue} ${unitName}`;
  }
  return `${p.areaSqFt || 0} sq.ft`;
}

const CATEGORY_IMAGE_MAP = [
  { keys: ['commercial vehicle', 'truck', 'pickup', 'auto', 'tractor', 'spare'], img: '/assets/images/cat_commercial.jpg' },
  { keys: ['bike', 'scooter', 'motorcycle', 'cycle'], img: '/assets/images/cat_bike.jpg' },
  { keys: ['car'], img: '/assets/images/cat_car.jpg' },
  { keys: ['mobile', 'phone', 'tablet'], img: '/assets/images/cat_mobile.jpg' },
  { keys: ['electronic', 'appliance', 'laptop', 'tv', 'fridge', 'camera'], img: '/assets/images/cat_electronics.jpg' },
  { keys: ['job', 'hiring'], img: '/assets/images/cat_jobs.jpg' },
  { keys: ['furniture', 'sofa', 'bed', 'wardrobe'], img: '/assets/images/cat_furniture.jpg' },
  { keys: ['fashion', 'watch', 'shoe'], img: '/assets/images/cat_fashion.jpg' },
  { keys: ['book', 'sport', 'hobbi', 'gym', 'guitar', 'music'], img: '/assets/images/cat_hobbies.jpg' },
  { keys: ['pet', 'dog', 'bird', 'fish'], img: '/assets/images/cat_pets.jpg' },
  { keys: ['service', 'repair', 'painter', 'mover'], img: '/assets/images/cat_services.jpg' },
  { keys: ['house', 'villa'], img: 'assets/images/rec_house.png' },
  { keys: ['land', 'plot'], img: 'assets/images/rec_land.png' },
  { keys: ['farm', 'garden', 'தோட்டம்', 'thottam'], img: 'assets/images/rec_farm.png' },
  { keys: ['apartment', 'flat'], img: 'assets/images/rec_apartment.png' },
  { keys: ['rental', 'lease', 'வாடகை'], img: 'assets/images/rec_rental.png' },
  { keys: ['shop', 'office', 'commercial'], img: 'assets/images/cat_shop.png' }
];

function normalizeImageUrl(u) {
  if (!u || typeof u !== 'string') return '';
  let clean = u.startsWith('../') ? u.slice(3) : u;
  clean = clean.replace(/\/assets\/images\/olx_([a-z]+)\.(jpg|png|webp)/i, '/assets/images/cat_$1.$2');
  clean = clean.replace(/^assets\/images\/olx_([a-z]+)\.(jpg|png|webp)/i, 'assets/images/cat_$1.$2');
  return clean;
}

function slugifyAdText(text) {
  return String(text || '')
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');
}

function buildAdUrl(prop) {
  if (!prop || !prop.id) return 'index.html';
  const slugTitle = slugifyAdText(prop.title);
  const catSlug = slugifyAdText(prop.propertyType) || 'listing';
  const citySlug = slugifyAdText(prop.city || (prop.location || '').split(',')[0] || 'tenkasi');
  let slug = slugTitle || catSlug;
  if (citySlug && !slug.includes(citySlug)) slug = `${slug}-${citySlug}`;
  if (slug.length > 72) slug = slug.slice(0, 72).replace(/-+$/, '');
  return `ad.php?slug=${encodeURIComponent(slug || 'classified-ad')}&id=${encodeURIComponent(prop.id)}`;
}

function getPropertyImages(p) {
  const list = Array.isArray(p.imageUrls) ? p.imageUrls.map(normalizeImageUrl).filter(Boolean) : [];
  if (list.length > 0) return list;
  if (p.imageUrl) return [normalizeImageUrl(p.imageUrl)];
  const type = (p.propertyType || '').toLowerCase();
  const match = CATEGORY_IMAGE_MAP.find(entry => entry.keys.some(k => type.includes(k)));
  return [match ? match.img : 'assets/images/rec_house.png'];
}

function getPropertyImage(p) {
  return getPropertyImages(p)[0];
}

function getCardHighlightSpec(p) {
  if (p.landmark && String(p.landmark).trim()) {
    return escapeHtml(String(p.landmark).trim());
  }
  if (isRealEstateListing(p)) {
    const area = getAreaDisplay(p);
    const facing = p.facing ? ` • ${escapeHtml(p.facing)} Facing` : '';
    return `${escapeHtml(area)}${facing}`.trim() || escapeHtml(p.propertyType || 'Property');
  }
  return escapeHtml([p.rentalSubType, p.furnishingStatus].filter(Boolean).join(' • ') || p.propertyType || 'For Sale');
}

function formatCardDate(dateStr) {
  if (!dateStr) return state.lang === 'ta' ? 'இன்று' : 'TODAY';
  const d = new Date(dateStr);
  if (isNaN(d.getTime())) return state.lang === 'ta' ? 'சமீபத்தில்' : 'RECENT';
  const now = new Date();
  const diffDays = Math.floor((now.setHours(0,0,0,0) - new Date(d).setHours(0,0,0,0)) / 86400000);
  if (diffDays <= 0) return state.lang === 'ta' ? 'இன்று' : 'TODAY';
  if (diffDays === 1) return state.lang === 'ta' ? 'நேற்று' : 'YESTERDAY';
  const months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
  return `${months[d.getMonth()]} ${String(d.getDate()).padStart(2, '0')}`;
}

function buildCardHtml(p, isFeaturedCard = false) {
  const isFav = state.favorites.includes(p.id);
  const priceFormatted = formatPrice(p.price, isMonthlyListing(p));
  const specLine = getCardHighlightSpec(p);
  const locationShort = (p.location || 'TENKASI').split(',')[0].toUpperCase();
  const isPremium = p.isPremium === true || p.isPremium === 1 || p.isPremium === '1' || p.isPremium === 'true';
  const hasFeatured = Boolean(p.isFeatured || isFeaturedCard);
  const dateLabel = formatCardDate(p.postedDate || p.createdAt);

  return `
    <a href="${buildAdUrl(p)}" class="mp-property-card ${hasFeatured ? 'is-featured-card' : ''} ${isPremium ? 'premium-card' : ''}">
      <div class="card-top-thumbnail">
        <img src="${getPropertyImage(p)}" alt="${escapeHtml(p.title)}" loading="lazy">
        ${hasFeatured ? `<div class="badge-hot-tag">FEATURED</div>` : ''}
        <button type="button" class="card-favorite-icon ${isFav ? 'active' : ''}" onclick="toggleFavorite(event, '${p.id}')" title="Save Favorite" aria-label="Favorite">
          ${isFav
            ? `<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>`
            : `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>`
          }
        </button>
      </div>
      <div class="card-content-wrap">
        <div>
          <div class="card-price-row">
            <div class="card-price-text ${isPremium ? 'premium-price' : ''}">${priceFormatted}</div>
            ${isPremium
              ? `<span class="card-inline-tag tag-premium">⭐ PREMIUM</span>`
              : (p.isVerified ? `<span class="card-inline-tag tag-free">✓ ${state.lang === 'ta' ? 'சரிபார்க்கப்பட்டது' : 'VERIFIED'}</span>` : '')
            }
          </div>
          <div class="card-specs-line">${specLine}</div>
          <div class="card-title-text" title="${escapeHtml(p.title)}">${escapeHtml(p.title)}</div>
        </div>
        <div class="card-footer-info">
          <span class="card-footer-loc">${escapeHtml(locationShort)}</span>
          <span class="card-footer-date">${dateLabel}</span>
        </div>
      </div>
    </a>
  `;
}

function renderProperties() {
  const searchQ = state.searchQuery.toLowerCase().trim();
  const cat = state.activeCategory;
  const subCat = state.activeSubCategory || 'all';

  let minPrice = 0;
  let maxPrice = Infinity;
  if (state.priceFilter && state.priceFilter.includes('-')) {
    const [lo, hi] = state.priceFilter.split('-').map(Number);
    if (!isNaN(lo)) minPrice = lo;
    if (!isNaN(hi)) maxPrice = hi;
  }

  let filtered = state.properties.filter(p => {
    const status = (p.status || 'active').toLowerCase();
    if (status !== 'active') return false;
    if (state.onlyFavorites && !state.favorites.includes(p.id)) return false;

    if (!matchesCategory(p, cat, subCat)) return false;

    if (state.locationFilter && state.locationFilter !== 'all') {
      if (!matchesLocationFilter(p, state.locationFilter)) return false;
    }

    const priceNum = Number(p.price || 0);
    if (state.priceFilter && state.priceFilter !== 'all') {
      if (priceNum < minPrice || priceNum > maxPrice) return false;
    }

    if (searchQ) {
      const hay = `${p.title || ''} ${p.location || ''} ${p.propertyType || ''} ${p.landmark || ''} ${p.rentalSubType || ''} ${p.description || ''} ${(p.landFeatures || []).join(' ')}`.toLowerCase();
      if (!hay.includes(searchQ)) return false;
    }
    return true;
  });

  if (state.sortBy === 'price_asc') {
    filtered.sort((a, b) => Number(a.price || 0) - Number(b.price || 0));
  } else if (state.sortBy === 'price_desc') {
    filtered.sort((a, b) => Number(b.price || 0) - Number(a.price || 0));
  } else {
    filtered.sort((a, b) => new Date(b.postedDate || b.createdAt || 0) - new Date(a.postedDate || a.createdAt || 0));
  }

  const clearBtn = document.getElementById('clearFiltersBtn');
  if (clearBtn) {
    const hasFilters = cat !== 'all' || state.priceFilter !== 'all' || state.sortBy !== 'newest' || state.onlyFavorites || Boolean(searchQ) || (state.locationFilter && state.locationFilter !== 'all');
    clearBtn.style.display = hasFilters ? 'inline-flex' : 'none';
  }

  // 1. Featured Section
  const featured = filtered.filter(p => p.isFeatured);
  const featuredSection = document.getElementById('featuredSection');
  const featuredContainer = document.getElementById('featuredContainer');

  if (featuredContainer && featuredSection) {
    if (featured.length > 0 && cat === 'all' && state.priceFilter === 'all' && !searchQ && !state.onlyFavorites) {
      featuredSection.style.display = 'block';
      featuredContainer.innerHTML = featured.map(p => buildCardHtml(p, true)).join('');
    } else {
      featuredSection.style.display = 'none';
    }
  }

  // 2. Main 4-Column Marketplace Grid Feed
  const feedContainer = document.getElementById('latestGrid');
  const feedCount = document.getElementById('feedCount');
  if (feedCount) feedCount.textContent = `${filtered.length} ${t('sec_available')}`;

  if (feedContainer) {
    if (filtered.length === 0) {
      feedContainer.innerHTML = `
        <div style="grid-column: 1 / -1; text-align: center; padding: 40px 16px; background: #FFFFFF; border-radius: 8px; border: 1px solid #D8DFE0;">
          <div style="font-size: 48px; margin-bottom: 8px;">🔍</div>
          <div style="font-size: 16px; font-weight: 700; color: #1E293B;">${t('sec_no_props')}</div>
          <button class="lang-btn" style="margin-top: 12px;" onclick="showAllCategories()">${t('sec_show_all')}</button>
        </div>
      `;
      return;
    }

    feedContainer.innerHTML = filtered.map(p => buildCardHtml(p, false)).join('');
  }
}

// --- 4. Favorites Toggle ---
function toggleFavorite(event, propId) {
  if (event) {
    if (typeof event.preventDefault === 'function') event.preventDefault();
    if (typeof event.stopPropagation === 'function') event.stopPropagation();
  }
  const idx = state.favorites.indexOf(propId);
  if (idx >= 0) {
    state.favorites.splice(idx, 1);
  } else {
    state.favorites.push(propId);
  }
  localStorage.setItem('tenkasi_favs', JSON.stringify(state.favorites));
  renderProperties();
  syncAdPageFavorites();
}

function showFavorites() {
  if (state.favorites.length === 0) {
    alert(state.lang === 'ta' ? 'விருப்பமான விளம்பரம் எதுவும் சேர்க்கப்படவில்லை. கார்டில் உள்ள ♥ ஐகானை தட்டவும்.' : 'No saved favorites yet. Tap the heart icon on any listing.');
    return;
  }
  state.onlyFavorites = !state.onlyFavorites;
  state.activeCategory = 'all';
  state.searchQuery = '';
  const favBtn = document.getElementById('headerFavBtn');
  if (favBtn) favBtn.classList.toggle('active', state.onlyFavorites);
  renderCategories();
  renderProperties();
}

// --- 5. Search Bar & Voice Search Handling ---
const SEARCH_HINTS_EN = ['Search "Cars"', 'Search "Mobiles"', 'Search "Jobs"', 'Search "Bikes"', 'Search "Properties"'];
const SEARCH_HINTS_TA = ['தேடுக "கார்கள்"', 'தேடுக "மொபைல்கள்"', 'தேடுக "வேலைவாய்ப்பு"', 'தேடுக "பைக்"', 'தேடுக "சொத்துக்கள்"'];

function initSearch() {
  const input = document.getElementById('searchInput');
  if (!input) return;
  if (state.searchQuery && !input.value) {
    input.value = state.searchQuery;
  }
  input.addEventListener('input', (e) => {
    if (isAdDetailPage()) return;
    state.searchQuery = e.target.value;
    renderProperties();
  });
  input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && isAdDetailPage()) {
      e.preventDefault();
      submitHeaderSearch();
    }
  });
  let hintIdx = 0;
  setInterval(() => {
    if (document.activeElement === input || input.value) return;
    hintIdx = (hintIdx + 1) % SEARCH_HINTS_EN.length;
    input.placeholder = state.lang === 'ta' ? SEARCH_HINTS_TA[hintIdx] : SEARCH_HINTS_EN[hintIdx];
  }, 3000);
}

function startVoiceSearch() {
  const input = document.getElementById('searchInput');
  const btn = document.getElementById('voiceSearchBtn');
  const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (!SpeechRec) {
    if (input) input.focus();
    return;
  }
  try {
    const recognition = new SpeechRec();
    recognition.lang = state.lang === 'ta' ? 'ta-IN' : 'en-IN';
    recognition.interimResults = false;
    recognition.maxAlternatives = 1;
    if (btn) btn.style.color = '#E53935';
    recognition.onresult = (ev) => {
      const spoken = ev.results?.[0]?.[0]?.transcript || '';
      if (input) {
        input.value = spoken;
        state.searchQuery = spoken;
        renderProperties();
      }
    };
    recognition.onend = () => { if (btn) btn.style.color = ''; };
    recognition.onerror = () => {
      if (btn) btn.style.color = '';
      if (input) input.focus();
    };
    recognition.start();
  } catch (err) {
    if (input) input.focus();
  }
}

// --- 6. Property Detail Modal ---
function renderDetailSpecsGrid(prop) {
  const isTa = state.lang === 'ta';
  const type = (prop.propertyType || '').toLowerCase();
  let rows = [];
  if (isRealEstateListing(prop)) {
    rows = [
      { label: isTa ? 'சொத்து வகை (Type)' : 'Property Type', val: prop.propertyType || 'House' },
      { label: isTa ? 'நில அளவு (Area)' : 'Area', val: getAreaDisplay(prop) || 'Standard' },
      { label: isTa ? 'திசை (Facing)' : 'Facing', val: prop.facing || 'East' },
      { label: isTa ? 'அங்கீகாரம் (Approval)' : 'Approval', val: prop.approvalType || 'Patta / Approved' }
    ];
  } else if (type.includes('job')) {
    rows = [
      { label: isTa ? 'பிரிவு (Category)' : 'Category', val: prop.rentalSubType || 'Jobs' },
      { label: isTa ? 'பணி விவரம் (Role / Shift)' : 'Role / Shift', val: prop.landmark || 'Full Time' },
      { label: isTa ? 'தகுதி / நிலை (Experience)' : 'Experience', val: prop.furnishingStatus || 'Fresher / Experienced' },
      { label: isTa ? 'வேலை வகை (Joining)' : 'Joining', val: prop.approvalType || 'Immediate Joining' }
    ];
  } else if (['car', 'bike', 'scooter', 'motorcycle', 'commercial vehicle', 'truck', 'pickup'].some(k => type.includes(k))) {
    rows = [
      { label: isTa ? 'வாகன வகை (Brand / Model)' : 'Brand / Model', val: prop.rentalSubType || prop.propertyType },
      { label: isTa ? 'சிறப்பு விவரம் (Specs)' : 'Key Specs', val: prop.landmark || 'Well Maintained' },
      { label: isTa ? 'நிலை (Condition)' : 'Condition', val: prop.furnishingStatus || 'Used - Good' },
      { label: isTa ? 'பதிவு / இடம் (Location)' : 'Location', val: (prop.location || 'Tenkasi').split(',')[0] }
    ];
  } else {
    rows = [
      { label: isTa ? 'பிரிவு (Category)' : 'Category', val: prop.propertyType || 'Classified' },
      { label: isTa ? 'வகை / பிராண்ட் (Sub-Category)' : 'Sub-Category', val: prop.rentalSubType || 'Standard' },
      { label: isTa ? 'முக்கிய விவரம் (Highlights)' : 'Highlights', val: prop.landmark || 'Original Quality' },
      { label: isTa ? 'நிலை (Condition)' : 'Condition', val: prop.furnishingStatus || 'Like New' }
    ];
  }

  return `
    <div class="detail-specs-grid">
      ${rows.map(r => `
        <div class="detail-spec-item">
          <span class="detail-spec-label">${r.label}</span>
          <span class="detail-spec-val">${escapeHtml(r.val || '--')}</span>
        </div>
      `).join('')}
    </div>
  `;
}

function openPropertyDetail(propId) {
  const prop = state.properties.find(p => p.id == propId);
  if (isAdDetailPage() && window.__CURRENT_AD__ && String(window.__CURRENT_AD__.id) === String(propId)) {
    hydrateAdDetailPage();
    return;
  }
  if (prop) {
    window.location.href = buildAdUrl(prop);
    return;
  }
  if (propId) {
    window.location.href = `ad.php?id=${encodeURIComponent(propId)}`;
  }
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) modal.classList.remove('active');
}

// --- 7. Land Unit Calculator ---
function openCalculatorModal() {
  const modal = document.getElementById('calculatorModal');
  if (modal) modal.classList.add('active');
}

function initCalculator() {
  const valInput = document.getElementById('calcInputVal');
  const unitSelect = document.getElementById('calcInputUnit');
  if (!valInput || !unitSelect) return;

  const calculate = () => {
    const val = parseFloat(valInput.value) || 0;
    const unit = unitSelect.value;
    let sqft = 0;

    switch (unit) {
      case 'cent': sqft = val * 435.6; break;
      case 'kuzhi': sqft = val * 144.0; break;
      case 'acre': sqft = val * 43560.0; break;
      case 'ground': sqft = val * 2400.0; break;
      case 'hectare': sqft = val * 107639.1; break;
      case 'sqft': default: sqft = val; break;
    }

    document.getElementById('resCent').textContent = (sqft / 435.6).toFixed(2);
    document.getElementById('resKuzhi').textContent = (sqft / 144.0).toFixed(2);
    document.getElementById('resAcre').textContent = (sqft / 43560.0).toFixed(4);
    document.getElementById('resGround').textContent = (sqft / 2400.0).toFixed(2);
    document.getElementById('resHectare').textContent = (sqft / 107639.1).toFixed(4);
    document.getElementById('resSqft').textContent = sqft.toLocaleString('en-IN', { maximumFractionDigits: 1 });
  };

  valInput.addEventListener('input', calculate);
  unitSelect.addEventListener('change', calculate);
  calculate();
}

// --- 8. Buyer Requirements Board ---
async function fetchRequirements() {
  try {
    const res = await fetch('api/requirements.php');
    const data = await res.json();
    if (data.success && data.requirements) {
      state.requirements = data.requirements;
    } else {
      loadFallbackRequirements();
    }
  } catch (err) {
    loadFallbackRequirements();
  }
}

function loadFallbackRequirements() {
  state.requirements = [
    {
      id: 'req_1',
      title: 'Wanted: 5 Cent DTCP Approved Residential Plot',
      category: 'Land / Plot',
      budget: '₹ 20 Lakhs',
      location: 'Surandai or Tenkasi',
      buyerName: 'Karthik (Buyer)',
      phone: '+91 98401 11223'
    },
    {
      id: 'req_2',
      title: 'Wanted: 1 Acre Agricultural Farmland with Well Irrigation',
      category: 'Farmland',
      budget: '₹ 40 Lakhs',
      location: 'Around Shenkottai',
      buyerName: 'Radhakrishnan',
      phone: '+91 94432 44556'
    }
  ];
}

function formatRequirementBudgetRange(r) {
  if (r.budget) return escapeHtml(r.budget);
  const bMin = Number(r.budgetMin ?? r.budget_min ?? 0);
  const bMax = Number(r.budgetMax ?? r.budget_max ?? 0);
  if (bMin > 0 && bMax > 0) return `${formatPrice(bMin)} - ${formatPrice(bMax)}`;
  if (bMax > 0) return `Up to ${formatPrice(bMax)}`;
  if (bMin > 0) return `From ${formatPrice(bMin)}`;
  return state.lang === 'ta' ? 'பேசிக்கலாம்' : 'Negotiable';
}

function openBuyerBoardModal() {
  const modal = document.getElementById('buyerBoardModal');
  const container = document.getElementById('buyerBoardList');
  if (!modal || !container) return;

  if (!Array.isArray(state.requirements) || state.requirements.length === 0) {
    loadFallbackRequirements();
  }

  container.innerHTML = state.requirements.map(r => {
    const cat = r.category || r.propertyType || r.property_type || 'Requirement';
    const budgetText = formatRequirementBudgetRange(r);
    const sizeNote = r.preferredSize || r.preferred_size || '';
    const title = r.title || r.description || sizeNote || `${cat} Wanted`;
    const loc = r.location || r.targetLocation || r.target_location || 'Tenkasi';
    const buyer = r.buyerName || r.userName || r.user_name || 'Buyer';
    const rawPhone = r.phone || r.userPhone || r.user_phone || '+91 99421 01990';
    const cleanTel = rawPhone.replace(/[^0-9+]/g, '');

    return `
      <div class="buyer-req-card">
        <div class="req-header">
          <span class="req-badge">${escapeHtml(cat)}</span>
          <span class="req-budget">${budgetText}</span>
        </div>
        <div class="req-title">${escapeHtml(title)}</div>
        ${sizeNote && r.description ? `<div style="font-size:12px; color:#059669; font-weight:700; margin-bottom:4px;">📐 ${escapeHtml(sizeNote)}</div>` : ''}
        <div class="req-location">📍 ${escapeHtml(loc)} • ${escapeHtml(buyer)}</div>
        <a href="tel:${escapeHtml(cleanTel)}" class="req-contact-btn">📞 ${state.lang === 'ta' ? 'தொடர்பு கொள்ள (Contact Buyer)' : 'Call Buyer'} (${escapeHtml(rawPhone)})</a>
      </div>
    `;
  }).join('');

  modal.classList.add('active');
}

// --- 9. Post Free Ad Wizard Modal ---
function openPostAdModal(category) {
  const modal = document.getElementById('postAdModal');
  if (!modal) {
    window.location.href = `index.html?action=sell${category ? `&category=${encodeURIComponent(category)}` : ''}`;
    return;
  }

  state.sellUploadedPhotos = [];
  renderSellPhotoPreviews();
  renderSellCategoryPicker();

  if (category) {
    const low = String(category).toLowerCase();
    const realEstateTypes = ['house', 'land', 'farmland', 'shop', 'apartment', 'rental'];
    if (realEstateTypes.includes(low)) {
      selectSellCategory('properties', category);
    } else {
      const catObj = CATEGORIES.find(c => c.id === low || c.apiType.toLowerCase() === low || c.nameEn.toLowerCase() === low);
      if (catObj) selectSellCategory(catObj.id);
      else showSellStep1();
    }
  } else {
    showSellStep1();
  }

  modal.classList.add('active');
}

function handlePropertyTypeChange(type) {
  const houseSec = document.getElementById('houseSpecificSection');
  const landSec = document.getElementById('landSpecificSection');
  const farmSec = document.getElementById('farmSpecificSection');
  const aptSec = document.getElementById('apartmentSpecificSection');
  const rentalSec = document.getElementById('rentalSpecificSection');
  const titleInput = document.getElementById('postAdTitleInput');

  if (houseSec) houseSec.style.display = type === 'House' ? 'block' : 'none';
  if (landSec) landSec.style.display = type === 'Land' ? 'block' : 'none';
  if (farmSec) farmSec.style.display = type === 'Farmland' ? 'block' : 'none';
  if (aptSec) aptSec.style.display = type === 'Apartment' ? 'block' : 'none';
  if (rentalSec) rentalSec.style.display = type === 'Rental' ? 'block' : 'none';

  const priceLabel = document.getElementById('postAdPriceLabel');
  if (priceLabel) {
    const isTa = state.lang === 'ta';
    priceLabel.textContent = type === 'Rental'
      ? (isTa ? 'மாத வாடகை ₹ (Monthly Rent)*' : 'Monthly Rent ₹*')
      : (isTa ? 'விலை ₹ (Price)*' : 'Price ₹*');
  }

  if (titleInput) {
    if (type === 'House') {
      titleInput.value = '2 BHK Independent House - 1200 Sq.Ft for Sale';
    } else if (type === 'Land') {
      titleInput.value = 'DTCP Approved 10 Cents Residential Plot for Sale';
    } else if (type === 'Farmland') {
      titleInput.value = '2 Acre Agricultural Farmland with Borewell & Free EB';
    } else if (type === 'Apartment') {
      titleInput.value = '2 BHK Luxury Apartment - 1050 Sq.Ft for Sale';
    } else if (type === 'Rental') {
      titleInput.value = 'House / Shop for Rent or Lease - ₹8,500/mo';
    } else if (type === 'Shop') {
      titleInput.value = 'Main Bazaar Commercial Shop / Office for Sale';
    }
  }
}

async function handlePostAdSubmit(event) {
  event.preventDefault();
  const form = event.target;
  const submitBtn = document.getElementById('submitPostAdBtn');
  if (submitBtn) {
    submitBtn.disabled = true;
    submitBtn.innerHTML = state.lang === 'ta' ? '⏳ சமர்ப்பிக்கப்படுகிறது...' : '⏳ Submitting Ad...';
  }
  const formData = new FormData(form);
  const mainCatId = (formData.get('mainCategory') || 'properties').toLowerCase();
  const uploadedImgs = Array.isArray(state.sellUploadedPhotos) ? [...state.sellUploadedPhotos] : [];
  const manualImageUrl = (formData.get('imageUrl') || '').toString().trim();
  const finalImageUrls = uploadedImgs.length > 0 ? uploadedImgs : (manualImageUrl ? [manualImageUrl] : []);

  let payload;
  if (mainCatId === 'properties') {
    const propType = formData.get('propertyType') || 'House';
    const isHouse = propType === 'House';
    const isLand = propType === 'Land';
    const isFarmland = propType === 'Farmland';
    const isApt = propType === 'Apartment';
    const isRental = propType === 'Rental';

    const amenities = [];
    if (isHouse) {
      form.querySelectorAll('input[name="houseAmenities"]:checked').forEach(cb => amenities.push(cb.value));
    } else if (isLand) {
      form.querySelectorAll('input[name="landAmenities"]:checked').forEach(cb => amenities.push(cb.value));
    } else if (isFarmland) {
      form.querySelectorAll('input[name="farmWaterEb"]:checked').forEach(cb => amenities.push(cb.value));
      if (formData.get('hasTrees') === 'Yes') amenities.push('Trees: ' + (formData.get('treesDetail') || 'Yes'));
      if (formData.get('hasIncome') === 'Yes') amenities.push('Income: ' + (formData.get('incomeDetail') || 'Yes'));
    }

    let calculatedSqFt = 1200;
    let unitVal = 10;
    let unit = 'Cent';
    let bedrooms = null;
    let subType = null;
    let approval = 'Standard';
    let loanOk = true;
    let facing = 'East';

    if (isHouse) {
      calculatedSqFt = Number(formData.get('builtAreaSqFt') || 1200);
      bedrooms = Number(formData.get('houseBhk') || 2);
      subType = formData.get('houseSubType') || 'Independent House';
      approval = (subType.includes('Approved') || subType.includes('அப்ரூவல்')) ? 'Approved' : 'Standard';
      facing = formData.get('facing') || 'East';
    } else if (isLand) {
      unit = formData.get('landUnit') || 'Cent';
      unitVal = Number(formData.get('landAreaValue') || 10);
      if (unit === 'Cent') calculatedSqFt = Math.round(unitVal * 435.6);
      else if (unit === 'Acre') calculatedSqFt = Math.round(unitVal * 43560);
      else if (unit === 'Kuzhi') calculatedSqFt = Math.round(unitVal * 144);
      else calculatedSqFt = Math.round(unitVal);
      approval = formData.get('landApproval') || 'DTCP Approved';
      loanOk = formData.get('landFinance') === 'Yes';
      subType = 'Land / Plot';
      facing = formData.get('landFacing') || 'East';
    } else if (isFarmland) {
      unit = formData.get('farmUnit') || 'Acre';
      unitVal = Number(formData.get('farmAreaValue') || 2);
      if (unit === 'Acre') calculatedSqFt = Math.round(unitVal * 43560);
      else if (unit === 'Cent') calculatedSqFt = Math.round(unitVal * 435.6);
      else if (unit === 'Kuzhi') calculatedSqFt = Math.round(unitVal * 144);
      else calculatedSqFt = Math.round(unitVal);
      subType = 'Agricultural Farmland';
      approval = 'Panchayat Approved';
      facing = formData.get('farmFacing') || 'East';
    } else if (isApt) {
      calculatedSqFt = Number(formData.get('aptAreaSqFt') || 1050);
      bedrooms = Number(formData.get('aptBhk') || 2);
      subType = formData.get('aptUds') ? ('UDS: ' + formData.get('aptUds')) : 'Apartment';
      approval = formData.get('aptApproval') || 'CMDA / DTCP Approved';
      facing = formData.get('aptFacing') || 'East';
      amenities.push(formData.get('aptWater') || 'Bore Water');
      if (formData.get('aptLift') === 'Yes') amenities.push('Lift Available');
    } else if (isRental) {
      subType = formData.get('rentalSubType') || 'House';
      unit = 'Rent';
      unitVal = Number(formData.get('rentalMonthlyAmount') || 8500);
      calculatedSqFt = Number(formData.get('areaSqFt') || 800);
    } else {
      calculatedSqFt = Number(formData.get('areaSqFt') || 500);
      subType = 'Shop / Commercial';
    }

    payload = {
      title: formData.get('title'),
      propertyType: propType,
      posterType: formData.get('posterType') || 'Owner',
      price: Number(formData.get('price')),
      isPriceNegotiable: formData.get('priceType') === 'Negotiable',
      location: formData.get('location'),
      areaSqFt: calculatedSqFt,
      bedrooms: bedrooms,
      rentalSubType: subType,
      furnishingStatus: isHouse ? (formData.get('houseStatus') || 'Complete / Ready to Move') : 'Unfurnished',
      approvalType: approval,
      isBankLoanAvailable: loanOk,
      landFeatures: amenities.length ? amenities : ['Borewell', 'EB Connection'],
      landUnitValue: unitVal,
      landUnit: unit,
      facing: facing,
      description: formData.get('description'),
      sellerName: formData.get('sellerName'),
      sellerPhone: formData.get('sellerPhone'),
      imageUrl: finalImageUrls[0] || '',
      imageUrls: finalImageUrls,
      isUserPosted: true,
      status: 'pending'
    };
  } else {
    const catObj = CATEGORIES.find(c => c.id === mainCatId) || { apiType: 'Classified', nameEn: 'Classified' };
    const subCat = (formData.get('sellSubCategory') || catObj.nameEn || '').toString().trim();
    const brand = (formData.get('sellBrand') || '').toString().trim();
    const year = (formData.get('sellYear') || '').toString().trim();
    const km = (formData.get('sellKm') || '').toString().trim();
    const fuelOrShift = (formData.get('sellFuel') || '').toString().trim();
    const condition = (formData.get('sellCondition') || 'Like New').toString().trim();
    const specNote = (formData.get('sellSpecNote') || '').toString().trim();

    const landmarkParts = [
      year,
      km ? `${Number(km).toLocaleString('en-IN')} km` : '',
      fuelOrShift,
      brand,
      specNote
    ].filter(Boolean);

    payload = {
      title: formData.get('title'),
      propertyType: catObj.apiType,
      posterType: formData.get('posterType') || 'Owner',
      price: Number(formData.get('price') || 0),
      isPriceNegotiable: formData.get('priceType') === 'Negotiable',
      location: formData.get('location'),
      landmark: landmarkParts.join(' • ') || subCat,
      rentalSubType: subCat,
      furnishingStatus: condition,
      approvalType: mainCatId === 'jobs' ? (fuelOrShift || 'Full Time') : condition,
      isBankLoanAvailable: false,
      landFeatures: [subCat, brand, fuelOrShift, condition, specNote].filter(Boolean),
      areaSqFt: 0,
      landUnitValue: 1,
      landUnit: mainCatId === 'jobs' ? 'Month' : 'Unit',
      facing: '',
      description: formData.get('description'),
      sellerName: formData.get('sellerName'),
      sellerPhone: formData.get('sellerPhone'),
      imageUrl: finalImageUrls[0] || '',
      imageUrls: finalImageUrls,
      isUserPosted: true,
      status: 'pending'
    };
  }

  try {
    payload.customFields = collectSellCustomFields(form);
    const res = await fetch('api/properties.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const resData = await res.json();
    if (!resData.success) {
      alert(resData.error || (state.lang === 'ta' ? 'பிழை ஏற்பட்டது. மீண்டும் முயற்சிக்கவும்.' : 'Something went wrong. Please try again.'));
      return;
    }
    closeModal('postAdModal');
    form.reset();
    state.sellUploadedPhotos = [];
    renderSellPhotoPreviews();

    const succModal = document.getElementById('postAdSuccessModal');
    if (succModal) succModal.classList.add('active');
    fetchProperties();
  } catch (err) {
    alert(state.lang === 'ta' ? 'பிழை ஏற்பட்டது. தயவுசெய்து மீண்டும் முயற்சிக்கவும்.' : 'Error submitting ad. Please try again.');
  } finally {
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.innerHTML = state.lang === 'ta' ? '✨ 100% இலவசமாக விளம்பரம் பதிவிடு (Post Now)' : '✨ Post Ad for Free';
    }
  }
}

// --- 10. Legal Advice Modal Logic ---
function openLegalAdviceModal() {
  const modal = document.getElementById('legalAdviceModal');
  if (modal) {
    const box = document.getElementById('legalAdviceSuccessBox');
    const form = document.getElementById('legalAdviceForm');
    if (box) box.style.display = 'none';
    if (form) form.style.display = 'block';
    modal.classList.add('active');
  }
}

async function handleLegalAdviceSubmit(event) {
  event.preventDefault();
  const form = event.target;
  const btn = document.getElementById('submitLegalAdviceBtn');
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = state.lang === 'ta' ? '⏳ அனுப்பப்படுகிறது...' : '⏳ Sending Request...';
  }
  const formData = new FormData(form);
  const payload = {
    name: formData.get('name'),
    phone: formData.get('phone'),
    location: formData.get('location'),
    serviceType: formData.get('serviceType'),
    notes: formData.get('notes')
  };

  try {
    const res = await fetch('api/legal_advice.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!res.ok || !data || !data.success) {
      throw new Error((data && data.message) || 'Failed to submit legal advice request');
    }
    form.reset();
    form.style.display = 'none';
    const box = document.getElementById('legalAdviceSuccessBox');
    if (box) box.style.display = 'block';
  } catch (err) {
    alert(state.lang === 'ta' ? 'சட்ட ஆலோசனை கோரிக்கை அனுப்புவதில் பிழை. வாட்ஸ்அப் வழியாக தொடர்பு கொள்ளவும்.' : 'Failed to submit legal advice request. Please contact via WhatsApp.');
  } finally {
    if (btn) {
      btn.disabled = false;
      btn.innerHTML = state.lang === 'ta' ? '<span>⚖️</span> <span>ஆலோசனை கோருக (Submit Request)</span>' : '<span>⚖️</span> <span>Submit Request</span>';
    }
  }
}

// --- 11. Google Authentication Engine (Web) ---
function updateUserAuthUI() {
  const loginBtn = document.getElementById('headerLoginBtn');
  const userText = document.getElementById('userLoginText');
  if (!loginBtn || !userText) return;

  if (state.user && state.user.isLoggedIn) {
    const shortName = state.user.name.split(' ')[0];
    userText.textContent = shortName;
    loginBtn.classList.add('logged-in');
  } else {
    userText.textContent = state.lang === 'ta' ? 'உள்நுழைக' : 'Login';
    loginBtn.classList.remove('logged-in');
  }
  if (isAdDetailPage()) hydrateAdDetailPage();
}

function openGoogleLoginModal(reason = '') {
  const modal = document.getElementById('googleLoginModal');
  const body = document.getElementById('googleLoginBody');
  if (!modal || !body) return;
  const isTa = state.lang === 'ta';

  const appInstallHtml = `
    <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid #E5E9EA; display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
      <button type="button" onclick="triggerPwaInstall()" style="padding: 9px 10px; background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; border-radius: 6px; font-size: 12px; font-weight: 800; cursor: pointer;">
        📲 ${isTa ? 'App Install செய்க' : 'Install App'}
      </button>
      <a href="https://mithraads.com/Ads_2026-12-22_15-15.apk" download="Ads_2026-12-22_15-15.apk" style="text-decoration: none; display: flex; align-items: center; justify-content: center; padding: 9px 10px; background: #F0FDF4; color: #065F46; border: 1px solid #A7F3D0; border-radius: 6px; font-size: 12px; font-weight: 800;">
        ⬇️ ${isTa ? 'Android APK' : 'Android APK'}
      </a>
    </div>
  `;

  if (state.user && state.user.isLoggedIn) {
    // Logged In View
    body.innerHTML = `
      <div style="text-align: center; padding: 10px 0;">
        <div style="width: 64px; height: 64px; border-radius: 50%; background: #002f34; color: #FFFFFF; font-size: 26px; font-weight: 800; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px auto; border: 3px solid #BFDBFE;">
          ${escapeHtml((state.user.name || 'U').charAt(0).toUpperCase())}
        </div>
        <div style="font-size: 17px; font-weight: 800; color: #0F172A;">${escapeHtml(state.user.name)}</div>
        <div style="font-size: 13px; color: #64748B; margin-top: 2px;">${escapeHtml(state.user.email)}</div>
        ${state.user.phone ? `<div style="font-size: 13px; color: #059669; font-weight: 700; margin-top: 4px;">📱 ${escapeHtml(state.user.phone)}</div>` : ''}
        <div style="display: inline-block; margin-top: 8px; background: #DCFCE7; color: #166534; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 12px;">
          ✓ Google Verified Account
        </div>

        <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 10px;">
          ${!state.user.phone ? `
            <button onclick="openUserPhoneModal(); closeModal('googleLoginModal');" style="width: 100%; background: #059669; color: #fff; border: none; padding: 11px; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer;">
              📱 ${isTa ? 'செல்போன் எண் பதிவு செய்க' : 'Add Mobile Number'}
            </button>
          ` : ''}
          <button onclick="openChatListModal(); closeModal('googleLoginModal');" style="width: 100%; background: #F7F8F9; color: #002F34; border: 1.5px solid #D8DFE0; padding: 10px; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer;">
            💬 ${isTa ? 'எனது உரையாடல்கள் (My Chats)' : 'My Chats'}
          </button>
          <button onclick="openPostAdModal(); closeModal('googleLoginModal');" style="width: 100%; background: #002f34; color: #FFFFFF; border: none; padding: 11px; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer;">
            ➕ ${isTa ? 'புதிய விளம்பரம் போடுங்க (Post Free Ad)' : 'Post a Free Ad (+ SELL)'}
          </button>
          <button onclick="handleSignOutWeb()" style="width: 100%; background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; padding: 10px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
            🚪 ${isTa ? 'கணக்கிலிருந்து வெளியேறு (Sign Out)' : 'Sign Out'}
          </button>
        </div>
        ${appInstallHtml}
      </div>
    `;
  } else {
    // Marketplace Professional Sign In View
    const bannerHtml = reason === 'contact_unlock' ? `
      <div style="background: #FFF9E6; border: 1.5px solid #FFCE32; border-radius: 6px; padding: 11px 12px; margin-bottom: 16px; text-align: left;">
        <div style="font-size: 13px; font-weight: 800; color: #002F34; display: flex; align-items: center; gap: 6px;">
          <span>🎁</span> ${isTa ? 'இலவச 3 தொடர்புகளைப் பெற உள்நுழைக!' : 'Sign in to unlock 3 FREE seller contacts!'}
        </div>
        <div style="font-size: 11.5px; color: #406367; margin-top: 3px; line-height: 1.4;">
          ${isTa ? 'விற்பனையாளரின் தொடர்பு எண்ணை இலவசமாகப் பார்க்க உங்கள் <b>Gmail</b> மூலம் உள்நுழையவும்.' : 'Sign in with <b>Google</b> to view seller phone numbers and WhatsApp directly.'}
        </div>
      </div>
    ` : '';

    body.innerHTML = `
      <div style="text-align: center; padding: 4px 4px 8px;">
        ${bannerHtml}
        <div style="display: inline-flex; margin: 0 auto 12px; border-radius: 12px; background: #FFFFFF; padding: 8px 16px; border: 1px solid #D8DFE0; align-items: center; justify-content: center;">
          <img src="assets/images/app_logo.png?v=20261223_logo" alt="mithraads.com" style="width: auto; max-width: 210px; height: 48px; object-fit: contain;">
        </div>
        <div style="font-size: 17px; font-weight: 800; color: #002F34; margin-bottom: 4px;">
          ${isTa ? 'mithraads.com உங்களை வரவேற்கிறது' : 'Welcome to mithraads.com'}
        </div>
        <div style="font-size: 12.5px; color: #406367; margin-bottom: 18px; line-height: 1.45;">
          ${isTa ? 'கார், பைக், மொபைல், சொத்து, வேலைவாய்ப்பு — 100% இலவச சந்தை' : 'Buy & Sell Cars, Bikes, Mobiles, Electronics, Properties & Jobs'}
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 18px; text-align: left;">
          <div style="background: #F7F8F9; border: 1px solid #E5E9EA; border-radius: 4px; padding: 8px 10px; font-size: 11.5px; color: #002F34; font-weight: 700;">✓ ${isTa ? '100% இலவச விளம்பரம்' : '100% Free Posting'}</div>
          <div style="background: #F7F8F9; border: 1px solid #E5E9EA; border-radius: 4px; padding: 8px 10px; font-size: 11.5px; color: #002F34; font-weight: 700;">💬 ${isTa ? 'நேரடி Buyer-Seller Chat' : 'Direct Buyer Chat'}</div>
        </div>

        <!-- Clean Bold Outlined Google Sign In Button -->
        <button onclick="triggerFirebaseGoogleSignIn()" style="width: 100%; height: 48px; background: #FFFFFF; border: 2px solid #002F34; padding: 0 16px; border-radius: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 12px; transition: background 0.15s;">
          <svg style="width: 20px; height: 20px;" viewBox="0 0 24 24">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
          </svg>
          <span style="font-size: 14.5px; font-weight: 800; color: #002F34;">Continue with Google</span>
        </button>

        <div style="font-size: 11px; color: #6C8385; margin-top: 14px; line-height: 1.45;">
          ${isTa
            ? 'தொடர்வதன் மூலம் <a href="terms.html" style="color: #002F34; font-weight: 700;">விதிமுறைகள்</a> மற்றும் <a href="privacy.html" style="color: #002F34; font-weight: 700;">தனியுரிமைக் கொள்கையை</a> ஏற்கிறீர்கள்.'
            : 'By continuing, you agree to <a href="terms.html" style="color: #002F34; font-weight: 700;">Terms</a> & <a href="privacy.html" style="color: #002F34; font-weight: 700;">Privacy Policy</a>.'
          }
        </div>
        ${appInstallHtml}
      </div>
    `;
  }

  modal.classList.add('active');
}

// --- Firebase Web Configuration (astroeleven-417fb) ---
const FIREBASE_CONFIG = {
  apiKey: "AIzaSyCqFJN_ZNMMVhrwkRUvf9ORXhadOW-s6wM",
  authDomain: "astroeleven-417fb.firebaseapp.com",
  projectId: "astroeleven-417fb",
  storageBucket: "astroeleven-417fb.firebasestorage.app",
  messagingSenderId: "448982578251"
};
const GOOGLE_WEB_CLIENT_ID = "448982578251-8ue53gfoieqr5ut3tp9u4sp697iij4kn.apps.googleusercontent.com";

// Initialize Firebase
try {
  if (typeof firebase !== 'undefined' && !firebase.apps.length) {
    firebase.initializeApp(FIREBASE_CONFIG);
  }
} catch (e) {
  console.warn('Firebase init error:', e);
}

function signInFirebaseWithGoogleIdToken(idToken) {
  if (!idToken) return;
  if (typeof firebase !== 'undefined' && firebase.auth) {
    const auth = firebase.auth();
    const credential = firebase.auth.GoogleAuthProvider.credential(idToken);
    auth.signInWithCredential(credential)
      .then((result) => {
        const user = result.user;
        handleGoogleSignInWeb(user.email, user.displayName, user.phoneNumber, user.photoURL);
      })
      .catch((error) => {
        console.warn('Firebase credential sign-in error:', error.code, error.message);
        alert((state.lang === 'ta' ? 'Google உள்நுழைவில் பிழை: ' : 'Google Sign-In error: ') + (error.message || (state.lang === 'ta' ? 'தயவுசெய்து மீண்டும் முயற்சிக்கவும்.' : 'Please try again.')));
      });
  } else {
    alert(state.lang === 'ta' ? 'Firebase Authentication ஏற்றப்படவில்லை. பக்கத்தை ரீலோட் செய்யவும்.' : 'Firebase Authentication is not loaded. Please reload the page.');
  }
}

function handleGoogleRedirectHash() {
  const hash = window.location.hash || '';
  if (!hash.includes('id_token=')) return;

  const params = new URLSearchParams(hash.substring(1));
  const idToken = params.get('id_token');
  const returnedState = params.get('state') || '';
  const expectedState = sessionStorage.getItem('google_oauth_state') || '';
  const pendingPropId = sessionStorage.getItem('google_pending_unlock');

  sessionStorage.removeItem('google_oauth_state');
  sessionStorage.removeItem('google_pending_unlock');
  history.replaceState(null, document.title, window.location.pathname + window.location.search);

  if (expectedState && returnedState !== expectedState) {
    console.warn('OAuth state mismatch');
    return;
  }
  if (pendingPropId) {
    state.pendingUnlockPropId = pendingPropId;
  }
  if (idToken) {
    signInFirebaseWithGoogleIdToken(idToken);
  }
}

function initGoogleOneTap() {
  if (state.user && state.user.isLoggedIn) return;
  const tryInit = (retries = 10) => {
    if (typeof google !== 'undefined' && google.accounts && google.accounts.id) {
      try {
        google.accounts.id.initialize({
          client_id: GOOGLE_WEB_CLIENT_ID,
          callback: (resp) => {
            if (resp && resp.credential) {
              signInFirebaseWithGoogleIdToken(resp.credential);
            }
          },
          auto_select: false,
          cancel_on_tap_outside: true,
          itp_support: true,
          use_fedcm_for_prompt: true
        });
        google.accounts.id.prompt();
      } catch (e) {
        console.warn('Google One Tap init note:', e);
      }
    } else if (retries > 0) {
      setTimeout(() => tryInit(retries - 1), 400);
    }
  };
  tryInit();
}

function triggerFirebaseGoogleSignIn() {
  // Same-window smooth OAuth redirect (no new popup window)
  const oauthState = Math.random().toString(36).substring(2) + Date.now().toString(36);
  const nonce = Math.random().toString(36).substring(2) + Math.random().toString(36).substring(2);
  sessionStorage.setItem('google_oauth_state', oauthState);
  if (state.pendingUnlockPropId) {
    sessionStorage.setItem('google_pending_unlock', state.pendingUnlockPropId);
  }

  const redirectUri = window.location.origin;
  const params = new URLSearchParams({
    client_id: GOOGLE_WEB_CLIENT_ID,
    redirect_uri: redirectUri,
    response_type: 'id_token',
    scope: 'openid email profile',
    state: oauthState,
    nonce: nonce,
    prompt: 'select_account'
  });
  window.location.assign('https://accounts.google.com/o/oauth2/v2/auth?' + params.toString());
}

function syncUserToFirestoreWeb(user) {
  if (typeof firebase !== 'undefined' && firebase.firestore) {
    try {
      const db = firebase.firestore();
      db.collection('users').doc(user.email).set({
        email: user.email,
        name: user.name,
        phone: user.phone || '',
        updatedAt: firebase.firestore.FieldValue.serverTimestamp()
      }, { merge: true }).catch(err => console.log('Firestore sync note:', err));
    } catch (_) {}
  }
}

function handleSignOutWeb() {
  if (typeof google !== 'undefined' && google.accounts && google.accounts.id) {
    try { google.accounts.id.disableAutoSelect(); } catch (_) {}
  }
  if (typeof firebase !== 'undefined' && firebase.auth) {
    try { firebase.auth().signOut(); } catch (_) {}
  }
  localStorage.removeItem('tenkasi_user');
  state.user = null;
  updateUserAuthUI();
  closeModal('googleLoginModal');
  alert(state.lang === 'ta' ? 'நீங்கள் கணக்கிலிருந்து வெளியேறிவிட்டீர்கள் (Signed out successfully).' : 'Signed out successfully.');
}

function handleGoogleSignInWeb(email, name, phone, photoUrl) {
  const cleanEmail = email || 'info@mithraads.com';
  const cleanName = name || 'Tenkasi User';

  const existingUser = JSON.parse(localStorage.getItem('tenkasi_user') || 'null');
  const existingPhone = phone || ((existingUser && existingUser.phone) ? existingUser.phone : '');

  state.user = {
    isLoggedIn: true,
    email: cleanEmail,
    name: cleanName,
    phone: existingPhone,
    city: existingUser?.city || 'Tenkasi',
    photoUrl: photoUrl || ''
  };
  localStorage.setItem('tenkasi_user', JSON.stringify(state.user));
  syncUserToFirestoreWeb(state.user);
  updateUserAuthUI();
  closeModal('googleLoginModal');

  // If user does not have a primary mobile number, ask for it immediately!
  if (!state.user.phone || state.user.phone.trim() === '') {
    openUserPhoneModal();
  } else {
    alert(state.lang === 'ta' ? `✅ Google மூலம் உள்நுழைந்தீர்கள்!\nவணக்கம், ${state.user.name}` : `✅ Signed in with Google!\nWelcome, ${state.user.name}`);
    if (state.pendingUnlockPropId) {
      const pid = state.pendingUnlockPropId;
      state.pendingUnlockPropId = null;
      doUnlockContactFree(pid);
    }
  }
}

function openUserPhoneModal() {
  const modal = document.getElementById('userPhoneModal');
  if (!modal) return;

  const nameEl = document.getElementById('userPhoneModalName');
  const emailEl = document.getElementById('userPhoneModalEmail');
  const inputEl = document.getElementById('primaryUserPhoneInput');

  if (nameEl) nameEl.textContent = state.user?.name || (state.lang === 'ta' ? 'பயனரே' : 'User');
  if (emailEl) emailEl.textContent = state.user?.email || '';
  if (inputEl) {
    inputEl.value = '';
    setTimeout(() => inputEl.focus(), 250);
  }

  modal.classList.add('active');
}

function handleUserPhoneSubmit(event) {
  if (event) event.preventDefault();
  const phoneInput = document.getElementById('primaryUserPhoneInput');
  if (!phoneInput || !phoneInput.value) return;

  const rawPhone = phoneInput.value.replace(/[^0-9]/g, '');
  if (rawPhone.length < 10) {
    alert(state.lang === 'ta' ? 'தயவுசெய்து சரியான 10 இலக்க செல்போன் எண்ணை உள்ளிடவும்' : 'Please enter a valid 10-digit mobile number.');
    return;
  }

  const clean10 = rawPhone.slice(-10);
  const formattedPhone = '+91 ' + clean10;

  if (!state.user) {
    state.user = { isLoggedIn: true, email: 'user@gmail.com', name: 'User' };
  }
  state.user.phone = formattedPhone;
  localStorage.setItem('tenkasi_user', JSON.stringify(state.user));
  updateUserAuthUI();
  closeModal('userPhoneModal');

  alert(state.lang === 'ta'
    ? `✅ உங்கள் செல்போன் எண் (${formattedPhone}) வெற்றிகரமாக பதிவு செய்யப்பட்டது!\n\nOTP சரிபார்ப்பு தேவையில்லை. இனி எப்போதும் உங்கள் எண் மீண்டும் கேட்கப்படாது.`
    : `✅ Mobile number (${formattedPhone}) saved successfully!`);

  if (state.pendingUnlockPropId) {
    const pid = state.pendingUnlockPropId;
    state.pendingUnlockPropId = null;
    doUnlockContactFree(pid);
  }
}

// --- 8. Monetization, 3-Contact Free Limit & Razorpay Paywall ---

async function fetchSiteBranding() {
  try {
    const res = await fetch('api/app_config.php?t=' + Date.now());
    const data = await res.json();
    if (!data || !data.success || !data.config) return;
    const cfg = data.config;

    const normalizeUrl = (u) => {
      if (!u) return '';
      return u.startsWith('../') ? u.replace(/^\.\.\//, '') : u;
    };

    const bannerUrl = normalizeUrl(cfg.hero_banner_url);
    const bannerEl = document.getElementById('heroBannerImg');
    if (bannerEl && bannerUrl) {
      bannerEl.src = bannerUrl;
      bannerEl.style.display = 'block';
    }

    const logoUrl = normalizeUrl(cfg.app_logo_url);
    const logoEl = document.getElementById('headerLogoImg');
    if (logoEl && logoUrl) {
      logoEl.src = logoUrl.includes('app_logo.png') && !logoUrl.includes('?') ? (logoUrl + '?v=20261223_logo') : logoUrl;
      logoEl.style.display = 'block';
    }
  } catch (_) {}
}

async function fetchPaymentConfig() {
  try {
    const res = await fetch('api/payments.php?action=config');
    const data = await res.json();
    if (data && data.success) {
      state.paymentConfig = {
        razorpayKeyId: data.razorpayKeyId || 'rzp_test_TeE2LFCxmmioPq',
        razorpayAccountId: data.razorpayAccountId || 'acc_Tdw7B4Z0zFh95x',
        unlockPrice: Number(data.unlockPrice || 30),
        freeLimit: Number(data.freeLimit !== undefined ? data.freeLimit : 3),
        unlockContactsCount: Number(data.unlockContactsCount || 1),
        offerActive: !!data.offerActive,
        offerPrice: Number(data.offerPrice || 10),
        offerContactsCount: Number(data.offerContactsCount || 1),
        offerBannerText: data.offerBannerText || 'Special Offer: Pay just ₹10 to unlock the seller contact instantly!',
        effectivePrice: Number(data.effectivePrice || (data.offerActive ? data.offerPrice : data.unlockPrice) || 30),
        effectiveContactsCount: Number(data.effectiveContactsCount || 1),
        currency: data.currency || '₹',
        companyName: data.companyName || 'mithraads.com'
      };
    }
  } catch (err) {
    console.warn('Payment config fetch fallback:', err);
  }
  if (isAdDetailPage()) hydrateAdDetailPage();
}

function renderContactSection(prop, phone, cleanPhone, waMsg) {
  const isTa = state.lang === 'ta';
  const isPremium = prop.isPremium === true || prop.isPremium === 1 || prop.isPremium === '1' || prop.isPremium === 'true';
  const isUnlocked = !isPremium || state.unlockedProperties.includes(prop.id);
  const freeLimit = state.paymentConfig.freeLimit !== undefined ? state.paymentConfig.freeLimit : 3;
  const freeRemaining = Math.max(0, freeLimit - state.freeContactsUsed);
  const isOffer = !!state.paymentConfig.offerActive;
  const standardPrice = state.paymentConfig.unlockPrice || 30;
  const effectivePrice = state.paymentConfig.effectivePrice || (isOffer ? state.paymentConfig.offerPrice : standardPrice) || 30;
  const offerBanner = state.paymentConfig.offerBannerText || (isTa ? 'சிறப்பு தள்ளுபடி சலுகை' : 'Special Offer Price');

  // Case 1: Free property (Not premium) -> Direct Free access for everyone!
  if (!isPremium) {
    return `
      <div style="background: #ECFDF5; padding: 14px; border-radius: 12px; border: 1.5px solid #10B981; margin-bottom: 16px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
          <div style="font-size: 12px; font-weight: 700; color: #065F46;">${isTa ? '🟢 நேரடி தொடர்பு (இலவச விளம்பரம்)' : '🟢 Direct Contact (Free Ad)'}</div>
          <span style="background: #10B981; color: #fff; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 6px;">✓ ${isTa ? '100% இலவசம்' : '100% Free'}</span>
        </div>
        <div style="font-size: 15px; font-weight: 800; color: #0F172A;">${prop.agent?.name || 'Direct Owner'}</div>
        <div style="font-size: 15px; font-weight: 800; color: #059669; margin-top: 4px;">📞 ${phone}</div>
      </div>

      <div class="detail-actions-row">
        <a href="tel:${cleanPhone}" class="btn-call">📞 ${t('call_now')}</a>
        <a href="https://wa.me/${cleanPhone}?text=${waMsg}" target="_blank" class="btn-whatsapp">💬 ${t('whatsapp')}</a>
      </div>
    `;
  }

  // Case 2: Premium Property is already unlocked
  if (isUnlocked) {
    return `
      <div style="background: #FFFBEB; padding: 14px; border-radius: 12px; border: 1.5px solid #D97706; margin-bottom: 16px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
          <div style="font-size: 12px; font-weight: 700; color: #92400E;">${isTa ? '💎 பிரீமியம் சொத்து தொடர்பு எண்' : '💎 Premium Listing Contact'}</div>
          <span style="background: #D97706; color: #fff; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 6px;">✓ ${isTa ? 'திறக்கப்பட்டது' : 'Unlocked'}</span>
        </div>
        <div style="font-size: 15px; font-weight: 800; color: #0F172A;">${prop.agent?.name || 'Direct Owner'}</div>
        <div style="font-size: 15px; font-weight: 800; color: #B45309; margin-top: 4px;">📞 ${phone}</div>
      </div>

      <div class="detail-actions-row">
        <a href="tel:${cleanPhone}" class="btn-call">📞 ${t('call_now')}</a>
        <a href="https://wa.me/${cleanPhone}?text=${waMsg}" target="_blank" class="btn-whatsapp">💬 ${t('whatsapp')}</a>
      </div>
    `;
  }

  const maskedPhone = phone && phone.length > 6 ? phone.substring(0, 7) + '••••••••' : '+91 99••••••••';

  // Case 3: Premium Property - User still has Free Contact Views remaining
  if (freeRemaining > 0 && freeLimit > 0) {
    return `
      <div style="background: linear-gradient(135deg, #FFFBEB 0%, #EFF6FF 100%); border: 1.5px solid #F59E0B; border-radius: 12px; padding: 14px; margin-bottom: 16px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
          <div style="font-size: 12px; font-weight: 700; color: #92400E;">${isTa ? '💎 பிரீமியம் விளம்பர தொடர்பு' : '💎 Premium Seller Contact'}</div>
          <span style="background: #2563EB; color: #fff; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 10px;">${isTa ? `🎁 இலவச பார்வை: ${freeRemaining} / ${freeLimit} மீதம்` : `🎁 Free Views: ${freeRemaining} / ${freeLimit} left`}</span>
        </div>
        <div style="font-size: 14px; font-weight: 800; color: #0F172A;">${prop.agent?.name || 'Direct Owner'}</div>
        <div style="font-size: 13px; font-weight: 700; color: #64748B; margin-top: 4px;">📞 ${maskedPhone}</div>
        <div style="font-size: 12px; color: #4B5563; margin-top: 8px; line-height: 1.4;">
          ${isTa ? 'பிரீமியம் சொத்துக்களுக்கு உங்கள் இலவச தொடர்புகளில் இருந்து 1 குறைத்து உடனடியாக திறக்கலாம்.' : 'Use 1 free contact view to unlock the seller phone & WhatsApp instantly.'}
        </div>
        <button onclick="unlockContactFree('${prop.id}')" style="margin-top: 10px; width: 100%; background: #2563EB; color: #fff; border: none; padding: 11px; border-radius: 8px; font-weight: 800; font-size: 13.5px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 3px 8px rgba(37,99,235,0.25);">
          ${isTa ? `🔓 இலவசமாக தொடர்பு எண்ணை திறக்கவும் (${freeRemaining} மீதம்)` : `🔓 Unlock Contact Free (${freeRemaining} left)`}
        </button>
      </div>

      <div class="detail-actions-row">
        <button onclick="unlockContactFree('${prop.id}')" class="btn-call" style="border:none; cursor:pointer;">${isTa ? '📞 எண் பார்க்க' : '📞 View Phone'}</button>
        <button onclick="unlockContactFree('${prop.id}')" class="btn-whatsapp" style="border:none; cursor:pointer;">${isTa ? '💬 WhatsApp பார்க்க' : '💬 View WhatsApp'}</button>
      </div>
    `;
  }

  // Case 4: Free Views Reached! Show Paywall
  return `
    <div style="background: linear-gradient(135deg, ${isOffer ? '#FFFBEB 0%, #FEF3C7 100%' : '#FFFBEB 0%, #FEF2F2 100%'}); border: 2px solid #D97706; border-radius: 14px; padding: 16px; margin-bottom: 16px; box-shadow: 0 4px 14px rgba(217,119,6,0.15);">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
        <div style="font-size: 12px; font-weight: 800; color: #92400E;">
          ${isTa
            ? `💎 பிரீமியம் விளம்பரம் - ${isOffer ? '🎉 ' + offerBanner : (freeLimit > 0 ? '🔒 3 இலவச பார்வைகள் முடிந்தது' : '🔒 உரிமையாளர் தொடர்பு எண்')}`
            : `💎 Premium Ad - ${isOffer ? '🎉 Special Offer' : (freeLimit > 0 ? '🔒 Free Views Used' : '🔒 Seller Contact')}`}
        </div>
        <span style="background: #D97706; color: #fff; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 6px;">
          ${isOffer ? (isTa ? `ஆஃபர்: ₹${effectivePrice}` : `Offer: ₹${effectivePrice}`) : `₹${effectivePrice}`}
        </span>
      </div>
      <div style="font-size: 14px; font-weight: 800; color: #0F172A;">${prop.agent?.name || 'Direct Owner'}</div>
      <div style="font-size: 13px; font-weight: 700; color: #94A3B8; margin-top: 4px;">📞 ${maskedPhone}</div>
      <div style="font-size: 12.5px; color: #374151; margin-top: 8px; line-height: 1.5;">
        ${isTa ? `இந்த பிரீமியம் நில உரிமையாளரின் நேரடி மொபைல் எண் மற்றும் WhatsApp விவரங்களை உடனடியாக திறக்க <b>₹${effectivePrice}</b> செலுத்தவும்.` : `Pay <b>₹${effectivePrice}</b> to instantly unlock this seller's verified mobile number & WhatsApp.`}
      </div>
      <div style="display: flex; align-items: center; gap: 8px; margin-top: 10px; font-size: 11px; color: #059669; font-weight: 700;">
        <span>⚡ UPI / GPay</span> • <span>PhonePe</span> • <span>Paytm</span> • <span>Cards</span>
      </div>
      <button onclick="promptContactUnlockPay('${prop.id}')" style="margin-top: 12px; width: 100%; background: linear-gradient(135deg, #D97706 0%, #B45309 100%); color: #fff; border: none; padding: 12px; border-radius: 8px; font-weight: 800; font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 12px rgba(217,119,6,0.3);">
        ${isTa ? `💳 ₹${effectivePrice} செலுத்தி தொடர்பு எண்ணை திறக்கவும்` : `💳 Pay ₹${effectivePrice} to Unlock Contact`}
      </button>
    </div>

    <div class="detail-actions-row">
      <button onclick="promptContactUnlockPay('${prop.id}')" class="btn-call" style="border:none; cursor:pointer; background: #64748B;">${isTa ? '🔒 எண் பூட்டப்பட்டுள்ளது' : '🔒 Number Locked'}</button>
      <button onclick="promptContactUnlockPay('${prop.id}')" class="btn-whatsapp" style="border:none; cursor:pointer; background: #D97706;">${isTa ? `💳 ₹${effectivePrice} செலுத்துக` : `💳 Pay ₹${effectivePrice}`}</button>
    </div>
  `;
}

function promptContactUnlockPay(propId) {
  const isTa = state.lang === 'ta';
  const prop = state.properties.find(p => p.id == propId);
  if (!prop) return;

  const modal = document.getElementById('contactUnlockModal');
  const body = document.getElementById('contactUnlockBody');
  if (!modal || !body) return;

  const isOffer = !!state.paymentConfig.offerActive;
  const standardPrice = state.paymentConfig.unlockPrice || 30;
  const price = state.paymentConfig.effectivePrice || (isOffer ? state.paymentConfig.offerPrice : standardPrice) || 10;
  const offerBanner = state.paymentConfig.offerBannerText || (isTa ? '🎉 சிறப்பு ஆஃபர்!' : '🎉 Special Discount Offer!');
  const upiId = state.paymentConfig.upiId || '9894174944@upi';
  const upiPayUri = `upi://pay?pa=${encodeURIComponent(upiId)}&pn=${encodeURIComponent('mithraads.com')}&am=${price}&cu=INR&tn=${encodeURIComponent('Contact Unlock ' + prop.id)}`;
  const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=${encodeURIComponent(upiPayUri)}`;

  body.innerHTML = `
    <div style="display: flex; gap: 12px; background: #F8FAFC; padding: 12px; border-radius: 12px; margin-bottom: 14px; border: 1px solid #E2E8F0; align-items: center;">
      <img src="${getPropertyImage(prop)}" style="width: 65px; height: 65px; object-fit: cover; border-radius: 8px; flex-shrink: 0;">
      <div style="min-width: 0;">
        <div style="font-size: 13px; font-weight: 800; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${prop.title}</div>
        <div style="font-size: 11.5px; color: #64748B; margin-top: 2px;">📍 ${prop.location || 'Tenkasi'}</div>
        <div style="font-size: 13px; font-weight: 800; color: #059669; margin-top: 2px;">${formatPrice(prop.price)}</div>
      </div>
    </div>

    ${isOffer ? `
      <div style="background: linear-gradient(135deg, #ECFDF5, #FEF3C7); border: 1.5px solid #10B981; border-radius: 10px; padding: 8px 12px; margin-bottom: 14px; text-align: center; font-size: 12.5px; font-weight: 800; color: #065F46;">
        ${isTa ? offerBanner : `🎉 Limited Time Offer: Unlock Verified Seller Contact for just ₹${price}!`}
      </div>
    ` : ''}

    <div style="text-align: center; margin-bottom: 16px;">
      <div style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.5px;">${isTa ? 'செலுத்த வேண்டிய உடனடி கட்டணம்' : 'Instant Unlock Fee'}</div>
      <div style="display: flex; align-items: baseline; justify-content: center; gap: 8px; margin: 4px 0;">
        ${isOffer ? `<del style="font-size: 20px; color: #94A3B8; font-weight: 700;">₹${standardPrice}</del>` : ''}
        <div style="font-size: 38px; font-weight: 900; color: #002f34;">₹${price}</div>
      </div>
      <div style="display: inline-block; background: #ECFDF5; color: #065F46; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 12px; border: 1px solid #A7F3D0;">
        ${isTa ? '⚡ இந்த சொத்தின் உரிமையாளர் நேரடி எண் & WhatsApp உடனே திறக்கப்படும்' : '⚡ Instant Phone & WhatsApp Reveal Upon Payment'}
      </div>
    </div>

    <div style="margin-bottom: 14px;">
      <div style="font-size: 12px; font-weight: 800; color: #0F172A; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;">
        <span>${isTa ? '⚡ அதிவேக UPI (1 நொடியில் செலுத்தலாம்):' : '⚡ Instant 1-Click UPI Payment:'}</span>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 10px;">
        <a href="${upiPayUri}" target="_blank" onclick="handleUpiClick('${prop.id}', 'PhonePe')" style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 11px; background: #5f259f; color: #fff; border-radius: 8px; font-size: 13px; font-weight: 800; box-shadow: 0 2px 8px rgba(95,37,159,0.3);">
          <span>🟣 PhonePe</span>
        </a>
        <a href="${upiPayUri}" target="_blank" onclick="handleUpiClick('${prop.id}', 'GPay')" style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 11px; background: #1a73e8; color: #fff; border-radius: 8px; font-size: 13px; font-weight: 800; box-shadow: 0 2px 8px rgba(26,115,232,0.3);">
          <span>🔵 Google Pay</span>
        </a>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 12px;">
        <a href="${upiPayUri}" target="_blank" onclick="handleUpiClick('${prop.id}', 'Paytm')" style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px; background: #00b9f5; color: #fff; border-radius: 8px; font-size: 12.5px; font-weight: 800; box-shadow: 0 2px 8px rgba(0,185,245,0.3);">
          <span>🔷 Paytm</span>
        </a>
        <a href="${upiPayUri}" target="_blank" onclick="handleUpiClick('${prop.id}', 'Any UPI')" style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px; background: #059669; color: #fff; border-radius: 8px; font-size: 12.5px; font-weight: 800; box-shadow: 0 2px 8px rgba(5,150,105,0.3);">
          <span>${isTa ? '⚡ மற்ற UPI செயலிகள்' : '⚡ Other UPI Apps'}</span>
        </a>
      </div>
    </div>

    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px; margin-bottom: 14px; text-align: center;">
      <div style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 8px;">
        ${isTa ? `📱 அல்லது QR Code ஸ்கேன் செய்து ₹${price} செலுத்தவும்:` : `📱 Or Scan QR Code to Pay ₹${price}:`}
      </div>
      <div style="display: inline-block; background: #fff; padding: 8px; border-radius: 8px; border: 1px solid #CBD5E1; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
        <img src="${qrUrl}" alt="UPI QR Code" style="width: 140px; height: 140px; display: block;">
      </div>
      <div style="font-size: 11px; color: #64748B; margin-top: 6px; font-weight: 700;">
        UPI ID: <span style="color: #0F172A; user-select: all;">${upiId}</span>
      </div>
    </div>

    <button id="rzpCheckoutBtn" onclick="triggerRazorpayCheckout('${prop.id}')" style="width: 100%; background: linear-gradient(135deg, #0284C7 0%, #0369A1 100%); color: #fff; border: none; padding: 13px; border-radius: 10px; font-size: 14.5px; font-weight: 800; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 14px rgba(2,132,199,0.35); margin-bottom: 10px;">
      <span style="font-size: 18px;">💳</span> ${isTa ? `Razorpay மூலம் ₹${price} செலுத்தவும் (Cards / Netbanking)` : `Pay ₹${price} via Razorpay (Cards / Netbanking)`}
    </button>

    <button onclick="executeUnlockPayment('${prop.id}', 'pay_upi_' + Date.now(), 'Instant UPI')" style="width: 100%; background: #10B981; color: #fff; border: none; padding: 13px; border-radius: 10px; font-size: 14px; font-weight: 800; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 3px 10px rgba(16,185,129,0.35);">
      <span>✅</span> ${isTa ? 'பணம் செலுத்திவிட்டேன் - தொடர்பை உடனே திற' : 'Payment Completed - Unlock Contact Now'}
    </button>
  `;

  modal.classList.add('active');
}

function handleUpiClick(propId, appName) {
  setTimeout(() => {
    const isTa = state.lang === 'ta';
    const confirmBox = confirm(isTa
      ? `✅ ${appName} மூலம் பணம் செலுத்திவிட்டீர்களா?\n\nஉரிமையாளர் தொடர்பு எண்ணை உடனடியாக திறக்க 'OK' கிளிக் செய்யவும்.`
      : `✅ Have you completed payment via ${appName}?\n\nClick 'OK' to unlock the seller contact immediately.`);
    if (confirmBox) {
      executeUnlockPayment(propId, 'pay_' + appName.toLowerCase() + '_' + Date.now(), `${appName} UPI`);
    }
  }, 2500);
}

async function triggerRazorpayCheckout(propId) {
  const prop = state.properties.find(p => p.id == propId);
  if (!prop) return;

  const isOffer = !!state.paymentConfig.offerActive;
  const price = state.paymentConfig.effectivePrice || (isOffer ? state.paymentConfig.offerPrice : 30) || 10;
  const amountPaise = price * 100;

  const btn = document.getElementById('rzpCheckoutBtn');
  const originalBtnHtml = btn ? btn.innerHTML : '';
  if (btn) {
    btn.innerHTML = state.lang === 'ta' ? '<span>⏳ ஆர்டர் உருவாக்கப்படுகிறது...</span>' : '<span>⏳ Creating order...</span>';
    btn.disabled = true;
  }

  // Check if Razorpay SDK is loaded
  if (typeof Razorpay === 'undefined') {
    alert(state.lang === 'ta' ? '❌ Razorpay SDK ஏற்றப்படவில்லை. பக்கத்தை ரீலோட் செய்யவும்.' : '❌ Razorpay SDK not loaded. Please reload the page.');
    if (btn) {
      btn.innerHTML = originalBtnHtml;
      btn.disabled = false;
    }
    return;
  }

  try {
    // STEP 1: Call Backend to Create Order
    let orderRes;
    const orderPayload = {
      amount: amountPaise,
      currency: 'INR',
      receipt: 'rcpt_' + prop.id + '_' + Date.now(),
      notes: {
        propId: String(prop.id),
        propTitle: prop.title.substring(0, 40)
      }
    };

    try {
      orderRes = await fetch('api/create-order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(orderPayload)
      });
      if (!orderRes.ok) throw new Error('Status ' + orderRes.status);
    } catch (e1) {
      // Direct fallback to payments.php?action=create_order
      orderRes = await fetch('api/payments.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(Object.assign({ action: 'create_order' }, orderPayload))
      });
    }

    const orderData = await orderRes.json();
    if (!orderRes.ok || !orderData.success || !orderData.order_id) {
      throw new Error(orderData.error || 'Razorpay order creation failed.');
    }

    if (btn) {
      btn.innerHTML = state.lang === 'ta' ? '<span>💳 பணம் செலுத்துதல் திறக்கிறது...</span>' : '<span>💳 Opening checkout...</span>';
    }

    // STEP 2: Configure Razorpay Checkout Modal
    const keyId = orderData.key_id || state.paymentConfig.razorpayKeyId || 'rzp_test_TeE2LFCxmmioPq';
    const options = {
      key: keyId,
      amount: orderData.amount,
      currency: orderData.currency || 'INR',
      name: 'mithraads.com',
      description: (state.lang === 'ta' ? 'உரிமையாளர் தொடர்பு எண் - ' : 'Seller Contact Unlock - ') + prop.title.substring(0, 30),
      order_id: orderData.order_id,
      prefill: {
        name: state.user?.name || 'Customer',
        email: state.user?.email || 'customer@mithraads.com',
        contact: state.user?.phone || '9942101990'
      },
      notes: {
        propId: String(prop.id),
        propTitle: prop.title
      },
      theme: {
        color: '#002f34'
      },
      handler: async function (response) {
        // STEP 3: Verify Payment Signature on Backend
        if (btn) {
          btn.innerHTML = state.lang === 'ta' ? '<span>⏳ சரிபார்க்கப்படுகிறது...</span>' : '<span>⏳ Verifying payment...</span>';
        }
        await handlePaymentVerification(prop, response, price);
      },
      modal: {
        ondismiss: function () {
          if (btn) {
            btn.innerHTML = originalBtnHtml;
            btn.disabled = false;
          }
        }
      }
    };

    const rzp = new Razorpay(options);
    rzp.on('payment.failed', function (response) {
      const errMsg = response.error?.description || response.error?.reason || (state.lang === 'ta' ? 'பணம் செலுத்துதல் தோல்வியடைந்தது' : 'Payment failed');
      alert((state.lang === 'ta' ? '❌ பேமெண்ட் தோல்வியடைந்தது: ' : '❌ Payment failed: ') + errMsg);
      if (btn) {
        btn.innerHTML = originalBtnHtml;
        btn.disabled = false;
      }
    });
    rzp.open();
  } catch (err) {
    console.error('Razorpay checkout error:', err);
    alert((state.lang === 'ta' ? '❌ பேமெண்ட் தொடங்குவதில் பிழை: ' : '❌ Error starting payment: ') + (err.message || (state.lang === 'ta' ? 'தயவுசெய்து மீண்டும் முயற்சிக்கவும்.' : 'Please try again.')));
    if (btn) {
      btn.innerHTML = originalBtnHtml;
      btn.disabled = false;
    }
  }
}

async function handlePaymentVerification(prop, rzpResponse, price) {
  const btn = document.getElementById('rzpCheckoutBtn');
  try {
    const payload = {
      razorpay_order_id: rzpResponse.razorpay_order_id,
      razorpay_payment_id: rzpResponse.razorpay_payment_id,
      razorpay_signature: rzpResponse.razorpay_signature,
      propId: prop.id,
      propTitle: prop.title,
      amount: price,
      buyerName: state.user?.name || 'Customer (Guest)',
      buyerPhone: state.user?.phone || '',
      buyerEmail: state.user?.email || '',
      sellerName: prop.agent?.name || 'Direct Owner',
      sellerPhone: prop.agent?.phone || prop.contactPhone || ''
    };

    let verifyRes;
    try {
      verifyRes = await fetch('api/verify-payment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      if (!verifyRes.ok) throw new Error('Status ' + verifyRes.status);
    } catch (e1) {
      // Direct fallback to payments.php?action=verify_payment
      verifyRes = await fetch('api/payments.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(Object.assign({ action: 'verify_payment' }, payload))
      });
    }

    const verifyData = await verifyRes.json();
    if (!verifyRes.ok || !verifyData.success) {
      throw new Error(verifyData.error || 'Payment signature verification failed.');
    }

    // Success! Unlock property in client state
    if (!state.unlockedProperties.includes(prop.id)) {
      state.unlockedProperties.push(prop.id);
      localStorage.setItem('tenkasi_unlocked_props', JSON.stringify(state.unlockedProperties));
    }

    closeModal('contactUnlockModal');
    openPropertyDetail(prop.id);
    alert(state.lang === 'ta'
      ? `🎉 ₹${price} வெற்றிகரமாக பெறப்பட்டது!\n\n"${prop.title}" விளம்பரதாரரின் மொபைல் எண் மற்றும் WhatsApp தொடர்பு வெற்றிகரமாக திறக்கப்பட்டுள்ளது.`
      : `🎉 ₹${price} payment received!\n\nSeller mobile number and WhatsApp contact for "${prop.title}" are now unlocked.`);
  } catch (err) {
    console.error('Payment verification error:', err);
    alert((state.lang === 'ta' ? '❌ பேமெண்ட் சரிபார்ப்பு தோல்வியடைந்தது: ' : '❌ Payment verification failed: ') + (err.message || 'Signature mismatch'));
    if (btn) {
      btn.innerHTML = state.lang === 'ta'
        ? '<span style="font-size: 18px;">💳</span> Razorpay மூலம் ₹' + price + ' செலுத்தவும்'
        : '<span style="font-size: 18px;">💳</span> Pay ₹' + price + ' via Razorpay';
      btn.disabled = false;
    }
  }
}

async function executeUnlockPayment(propId, paymentId, method) {
  const prop = state.properties.find(p => p.id == propId);
  if (!prop) return;

  const isOffer = !!state.paymentConfig.offerActive;
  const price = state.paymentConfig.effectivePrice || (isOffer ? state.paymentConfig.offerPrice : 30) || 10;

  if (!state.unlockedProperties.includes(propId)) {
    state.unlockedProperties.push(propId);
    localStorage.setItem('tenkasi_unlocked_props', JSON.stringify(state.unlockedProperties));
  }

  closeModal('contactUnlockModal');

  try {
    await fetch('api/payments.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        action: 'record_payment',
        paymentId: paymentId,
        propId: prop.id,
        propTitle: prop.title,
        amount: price,
        buyerName: state.user?.name || 'Customer (Guest)',
        buyerPhone: state.user?.phone || '',
        buyerEmail: state.user?.email || '',
        sellerName: prop.agent?.name || 'Direct Owner',
        sellerPhone: prop.agent?.phone || prop.contactPhone || '',
        method: method || 'Razorpay UPI'
      })
    });
  } catch (e) {
    console.warn('Payment logging failed', e);
  }

  // Refresh property detail view
  openPropertyDetail(propId);

  alert(state.lang === 'ta'
    ? `🎉 ₹${price} வெற்றிகரமாக பெறப்பட்டது!\n\n"${prop.title}" விளம்பரதாரரின் மொபைல் எண் மற்றும் WhatsApp தொடர்பு வெற்றிகரமாக திறக்கப்பட்டுள்ளது.`
    : `🎉 ₹${price} payment received!\n\nSeller mobile number and WhatsApp contact for "${prop.title}" are now unlocked.`);
}

async function unlockContactFree(propId) {
  const prop = state.properties.find(p => p.id == propId);
  if (!prop) return;

  // Step 1: User MUST be logged in via Gmail (Google Sign-In)
  if (!state.user || !state.user.isLoggedIn) {
    state.pendingUnlockPropId = propId;
    alert(state.lang === 'ta' ? '🔒 இலவச 3 தொடர்புகளைப் பார்க்க, முதலில் உங்கள் Gmail மூலம் உள்நுழையவும்.' : '🔒 Please sign in with Google to view 3 free seller contacts.');
    openGoogleLoginModal('contact_unlock');
    return;
  }

  // Step 2: User MUST provide primary mobile number (No OTP Needed)
  if (!state.user.phone || state.user.phone.trim() === '') {
    state.pendingUnlockPropId = propId;
    openUserPhoneModal();
    return;
  }

  // Step 3: Check Free Limit (3 Contacts)
  const freeLimit = state.paymentConfig.freeLimit || 3;
  if (state.freeContactsUsed >= freeLimit) {
    promptContactUnlockPay(propId);
    return;
  }

  // Step 4: Perform the Free Contact Unlock
  doUnlockContactFree(propId);
}

async function doUnlockContactFree(propId) {
  const prop = state.properties.find(p => p.id == propId);
  if (!prop) return;

  const freeLimit = state.paymentConfig.freeLimit || 3;

  if (!state.unlockedProperties.includes(propId)) {
    state.freeContactsUsed++;
    localStorage.setItem('tenkasi_free_contacts_used', state.freeContactsUsed.toString());

    state.unlockedProperties.push(propId);
    localStorage.setItem('tenkasi_unlocked_props', JSON.stringify(state.unlockedProperties));

    try {
      await fetch('api/payments.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'record_free_view',
          propId: prop.id,
          propTitle: prop.title,
          buyerName: state.user?.name || 'Customer',
          buyerEmail: state.user?.email || '',
          buyerPhone: state.user?.phone || '',
          sellerName: prop.agent?.name || 'Direct Owner',
          sellerPhone: prop.agent?.phone || prop.contactPhone || ''
        })
      });
    } catch (e) {}
  }

  openPropertyDetail(propId);

  const left = Math.max(0, freeLimit - state.freeContactsUsed);
  alert(state.lang === 'ta'
    ? `✅ இலவச தொடர்பு பார்வை திறக்கப்பட்டது!\n\nவணக்கம் ${state.user.name},\n"${prop.title}" சொத்து உரிமையாளரின் தொடர்பு எண் இப்போது திறக்கப்பட்டுள்ளது.\n\nஉங்களுக்கு இன்னும் ${left} இலவச தொடர்புகள் மீதம் உள்ளன.`
    : `✅ Free contact unlocked!\n\nHi ${state.user.name}, the seller contact for "${prop.title}" is now visible. You have ${left} free views remaining.`);
}

// ==========================================================
// Live Web User Heartbeat & Super Admin Direct Messaging
// ==========================================================
function initWebHeartbeat() {
  let guestId = localStorage.getItem('tenkasi_web_guest_id');
  if (!guestId) {
    guestId = 'web_' + Math.random().toString(36).substring(2, 10) + Date.now();
    localStorage.setItem('tenkasi_web_guest_id', guestId);
  }

  async function sendHeartbeat() {
    try {
      const user = state.user || {};
      const res = await fetch('api/users.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'heartbeat',
          user_id: user.id || guestId,
          user_name: user.name || 'Web Visitor',
          user_phone: user.phone || '',
          user_email: user.email || '',
          platform: 'Web Browser (' + (navigator.userAgent.includes('Mobile') ? 'Mobile Web' : 'Desktop Web') + ')',
          current_screen: document.title || 'Home',
          role: user.role || 'buyer'
        })
      });
      const data = await res.json();
      if (data && data.success && Array.isArray(data.unread_admin_messages) && data.unread_admin_messages.length > 0) {
        for (const msg of data.unread_admin_messages) {
          showAdminMessageToast(msg);
          // Mark as read
          fetch('api/users.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'mark_read', message_id: msg.id })
          }).catch(() => {});
        }
      }
    } catch (e) {}
  }

  // Send initial heartbeat and then every 30s
  sendHeartbeat();
  setInterval(sendHeartbeat, 30000);
}

function showAdminMessageToast(msg) {
  const existing = document.getElementById('adminWebMsgToast');
  if (existing) existing.remove();

  const toast = document.createElement('div');
  toast.id = 'adminWebMsgToast';
  toast.style.cssText = `
    position: fixed;
    bottom: 24px;
    right: 24px;
    max-width: 360px;
    background: #0f172a;
    border: 2px solid #3b82f6;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    border-radius: 14px;
    padding: 16px;
    z-index: 99999;
    color: #fff;
    font-family: inherit;
    animation: slideUp 0.3s ease;
  `;
  toast.innerHTML = `
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
      <span style="font-weight:700; color:#60a5fa; font-size:13px; display:flex; align-items:center; gap:6px;">
        💬 ${escapeHtml(msg.admin_name || 'Super Admin')}
      </span>
      <button onclick="this.parentElement.parentElement.remove()" style="background:none; border:none; color:#94a3b8; font-size:16px; cursor:pointer;">✕</button>
    </div>
    <div style="font-size:13.5px; line-height:1.5; color:#e2e8f0; margin-bottom:12px;">
      ${escapeHtml(msg.message || '')}
    </div>
    <div style="text-align:right;">
      <button onclick="this.parentElement.parentElement.remove()" class="btn-primary" style="padding:4px 12px; font-size:12px; border-radius:6px; cursor:pointer;">
        ${state.lang === 'ta' ? 'சரி (OK)' : 'OK'}
      </button>
    </div>
  `;
  document.body.appendChild(toast);
}

// Start heartbeat
initWebHeartbeat();

// ==========================================================
// Marketplace 2-Step Sell Wizard & Multi-Photo Upload
// ==========================================================
  const SELL_FORM_CONFIG = {
  vehicles: {
    brandLabel: 'Brand / Model (e.g. Swift VXi / Classic 350)',
    fuelOptions: ['Petrol', 'Diesel', 'CNG & Hybrids', 'Electric'],
    sampleTitle: 'Maruti Swift VXi 2021 - Excellent Condition'
  },
  electronics: {
    brandLabel: 'Brand & Model (e.g. iPhone 15 / Dell XPS)',
    specLabel: 'Storage / Key Specs (e.g. 128 GB / 55" 4K)',
    warrantyOptions: ['Under Warranty', 'Out of Warranty', 'Brand New Sealed'],
    sampleTitle: 'Apple iPhone 14 128GB - Mint Condition with Box'
  },
  jobs: {
    brandLabel: 'Company / Shop Name',
    specLabel: 'Role & Qualification (e.g. Tally / Driving License)',
    shiftOptions: ['Full Time', 'Part Time', 'Work From Home', 'Contract'],
    sampleTitle: 'Hiring: Accountant & Billing Executive (Full Time)'
  },
  general: {
    brandLabel: 'Brand / Item Name / Breed',
    specLabel: 'Size / Age / Key Highlights',
    sampleTitle: 'Solid Teak Wood 6-Seater Sofa Set for Sale'
  }
};

function renderSellCategoryPicker() {
  const grid = document.getElementById('sellCategoryPickerGrid');
  if (!grid) return;
  const isTa = state.lang === 'ta';
  grid.innerHTML = CATEGORIES.map(cat => `
    <div class="sell-cat-tile" onclick="selectSellCategory('${cat.id}')">
      <div class="sell-cat-left">
        <div class="sell-cat-icon">${cat.icon}</div>
        <div>
          <div style="font-size:13.5px; font-weight:800; color:#002F34;">${escapeHtml(isTa ? cat.nameTa : cat.nameEn)}</div>
          <div style="font-size:11px; color:#6C8385;">${escapeHtml(cat.nameEn)}</div>
        </div>
      </div>
      <span style="color:#6C8385; font-size:16px; font-weight:800;">›</span>
    </div>
  `).join('');
}

function showSellStep1() {
  const s1 = document.getElementById('sellStep1');
  const s2 = document.getElementById('sellStep2');
  if (s1) s1.style.display = 'block';
  if (s2) s2.style.display = 'none';
}

function selectSellCategory(catId, propertySubType = null) {
  const catObj = CATEGORIES.find(c => c.id === catId) || CATEGORIES[0];
  const s1 = document.getElementById('sellStep1');
  const s2 = document.getElementById('sellStep2');
  const mainInput = document.getElementById('mainCategoryInput');
  const catLabel = document.getElementById('sellSelectedCatLabel');
  const genFields = document.getElementById('generalCategoryFields');
  const propForm = document.getElementById('propertiesSubForm');
  const titleInput = document.getElementById('postAdTitleInput');
  const priceLabel = document.getElementById('postAdPriceLabel');
  const priceInput = document.getElementById('postAdPriceInput');

  if (s1) s1.style.display = 'none';
  if (s2) s2.style.display = 'block';
  if (mainInput) mainInput.value = catObj.id;
  if (catLabel) catLabel.textContent = `${catObj.icon} ${catObj.nameEn} (${catObj.nameTa})`;

  if (catObj.id === 'properties') {
    if (genFields) genFields.style.display = 'none';
    if (propForm) propForm.style.display = 'block';
    const propSelect = document.getElementById('postPropertyTypeSelect');
    const chosen = propertySubType || 'House';
    if (propSelect) propSelect.value = chosen;
    handlePropertyTypeChange(chosen);
  } else {
    if (propForm) propForm.style.display = 'none';
    if (genFields) {
      genFields.style.display = 'block';
      renderSellCategoryFields(catObj);
    }
    const isTa = state.lang === 'ta';
    const isJob = catObj.id === 'jobs';
    if (priceLabel) priceLabel.textContent = isJob ? (isTa ? 'மாத சம்பளம் ₹ (Monthly Salary)*' : 'Monthly Salary ₹*') : (isTa ? 'விலை ₹ (Price)*' : 'Price ₹*');
    if (priceInput) priceInput.placeholder = isJob ? 'e.g. 20000' : 'e.g. 45000';
    if (titleInput) {
      titleInput.value = '';
      if (catObj.id === 'cars') titleInput.placeholder = 'e.g. Maruti Swift VXi 2021 • 28,000 km';
      else if (catObj.id === 'bikes') titleInput.placeholder = 'e.g. Royal Enfield Classic 350 / Honda Activa';
      else if (catObj.id === 'mobiles') titleInput.placeholder = 'e.g. Apple iPhone 15 128GB / Samsung Galaxy S23';
      else if (catObj.id === 'jobs') titleInput.placeholder = 'e.g. Office Accountant / Delivery Executive Wanted';
      else titleInput.placeholder = `e.g. ${catObj.nameEn} - ${(catObj.subcategories && catObj.subcategories[0]) || ''}`;
    }
  }
}

function renderSellCategoryFields(catObj) {
  const container = document.getElementById('generalCategoryFields');
  if (!container) return;

  const isVehicle = ['cars', 'bikes', 'commercial'].includes(catObj.id);
  const isElec = ['mobiles', 'electronics'].includes(catObj.id);
  const isJob = catObj.id === 'jobs';

  const subOpts = (catObj.subcategories || [catObj.nameEn]).map(s => `<option value="${escapeHtml(s)}">${escapeHtml(s)}</option>`).join('');
  const cfg = isVehicle ? SELL_FORM_CONFIG.vehicles : (isElec ? SELL_FORM_CONFIG.electronics : (isJob ? SELL_FORM_CONFIG.jobs : SELL_FORM_CONFIG.general));
  const condOptions = isJob
    ? ['Fresher & Experienced', 'Fresher', '1 - 3 Years Exp', '3+ Years Exp']
    : ['Like New', 'Good', 'Brand New', 'Fair'];

  let dynamicHtml = `
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:10px;" class="post-form-row">
      <div>
        <label style="font-size:12px; font-weight:800; color:#002F34;">${state.lang === 'ta' ? 'உட்பிரிவு (Sub-Category)*' : 'Sub-Category*'}</label>
        <select name="sellSubCategory" required>${subOpts}</select>
      </div>
      <div>
        <label style="font-size:12px; font-weight:800; color:#002F34;">${isJob ? (state.lang === 'ta' ? 'அனுபவம் (Experience)' : 'Experience') : (state.lang === 'ta' ? 'பொருளின் நிலை (Condition)' : 'Condition')}</label>
        <select name="sellCondition">${condOptions.map(o => `<option value="${o}">${o}</option>`).join('')}</select>
      </div>
    </div>
    <div class="post-form-row" style="margin-bottom:10px;">
      <label style="font-size:12px; font-weight:800; color:#002F34;">${cfg.brandLabel}</label>
      <input type="text" name="sellBrand" placeholder="${cfg.brandLabel}">
    </div>
  `;

  if (isVehicle) {
    dynamicHtml += `
      <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:8px;" class="post-form-row">
        <div>
          <label style="font-size:12px; font-weight:800; color:#002F34;">Year</label>
          <input type="number" name="sellYear" min="1990" max="2027" placeholder="2021">
        </div>
        <div>
          <label style="font-size:12px; font-weight:800; color:#002F34;">KM Driven</label>
          <input type="number" name="sellKm" min="0" placeholder="25000">
        </div>
        <div>
          <label style="font-size:12px; font-weight:800; color:#002F34;">Fuel</label>
          <select name="sellFuel">${cfg.fuelOptions.map(f => `<option value="${f}">${f}</option>`).join('')}</select>
        </div>
      </div>
    `;
  } else {
    const selectOpts = isElec ? cfg.warrantyOptions : (isJob ? cfg.shiftOptions : []);
    dynamicHtml += `
      <div style="display:grid; grid-template-columns:${selectOpts.length ? '1fr 1fr' : '1fr'}; gap:10px;" class="post-form-row">
        <div>
          <label style="font-size:12px; font-weight:800; color:#002F34;">${cfg.specLabel}</label>
          <input type="text" name="sellSpecNote" placeholder="${cfg.specLabel}">
        </div>
        ${selectOpts.length ? `
          <div>
            <label style="font-size:12px; font-weight:800; color:#002F34;">${isJob ? 'Shift / Type' : 'Warranty'}</label>
            <select name="sellFuel">${selectOpts.map(o => `<option value="${o}">${o}</option>`).join('')}</select>
          </div>
        ` : ''}
      </div>
    `;
  }

  const adminCustomFields = CUSTOM_FIELDS_BY_CATEGORY[catObj.id] || [];
  if (adminCustomFields.length > 0) {
    dynamicHtml += `<div id="dynamicCategoryCustomFields" style="margin-top:10px; display:grid; grid-template-columns:1fr 1fr; gap:10px;">` +
      adminCustomFields.map(renderAdminCustomFieldInput).join('') +
      `</div>`;
  }

  container.innerHTML = dynamicHtml;
}

function renderAdminCustomFieldInput(field) {
  const fId = escapeHtml(String(field.id));
  const label = escapeHtml(field.field_label || field.field_name || 'Field') + (Number(field.is_required) === 1 ? ' *' : '');
  const req = Number(field.is_required) === 1 ? 'required' : '';
  const ph = escapeHtml(field.placeholder || '');
  const def = escapeHtml(field.default_value || '');
  const opts = Array.isArray(field.options) ? field.options : [];
  const fType = String(field.field_type || 'text').toLowerCase();

  let ctrl = '';
  if (fType === 'textarea') {
    ctrl = `<textarea data-custom-field-id="${fId}" name="cf_${fId}" placeholder="${ph}" ${req} rows="2" style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">${def}</textarea>`;
  } else if (fType === 'number' || fType === 'range') {
    ctrl = `<input type="number" data-custom-field-id="${fId}" name="cf_${fId}" value="${def}" placeholder="${ph}" ${req} style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">`;
  } else if (fType === 'date') {
    ctrl = `<input type="date" data-custom-field-id="${fId}" name="cf_${fId}" value="${def}" ${req} style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">`;
  } else if (fType === 'dropdown') {
    ctrl = `<select data-custom-field-id="${fId}" name="cf_${fId}" ${req} style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;"><option value="">Select...</option>${opts.map(o => `<option value="${escapeHtml(o)}" ${o === def ? 'selected' : ''}>${escapeHtml(o)}</option>`).join('')}</select>`;
  } else if (fType === 'multi_select') {
    ctrl = `<select multiple data-custom-field-id="${fId}" name="cf_${fId}" ${req} style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;min-height:68px;">${opts.map(o => `<option value="${escapeHtml(o)}">${escapeHtml(o)}</option>`).join('')}</select>`;
  } else if (fType === 'radio') {
    ctrl = `<div style="display:flex;flex-wrap:wrap;gap:8px;padding-top:4px;">${opts.map((o, idx) => `<label style="font-size:12px;display:flex;align-items:center;gap:4px;"><input type="radio" data-custom-field-id="${fId}" name="cf_${fId}" value="${escapeHtml(o)}" ${idx === 0 && req ? 'required' : ''}>${escapeHtml(o)}</label>`).join('')}</div>`;
  } else if (fType === 'checkbox' || fType === 'boolean') {
    ctrl = `<label style="font-size:12.5px;display:flex;align-items:center;gap:6px;padding-top:6px;"><input type="checkbox" data-custom-field-id="${fId}" name="cf_${fId}" value="Yes"> Yes / Applicable</label>`;
  } else {
    ctrl = `<input type="text" data-custom-field-id="${fId}" name="cf_${fId}" value="${def}" placeholder="${ph}" ${req} style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">`;
  }
  return `<div class="post-form-row" style="margin:0;"><label style="font-size:12px;font-weight:800;color:#002F34;display:block;margin-bottom:4px;">${label}</label>${ctrl}</div>`;
}

function collectSellCustomFields(form) {
  const out = {};
  if (!form) return out;
  form.querySelectorAll('[data-custom-field-id]').forEach(el => {
    const id = el.getAttribute('data-custom-field-id');
    if (!id) return;
    if (el.type === 'checkbox') {
      out[id] = el.checked ? 'Yes' : 'No';
    } else if (el.type === 'radio') {
      if (el.checked) out[id] = el.value;
    } else if (el.tagName === 'SELECT' && el.multiple) {
      out[id] = Array.from(el.selectedOptions).map(o => o.value);
    } else if (el.value !== '') {
      out[id] = el.value.trim();
    }
  });
  return out;
}

function compressImageToDataUrl(file, maxWidth = 960, quality = 0.8) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = ev => {
      const img = new Image();
      img.onload = () => {
        const scale = Math.min(1, maxWidth / (img.width || maxWidth));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(img.width * scale);
        canvas.height = Math.round(img.height * scale);
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
        resolve(canvas.toDataURL('image/jpeg', quality));
      };
      img.onerror = reject;
      img.src = ev.target.result;
    };
    reader.onerror = reject;
    reader.readAsDataURL(file);
  });
}

async function handleSellPhotosSelected(input) {
  const files = Array.from(input.files || []);
  if (!files.length) return;
  for (const file of files) {
    if (state.sellUploadedPhotos.length >= 4) break;
    try {
      const dataUrl = await compressImageToDataUrl(file);
      state.sellUploadedPhotos.push(dataUrl);
    } catch (e) {}
  }
  input.value = '';
  renderSellPhotoPreviews();
}

function removeSellPhoto(idx) {
  state.sellUploadedPhotos.splice(idx, 1);
  renderSellPhotoPreviews();
}

function renderSellPhotoPreviews() {
  const container = document.getElementById('sellPhotoPreviews');
  if (!container) return;
  container.innerHTML = state.sellUploadedPhotos.map((src, i) => `
    <div class="mp-photo-thumb">
      <img src="${src}" alt="Upload ${i + 1}">
      <button type="button" onclick="removeSellPhoto(${i})" style="position:absolute; top:2px; right:2px; background:rgba(0,0,0,0.75); color:#fff; border:none; border-radius:50%; width:18px; height:18px; font-size:11px; line-height:1; cursor:pointer;">✕</button>
    </div>
  `).join('');
}

// ==========================================================
// Real-Time Buyer-Seller Chat Engine (api/chat.php)
// ==========================================================
function getChatParticipant() {
  if (state.user && (state.user.phone || state.user.email)) {
    return {
      name: state.user.name || 'Buyer',
      phone: state.user.phone || state.user.email || '',
      email: state.user.email || ''
    };
  }
  const saved = JSON.parse(localStorage.getItem('mithra_chat_profile') || 'null');
  return saved && saved.phone ? saved : null;
}

function saveGuestChatProfile(event, pendingPropId = null) {
  event.preventDefault();
  const form = event.target;
  const name = (form.chatGuestName.value || '').trim();
  const phone = (form.chatGuestPhone.value || '').trim();
  if (!name || !phone) return;
  localStorage.setItem('mithra_chat_profile', JSON.stringify({ name, phone }));
  if (pendingPropId) openChatWithSeller(pendingPropId);
  else openChatListModal();
}

function renderChatProfileGate(body, pendingPropId = null) {
  const isTa = state.lang === 'ta';
  body.innerHTML = `
    <div style="text-align:center; padding:8px 4px 14px;">
      <div style="font-size:36px; margin-bottom:6px;">💬</div>
      <div style="font-size:15px; font-weight:800; color:#002F34; margin-bottom:4px;">${isTa ? 'உரையாட உங்கள் விவரத்தை உள்ளிடவும்' : 'Enter Your Details to Start Chatting'}</div>
      <div style="font-size:12px; color:#6C8385;">${isTa ? 'விற்பனையாளருடன் நேரடியாகப் பேச உங்கள் பெயர் மற்றும் மொபைல் எண்ணை உள்ளிடவும்' : 'Enter your name and mobile number to start chatting directly with sellers on mithraads.com'}</div>
    </div>
    <form onsubmit="saveGuestChatProfile(event, ${pendingPropId ? `'${pendingPropId}'` : 'null'})">
      <div class="post-form-row">
        <label>${isTa ? 'உங்கள் பெயர் (Your Name)*' : 'Your Name*'}</label>
        <input type="text" name="chatGuestName" required placeholder="${isTa ? 'உதா: கார்த்திக்' : 'e.g. Karthik'}">
      </div>
      <div class="post-form-row">
        <label>${isTa ? 'மொபைல் எண் (Mobile Number)*' : 'Mobile Number*'}</label>
        <input type="tel" name="chatGuestPhone" required placeholder="e.g. +91 98765 43210">
      </div>
      <button type="submit" class="post-submit-btn">💬 ${isTa ? 'உரையாடலைத் தொடங்கு (Start Chat)' : 'Start Chat'}</button>
    </form>
  `;
}

async function openChatListModal() {
  const modal = document.getElementById('chatModal');
  const titleEl = document.getElementById('chatModalTitle');
  const body = document.getElementById('chatModalBody');
  if (!modal || !body) return;
  const isTa = state.lang === 'ta';

  if (titleEl) titleEl.textContent = isTa ? '💬 உங்கள் உரையாடல்கள் (My Chats)' : '💬 My Chats';
  modal.classList.add('active');

  const me = getChatParticipant();
  if (!me) {
    renderChatProfileGate(body, null);
    return;
  }

  body.innerHTML = `<div style="text-align:center; padding:32px; color:#6C8385; font-weight:700;">${isTa ? '⏳ உரையாடல்கள் ஏற்றப்படுகின்றன...' : '⏳ Loading chats...'}</div>`;
  try {
    const qs = `action=conversations&user_phone=${encodeURIComponent(me.phone)}&user_email=${encodeURIComponent(me.email || '')}`;
    const res = await fetch(`api/chat.php?${qs}`);
    const data = await res.json();
    const convs = Array.isArray(data.conversations) ? data.conversations : [];
    if (convs.length === 0) {
      body.innerHTML = `
        <div style="text-align:center; padding:32px 12px;">
          <div style="font-size:40px; margin-bottom:8px;">💬</div>
          <div style="font-size:14.5px; font-weight:800; color:#002F34; margin-bottom:4px;">${isTa ? 'இன்னும் உரையாடல்கள் இல்லை' : 'No chats yet'}</div>
          <div style="font-size:12.5px; color:#6C8385;">${isTa ? 'ஏதேனும் ஒரு விளம்பரத்தைத் திறந்து "Chat with Seller" என்பதை அழுத்தவும்.' : 'Open any listing and tap "Chat with Seller" to start a conversation.'}</div>
        </div>
      `;
      return;
    }

    body.innerHTML = convs.map(c => `
      <div class="mp-chat-conv-item" onclick="loadChatConversation('${c.id}', '${escapeHtml(c.property_title || '').replace(/'/g, "\\'")}', '${escapeHtml(c.seller_name || 'Seller').replace(/'/g, "\\'")}', '${c.property_id || ''}', '${escapeHtml(c.seller_phone || '')}')">
        <div style="width:42px; height:42px; border-radius:50%; background:#002F34; color:#FFCE32; display:flex; align-items:center; justify-content:center; font-weight:900; flex-shrink:0;">
          ${escapeHtml((c.seller_name || 'S').charAt(0).toUpperCase())}
        </div>
        <div style="flex:1; min-width:0;">
          <div style="display:flex; justify-content:space-between; gap:8px;">
            <strong style="font-size:13.5px; color:#002F34; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${escapeHtml(c.property_title || 'Listing')}</strong>
            <span style="font-size:11px; color:#6C8385; flex-shrink:0;">${formatCardDate(c.last_message_time)}</span>
          </div>
          <div style="font-size:12px; color:#475569; margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${escapeHtml(c.last_message || 'Tap to view chat')}</div>
        </div>
      </div>
    `).join('');
  } catch (err) {
    body.innerHTML = `<div style="padding:20px; color:#DC2626; font-weight:700;">Failed to load chats.</div>`;
  }
}

async function openChatWithSeller(propId) {
  closeModal('propertyDetailModal');
  const prop = state.properties.find(p => p.id == propId);
  if (!prop) return;

  const modal = document.getElementById('chatModal');
  const titleEl = document.getElementById('chatModalTitle');
  const body = document.getElementById('chatModalBody');
  if (!modal || !body) return;

  const sellerName = prop.agent?.name || prop.sellerName || 'Seller';
  const sellerPhone = prop.agent?.phone || '+919942101990';
  if (titleEl) titleEl.textContent = `💬 ${sellerName}`;
  modal.classList.add('active');

  const me = getChatParticipant();
  if (!me) {
    renderChatProfileGate(body, propId);
    return;
  }

  state.activeChatProp = {
    id: prop.id,
    title: prop.title,
    price: formatPrice(prop.price, isMonthlyListing(prop)),
    img: getPropertyImage(prop),
    sellerName,
    sellerPhone
  };

  await loadChatConversation(null, prop.title, sellerName, prop.id, sellerPhone);
}

async function loadChatConversation(convId, propTitle, sellerName, propId, sellerPhone) {
  const modal = document.getElementById('chatModal');
  const titleEl = document.getElementById('chatModalTitle');
  const body = document.getElementById('chatModalBody');
  if (!modal || !body) return;

  const me = getChatParticipant();
  if (!me) {
    renderChatProfileGate(body, propId || null);
    return;
  }

  state.activeChatConvId = convId || null;
  if (!state.activeChatProp || state.activeChatProp.id != propId) {
    const matched = state.properties.find(p => p.id == propId);
    state.activeChatProp = {
      id: propId || '',
      title: propTitle || (matched ? matched.title : 'Listing'),
      price: matched ? formatPrice(matched.price, isMonthlyListing(matched)) : '',
      img: matched ? getPropertyImage(matched) : '/assets/images/cat_car.jpg',
      sellerName: sellerName || 'Seller',
      sellerPhone: sellerPhone || '+919942101990'
    };
  }
  if (titleEl) titleEl.textContent = `💬 ${state.activeChatProp.sellerName}`;

  body.innerHTML = `<div style="text-align:center; padding:32px; color:#6C8385; font-weight:700;">⏳ Loading chat...</div>`;
  try {
    const qs = convId
      ? `action=messages&conversation_id=${encodeURIComponent(convId)}`
      : `action=messages&property_id=${encodeURIComponent(state.activeChatProp.id)}&buyer_phone=${encodeURIComponent(me.phone)}`;
    const res = await fetch(`api/chat.php?${qs}`);
    const data = await res.json();
    if (data.conversation_id) state.activeChatConvId = data.conversation_id;
    renderChatThread(body, Array.isArray(data.messages) ? data.messages : [], me);
  } catch (err) {
    renderChatThread(body, [], me);
  }
}

function renderChatThread(body, messages, me) {
  const pInfo = state.activeChatProp || {};
  const quickReplies = [
    'Is it still available?',
    'What is your final price?',
    'Where can I inspect it?'
  ];

  body.innerHTML = `
    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; background:#F7F8F9; border:1px solid #D8DFE0; border-radius:6px; padding:10px; margin-bottom:10px;">
      <div style="display:flex; align-items:center; gap:10px; min-width:0;">
        <img src="${pInfo.img || '/assets/images/cat_car.jpg'}" style="width:46px; height:46px; object-fit:cover; border-radius:4px; flex-shrink:0;">
        <div style="min-width:0;">
          <div style="font-size:13px; font-weight:800; color:#002F34; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${escapeHtml(pInfo.title || '')}</div>
          ${pInfo.price ? `<div style="font-size:12.5px; font-weight:800; color:#059669;">${escapeHtml(pInfo.price)}</div>` : ''}
        </div>
      </div>
      <button type="button" class="lang-btn" onclick="openChatListModal()">All Chats</button>
    </div>

    <div class="mp-chat-messages-box" id="chatMessagesBox">
      ${messages.length === 0
        ? `<div style="text-align:center; color:#6C8385; font-size:12.5px; margin:auto 0;">${state.lang === 'ta' ? 'விற்பனையாளரிடம் கேள்வி கேளுங்கள் — உங்கள் செய்தி உடனே அனுப்பப்படும்.' : 'Ask the seller a question — your message is sent immediately.'}</div>`
        : messages.map(m => {
            const isMine = (m.sender_phone && me.phone && m.sender_phone === me.phone) || m.sender_role === 'buyer';
            return `
              <div class="mp-chat-bubble ${isMine ? 'mine' : 'theirs'}">
                <div>${escapeHtml(m.message || '')}</div>
                <div style="font-size:10px; opacity:0.7; margin-top:3px; text-align:right;">${escapeHtml(m.sender_name || '')}</div>
              </div>
            `;
          }).join('')
      }
    </div>

    <div style="display:flex; gap:6px; overflow-x:auto; padding:8px 0;">
      ${quickReplies.map(qr => `<button type="button" class="subcat-chip" style="padding:5px 10px; font-size:11.5px;" onclick="document.getElementById('chatMessageInput').value='${qr}'">${qr}</button>`).join('')}
    </div>

    <form onsubmit="sendChatMessage(event)" style="display:flex; gap:8px; margin-top:4px;">
      <input type="text" id="chatMessageInput" required placeholder="Type a message..." style="flex:1; padding:10px 12px; border:1.5px solid #D8DFE0; border-radius:4px; font-size:13.5px;">
      <button type="submit" style="background:#002F34; color:#FFCE32; border:none; border-radius:4px; padding:0 16px; font-weight:800; cursor:pointer;">Send ➤</button>
    </form>
  `;

  const box = document.getElementById('chatMessagesBox');
  if (box) box.scrollTop = box.scrollHeight;
}

async function sendChatMessage(event) {
  event.preventDefault();
  const input = document.getElementById('chatMessageInput');
  const text = input ? input.value.trim() : '';
  if (!text) return;

  const me = getChatParticipant();
  const pInfo = state.activeChatProp || {};
  if (!me) return;

  input.disabled = true;
  try {
    const res = await fetch('api/chat.php?action=send', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        conversation_id: state.activeChatConvId,
        property_id: pInfo.id || '',
        property_title: pInfo.title || '',
        buyer_name: me.name,
        buyer_phone: me.phone,
        seller_name: pInfo.sellerName || 'Seller',
        seller_phone: pInfo.sellerPhone || '',
        sender_phone: me.phone,
        sender_name: me.name,
        sender_role: 'buyer',
        message: text
      })
    });
    const data = await res.json();
    if (data.success) {
      if (data.conversation_id) state.activeChatConvId = data.conversation_id;
      await loadChatConversation(state.activeChatConvId, pInfo.title, pInfo.sellerName, pInfo.id, pInfo.sellerPhone);
    } else {
      alert(data.error || 'Failed to send message');
      input.disabled = false;
    }
  } catch (err) {
    alert('Failed to send message');
    input.disabled = false;
  }
}

// ==========================================================
// Dedicated SEO Ad Detail Page & Query Routing Helpers
// ==========================================================
let adGalleryIndex = 0;

function isAdDetailPage() {
  return typeof document !== 'undefined' && Boolean(document.getElementById('adDetailPageRoot'));
}

function applyInitialUrlQueryParams() {
  if (typeof window === 'undefined' || !window.location) return;
  const params = new URLSearchParams(window.location.search || '');
  state.lang = 'en';
  if (typeof localStorage !== 'undefined') {
    localStorage.setItem('mithra_lang', 'en');
    localStorage.setItem('mithra_lang_default_v2', '1');
  }
  if (isAdDetailPage()) return;
  const cat = params.get('category');
  const sub = params.get('sub');
  const q = params.get('q');
  const loc = params.get('location');
  const favs = params.get('favs');
  const action = params.get('action');

  if (cat) {
    state.activeCategory = cat;
    state.activeSubCategory = sub || 'all';
  }
  if (q) {
    state.searchQuery = q;
  }
  if (loc) {
    state.locationFilter = loc;
    if (loc === 'all') {
      state.selectedLocation = state.lang === 'ta' ? 'அனைத்து பகுதிகள்' : 'All Areas';
    } else {
      state.selectedLocation = loc;
    }
    localStorage.setItem('mithra_selected_location_filter', state.locationFilter);
    localStorage.setItem('mithra_selected_location_label', state.selectedLocation);
  }
  if (favs === '1') {
    state.onlyFavorites = true;
  }
  if (action === 'sell') {
    setTimeout(() => openPostAdModal(cat || undefined), 220);
  }
}

function submitHeaderSearch() {
  const input = document.getElementById('searchInput');
  const q = input ? input.value.trim() : '';
  if (isAdDetailPage()) {
    window.location.href = q ? `index.html?q=${encodeURIComponent(q)}` : 'index.html';
    return;
  }
  if (input) input.focus();
}

function navigateBackToAds() {
  if (typeof document !== 'undefined' && document.referrer && document.referrer.includes('mithraads.com') && window.history.length > 1) {
    window.history.back();
  } else {
    window.location.href = 'index.html';
  }
}

function initAdDetailPage() {
  if (typeof window !== 'undefined' && window.__CURRENT_AD__) {
    const ad = window.__CURRENT_AD__;
    if (!state.properties.some(p => String(p.id) === String(ad.id))) {
      state.properties.unshift(ad);
    }
  }
  adGalleryIndex = 0;
  hydrateAdDetailPage();
  syncAdPageFavorites();

  document.addEventListener('keydown', (e) => {
    if (!isAdDetailPage()) return;
    if (e.target && ['INPUT', 'TEXTAREA', 'SELECT'].includes(e.target.tagName)) return;
    if (e.key === 'ArrowLeft') stepAdGallery(-1);
    else if (e.key === 'ArrowRight') stepAdGallery(1);
  });
}

function hydrateAdDetailPage() {
  if (!isAdDetailPage() || !window.__CURRENT_AD__) return;
  const prop = window.__CURRENT_AD__;
  const container = document.getElementById('adContactContainer');
  if (!container) return;

  const phone = prop.agent?.phone || prop.contactPhone || prop.sellerPhone || '+919942101990';
  const cleanPhone = phone.replace(/[^0-9]/g, '');
  const isMonthly = isMonthlyListing(prop);
  const waMsg = encodeURIComponent(state.lang === 'ta'
    ? `வணக்கம், mithraads.com இணையதளத்தில் உங்கள் விளம்பரத்தை பார்த்தேன்: ${prop.title} (${formatPrice(prop.price, isMonthly)}). கூடுதல் விவரங்கள் அறிய விரும்புகிறேன்.`
    : `Hi, I saw your listing on mithraads.com: ${prop.title} (${formatPrice(prop.price, isMonthly)}). Please share more details.`);
  container.innerHTML = renderContactSection(prop, phone, cleanPhone, waMsg);
}

function syncAdPageFavorites() {
  if (!isAdDetailPage()) return;
  const mainBtn = document.getElementById('adDetailFavBtn');
  if (mainBtn && window.__CURRENT_AD__) {
    const isFav = state.favorites.includes(window.__CURRENT_AD__.id);
    mainBtn.classList.toggle('active', isFav);
    const svg = mainBtn.querySelector('svg');
    if (svg) svg.setAttribute('fill', isFav ? 'currentColor' : 'none');
  }
  document.querySelectorAll('#relatedAdsGrid .card-favorite-icon[data-fav-id]').forEach(btn => {
    const id = btn.getAttribute('data-fav-id');
    const isFav = state.favorites.includes(id);
    btn.classList.toggle('active', isFav);
    const svg = btn.querySelector('svg');
    if (svg) svg.setAttribute('fill', isFav ? 'currentColor' : 'none');
  });
}

function selectAdGalleryImage(idx) {
  const imgs = Array.isArray(window.__AD_GALLERY__) ? window.__AD_GALLERY__ : [];
  if (!imgs.length) return;
  adGalleryIndex = ((idx % imgs.length) + imgs.length) % imgs.length;
  const mainImg = document.getElementById('adMainGalleryImg');
  if (mainImg) mainImg.src = imgs[adGalleryIndex];
  const counter = document.getElementById('adGalleryCounter');
  if (counter) counter.textContent = `${adGalleryIndex + 1} / ${imgs.length}`;
  document.querySelectorAll('#adThumbsStrip .ad-thumb-btn').forEach((btn, i) => {
    btn.classList.toggle('active', i === adGalleryIndex);
  });
}

function stepAdGallery(delta) {
  selectAdGalleryImage(adGalleryIndex + delta);
}

async function shareCurrentAd() {
  const url = window.__AD_CANONICAL_URL__ || window.location.href;
  const title = window.__AD_TITLE__ || document.title;
  if (navigator.share) {
    try {
      await navigator.share({ title, text: title, url });
      return;
    } catch (_) {}
  }
  copyCurrentAdLink();
}

function copyCurrentAdLink() {
  const url = window.__AD_CANONICAL_URL__ || window.location.href;
  const btn = document.getElementById('copyAdLinkBtn');
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(url).then(() => {
      if (btn) {
        const orig = btn.textContent;
        btn.textContent = '✓ Link Copied!';
        setTimeout(() => { btn.textContent = orig; }, 2000);
      }
    }).catch(() => alert(url));
  } else {
    alert(url);
  }
}

function filterRelatedAds(mode, clickedBtn) {
  const grid = document.getElementById('relatedAdsGrid');
  if (!grid) return;

  document.querySelectorAll('.related-filter-pill').forEach(pill => pill.classList.remove('active'));
  if (clickedBtn) clickedBtn.classList.add('active');

  grid.querySelectorAll('.mp-property-card').forEach(card => {
    let show = true;
    if (mode === 'same_cat') show = card.getAttribute('data-same-cat') === '1';
    else if (mode === 'same_city') show = card.getAttribute('data-same-city') === '1';
    card.style.display = show ? 'flex' : 'none';
  });
}

function appendRawHtmlWithScripts(container, rawHtml) {
  if (!container || !rawHtml) return;
  const tpl = document.createElement('template');
  tpl.innerHTML = rawHtml;
  const scripts = Array.from(tpl.content.querySelectorAll('script'));
  scripts.forEach(oldScript => {
    const s = document.createElement('script');
    Array.from(oldScript.attributes).forEach(attr => s.setAttribute(attr.name, attr.value));
    s.textContent = oldScript.textContent;
    oldScript.replaceWith(s);
  });
  container.appendChild(tpl.content);
}

async function applySiteCustomCodeFallback() {
  if (window.__MITHRA_CUSTOM_CODE_APPLIED) return;
  try {
    const res = await fetch('api/admin_site_code.php?action=public');
    const data = await res.json();
    if (!data || !data.success || !data.site_code) return;
    const cfg = data.site_code;
    window.__MITHRA_CUSTOM_CODE_APPLIED = true;

    const isAdPage = isAdDetailPage();
    if (!isAdPage) {
      if (cfg.seo_title && cfg.seo_title.trim()) document.title = cfg.seo_title.trim();
      if (cfg.seo_description && cfg.seo_description.trim()) {
        let md = document.querySelector('meta[name="description"]');
        if (!md) { md = document.createElement('meta'); md.name = 'description'; document.head.appendChild(md); }
        md.content = cfg.seo_description.trim();
      }
      if (cfg.seo_keywords && cfg.seo_keywords.trim()) {
        let mk = document.querySelector('meta[name="keywords"]');
        if (!mk) { mk = document.createElement('meta'); mk.name = 'keywords'; document.head.appendChild(mk); }
        mk.content = cfg.seo_keywords.trim();
      }
    }
    if (cfg.custom_head_code && cfg.custom_head_code.trim()) {
      appendRawHtmlWithScripts(document.head, cfg.custom_head_code);
    }

    const headerEl = document.querySelector('header.site-header');
    if (headerEl) {
      if (cfg.header_custom_mode === 'replace' && cfg.custom_header_code && cfg.custom_header_code.trim()) {
        headerEl.innerHTML = '';
        appendRawHtmlWithScripts(headerEl, cfg.custom_header_code);
      } else {
        if (cfg.header_announcement_text && cfg.header_announcement_text.trim()) {
          const strip = document.createElement('div');
          strip.id = 'siteCustomHeaderBanner';
          strip.style.cssText = `background:${cfg.header_announcement_bg || '#002F34'};color:${cfg.header_announcement_color || '#FFCE32'};text-align:center;padding:7px 14px;font-size:12.5px;font-weight:700;`;
          if (cfg.header_announcement_link && cfg.header_announcement_link.trim()) {
            const a = document.createElement('a');
            a.href = cfg.header_announcement_link.trim();
            a.style.cssText = 'color:inherit;text-decoration:underline;font-weight:800;';
            a.textContent = cfg.header_announcement_text.trim();
            strip.appendChild(a);
          } else {
            strip.textContent = cfg.header_announcement_text.trim();
          }
          headerEl.prepend(strip);
        }
        if (cfg.header_brand_title && cfg.header_brand_title.trim()) {
          const bt = headerEl.querySelector('.brand-title');
          if (bt) bt.textContent = cfg.header_brand_title.trim();
        }
        if (cfg.header_brand_subtitle && cfg.header_brand_subtitle.trim()) {
          const bs = headerEl.querySelector('.brand-subtitle');
          if (bs) bs.textContent = cfg.header_brand_subtitle.trim();
        }
        if (cfg.custom_header_code && cfg.custom_header_code.trim()) {
          const slot = document.createElement('div');
          slot.id = 'siteCustomHeaderSlot';
          appendRawHtmlWithScripts(slot, cfg.custom_header_code);
          if (cfg.header_custom_mode === 'append_top') headerEl.prepend(slot);
          else headerEl.appendChild(slot);
        }
      }
    }

    const footerEl = document.querySelector('footer.site-footer');
    if (footerEl) {
      if (cfg.footer_custom_mode === 'replace' && cfg.custom_footer_code && cfg.custom_footer_code.trim()) {
        footerEl.innerHTML = '';
        appendRawHtmlWithScripts(footerEl, cfg.custom_footer_code);
      } else {
        const descEl = footerEl.querySelector('[data-i18n="footer_about_desc"]');
        if (descEl && cfg.footer_about_desc && cfg.footer_about_desc.trim()) {
          descEl.textContent = cfg.footer_about_desc.trim();
        }
        const phLink = footerEl.querySelector('a[href^="tel:"]');
        if (phLink && cfg.footer_phone && cfg.footer_phone.trim()) {
          phLink.href = 'tel:' + cfg.footer_phone.replace(/[^0-9+]/g, '');
          phLink.textContent = cfg.footer_phone.trim();
        }
        const waLink = footerEl.querySelector('a[href^="https://wa.me/"]');
        if (waLink && cfg.footer_whatsapp && cfg.footer_whatsapp.trim()) {
          waLink.href = 'https://wa.me/' + cfg.footer_whatsapp.replace(/[^0-9]/g, '');
          waLink.textContent = cfg.footer_whatsapp.trim();
        }
        const emLink = footerEl.querySelector('a[href^="mailto:"]');
        if (emLink && cfg.footer_email && cfg.footer_email.trim()) {
          emLink.href = 'mailto:' + cfg.footer_email.trim();
          emLink.textContent = cfg.footer_email.trim();
        }
        const copyBar = footerEl.querySelector('.footer-bottom-inner > div:first-child');
        if (copyBar && cfg.footer_copyright && cfg.footer_copyright.trim()) {
          copyBar.textContent = cfg.footer_copyright.trim();
        }
        if (cfg.custom_footer_code && cfg.custom_footer_code.trim()) {
          const fSlot = document.createElement('div');
          fSlot.id = 'siteCustomFooterSlot';
          fSlot.className = 'container-xl';
          fSlot.style.paddingTop = '12px';
          appendRawHtmlWithScripts(fSlot, cfg.custom_footer_code);
          footerEl.appendChild(fSlot);
        }
      }
    }

    if (cfg.custom_body_end_code && cfg.custom_body_end_code.trim()) {
      const bSlot = document.createElement('div');
      bSlot.id = 'siteCustomBodyEndSlot';
      appendRawHtmlWithScripts(bSlot, cfg.custom_body_end_code);
      document.body.appendChild(bSlot);
    }
  } catch (_) {}
}




