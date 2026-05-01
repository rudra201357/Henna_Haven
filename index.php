<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="icon" type="image/png" href="images/image.png">
    <title>Henna Haven - Exquisite Mehndi Art</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@400;500;600&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fef3f4;
            color: #4a4a4a;
        }
        .playfair-font {
            font-family: 'Playfair Display', serif;
        }
        .btn-primary {
            background-color: #8c5d6c;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 9999px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-primary:hover {
            background-color: #6a4552;
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
        }
        .section-title {
            position: relative;
            display: inline-block;
            font-size: 2.5rem;
            margin-bottom: 2rem;
        }
        .section-title::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -10px;
            width: 50px;
            height: 3px;
            background-color: #d19a9a;
            transform: translateX(-50%);
        }
        .gallery-item.hidden {
            display: none;
        }
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            position: relative;
        }
    </style>
</head>
<body class="antialiased">

    <!-- Header & Navigation -->
    <header class="bg-white bg-opacity-80 backdrop-filter backdrop-blur-lg sticky top-0 z-50 shadow-md">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-3xl playfair-font font-bold text-pink-800">Henna Haven</a>
            <div class="hidden md:flex space-x-8 text-gray-700 font-medium">
                <a href="#home" class="hover:text-pink-600 transition-colors">Home</a>
                <a href="#gallery" class="hover:text-pink-600 transition-colors">Gallery</a>
                <a href="#services" class="hover:text-pink-600 transition-colors">Services</a>
                <a href="#contact" class="hover:text-pink-600 transition-colors">Contact</a>
            </div>
            <button id="mobile-menu-button" class="md:hidden text-gray-700 focus:outline-none">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </button>
        </nav>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg p-4 text-center">
            <a href="#home" class="block py-2 text-gray-700 hover:text-pink-600 transition-colors">Home</a>
            <a href="#gallery" class="block py-2 text-gray-700 hover:text-pink-600 transition-colors">Gallery</a>
            <a href="#services" class="block py-2 text-gray-700 hover:text-pink-600 transition-colors">Services</a>
            <a href="#contact" class="block py-2 text-gray-700 hover:text-pink-600 transition-colors">Contact</a>
        </div>
    </header>

    <!-- Main Content Sections -->
    <main>
        <!-- Hero Section -->
        <section id="home" class="relative h-screen flex items-center justify-center text-center overflow-hidden">
            <img src="https://placehold.co/1920x1080/b68994/ffffff?text=Exquisite+Mehndi+Art" alt="Mehndi hands" class="absolute inset-0 w-full h-full object-cover opacity-80">
            <div class="relative z-10 p-8 bg-white bg-opacity-70 rounded-3xl shadow-2xl max-w-2xl mx-auto m-4">
                <h1 class="text-5xl md:text-6xl playfair-font font-bold text-gray-800 leading-tight">Your story, beautifully etched in Henna.</h1>
                <p class="mt-4 text-lg md:text-xl text-gray-600">Experience the timeless beauty of traditional and modern mehndi designs for all occasions.</p>
                <a href="#contact" class="mt-8 inline-block btn-primary">Book an Appointment</a>
            </div>
        </section>
        
        <!-- Gallery Section -->
        <section id="gallery" class="py-20 bg-pink-50">
            <div class="container mx-auto px-6 text-center">
                <h2 class="section-title playfair-font text-pink-800">Our Gallery</h2>
                <p class="mt-4 mb-8 text-gray-600 max-w-3xl mx-auto">Explore our portfolio of intricate and beautiful designs.</p>
                
                <!-- Category Filter Buttons -->
                <div class="flex justify-center flex-wrap gap-4 mb-12">
                    <button class="filter-btn bg-white text-pink-700 px-6 py-2 rounded-full font-medium shadow-md transition-colors duration-200 hover:bg-pink-100" data-filter="all">All</button>
                    <button class="filter-btn bg-white text-pink-700 px-6 py-2 rounded-full font-medium shadow-md transition-colors duration-200 hover:bg-pink-100" data-filter="Bridal">Bridal</button>
                    <button class="filter-btn bg-white text-pink-700 px-6 py-2 rounded-full font-medium shadow-md transition-colors duration-200 hover:bg-pink-100" data-filter="Traditional">Traditional</button>
                    <button class="filter-btn bg-white text-pink-700 px-6 py-2 rounded-full font-medium shadow-md transition-colors duration-200 hover:bg-pink-100" data-filter="Modern">Modern</button>
                    <button class="filter-btn bg-white text-pink-700 px-6 py-2 rounded-full font-medium shadow-md transition-colors duration-200 hover:bg-pink-100" data-filter="Party">Party</button>
                </div>
                
                <!-- Gallery Items -->
                <div id="gallery-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                    <!-- Static images to replace dynamic ones -->
                    <div class="gallery-item group relative overflow-hidden rounded-xl shadow-lg transform transition-transform duration-300 hover:scale-105" data-category="Bridal">
                        <img src="images/2.jpg" alt="Bridal Mehndi" class="w-full h-auto object-cover transition-opacity duration-300 group-hover:opacity-75">
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="text-white text-xl font-bold playfair-font">Bridal</span>
                        </div>
                    </div>
                    <div class="gallery-item group relative overflow-hidden rounded-xl shadow-lg transform transition-transform duration-300 hover:scale-105" data-category="Traditional">
                        <img src="images/WhatsApp Image 2025-09-05 at 15.03.43_1efc1318.jpg" alt="Traditional Mehndi" class="w-full h-auto object-cover transition-opacity duration-300 group-hover:opacity-75">
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="text-white text-xl font-bold playfair-font">Traditional</span>
                        </div>
                    </div>
                    <div class="gallery-item group relative overflow-hidden rounded-xl shadow-lg transform transition-transform duration-300 hover:scale-105" data-category="Modern">
                        <img src="images/WhatsApp Image 2025-09-05 at 15.03.04_4759f5d9.jpg" alt="Modern Mehndi" class="w-full h-auto object-cover transition-opacity duration-300 group-hover:opacity-75">
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="text-white text-xl font-bold playfair-font">Modern</span>
                        </div>
                    </div>
                    <div class="gallery-item group relative overflow-hidden rounded-xl shadow-lg transform transition-transform duration-300 hover:scale-105" data-category="Party">
                        <img src="images/1.jpg" alt="Party Mehndi" class="w-full h-auto object-cover transition-opacity duration-300 group-hover:opacity-75">
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="text-white text-xl font-bold playfair-font">Party</span>
                        </div>
                    </div>
                    <div class="gallery-item group relative overflow-hidden rounded-xl shadow-lg transform transition-transform duration-300 hover:scale-105" data-category="Bridal">
                        <img src="images/55.jpg" alt="Bridal Mehndi" class="w-full h-auto object-cover transition-opacity duration-300 group-hover:opacity-75">
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="text-white text-xl font-bold playfair-font">Bridal</span>
                        </div>
                    </div>
                    <div class="gallery-item group relative overflow-hidden rounded-xl shadow-lg transform transition-transform duration-300 hover:scale-105" data-category="Traditional">
                        <img src="images/3.jpg" alt="Traditional Mehndi" class="w-full h-auto object-cover transition-opacity duration-300 group-hover:opacity-75">
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="text-white text-xl font-bold playfair-font">Traditional</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services & Pricing Section -->
        <section id="services" class="py-20 bg-white">
            <div class="container mx-auto px-6 text-center">
                <h2 class="section-title playfair-font text-pink-800">Services & Pricing</h2>
                <p class="mt-4 mb-12 text-gray-600 max-w-3xl mx-auto">We offer a range of services tailored to your needs, whether it's for a wedding, party, or personal celebration.</p>
                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Service Card 1 -->
                    <div class="bg-pink-50 rounded-2xl p-8 shadow-lg transition-transform duration-300 hover:scale-105">
                        <h3 class="text-2xl font-bold playfair-font text-pink-700">Bridal Mehndi</h3>
                        <p class="mt-4 text-gray-600">Full hand and feet designs, personalized for your special day. Starting from...</p>
                        <p class="text-3xl font-bold text-pink-800 mt-4">₹1500</p>
                        <a href="#contact" class="mt-6 inline-block btn-primary">Book Now</a>
                    </div>
                    <!-- Service Card 2 -->
                    <div class="bg-pink-50 rounded-2xl p-8 shadow-lg transition-transform duration-300 hover:scale-105">
                        <h3 class="text-2xl font-bold playfair-font text-pink-700">Party & Festival</h3>
                        <p class="mt-4 text-gray-600">Intricate designs for parties, festivals, and other events. Starting from...</p>
                        <p class="text-3xl font-bold text-pink-800 mt-4">₹400</p>
                        <a href="#contact" class="mt-6 inline-block btn-primary">Book Now</a>
                    </div>
                    <!-- Service Card 3 -->
                    <div class="bg-pink-50 rounded-2xl p-8 shadow-lg transition-transform duration-300 hover:scale-105">
                        <h3 class="text-2xl font-bold playfair-font text-pink-700">Group Bookings</h3>
                        <p class="mt-4 text-gray-600">Special rates for events like sangeet, corporate parties, and bachelorette parties.</p>
                        <p class="text-3xl font-bold text-pink-800 mt-4">Custom Quote</p>
                        <a href="#contact" class="mt-6 inline-block btn-primary">Contact for Quote</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
      
  
    <section id="contact" class="py-20 bg-pink-100">
        <div class="container mx-auto px-6 text-center">
            <h2 class="section-title playfair-font text-pink-800">Book Your Appointment</h2>
            <p class="mt-4 mb-12 text-gray-600 max-w-2xl mx-auto">Ready to get your beautiful mehndi design? Fill out the form below and we'll get back to you shortly!</p>
            <div class="max-w-xl mx-auto bg-white rounded-3xl p-8 shadow-xl">
                <form id="booking-form"   action="details.php" method="POST" class="space-y-6">
                    <div>
                        <input type="text" id="name" name="name" placeholder="Your Name" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-400">
                    </div>
                    <div>
                        <input type="email" id="email" name="email" placeholder="Your Email" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-400">
                    </div>
                    <div>
                        <input type="tel" id="phone" name="phone" placeholder="Your Phone Number"  required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-400">
                    </div>
                      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="booking-date" class="block text-gray-700 text-left text-sm font-medium mb-1">Date</label>
                                <input type="date" id="booking-date" name="booking-date" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-400">
                            </div>
                            <div>
  <label for="booking-for" class="block text-gray-700 text-left text-sm font-medium mb-1">
    Booking For
  </label>

  <select id="booking-for" name="booking-for" required
    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-400">

    <option value="">Select Type</option>
    <option value="Bridal">Bridal</option>
    <option value="Party & Festival">Party & Festival</option>
    <option value="Group Bookings">Group Bookings</option>

  </select>
</div>
                            <div>
                                <label for="booking-time" class="block text-gray-700 text-left text-sm font-medium mb-1">Time</label>
                                <input type="time" id="booking-time" name="booking-time" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-400">
                            </div>
                        </div>
                        <div>
                            <label for="booking-location" class="block text-gray-700 text-left text-sm font-medium mb-1">Location</label>
                            <input type="text" id="booking-location" name="location" placeholder="e.g., Your Home, Venue Name" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-400">
                        </div>
                    <!-- New Photo Upload Section -->
                    <div class="mt-6">
                        <label for="photo-upload" class="block text-gray-700 font-medium text-left mb-2">Upload a Photo (max 10MB)</label>
                        <input type="file" id="photo-upload" accept="image/*" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-400">
                        <div id="photo-preview-container" class="mt-4 hidden text-center">
                            <img id="photo-preview" src="#" alt="Photo Preview" class="w-full max-h-64 object-contain rounded-xl border border-dashed border-gray-300 p-2">
                        </div>
                        <div id="upload-message" class="mt-2 text-sm text-red-500 text-left"></div>
                    </div>
                    
                    <div>
                        <textarea id="message" name="message" rows="4" placeholder="Tell us about your event and preferred design style..." required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-400"></textarea>
                    </div>
                    <button type="submit" class="w-full btn-primary">Submit Booking Request</button>
                </form>
                <div id="form-message" class="mt-4 text-center hidden"></div>
            </div>
        </div>
    </section>

        
    </main>

    <!-- Footer -->
    <footer class="bg-pink-900 text-white py-10">
        <div class="container mx-auto px-6 text-center">
            <p class="text-sm">&copy; 2024 Henna Haven. All Rights Reserved. Created with ❤️ ~Rudradeb</p>
            <div class="mt-4 space-x-4">
                <a href="https://www.facebook.com/rudradeb.pal.14" class="hover:text-pink-300 transition-colors">Facebook</a>
                <a href="https://www.instagram.com/its_rudra_004" class="hover:text-pink-300 transition-colors">Instagram</a>
               
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const navLinks = document.querySelectorAll('#mobile-menu a');
            const form = document.getElementById('booking-form');
            const bookingDateInput = document.getElementById('booking-date');
            const bookingTimeInput = document.getElementById('booking-time');
            const formMessage = document.getElementById('form-message');
            const filterBtns = document.querySelectorAll('.filter-btn');
            const galleryGrid = document.getElementById('gallery-grid');
            const loadingMessage = document.getElementById('loading-message');

            if (loadingMessage) {
                loadingMessage.style.display = 'none';
            }

            // Toggle mobile menu
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });

            // Close mobile menu when a link is clicked
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                });
            });

            // Smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const targetId = this.getAttribute('href');
                    e.preventDefault();
                    document.querySelector(targetId).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });

            // Gallery filtering logic
            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const filter = btn.dataset.filter;
                    document.querySelectorAll('.gallery-item').forEach(item => {
                        if (filter === 'all' || item.dataset.category === filter) {
                            item.classList.remove('hidden');
                        } else {
                            item.classList.add('hidden');
                        }
                    });
                });
            });
            
            // Booking form validation and submission
        //     form.addEventListener('submit', function(e) {
        //         e.preventDefault();
        //         formMessage.classList.add('hidden');
                
        //         const bookingDate = bookingDateInput.value;
        //         const bookingTime = bookingTimeInput.value;
        //         const bookingDateTime = new Date(`${bookingDate}T${bookingTime}`);
        //         const now = new Date();

        //         if (bookingDateTime < now) {
        //             formMessage.textContent = 'Please select a future date and time for your booking.';
        //             formMessage.classList.remove('hidden');
        //             formMessage.classList.add('text-red-500', 'font-medium');
        //             return;
        //         }

        //         formMessage.textContent = 'Thank you for your booking request! We will contact you soon.';
        //         formMessage.classList.remove('hidden');
        //         formMessage.classList.remove('text-red-500');
        //         formMessage.classList.add('text-green-600', 'font-medium');
        //         // form.reset();
        //     });
        });
    </script>
</body>
</html>
