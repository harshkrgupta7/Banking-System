<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Banking System</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="style.css">
  <style>
     .text-money-pattern {
  font-weight: 800; /* extra bold */
  font-size: 3rem; /* same as text-3xl */
  background-image: repeating-linear-gradient(
    45deg,
    #22c55e, /* Tailwind green-500 */
    #22c55e 5px,
    #16a34a 5px,
    #16a34a 10px
  ),
  repeating-linear-gradient(
    0deg,
    transparent 0,
    transparent 2px,
    #4ade80 2px,
    #4ade80 4px
  );
  color: transparent;
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  letter-spacing: 0.05em;
  position: relative;
  white-space: nowrap;
  overflow: visible;
}

/* Optional: add repeated "Money" text behind */
.text-money-pattern::before {
  content: "Money Money Money Money Money Money Money Money Money Money Money Money ";
  position: absolute;
  top: 50%;
  left: 0;
  transform: translateY(-50%);
  font-weight: 800;
  font-size: 1.2rem;
  color: #22c55e;
  opacity: 0.15;
  white-space: nowrap;
  overflow: visible;
  pointer-events: none;
  z-index: -1;
}


  </style>

</head>


<body class="bg-gray-50 text-gray-800">

<header class="bg-white shadow-md relative h-16 ">
  <!-- Centered Heading -->
  <h1 class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 text-money-pattern">
  Hera Pheri Bank
</h1>


  <!-- Buttons pinned top-right -->
  <div class="absolute right-4 top-1/2 transform -translate-y-1/2 flex space-x-3">
    <a href="#" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800 transition">Sign In</a>
    <a href="#" class="bg-red-200 text-green-900 px-4 py-2 rounded hover:bg-green-300 transition">Register</a>
  </div>
</header>

<!-- Hero Section with full screen background image -->
<section
  class="relative bg-cover bg-center h-screen flex items-center justify-center text-center text-white"
  style="background-image: url('https://images.unsplash.com/photo-1556740738-b6a63e27c4df?auto=format&fit=crop&w=1470&q=80');"
>
  <!-- Dark green overlay -->
  <div class="absolute inset-0 bg-green-900 bg-opacity-70"></div>

  <!-- Content -->
  <div class="relative px-4 max-w-2xl">
    <h2 class="text-5xl font-extrabold mb-6">Modern Banking System</h2>
    <p class="text-lg mb-8">
      Experience secure, fast, and reliable banking from anywhere at any time.
    </p>
    <a
      href="#"
      class="bg-green-500 hover:bg-green-600 px-8 py-3 rounded font-semibold transition"
      >Get Started</a
    >
  </div>
</section>


<!-- About Section -->
<section class="py-24 bg-green-50">
  <div class="max-w-7xl mx-auto px-6 md:px-12 lg:px-20 flex flex-col md:flex-row items-center">
    
    <!-- Left Side: Text -->
    <div class="md:w-1/2 mb-12 md:mb-0 md:pr-10">
      <h3 class="text-4xl font-extrabold text-green-800 mb-6">About Hera Pheri Bank</h3>
      <p class="text-lg text-gray-700 leading-relaxed mb-4">
        Welcome to <span class="text-green-700 font-semibold">Hera Pheri Bank</span> — the ultimate destination for bold investors and financial risk-takers.
        Here, your money doesn’t just grow — it multiplies with purpose and power.
      </p>
     

      <!-- Key Points -->
      <ul class="text-lg text-gray-700 leading-relaxed space-y-3 mt-6 pl-1">
        <li><span class="text-yellow-500 text-xl mr-2">💰</span>No hidden fees – full transparency in how we double your money</li>
        <li><span class="text-yellow-500 text-xl mr-2">💰</span>Guaranteed returns in just 21 days (terms and prayers apply)</li>
        <li><span class="text-yellow-500 text-xl mr-2">💰</span>Trusted by over 10,000 “serious investors” across India</li>
        <li><span class="text-yellow-500 text-xl mr-2">💰</span>Backed by the experience of Baburao Ganpatrao Apte & Co.</li>
      </ul>
    </div>

   <!-- Right Side: Entire Side with Background -->
<div class="md:w-1/2 flex justify-center items-center relative bg-cover bg-center rounded-xl overflow-hidden shadow-lg"
     style="background-image: url('img/about.webp');">

  <!-- Semi-transparent overlay to soften background -->
  <div class="absolute inset-0 bg-white bg-opacity-70"></div>

  <!-- Main circular image -->
  <img
    src="https://images.unsplash.com/photo-1567427017947-545c5f8d16ad?auto=format&fit=crop&w=400&q=80"
    alt="Money Growth"
    class="w-72 h-72 rounded-full object-cover shadow-xl border-4 border-green-200 relative z-10"
  />
</div>



  </div>
</section>





<!-- Features Section -->
<section class="py-20 bg-gray-100">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h3 class="text-4xl font-extrabold mb-12 text-green-800">Why Choose Hera Pheri Bank?</h3>
    <div class="grid gap-8 md:grid-cols-3">

      <!-- Feature 1 -->
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <div class="text-green-600 text-4xl mb-4">💵</div>
        <h4 class="text-xl font-bold mb-2">Easy Transfers</h4>
        <p>Send and receive money instantly with just a few clicks. Even Baburao can use it!</p>
      </div>

      <!-- Feature 2 -->
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <div class="text-green-600 text-4xl mb-4">🔒</div>
        <h4 class="text-xl font-bold mb-2">Secure Transactions</h4>
        <p>Advanced encryption powered by Raju's "borrowed" VPN system.</p>
      </div>

      <!-- Feature 3 -->
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <div class="text-green-600 text-4xl mb-4">📈</div>
        <h4 class="text-xl font-bold mb-2">24/7 Access</h4>
        <p>Check your (increasing) balance any time—even while playing carrom.</p>
      </div>

      <!-- Feature 4 -->
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <div class="text-yellow-500 text-4xl mb-4">🤑</div>
        <h4 class="text-xl font-bold mb-2">Double Money in 21 Days</h4>
        <p>Invest now and your money will legally* double in just 21 days. Guaranteed**!</p>
      </div>

      <!-- Feature 5 -->
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <div class="text-pink-500 text-4xl mb-4">✈️</div>
        <h4 class="text-xl font-bold mb-2">Free Thailand Trip</h4>
        <p>Invest ₹1M and get an all-expense paid trip to Thailand. No questions asked.</p>
      </div>

      <!-- Feature 6 -->
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <div class="text-blue-500 text-4xl mb-4">🎁</div>
        <h4 class="text-xl font-bold mb-2">Referral Jackpot</h4>
        <p>Bring 2 friends and win a bonus goat, fish tank, or another Babu Rao's gift.</p>
      </div>

    </div>
  </div>
</section>


<!-- Team Section -->
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h3 class="text-4xl font-extrabold mb-12 text-green-800">Meet Our Legendary Team</h3>
    <div class="grid gap-10 sm:grid-cols-2 md:grid-cols-3">

      <!-- Raju -->
      <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
        <img src="img/raju.webp" alt="Raju" class="w-32 h-32 mx-auto rounded-full object-cover mb-4 shadow-md">
        <h4 class="text-xl font-bold text-green-700">Raju</h4>
        <p class="text-sm text-gray-600">Chief Financial Optimist</p>
      </div>

      <!-- Babu Rao -->
      <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
        <img src="img/babu.webp" alt="Babu Rao" class="w-32 h-32 mx-auto rounded-full object-cover mb-4 shadow-md">
        <h4 class="text-xl font-bold text-green-700">Baburao Ganpatrao Apte</h4>
        <p class="text-sm text-gray-600">Head of Risk & Drinks Department</p>
      </div>

      <!-- Anuradha -->
      <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
        <img src="img/anu.webp" alt="Anuradha" class="w-32 h-32 mx-auto rounded-full object-cover mb-4 shadow-md">
        <h4 class="text-xl font-bold text-green-700">Anuradha</h4>
        <p class="text-sm text-gray-600">Undercover Investment Strategist</p>
      </div>

      <!-- Kachra Seth -->
      <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
        <img src="img/kachra.webp" alt="Kachra Seth" class="w-32 h-32 mx-auto rounded-full object-cover mb-4 shadow-md">
        <h4 class="text-xl font-bold text-green-700">Kachra Seth</h4>
        <p class="text-sm text-gray-600">Gold & Scrap Asset Manager</p>
      </div>

      <!-- Tiwari -->
      <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
        <img src="img/tiwari.webp" alt="Tiwari" class="w-32 h-32 mx-auto rounded-full object-cover mb-4 shadow-md">
        <h4 class="text-xl font-bold text-green-700">Tiwari</h4>
        <p class="text-sm text-gray-600">Loan Recovery Specialist</p>
      </div>

      <!-- Munnabhai -->
      <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
        <img src="img/munna.webp" alt="Munnabhai" class="w-32 h-32 mx-auto rounded-full object-cover mb-4 shadow-md">
        <h4 class="text-xl font-bold text-green-700">Munnabhai</h4>
        <p class="text-sm text-gray-600">Security & Dispute Settlement Officer</p>
      </div>

    </div>
  </div>
</section>


<!-- CTA Section -->
<section class="bg-green-600 text-white py-16">
  <div class="container mx-auto px-6 text-center">
    <h2 class="text-4xl font-bold mb-4">Ready to Double Your Money?</h2>
    <p class="text-lg mb-8">Join Hera Pheri Bank today and watch your investments grow in just 21 days.</p>
    <a href="#" class="inline-block bg-yellow-400 text-green-900 font-semibold px-8 py-3 rounded-lg shadow-md hover:bg-yellow-300 transition duration-300">
      Get Started Now
    </a>
  </div>
</section>



<!-- Footer Section -->
<footer class="bg-gray-900 text-gray-300 py-12">
  <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-12">

    <!-- Column 1: About -->
    <div>
      <h4 class="text-xl font-bold mb-4 text-white">Hera Pheri Bank</h4>
      <p class="text-sm leading-relaxed">
        Trusted by thousands to double your money in just 21 days.
        We combine innovation, reliability, and unmatched returns for every investor.
      </p>
    </div>

    <!-- Column 2: Quick Links -->
    <div>
      <h4 class="text-xl font-bold mb-4 text-white">Quick Links</h4>
      <ul class="space-y-2 text-sm">
        <li><a href="#" class="hover:text-yellow-400 transition">Home</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Features</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Register</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Support</a></li>
      </ul>
    </div>

    <!-- Column 3: Contact Info -->
    <div>
      <h4 class="text-xl font-bold mb-4 text-white">Contact Us</h4>
      <ul class="text-sm space-y-2">
        <li>Email: <a href="mailto:support@herapheribank.com" class="hover:text-yellow-400 transition">support@herapheribank.com</a></li>
        <li>Phone: <a href="tel:+911234567890" class="hover:text-yellow-400 transition">+91 12345 67890</a></li>
        <li>Address: Mumbai, India</li>
      </ul>
    </div>

  </div>

  <!-- Bottom -->
  <div class="border-t border-gray-700 mt-12 pt-6 text-center text-sm text-gray-500">
    &copy; 2025 Hera Pheri Bank. All rights reserved.
  </div>
</footer>


<!-- Modal Overlay -->

<div id="registerModal" class="fixed inset-0 bg-black bg-opacity-30 backdrop-blur-sm flex items-center justify-center z-50 hidden">
  <div class="bg-white rounded-lg shadow-2xl w-full max-w-md p-6 relative">

    <!-- Close Button -->
    <button id="closeModal" class="absolute top-2 right-3 text-gray-500 hover:text-gray-700 text-2xl">&times;</button>

    <!-- Switch-style Tabs -->
    <div class="relative flex bg-gray-100 rounded-full p-1 w-64 mx-auto mb-6">
      <!-- Sliding indicator -->
      <div id="tabIndicator" class="absolute top-1 left-1 bg-green-600 rounded-full w-1/2 h-8 transition-all duration-500 ease-in-out"></div>

      <button id="tabRegister"
              class="w-1/2 text-sm font-medium px-4 py-2 rounded-full relative z-10 text-white">
        Register
      </button>
      <button id="tabSignIn"
              class="w-1/2 text-sm font-medium px-4 py-2 rounded-full relative z-10 text-gray-600 hover:text-green-700">
        Sign In
      </button>
    </div>

    <!-- Register Form -->
    <form method="POST" id="registerForm" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Full Name</label>
        <input type="text" name="full_name" placeholder="Enter full name"
               class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" placeholder="Enter email"
               class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Phone</label>
        <input type="tel" name="phone" placeholder="Enter phone number"
               pattern="[6-9][0-9]{9}"
               title="Enter a valid 10-digit Indian mobile number starting with 6,7,8 or 9"
               class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Address</label>
        <textarea name="address" placeholder="Enter address"
                  class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500" required></textarea>
      </div>
      <div class="flex items-center space-x-4">
        <div class="w-1/2">
          <label class="block text-sm font-medium text-gray-700">Account Type</label>
          <select id="accountTypeSelect" name="account_type"
                  class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 bg-white focus:outline-none focus:ring-green-500 focus:border-green-500" required>
            <option value="">Select account type</option>
            <option value="current">Current</option>
            <option value="saving">Saving</option>
          </select>
        </div>
        <div class="w-1/2">
          <label class="block text-sm font-medium text-gray-700">Account Number</label>
          <input type="text" id="accountNumber" name="account_number"
                 class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-100 cursor-not-allowed"
                 readonly placeholder="Account number will appear here" />
        </div>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <div class="relative">
          <input type="password" id="registerPassword" name="password" placeholder="Enter password"
                 class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 pr-10 focus:outline-none focus:ring-green-500 focus:border-green-500" required>
          <button type="button" class="absolute top-2.5 right-3 text-gray-500 hover:text-gray-700 text-sm toggle-password" data-target="registerPassword">Show</button>
        </div>
      </div>
      <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
        Create Account
      </button>
    </form>

    <!-- Sign In Form -->
    <form id="signInForm" class="space-y-4 transition-all duration-300 ease-in-out">
      <div>
        <label class="block text-sm font-medium text-gray-700">Email or Account Number</label>
        <input type="text" name="email_or_account" placeholder="Enter email or account number"
               class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <div class="relative">
          <input type="password" id="signInPassword" name="password" placeholder="Enter password"
                 class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 pr-10 focus:outline-none focus:ring-green-500 focus:border-green-500" required>
          <button type="button" class="absolute top-2.5 right-3 text-gray-500 hover:text-gray-700 text-sm toggle-password" data-target="signInPassword">Show</button>
        </div>
      </div>
      <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
        Sign In
      </button>
    </form>

    <!-- OTP Verification Form -->
    <form id="otpForm" class="space-y-4 hidden opacity-0 transform scale-95 transition-all duration-300 ease-in-out">
      <p class="text-center text-gray-700">Enter the OTP sent to your email</p>
      <div>
        <label class="block text-sm font-medium text-gray-700">OTP</label>
        <input type="text" name="otp" placeholder="Enter OTP"
               class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500" required>
      </div>
      <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
        Verify OTP
      </button>
    </form>

  </div>
</div>



<script>
const registerModal = document.getElementById('registerModal');
const closeModal = document.getElementById('closeModal');
const registerTab = document.getElementById('tabRegister');
const signInTab = document.getElementById('tabSignIn');
const registerForm = document.getElementById('registerForm');
const signInForm = document.getElementById('signInForm');
const otpForm = document.getElementById('otpForm');
const accountTypeSelect = document.getElementById('accountTypeSelect');
const accountNumberInput = document.getElementById('accountNumber');

// Open modal on Register/Sign In click from header links
document.querySelectorAll('a').forEach(link => {
  const text = link.textContent.trim().toLowerCase();
  if (text === 'register') {
    link.addEventListener('click', e => {
      e.preventDefault();
      showTab('register');
      registerModal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
    });
  }
  if (text === 'sign in') {
    link.addEventListener('click', e => {
      e.preventDefault();
      showTab('signin');
      registerModal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
    });
  }
});

// Close modal
closeModal.addEventListener('click', () => closeModalFunc());
document.addEventListener('keydown', e => { if(e.key==='Escape') closeModalFunc(); });
function closeModalFunc() {
  registerModal.classList.add('hidden');
  document.body.classList.remove('overflow-hidden');
  registerForm.reset();
  signInForm.reset();
  otpForm.reset();
  showTab('register');
  otpForm.classList.add('hidden', 'opacity-0', 'scale-95');
}

// Toggle password visibility
document.querySelectorAll('.toggle-password').forEach(button => {
  button.addEventListener('click', () => {
    const input = document.getElementById(button.dataset.target);
    const type = input.type === 'password' ? 'text' : 'password';
    input.type = type;
    button.textContent = type === 'password' ? 'Show' : 'Hide';
  });
});

// Generate account number on account type selection
accountTypeSelect.addEventListener('change', () => {
  if (accountTypeSelect.value) {
    let accountNum = '';
    for (let i = 0; i < 12; i++) accountNum += Math.floor(Math.random()*10);
    accountNumberInput.value = accountNum;
  } else accountNumberInput.value = '';
});

// Tab switching
function showTab(tab) {
  const isRegister = tab === 'register';
  const showForm = isRegister ? registerForm : signInForm;
  const hideForm = isRegister ? signInForm : registerForm;
  const activeTab = isRegister ? registerTab : signInTab;
  const inactiveTab = isRegister ? signInTab : registerTab;
  const tabIndicator = document.getElementById('tabIndicator');

  // Slide indicator
  tabIndicator.style.transform = isRegister ? 'translateX(0)' : 'translateX(100%)';
  // Tab colors
  activeTab.classList.remove('text-gray-600'); activeTab.classList.add('text-white');
  inactiveTab.classList.remove('text-white'); inactiveTab.classList.add('text-gray-600');

  // Hide old form
  hideForm.classList.add('opacity-0','scale-95');
  hideForm.classList.remove('opacity-100','scale-100');
  setTimeout(()=>{
    hideForm.classList.add('hidden');
    showForm.classList.remove('hidden');
    setTimeout(()=>{
      showForm.classList.remove('opacity-0','scale-95');
      showForm.classList.add('opacity-100','scale-100');
    },10);
  },200);
}

// Tab buttons inside modal
registerTab.addEventListener('click', ()=>showTab('register'));
signInTab.addEventListener('click', ()=>showTab('signin'));

// Register form submit
registerForm.addEventListener('submit', e => {
  e.preventDefault();
  const formData = new FormData(registerForm);
  fetch('save_user.php', { method:'POST', body:formData })
    .then(res=>res.json())
    .then(data=>{
      alert(data.message);
      if(data.success){
        registerForm.reset();
        accountNumberInput.value="";
        showTab('signin');
      }
    })
    .catch(err=>{ console.error(err); alert('Something went wrong.'); });
});

// Sign In → Send OTP
signInForm.addEventListener('submit', async e => {
  e.preventDefault();
  try {
    const formData = new FormData(signInForm);
    formData.append('action','send_otp');
    const res = await fetch('otp_login.php', { method:'POST', body:formData });
    const data = await res.json();
    alert(data.message);
    if(data.success){
      signInForm.classList.add('hidden');
      otpForm.classList.remove('hidden');
      setTimeout(()=>{ otpForm.classList.remove('opacity-0','scale-95'); otpForm.classList.add('opacity-100','scale-100'); },10);
    }
  } catch(err){ console.error(err); alert('Error sending OTP'); }
});

// OTP Verification
otpForm.addEventListener('submit', async e=>{
  e.preventDefault();
  try {
    const formData = new FormData(otpForm);
    formData.append('action','verify_otp');
    formData.append('email_or_account', signInForm.querySelector('[name="email_or_account"]').value);
    const res = await fetch('otp_login.php',{ method:'POST', body:formData });
    const data = await res.json();
    alert(data.message);
    if(data.success){
      window.location.href='login.php';
    }
  } catch(err){ console.error(err); alert('Error verifying OTP'); }
});
</script>








</body>
</html>
