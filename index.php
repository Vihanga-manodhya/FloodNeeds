<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crisis Needs Reporter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for aesthetic enhancements */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9; /* Light gray background */
        }
        .crisis-header {
            background-color: #A00000; /* Deep Crisis Red */
        }
        .scrollable-panel {
            min-height: 400px; /* Ensure visibility */
            max-height: 80vh;
            overflow-y: auto;
            /* Custom scrollbar styling for better aesthetics */
            scrollbar-width: thin;
            scrollbar-color: #3b82f6 #f1f5f9;
        }
        .scrollable-panel::-webkit-scrollbar {
            width: 8px;
        }
        .scrollable-panel::-webkit-scrollbar-thumb {
            background-color: #3b82f6;
            border-radius: 4px;
        }
        .scrollable-panel::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        /* Style for modals */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 100;
        }
        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 500px;
            position: relative;
        }
        /* Style for hidden pages */
        .hidden-page {
            display: none; /* Hide it initially, managed by JS routing */
            min-height: calc(100vh - 120px); /* Adjust height for fixed header */
        }
    </style>
</head>
<body class="min-h-screen pt-32 lg:pt-24"> <header class="crisis-header fixed top-0 left-0 right-0 text-white p-4 z-50 shadow-xl">
        <div class="max-w-7xl mx-auto flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold">Crisis Needs Reporter</h1>
                <p class="text-sm mt-1 text-red-100">Log immediate resource needs for affected communities. Data is public for relief efforts.</p>
                <p id="authStatus" class="text-sm mt-2 font-medium">Authenticating...</p>
            </div>
            <div class="hidden sm:block">
                <select class="bg-red-700 p-2 rounded-lg text-sm text-white border-none focus:ring-1 focus:ring-white">
                    <option>English</option>
                </select>
            </div>
        </div>
    </header>

    <div id="app" class="flex flex-col lg:flex-row max-w-7xl mx-auto p-4 md:p-8 lg:space-x-6">

        <main class="w-full lg:w-1/2 mb-6 lg:mb-0">
            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6 border-b pb-2">Report New Needs</h2>

                <div id="statusMessage" class="hidden p-3 mb-4 rounded-lg text-sm" role="alert"></div>

                <form id="donationRequestForm" class="space-y-4">

                    <div class="space-y-4">
                        <label class="block text-base font-semibold text-gray-800 border-b pb-1">Location Details</label>

                        <div>
                            <label for="specificLocation" class="block text-sm font-medium text-gray-700 mb-1">Specific Location / Landmark (e.g., School Name)</label>
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input type="text" id="specificLocation" name="specificLocation" required
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                    placeholder="E.g., Kelani Bridge, Temple Name">
                                
                                <div class="flex gap-2 mt-2 sm:mt-0 flex-shrink-0">
                                    <button type="button" id="locateButton"
                                        class="w-full sm:w-auto px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition duration-150 whitespace-nowrap shadow-md text-sm">
                                        Locate Me
                                    </button>
                                    </div>
                            </div>
                        </div>
                        
                        <div>
                            <label for="fullAddress" class="block text-sm font-medium text-gray-700 mb-1">Full Street Address (Optional)</label>
                            <input type="text" id="fullAddress" name="fullAddress"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                placeholder="House/Apartment number, Street">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="district" class="block text-sm font-medium text-gray-700 mb-1">District (Optional)</label>
                                <input type="text" id="district" name="district"
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                    placeholder="e.g., Galle">
                            </div>
                            <div>
                                <label for="nearCityTown" class="block text-sm font-medium text-gray-700 mb-1">Near City/Town (Optional)</label>
                                <input type="text" id="nearCityTown" name="nearCityTown"
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                    placeholder="e.g., Baddegama">
                            </div>
                        </div>
                        <p id="gpsDisplay" class="text-sm text-green-600 font-medium hidden">
                            GPS Coordinates (Device Location): <span id="latValue"></span>, <span id="lonValue"></span> (Set)
                        </p>
                    </div>
                    
                    <input type="hidden" id="latitude" name="latitude">
                    <input type="hidden" id="longitude" name="longitude">

                    <div class="space-y-4 pt-4 border-t border-gray-200">
                        <label class="block text-base font-semibold text-gray-800 border-b pb-1">Contact Details</label>
                        <div>
                            <label for="reporterName" class="block text-sm font-medium text-gray-700 mb-1">Your Name (Required)</label>
                            <input type="text" id="reporterName" name="reporterName" required
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                placeholder="Your full name">
                        </div>

                        <div>
                            <label for="contactPhone" class="block text-sm font-medium text-gray-700 mb-1">Contact Phone Number (Required)</label>
                            <input type="tel" id="contactPhone" name="contactPhone" required
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                placeholder="e.g., 077 123 4567">
                        </div>
                    </div>

                    <div class="space-y-4 pt-4 border-t border-gray-200">
                        <label class="block text-base font-semibold text-gray-800 border-b pb-1">Resource Needs</label>
                        
                        <div>
                            <label for="peopleAffected" class="block text-sm font-medium text-gray-700 mb-1">No. of People Affected</label>
                            <input type="number" id="peopleAffected" name="peopleAffected" min="1" value="1" required
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                placeholder="Minimum 1">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="water" class="block text-sm font-medium text-gray-700 mb-1">Water Needed (Liters)</label>
                                <input type="number" id="water" name="water" min="0" value="0"
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>
                            <div>
                                <label for="food" class="block text-sm font-medium text-gray-700 mb-1">Food Packs Needed</label>
                                <input type="number" id="food" name="food" min="0" value="0"
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>
                        </div>
                        
                        <div>
                            <label for="other" class="block text-sm font-medium text-gray-700 mb-1">Other Urgent Needs (Medicine, Blankets, etc.)</label>
                            <textarea id="other" name="other" rows="3"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                placeholder="List items here"></textarea>
                        </div>
                    </div>


                    <button type="submit" id="submitButton"
                        class="w-full p-4 bg-red-600 text-white font-bold text-lg rounded-xl hover:bg-red-700 transition duration-200 shadow-lg disabled:opacity-50 mt-6">
                        Report Needs
                    </button>
                    <div class="text-xs text-gray-500 text-center mt-3">
                        Submitted by User ID: <span id="displayUserId">...</span>
                    </div>
                </form>
            </div>
        </main>

        <aside class="w-full lg:w-1/2">
            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6 border-b pb-2">Live Needs Feed (Public)</h2>

                <div class="scrollable-panel">
                    <ul id="requestsList" class="space-y-4">
                        <li class="text-gray-500 text-center py-8" id="initialLoadMessage">
                            <div class="flex justify-center mb-2">
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-red-500"></div>
                            </div>
                            Loading reports...
                        </li>
                    </ul>
                </div>
            </div>
        </aside>

    </div>
    
    <section id="offersPage" class="hidden-page max-w-7xl mx-auto p-4 md:p-8">
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6 border-b pb-2">📦 All Submitted Help Offers</h2>
            <p class="text-sm text-gray-600 mb-4">These are the offers made by helpers to meet the reported needs. These records are kept private for coordination.</p>
            <a href="#" id="backToMain" class="text-blue-600 hover:text-blue-800 font-medium mb-4 inline-block">← Back to Main Reporter</a>
            <div class="scrollable-panel">
                <ul id="offersList" class="space-y-4">
                    <li class="text-gray-500 text-center py-8" id="initialOfferLoadMessage">
                        <div class="flex justify-center mb-2">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-green-500"></div>
                        </div>
                        Loading help offers...
                    </li>
                </ul>
            </div>
        </div>
    </section>
    
    <section id="detailsPage" class="hidden-page max-w-7xl mx-auto p-4 md:p-8">
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-semibold text-gray-800">Request Details</h2>
                <a href="#" id="detailsBackToMain" class="px-4 py-2 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition duration-150">← Back to Feed</a>
            </div>
            
            <div id="requestDetailContent">
                <p class="text-center text-gray-500 py-10">Loading request details...</p>
            </div>
        </div>
    </section>
    <div id="offerHelpModal" class="modal-overlay hidden">
        <div class="modal-content">
            <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Offer Help for Request #<span id="modalRequestId"></span></h3>
            <p class="text-sm text-gray-600 mb-4">Please provide your contact information so organizers can coordinate your donation.</p>

            <div id="offerModalStatus" class="hidden p-3 mb-4 rounded-lg text-sm bg-yellow-100 text-yellow-800" role="alert"></div>

            <form id="helpOfferForm" class="space-y-4">
                <input type="hidden" id="offerTargetRequestId">
                
                <div>
                    <label for="helperName" class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                    <input type="text" id="helperName" name="helperName" required
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 transition duration-150"
                        placeholder="Your full name">
                </div>
                
                <div>
                    <label for="helperPhone" class="block text-sm font-medium text-gray-700 mb-1">Your Phone Number</label>
                    <input type="tel" id="helperPhone" name="helperPhone" required
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 transition duration-150"
                        placeholder="e.g., 071 987 6543">
                </div>
                
                <div>
                    <label for="helperAddress" class="block text-sm font-medium text-gray-700 mb-1">Your Address / Location</label>
                    <textarea id="helperAddress" name="helperAddress" rows="2" required
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 transition duration-150"
                        placeholder="Street Address or City"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" id="closeModalButton" 
                        class="px-4 py-2 bg-gray-300 text-gray-800 font-medium rounded-lg hover:bg-gray-400 transition duration-150">
                        Cancel
                    </button>
                    <button type="submit" id="offerSubmitButton"
                        class="px-6 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition duration-150 shadow-md disabled:opacity-50">
                        Submit Offer
                    </button>
                </div>
            </form>
        </div>
    </div>


    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { getAuth, signInAnonymously, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore, collection, addDoc, onSnapshot, query, serverTimestamp, setLogLevel, doc, getDoc, updateDoc } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";
        import { getAnalytics } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-analytics.js";

        // Set log level to Debug to see detailed Firebase activity in console
        setLogLevel('Debug');

        // 1. Firebase Configuration (Updated with user's specific config)
        const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
        
        // Hardcoded firebaseConfig as requested by the user
        const firebaseConfig = {
            apiKey: "AIzaSyCLkSNj-YmHcJl1DyvDGMkAgXRYfT0P7l8",
            authDomain: "flood25-e88f2.firebaseapp.com",
            projectId: "flood25-e88f2",
            storageBucket: "flood25-e88f2.firebasestorage.app",
            messagingSenderId: "642106814730",
            appId: "1:642106814730:web:e0227704d176b6b548caf3",
            measurementId: "G-WGGG06SFY6"
        };
        
        let db;
        let auth;
        let userId = 'loading...';
        let analytics; 
        
        // Helper function for UI elements (Form/Feed)
        const authStatus = document.getElementById('authStatus');
        const statusMessage = document.getElementById('statusMessage');
        const requestsList = document.getElementById('requestsList');
        const submitButton = document.getElementById('submitButton');
        const initialLoadMessage = document.getElementById('initialLoadMessage');
        const gpsDisplay = document.getElementById('gpsDisplay');

        // Helper function for UI elements (Modals)
        const offerHelpModal = document.getElementById('offerHelpModal');
        const offerModalStatus = document.getElementById('offerModalStatus');
        const closeModalButton = document.getElementById('closeModalButton');
        
        // Elements for Views
        const appView = document.getElementById('app');
        const offersPage = document.getElementById('offersPage');
        const offersList = document.getElementById('offersList');
        const initialOfferLoadMessage = document.getElementById('initialOfferLoadMessage');
        const backToMain = document.getElementById('backToMain');

        // NEW Elements for Details Page
        const detailsPage = document.getElementById('detailsPage');
        const requestDetailContent = document.getElementById('requestDetailContent');
        const detailsBackToMain = document.getElementById('detailsBackToMain');


        // Helper to update GPS display on the main form
        function updateGpsDisplay(lat, lon) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lon;
            document.getElementById('latValue').textContent = lat ? lat.toFixed(6) : 'N/A';
            document.getElementById('lonValue').textContent = lon ? lon.toFixed(6) : 'N/A';
            if (lat && lon) {
                gpsDisplay.classList.remove('hidden');
            } else {
                gpsDisplay.classList.add('hidden');
            }
        }

        function showStatus(message, type = 'info', isModal = false) {
            const targetElement = isModal ? offerModalStatus : statusMessage;

            targetElement.textContent = message;
            targetElement.classList.remove('hidden', 'bg-red-100', 'text-red-800', 'bg-green-100', 'text-green-800', 'bg-yellow-100', 'text-yellow-800', 'bg-blue-100', 'text-blue-800');
            targetElement.classList.add('block');

            if (type === 'error') {
                targetElement.classList.add('bg-red-100', 'text-red-800');
            } else if (type === 'success') {
                targetElement.classList.add('bg-green-100', 'text-green-800');
            } else { // info
                targetElement.classList.add('bg-yellow-100', 'text-yellow-800');
            }
        }

        function hideModal(modalElement) {
            modalElement.classList.add('hidden');
        }

        // 2. Initialization and Authentication
        try {
            const app = initializeApp(firebaseConfig);
            auth = getAuth(app);
            db = getFirestore(app);
            analytics = getAnalytics(app); 

            // Authentication logic
            onAuthStateChanged(auth, async (user) => {
                if (user) {
                    userId = user.uid;
                    document.getElementById('displayUserId').textContent = userId;
                    authStatus.innerHTML = '<span class="text-green-300">Authenticated.</span>';
                    submitButton.disabled = false;
                    handleRouting(); // Start routing/listening only after auth
                } else {
                    authStatus.textContent = 'Authenticating...';
                    await signInAnonymously(auth);
                }
            });

        } catch (error) {
            console.error("Firebase Initialization Error:", error);
            authStatus.innerHTML = `<span class="text-red-300">Error during authentication.</span>`;
            showStatus(`Failed to initialize Firebase: ${error.message}. Please check the console for details.`, 'error');
            submitButton.disabled = true;
        }

        // --- ROUTING LOGIC ---
        function handleRouting() {
            const hash = window.location.hash;
            appView.classList.add('hidden');
            offersPage.classList.remove('flex');
            offersPage.classList.add('hidden-page');
            detailsPage.classList.remove('flex');
            detailsPage.classList.add('hidden-page');

            if (hash.startsWith('#details')) {
                const urlParams = new URLSearchParams(hash.split('?')[1]);
                const requestId = urlParams.get('id');
                if (requestId) {
                    detailsPage.classList.remove('hidden-page');
                    detailsPage.classList.add('flex');
                    fetchRequestDetails(requestId);
                } else {
                    window.location.hash = ''; // Redirect to main if ID is missing
                }
            } else if (hash === '#offers') {
                offersPage.classList.remove('hidden-page');
                offersPage.classList.add('flex');
                listenForOffers();
            } else {
                appView.classList.remove('hidden');
                listenForRequests();
            }
        }

        // Listen for hash changes to switch pages
        window.onhashchange = handleRouting;
        
        // Back buttons
        backToMain.addEventListener('click', (e) => {
            e.preventDefault();
            window.location.hash = ''; // Navigate back to the main page
        });
        detailsBackToMain.addEventListener('click', (e) => {
            e.preventDefault();
            window.location.hash = ''; // Navigate back to the main page
        });
        // --- END ROUTING LOGIC ---


        // 3. Firestore Data Listener (Read - NEEDS)
        function listenForRequests() {
            if (!db) return;
            const collectionPath = `artifacts/${appId}/public/data/crisis_needs`;
            const requestsRef = collection(db, collectionPath);
            const requestsQuery = query(requestsRef);

            initialLoadMessage.innerHTML = '<div class="flex justify-center mb-2"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-red-500"></div></div>Loading reports...';

            onSnapshot(requestsQuery, (snapshot) => {
                const requests = [];
                snapshot.forEach(doc => {
                    requests.push({ id: doc.id, ...doc.data() });
                });

                requests.sort((a, b) => (b.timestamp?.seconds || 0) - (a.timestamp?.seconds || 0));
                renderRequests(requests);
            }, (error) => {
                console.error("Error fetching documents: ", error);
                showStatus('Error loading live needs feed.', 'error');
                initialLoadMessage.textContent = 'Failed to load requests.';
            });
        }
        
        // 3b. Firestore Data Listener (Read - OFFERS)
        function listenForOffers() {
            if (!db) return;
            const collectionPath = `artifacts/${appId}/public/data/crisis_offers`;
            const offersRef = collection(db, collectionPath);
            const offersQuery = query(offersRef);

            initialOfferLoadMessage.innerHTML = '<div class="flex justify-center mb-2"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-green-500"></div></div>Loading help offers...';

            onSnapshot(offersQuery, (snapshot) => {
                const offers = [];
                snapshot.forEach(doc => {
                    offers.push({ id: doc.id, ...doc.data() });
                });

                offers.sort((a, b) => (b.timestamp?.seconds || 0) - (a.timestamp?.seconds || 0));
                renderOffers(offers);
            }, (error) => {
                console.error("Error fetching offer documents: ", error);
                initialOfferLoadMessage.textContent = 'Failed to load help offers.';
            });
        }

        // 3c. Fetch Single Request Details - NEW
        async function fetchRequestDetails(requestId) {
            requestDetailContent.innerHTML = '<p class="text-center text-gray-500 py-10"><div class="flex justify-center mb-2"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-red-500"></div></div>Loading request details...</p>';
            
            if (!db) return;
            
            const collectionPath = `artifacts/${appId}/public/data/crisis_needs`;
            const docRef = doc(db, collectionPath, requestId);

            try {
                const docSnap = await getDoc(docRef);
                if (docSnap.exists()) {
                    renderRequestDetails({ id: docSnap.id, ...docSnap.data() });
                } else {
                    requestDetailContent.innerHTML = '<p class="text-center text-red-500 py-10 font-medium">Error: Request not found.</p>';
                }
            } catch (error) {
                console.error("Error fetching request details: ", error);
                requestDetailContent.innerHTML = `<p class="text-center text-red-500 py-10 font-medium">Error loading details: ${error.message}</p>`;
            }
        }


        function renderRequests(requests) {
            requestsList.innerHTML = ''; 

            if (requests.length === 0) {
                requestsList.innerHTML = '<li class="text-gray-500 text-center py-8">No active needs reported yet.</li>';
                return;
            }

            requests.forEach(request => {
                const isCompleted = request.status === 'completed';
                const date = request.timestamp ? new Date(request.timestamp.toDate()).toLocaleString() : 'N/A';
                
                let itemsList = [];
                if (request.peopleAffected > 0) {
                    itemsList.push(`<span class="inline-block bg-yellow-200 text-yellow-800 text-xs font-semibold px-2 py-0.5 rounded-full mr-2 mb-1">People Affected: ${request.peopleAffected}</span>`);
                }
                
                const resourceNeeds = Object.entries(request.items)
                    .filter(([key, value]) => key !== 'other' && parseInt(value) > 0)
                    .map(([key, value]) => `<span class="inline-block bg-blue-200 text-blue-800 text-xs font-semibold px-2 py-0.5 rounded-full mr-2 mb-1 capitalize">${key}: ${value}</span>`);
                itemsList.push(...resourceNeeds);

                if (request.items.other && request.items.other.trim().length > 0) {
                    const otherContent = request.items.other.length > 50 
                        ? request.items.other.substring(0, 50) + '...' 
                        : request.items.other;
                    itemsList.push(`<span class="inline-block bg-red-200 text-red-800 text-xs font-semibold px-2 py-0.5 rounded-full mr-2 mb-1" title="${request.items.other}">Other: ${otherContent}</span>`);
                }
                
                const itemsHtml = itemsList.join('');

                // Display location information, prioritizing specific location/landmark
                let locationDetails = request.address;
                if (request.nearCityTown && request.nearCityTown.trim()) {
                    locationDetails += `, ${request.nearCityTown}`;
                }
                if (request.district && request.district.trim()) {
                    locationDetails += `, ${request.district}`;
                }


                let locationLink = `<p class="text-sm font-bold text-gray-800 mb-2">${locationDetails}</p>`;
                if (request.latitude && request.longitude) {
                    const gpsCoords = `${request.latitude},${request.longitude}`;
                    // Corrected Maps URL format for better compatibility
                    const mapsUrl = `https://maps.google.com/maps?q=${gpsCoords}`;
                    locationLink = `
                        <a href="${mapsUrl}" target="_blank" class="text-sm font-bold text-blue-600 hover:text-blue-800 hover:underline transition duration-150 flex items-center mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 mr-1">
                                <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 0 1 1.414 0l7 7A1 1 0 0 1 17 11h-1v6a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-4a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-6H3a1 1 0 0 1-.707-1.707l7-7Z" clip-rule="evenodd" />
                            </svg>
                            ${locationDetails} (Get Directions)
                        </a>`;
                }
                
                const shareText = `*Crisis Needs Report*\n\nLocation: ${locationDetails}\nNeeds: ${itemsList.map(h => h.replace(/<[^>]*>?/gm, '')).join(', ')}\nContact: ${request.contactPhone || 'N/A'}\n\n[Open Map] ${request.latitude && request.longitude ? `https://maps.google.com/maps?q=${request.latitude},${request.longitude}` : 'No GPS available'}`;
                const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(shareText)}`;

                let buttonActions = '';
                if (isCompleted) {
                    buttonActions = `
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-sm font-bold rounded-lg shadow-sm flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 mr-1">
                                <path fill-rule="evenodd" d="M16.704 4.34a1 1 0 0 1 1.4 1.4L8.434 16.035a1 1 0 0 1-1.4 0l-4.2-4.2a1 1 0 0 1 1.4-1.4L7.534 13.935l9.17-9.595Z" clip-rule="evenodd" />
                            </svg>
                            Needs Met
                        </span>`;
                } else {
                    buttonActions = `
                        <button data-request-id="${request.id}" data-address="${request.address}"
                            class="offer-help-btn px-3 py-1 bg-green-500 text-white text-sm font-medium rounded-lg hover:bg-green-600 transition duration-150 shadow-sm">
                            Offer Help
                        </button>
                        <a href="${whatsappUrl}" target="_blank"
                            class="px-3 py-1 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition duration-150 shadow-sm flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 mr-1">
                                <path d="M10 2a8 8 0 0 0-7.9 8.8 8.4 8.4 0 0 0 1.2 3.6l-.7 2.7 2.8-.7a8.4 8.4 0 0 0 3.6 1.2A8 8 0 0 0 10 18a8 8 0 0 0 8-8 8 8 0 0 0-8-8zm4.8 11.2a1.2 1.2 0 0 1-1.2 1.2c-.4 0-.8-.2-1-.4a5 5 0 0 1-4.7-4.7 1.2 1.2 0 0 1 1.2-1.2h.5a1.2 1.2 0 0 1 1.2 1.2c0 .2 0 .4-.1.6a.6.6 0 0 0-.2.4 1 1 0 0 0 1 1c.2 0 .4 0 .6-.1a1.2 1.2 0 0 1 1.2 1.2v.5z"/>
                            </svg>
                            Share (WhatsApp)
                        </a>`;
                }


                const listItem = document.createElement('li');
                listItem.className = `p-4 rounded-xl shadow-md transition duration-200 cursor-pointer ${isCompleted ? 'bg-green-50 border border-green-300' : 'bg-gray-50 border border-gray-100 hover:shadow-lg'}`;
                listItem.setAttribute('data-request-id', request.id); // Add ID for click handler
                listItem.innerHTML = `
                    ${locationLink}
                    <div class="mb-2">${itemsHtml}</div>
                    <p class="text-xs text-gray-500 italic">
                        Reporter Name: ${request.reporterName || 'N/A'} | Contact: ${request.contactPhone || 'N/A'}
                    </p>
                    <p class="text-xs text-gray-500 mt-1 mb-3">
                        Reported: ${date} | Reporter ID: ${request.submittedBy.substring(0, 8)}...
                    </p>
                    
                    <div class="flex flex-wrap gap-2">
                        ${buttonActions}
                    </div>
                `;
                requestsList.appendChild(listItem);
            });
            
            // Attach event listeners to open the Details Page
            requestsList.querySelectorAll('li[data-request-id]').forEach(item => {
                item.addEventListener('click', function(e) {
                    // Prevent navigation if an offer/share button was clicked
                    if (e.target.closest('.offer-help-btn') || e.target.closest('a')) {
                        return;
                    }
                    const requestId = this.getAttribute('data-request-id');
                    window.location.hash = `#details?id=${requestId}`;
                });
            });

            // Attach event listeners to the "Offer Help" buttons (modals)
            document.querySelectorAll('.offer-help-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const requestId = this.getAttribute('data-request-id');
                    const address = this.getAttribute('data-address');
                    
                    document.getElementById('modalRequestId').textContent = `${requestId.substring(0, 8)}... (${address})`;
                    document.getElementById('offerTargetRequestId').value = requestId;
                    
                    // Show modal
                    offerHelpModal.classList.remove('hidden');
                    offerModalStatus.classList.add('hidden');
                });
            });
        }
        
        // Render Offers List
        function renderOffers(offers) {
            offersList.innerHTML = '';

            if (offers.length === 0) {
                offersList.innerHTML = '<li class="text-gray-500 text-center py-8">No help offers have been recorded yet.</li>';
                return;
            }

            offers.forEach(offer => {
                const date = offer.timestamp ? new Date(offer.timestamp.toDate()).toLocaleString() : 'N/A';
                
                const listItem = document.createElement('li');
                listItem.className = `p-4 rounded-xl shadow-md bg-green-50 border border-green-200`;
                listItem.innerHTML = `
                    <p class="text-base font-bold text-gray-800">Offer by: ${offer.helperName || 'N/A'}</p>
                    <p class="text-sm text-gray-700 mt-1">Target Need ID: <span class="font-mono bg-gray-200 px-1 rounded">${offer.targetRequestId.substring(0, 8)}...</span></p>
                    <div class="mt-3 space-y-1">
                        <p class="text-sm text-green-700">📞 Contact: ${offer.helperPhone || 'N/A'}</p>
                        <p class="text-sm text-green-700">📍 Location: ${offer.helperAddress || 'N/A'}</p>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        Offered: ${date} | Helper ID: ${offer.offeredBy.substring(0, 8)}...
                    </p>
                `;
                offersList.appendChild(listItem);
            });
        }

        // NEW: Render Request Details
        function renderRequestDetails(request) {
            const isCompleted = request.status === 'completed';
            const dateReported = request.timestamp ? new Date(request.timestamp.toDate()).toLocaleString() : 'N/A';
            const dateCompleted = isCompleted && request.completedAt ? new Date(request.completedAt.toDate()).toLocaleString() : 'N/A';

            // Format Location
            let fullLocation = request.address;
            if (request.fullAddress) fullLocation += `, ${request.fullAddress}`;
            if (request.nearCityTown) fullLocation += `, ${request.nearCityTown}`;
            if (request.district) fullLocation += `, ${request.district}`;
            
            let mapsLink = '';
            if (request.latitude && request.longitude) {
                const gpsCoords = `${request.latitude},${request.longitude}`;
                const mapsUrl = `https://maps.google.com/maps?q=${gpsCoords}`;
                mapsLink = `
                    <a href="${mapsUrl}" target="_blank" class="text-sm font-bold text-blue-600 hover:text-blue-800 hover:underline transition duration-150 flex items-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 mr-2">
                            <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 0 1 1.414 0l7 7A1 1 0 0 1 17 11h-1v6a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-4a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-6H3a1 1 0 0 1-.707-1.707l7-7Z" clip-rule="evenodd" />
                        </svg>
                        View Location on Map (${request.latitude.toFixed(6)}, ${request.longitude.toFixed(6)})
                    </a>
                `;
            }

            // Format Needs
            let needsHtml = '';
            const needs = {
                'People Affected': request.peopleAffected,
                'Water Needed (Liters)': request.items.water || 0,
                'Food Packs Needed': request.items.food || 0
            };

            for (const [key, value] of Object.entries(needs)) {
                needsHtml += `
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600 font-medium">${key}</span>
                        <span class="font-bold ${value > 0 ? 'text-red-600' : 'text-gray-400'}">${value}</span>
                    </div>
                `;
            }
            if (request.items.other && request.items.other.trim()) {
                needsHtml += `
                    <div class="pt-4">
                        <span class="text-gray-800 font-semibold block mb-1">Other Urgent Needs:</span>
                        <p class="text-sm bg-red-50 p-3 rounded-lg border border-red-200 italic text-gray-700">${request.items.other}</p>
                    </div>
                `;
            }

            // Status Badge
            const statusBadge = isCompleted 
                ? `<span class="inline-block px-3 py-1 bg-green-500 text-white font-bold rounded-full">Needs Met</span>`
                : `<span class="inline-block px-3 py-1 bg-red-500 text-white font-bold rounded-full">Needs Pending</span>`;
            
            // Generate Offer Help Button
            const offerHelpButton = isCompleted ? '' : `
                <button data-request-id="${request.id}" data-address="${request.address}"
                    class="offer-help-btn w-full px-6 py-3 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition duration-150 shadow-lg mt-6">
                    Offer Help for this Request
                </button>
            `;

            requestDetailContent.innerHTML = `
                <div class="mb-6 pb-4 border-b border-gray-200 flex justify-between items-start">
                    <div>
                        <h3 class="text-3xl font-extrabold text-gray-900">${request.address}</h3>
                        <p class="text-sm text-gray-500 mt-1">Report ID: <span class="font-mono">${request.id}</span></p>
                    </div>
                    <div class="flex flex-col items-end space-y-2">
                        ${statusBadge}
                        ${isCompleted ? `<p class="text-xs text-green-700 font-semibold">Closed on: ${dateCompleted}</p>` : ''}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h4 class="text-xl font-semibold text-gray-800 mb-3 border-b pb-1">📍 Location & Contact</h4>
                        <div class="space-y-3">
                            <p class="text-sm"><span class="font-bold text-gray-700">Full Address:</span> ${fullLocation}</p>
                            ${mapsLink}
                        </div>
                        
                        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <h5 class="font-bold text-blue-800 mb-1">Reporter Information:</h5>
                            <p class="text-sm"><span class="font-semibold">Name:</span> ${request.reporterName || 'N/A'}</p>
                            <p class="text-sm"><span class="font-semibold">Phone:</span> ${request.contactPhone || 'N/A'}</p>
                            <p class="text-xs text-gray-500 mt-2">Reported on: ${dateReported}</p>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xl font-semibold text-gray-800 mb-3 border-b pb-1">🧺 Resource Needs</h4>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            ${needsHtml}
                        </div>
                        ${offerHelpButton}
                    </div>
                </div>
            `;
             // Re-attach listener for the Offer Help button on the details page
            document.querySelector('#requestDetailContent .offer-help-btn')?.addEventListener('click', function() {
                const requestId = this.getAttribute('data-request-id');
                const address = request.address;
                
                document.getElementById('modalRequestId').textContent = `${requestId.substring(0, 8)}... (${address})`;
                document.getElementById('offerTargetRequestId').value = requestId;
                
                // Show modal
                offerHelpModal.classList.remove('hidden');
                offerModalStatus.classList.add('hidden');
            });
        }


        async function markRequestCompleted(requestId, buttonElement) {
            if (!db || !auth.currentUser) {
                showStatus('Authentication failed. Cannot close request.', 'error');
                if (buttonElement) {
                    buttonElement.disabled = false;
                    buttonElement.textContent = 'Mark as Completed';
                }
                return;
            }

            const collectionPath = `artifacts/${appId}/public/data/crisis_needs`;
            const docRef = doc(db, collectionPath, requestId);

            try {
                await updateDoc(docRef, {
                    status: 'completed',
                    completedAt: serverTimestamp(),
                    completedBy: userId
                });
                showStatus(`Request ${requestId.substring(0, 8)}... successfully marked as completed.`, 'success');
            } catch (error) {
                console.error("Error updating document status: ", error);
                showStatus(`Failed to close request: ${error.message}. Insufficient permissions?`, 'error');
            } finally {
                if (buttonElement) {
                    buttonElement.disabled = false;
                    buttonElement.textContent = 'Mark as Completed';
                }
            }
        }


        // 4. GPS Location Logic
        document.getElementById('locateButton').addEventListener('click', () => {
            const locateButton = document.getElementById('locateButton');
            
            locateButton.textContent = 'Locating...';
            locateButton.disabled = true;
            updateGpsDisplay(null, null); // Clear previous GPS

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const lat = position.coords.latitude;
                        const lon = position.coords.longitude;
                        updateGpsDisplay(lat, lon);
                        showStatus('Location successfully retrieved via DEVICE GPS (high accuracy).', 'success');
                        locateButton.textContent = 'Located!';
                        locateButton.disabled = false;
                    },
                    (error) => {
                        console.error("Geolocation Error: ", error);
                        showStatus('Could not retrieve device location. Enter address manually.', 'error');
                        locateButton.textContent = 'Locate Me';
                        locateButton.disabled = false;
                    },
                    { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
                );
            } else {
                showStatus('Geolocation is not supported by this browser.', 'error');
                locateButton.textContent = 'Locate Me';
                locateButton.disabled = false;
            }
        });
        
        // Close modal button
        closeModalButton.addEventListener('click', () => hideModal(offerHelpModal));


        // 5. Form Submission (Write - Needs Report)
        document.getElementById('donationRequestForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            submitButton.disabled = true;
            submitButton.textContent = 'Submitting...';

            if (!auth || !auth.currentUser) {
                showStatus('Authentication not complete. Please wait a moment.', 'error');
                submitButton.disabled = false;
                submitButton.textContent = 'Report Needs';
                return;
            }

            const form = e.target;
            const specificLocation = form.specificLocation.value.trim();
            const reporterName = form.reporterName.value.trim(); 
            const contactPhone = form.contactPhone.value.trim(); 
            const peopleAffected = parseInt(form.peopleAffected.value) || 1;
            const latitude = parseFloat(form.latitude.value) || null;
            const longitude = parseFloat(form.longitude.value) || null;
            const otherNeeds = form.other.value.trim();

            // New optional fields
            const fullAddress = form.fullAddress.value.trim();
            const district = form.district.value.trim();
            const nearCityTown = form.nearCityTown.value.trim();


            if (!specificLocation) {
                showStatus('Specific Location / Landmark is required to submit a report.', 'error');
                submitButton.disabled = false;
                submitButton.textContent = 'Report Needs';
                return;
            }

            const requestData = {
                address: specificLocation, // Primary location name/landmark
                fullAddress: fullAddress, // Optional street address
                district: district,       // Optional district
                nearCityTown: nearCityTown, // Optional city/town
                reporterName: reporterName, 
                contactPhone: contactPhone, 
                peopleAffected: peopleAffected,
                latitude: latitude,
                longitude: longitude,
                items: {
                    water: parseInt(form.water.value) || 0,
                    food: parseInt(form.food.value) || 0,
                    other: otherNeeds,
                },
                submittedBy: userId,
                timestamp: serverTimestamp(), 
                status: 'pending'
            };

            const collectionPath = `artifacts/${appId}/public/data/crisis_needs`;

            try {
                await addDoc(collection(db, collectionPath), requestData);

                showStatus('Crisis need successfully reported! It should appear in the feed shortly.', 'success');
                
                // Clear the form fields and GPS display
                form.specificLocation.value = '';
                form.fullAddress.value = '';
                form.district.value = '';
                form.nearCityTown.value = '';
                form.reporterName.value = ''; 
                form.contactPhone.value = ''; 
                form.peopleAffected.value = '1';
                form.water.value = '0';
                form.food.value = '0';
                form.other.value = '';
                updateGpsDisplay(null, null);

                document.getElementById('locateButton').textContent = 'Locate Me';

            } catch (error) {
                console.error("Error adding document: ", error);
                showStatus(`Failed to submit report: Missing or insufficient permissions..`, 'error');
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = 'Report Needs';
            }
        });

        // 6. Help Offer Submission (Write - Offer Help)
        helpOfferForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const offerSubmitButton = document.getElementById('offerSubmitButton');
            offerSubmitButton.disabled = true;
            offerSubmitButton.textContent = 'Submitting...';
            
            if (!auth || !auth.currentUser) {
                showStatus('Authentication not complete. Please wait a moment.', 'error', true);
                offerSubmitButton.disabled = false;
                offerSubmitButton.textContent = 'Submit Offer';
                return;
            }

            const form = e.target;
            const targetRequestId = form.offerTargetRequestId.value;
            const helperName = form.helperName.value.trim();
            const helperPhone = form.helperPhone.value.trim();
            const helperAddress = form.helperAddress.value.trim();

            const offerData = {
                targetRequestId: targetRequestId,
                helperName: helperName,
                helperPhone: helperPhone,
                helperAddress: helperAddress,
                offeredBy: userId,
                timestamp: serverTimestamp(),
                status: 'new'
            };
            
            const offersCollectionPath = `artifacts/${appId}/public/data/crisis_offers`; 
            const needsCollectionPath = `artifacts/${appId}/public/data/crisis_needs`; 

            try {
                // 6a. Add the help offer document
                const newOfferDocRef = await addDoc(collection(db, offersCollectionPath), offerData);

                // 6b. Automatically mark the crisis need as completed
                const needDocRef = doc(db, needsCollectionPath, targetRequestId);
                await updateDoc(needDocRef, {
                    status: 'completed',
                    completedAt: serverTimestamp(),
                    completedBy: userId,
                    completionOfferId: newOfferDocRef.id // Link the completed need to the offer
                });

                showStatus('Your offer to help has been successfully submitted! The request is now marked as met.', 'success', true);
                
                setTimeout(() => {
                    hideModal(offerHelpModal);
                }, 2000); 

            } catch (error) {
                console.error("Error submitting offer or closing request: ", error);
                showStatus(`Failed to submit offer: ${error.message}. (Check Firestore permissions)`, 'error', true);
            } finally {
                offerSubmitButton.disabled = false;
                offerSubmitButton.textContent = 'Submit Offer';
            }
        });

    </script>

</body>
</html>