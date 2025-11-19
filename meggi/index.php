<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kevlo Pote Maggi & Snacks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="index.css">
    
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container nav-container">
            <a href="#" class="logo">
                <i class="fas fa-utensils"></i>
                Kevlo Pote
            </a>
            
            <ul class="nav-links">
                <li><a href="#" class="nav-link active" data-page="home">Home</a></li>
                <li><a href="#" class="nav-link" data-page="menu">Menu</a></li>
                <li><a href="#" class="nav-link" data-page="about">About</a></li>
                <li><a href="#" class="nav-link" data-page="contact">Contact</a></li>
            </ul>
            
            <div class="user-profile" id="userProfile" style="display: none;">
                <div class="user-avatar" id="userAvatar">U</div>
                <span id="userName">User</span>
            </div>
            
            <a href="login.php" class="login-btn" id="loginBtn">Login</a>
            
            <div class="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox">
        <div class="lightbox-content">
            <span class="lightbox-close">&times;</span>
            <img class="lightbox-img" src="" alt="Food Image">
            <div class="lightbox-nav">
                <div class="lightbox-prev"><i class="fas fa-chevron-left"></i></div>
                <div class="lightbox-next"><i class="fas fa-chevron-right"></i></div>
            </div>
        </div>
    </div>

    <!-- Home Page -->
    <section id="home" class="page active">
        <div class="hero">
            <div class="hero-content">
                <h1>Kevlo Pote Maggi & Snacks</h1>
                <p>Taste That Brings You Back!</p>
                
                <div class="hero-buttons">
                    <a href="#" class="btn btn-red">
                        <i class="fas fa-motorcycle"></i> Order on Swiggy
                    </a>
                    <a href="#" class="btn btn-yellow">
                        <i class="fas fa-shopping-bag"></i> Order on Zomato
                    </a>
                </div>
                
                <div class="sliding-text">
                    <span>Fresh | Fast | Delicious </span>
                </div>
            </div>
        </div>
        
       <!-- Zig Zag Image Layout Added to Home Page -->
        <div class="section">
            <div class="container">
                <h2 class="section-title">Our Specialties</h2>
                <div class="zigzag-container">
                    <div class="zigzag-item">
                        <div class="zigzag-image">
                            <img src="../meggi/photos/chees.webp" alt="Cheese Maggi">
                        </div>
                        <div class="zigzag-content">
                            <h3>Cheese Maggi</h3>
                            <p>Our signature Cheese Maggi is a crowd favorite, loaded with rich, melted cheese that perfectly complements our special masala blend. A comforting dish that will keep you coming back for more.</p>
                        </div>
                    </div>
                    
                    <div class="zigzag-item reverse">
                        <div class="zigzag-image">
                            <img src="../meggi/photos/butter.jpg" alt="Butter Maggi">
                        </div>
                        <div class="zigzag-content">
                            <h3>Butter Maggi</h3>
                            <p>Indulge in our creamy Butter Maggi, generously topped with rich butter that melts into the noodles, creating a smooth and satisfying texture that enhances every bite.</p>
                        </div>
                    </div>
                    
                    <div class="zigzag-item">
                        <div class="zigzag-image">
                            <img src="../meggi/photos/tadka.png" alt="Tadka Maggi">
                        </div>
                        <div class="zigzag-content">
                            <h3>Tadka Maggi</h3>
                            <p>Experience the authentic flavors of India with our Tadka Maggi, prepared with traditional Indian spices and tempering that adds a burst of flavor to this classic comfort food.</p>
                        </div>
                    </div>
                    
                    <div class="zigzag-item reverse">
                        <div class="zigzag-image">
                            <img src="../meggi/photos/double chees butter.jpg" alt="Double Cheese Butter Maggi">
                        </div>
                        <div class="zigzag-content">
                            <h3>Double Cheese Butter Maggi</h3>
                            <p>For the ultimate indulgence, try our Double Cheese Butter Maggi - loaded with double the cheese and rich butter for an extra creamy and satisfying experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="section" style="background: url('https://cdn.pixabay.com/photo/2017/08/06/22/34/background-2598145_1280.jpg'); background-size: cover; background-attachment: fixed;">
            <div class="container">
                <h2 class="section-title" style="color: white;">Our Today</h2>
                <div class="about-content">
                    <div class="about-section fade-in" style="background: rgba(255, 255, 255, 0.9);">
                        <h2>Today's Special</h2>
                        <p>Every day at Kevlo Pote brings something new and exciting. From our signature dishes to limited-time specials, we're always innovating to bring you the best flavors.</p>
                        <p>Today, we're featuring our seasonal special - the Monsoon Masala Maggi, made with fresh herbs and a special blend of spices that perfectly complement the rainy weather.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="section" style="background: url('https://cdn.pixabay.com/photo/2016/11/18/17/42/breakfast-1835472_1280.jpg'); background-size: cover; background-attachment: fixed;">
            <div class="container">
                <h2 class="section-title" style="color: white;">Visit Us Today</h2>
                <div class="about-content">
                    <div class="about-section fade-in" style="background: rgba(255, 255, 255, 0.9);">
                        <h2>Convenient Location</h2>
                        <p>Located in the heart of Rajkot with easy access and ample parking. Open 7 days a week to serve you the best Maggi in town!</p>
                        <div style="text-align: center; margin-top: 20px;">
                            <a href="#" class="btn btn-red" data-page="contact">Find Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Page -->
    <section id="menu" class="page menu-page">
        <div class="section">
            <div class="container">
                <div class="menu-container">
                    <h2 class="section-title">Our Menu</h2>
                    
                    <div class="menu-categories">
                        <button class="category-btn active" data-category="all">All Items</button>
                        <button class="category-btn" data-category="masala">Masala Maggi</button>
                        <button class="category-btn" data-category="tadka">Tadka Maggi</button>
                    </div>
                    
                    <div class="menu-grid">
                        <!-- Masala Maggi Items -->
                        <div class="menu-card fade-in" data-category="masala" data-image="../meggi/photos/MASLA.jpg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/MASLA.jpg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Masala Maggi</h3>
                                    <span class="menu-price">₹70</span>
                                </div>
                                <p class="menu-desc">Classic Maggi with our special masala blend</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="masala" data-image="../meggi/photos/vegg.png">
                            <div class="menu-img" style="background-image: url('../meggi/photos/vegg.png')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Veg. Masala Maggi</h3>
                                    <span class="menu-price">₹80</span>
                                </div>
                                <p class="menu-desc">Maggi with fresh vegetables and masala</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="masala" data-image="../meggi/photos/butter.jpg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/butter.jpg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Butter Maggi</h3>
                                    <span class="menu-price">₹80</span>
                                </div>
                                <p class="menu-desc">Creamy Maggi loaded with butter</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="masala" data-image="../meggi/photos/veg butter maggi.jpg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/veg butter maggi.jpg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Veg. Butter Maggi</h3>
                                    <span class="menu-price">₹90</span>
                                </div>
                                <p class="menu-desc">Vegetable Maggi with extra butter</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="masala" data-image="../meggi/photos/chees.webp">
                            <div class="menu-img" style="background-image: url('../meggi/photos/chees.webp')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Cheese Maggi</h3>
                                    <span class="menu-price">₹100</span>
                                </div>
                                <p class="menu-desc">Maggi topped with melted cheese</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="masala" data-image="../meggi/photos/veg cheese meggi.webp">
                            <div class="menu-img" style="background-image: url('../meggi/photos/veg cheese meggi.webp')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Veg. Cheese Maggi</h3>
                                    <span class="menu-price">₹110</span>
                                </div>
                                <p class="menu-desc">Vegetable Maggi with cheese</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="masala" data-image="../meggi/photos/cheese butter maggi.jpg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/cheese butter maggi.jpg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Cheese Butter Maggi</h3>
                                    <span class="menu-price">₹110</span>
                                </div>
                                <p class="menu-desc">Maggi with cheese and butter</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="masala" data-image="../meggi/photos/veg cheese maggi.png">
                            <div class="menu-img" style="background-image: url('../meggi/photos/veg cheese maggi.png')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Veg. Cheese Butter Maggi</h3>
                                    <span class="menu-price">₹120</span>
                                </div>
                                <p class="menu-desc">Vegetable Maggi with cheese and butter</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="masala" data-image="../meggi/photos/double chees butter.jpg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/double chees butter.jpg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Double Cheese Butter Maggi</h3>
                                    <span class="menu-price">₹130</span>
                                </div>
                                <p class="menu-desc">Maggi with double cheese and butter</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="masala" data-image="../meggi/photos/3.jpg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/3.jpg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Veg. Double Cheese Butter Maggi</h3>
                                    <span class="menu-price">₹140</span>
                                </div>
                                <p class="menu-desc">Vegetable Maggi with double cheese and butter</p>
                            </div>
                        </div>
                        
                        <!-- Tadka Maggi Items -->
                        <div class="menu-card fade-in" data-category="tadka" data-image="../meggi/photos/tadka.png">
                            <div class="menu-img" style="background-image: url('../meggi/photos/tadka.png')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Tadka Maggi</h3>
                                    <span class="menu-price">₹80</span>
                                </div>
                                <p class="menu-desc">Maggi with traditional Indian tadka</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="tadka" data-image="../meggi/photos/veg tadka.webp">
                            <div class="menu-img" style="background-image: url('../meggi/photos/veg tadka.webp')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Veg. Tadka Maggi</h3>
                                    <span class="menu-price">₹100</span>
                                </div>
                                <p class="menu-desc">Vegetable Maggi with special tadka</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="tadka" data-image="../meggi/photos/butter tadka.jpg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/butter tadka.jpg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Butter Tadka Maggi</h3>
                                    <span class="menu-price">₹90</span>
                                </div>
                                <p class="menu-desc">Tadka Maggi with rich butter</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="tadka" data-image="../meggi/photos/butter tadka.png">
                            <div class="menu-img" style="background-image: url('../meggi/photos/butter tadka.png')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Veg. Butter Tadka Maggi</h3>
                                    <span class="menu-price">₹110</span>
                                </div>
                                <p class="menu-desc">Vegetable Tadka Maggi with butter</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="tadka" data-image="../meggi/photos/Cheese Tadka Maggi.jpg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/Cheese Tadka Maggi.jpg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Cheese Tadka Maggi</h3>
                                    <span class="menu-price">₹120</span>
                                </div>
                                <p class="menu-desc">Tadka Maggi with cheese</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="tadka" data-image="../meggi/photos/vag cheese tadka.jpeg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/vag cheese tadka.jpeg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Veg. Cheese Tadka Maggi</h3>
                                    <span class="menu-price">₹130</span>
                                </div>
                                <p class="menu-desc">Vegetable Tadka Maggi with cheese</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="tadka" data-image="../meggi/photos/cheese butter tadka.png">
                            <div class="menu-img" style="background-image: url('../meggi/photos/cheese butter tadka.png')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Cheese Butter Tadka Maggi</h3>
                                    <span class="menu-price">₹130</span>
                                </div>
                                <p class="menu-desc">Tadka Maggi with cheese and butter</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="tadka" data-image="../meggi/photos/1.jpg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/1.jpg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Veg. Cheese Butter Tadka Maggi</h3>
                                    <span class="menu-price">₹140</span>
                                </div>
                                <p class="menu-desc">Vegetable Tadka Maggi with cheese and butter</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="tadka" data-image="../meggi/photos/2.jpg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/2.jpg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Double Cheese Butter Tadka Maggi</h3>
                                    <span class="menu-price">₹150</span>
                                </div>
                                <p class="menu-desc">Tadka Maggi with double cheese and butter</p>
                            </div>
                        </div>
                        
                        <div class="menu-card fade-in" data-category="tadka" data-image="../meggi/photos/Veg Double Cheese Butter Tadka.jpg">
                            <div class="menu-img" style="background-image: url('../meggi/photos/Veg Double Cheese Butter Tadka.jpg')"></div>
                            <div class="menu-content">
                                <div class="menu-header">
                                    <h3 class="menu-name">Veg. Double Cheese Butter Tadka Maggi</h3>
                                    <span class="menu-price">₹160</span>
                                </div>
                                <p class="menu-desc">Vegetable Tadka Maggi with double cheese and butter</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="section" style="background-color: rgba(255, 255, 255, 0.9);">
            <div class="container">
                <h2 class="section-title">Special Combos</h2>
                <div class="about-content">
                    <div class="about-section fade-in">
                        <h2>Combo Offers</h2>
                        <p>Try our special combo meals that include your favorite Maggi along with refreshing drinks and snacks. Perfect for a complete meal experience!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Page -->
    <section id="about" class="page">
        <div class="section" style="background-color: var(--cream);">
            <div class="container">
                <h2 class="section-title">About Us</h2>
                
                <div class="about-content">
                    <div class="about-section fade-in">
                        <h2>Our Story</h2>
                        <p>Kevlo Pote Maggi & Snacks started as a small street food stall in 2015 with a simple mission: to serve the most delicious and comforting Maggi that reminds people of home. What began as a humble venture has now grown into a beloved local eatery known for its unique flavors and warm hospitality.</p>
                        <p>Our founder, Mr. Rajesh Sharma, started this business with just a single cart and a secret family recipe. Today, we continue to use that same recipe, perfected over generations, to bring you the authentic taste that keeps our customers coming back for more.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Zig Zag Image Layout -->
        <div class="section">
            <div class="container">
                <div class="zigzag-container">
                    <div class="zigzag-item">
                        <div class="zigzag-image">
                            <img src="../meggi/photos/4.jpg" alt="Our Kitchen">
                        </div>
                        <div class="zigzag-content">
                            <h3>Our Kitchen</h3>
                            <p>Experience the heart of our operation where magic happens. Our state-of-the-art kitchen maintains the highest standards of hygiene while preserving traditional cooking methods.</p>
                        </div>
                    </div>
                    
                    <div class="zigzag-item reverse">
                        <div class="zigzag-image">
                            <img src="../meggi/photos/6.jpeg" alt="Fresh Ingredients">
                        </div>
                        <div class="zigzag-content">
                            <h3>Fresh Ingredients</h3>
                            <p>We source our ingredients daily from local markets, ensuring every dish is prepared with the freshest vegetables, spices, and authentic Indian flavors.</p>
                        </div>
                    </div>
                    
                    <div class="zigzag-item">
                        <div class="zigzag-image">
                            <img src="../meggi/photos/5.jpeg" alt="Customer Experience">
                        </div>
                        <div class="zigzag-content">
                            <h3>Customer Experience</h3>
                            <p>We believe in creating memorable experiences. Our warm ambiance and attentive service ensure every visit to Kevlo Pote is special and satisfying.</p>
                        </div>
                    </div>
                    
                    <div class="zigzag-item reverse">
                        <div class="zigzag-image">
                            <img src="https://cdn.pixabay.com/photo/2017/11/16/18/51/kagyana-2955466_1280.jpg" alt="Community Love">
                        </div>
                        <div class="zigzag-content">
                            <h3>Community Love</h3>
                            <p>Over the years, we've become more than just a restaurant - we're a community hub where friends meet, families gather, and memories are created over delicious Maggi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="section" style="background-color: var(--cream);">
            <div class="container">
                <h2 class="section-title">Our Mission</h2>
                <div class="about-content">
                    <div class="about-section fade-in">
                        <h2>Quality & Service</h2>
                        <p>To serve high-quality, delicious, and affordable Maggi and snacks that bring joy and comfort to our customers while maintaining the highest standards of hygiene and service.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Page -->
    <section id="contact" class="page">
        <div class="section" style="background-color: var(--cream);">
            <div class="container">
                <h2 class="section-title">Contact Us</h2>
                
                <div class="contact-container">
                    <div class="contact-form fade-in">
                        <h3 style="color: var(--red); margin-bottom: 20px;">Send us a Message</h3>
                        <form id="contactForm">
                            <div class="form-group">
                                <label for="name">Your Name</label>
                                <input type="text" id="name" class="form-control" placeholder="Enter your name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Your Email</label>
                                <input type="email" id="email" class="form-control" placeholder="Enter your email" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="message">Your Message</label>
                                <textarea id="message" class="form-control" placeholder="Enter your message" required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-red" style="width: 100%;">Send Message</button>
                        </form>
                    </div>
                    
                    <div class="contact-info fade-in">
                        <h3 style="color: var(--red); margin-bottom: 20px;">Get in Touch</h3>
                        
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h3>Our Address</h3>
                                <p>Jk Chowk, Pushkardham Rd, near Akashwani Chowk,<br>opp. Shyamal Infinity, Bhawani Nagar,<br>Rajkot, Gujarat 360005</p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h3>Phone Number</h3>
                                <p>095109 31838</p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h3>Email Address</h3>
                                <p>info@kevlopote.com</p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <h3>Opening Hours</h3>
                                <table class="hours-table">
                                    <tr>
                                        <th>Day</th>
                                        <th>Hours</th>
                                    </tr>
                                    <tr>
                                        <td>Monday - Friday</td>
                                        <td>9:00 AM - 11:00 PM</td>
                                    </tr>
                                    <tr>
                                        <td>Saturday - Sunday</td>
                                        <td>10:00 AM - 12:00 AM</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <div class="contact-buttons">
                            <button class="btn btn-red">
                                <i class="fas fa-phone"></i> Call Now
                            </button>
                            <button class="btn btn-yellow">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Full Width Map -->
        <div class="full-width-map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3691.821434032577!2d70.78221437599666!3d22.287711379691093!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959ca248c77c099%3A0xdf5ac10af64ac8ee!2sJK%20Chowk%2C%20Pushkardham%20Rd%2C%20near%20Akashwani%20Chowk%2C%20opp.%20Shyamal%20Infinity%2C%20Bhawani%20Nagar%2C%20Rajkot%2C%20Gujarat%20360005!5e0!3m2!1sen!2sin!4v1698765432107!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        
        <div class="section">
            <div class="container">
                <h2 class="section-title">Find Us</h2>
                <div class="about-content">
                    <div class="about-section fade-in">
                        <h2>Visit Our Location</h2>
                        <p>We're located in the heart of Rajkot, easily accessible from all major areas. Come visit us for a delicious Maggi experience!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-content">
            <div class="social-icons">
                <div class="social-icon">
                    <i class="fab fa-instagram"></i>
                </div>
                <div class="social-icon">
                    <i class="fab fa-facebook-f"></i>
                </div>
                <div class="social-icon">
                    <i class="fab fa-whatsapp"></i>
                </div>
            </div>

            <div class="delivery-partners">
                <a href="#" class="delivery-partner">
                    <div class="delivery-icon" style="background-color: #fc8019;">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                    <span>Order on Swiggy</span>
                </a>
                <a href="#" class="delivery-partner">
                    <div class="delivery-icon" style="background-color: #e23744;">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <span>Order on Zomato</span>
                </a>
            </div>
            
            <div class="footer-links">
                <a href="#" data-page="home">Home</a>
                <a href="#" data-page="menu">Menu</a>
                <a href="#" data-page="about">About</a>
                <a href="#" data-page="contact">Contact</a>
                <a href="login.php">Login</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
            
            <div class="copyright">
                &copy; 2023 Kevlo Pote Maggi & Snacks. All rights reserved.
            </div>
        </div>
    </footer>

<script>
    // Navigation between pages
    document.addEventListener('DOMContentLoaded', function() {
        // Check if user is logged in (using localStorage)
        function checkLoginStatus() {
            const userEmail = localStorage.getItem('userEmail');
            const userProfile = document.getElementById('userProfile');
            const loginBtn = document.getElementById('loginBtn');
            const userAvatar = document.getElementById('userAvatar');
            const userName = document.getElementById('userName');
            
            if (userEmail) {
                // User is logged in - show only avatar/logo (hide username text)
                userProfile.style.display = 'flex';
                loginBtn.style.display = 'none';
                userName.style.display = 'none'; // Hide the username text
                
                // Show the first letter of the email as the avatar
                const firstLetter = userEmail.charAt(0).toUpperCase();
                userAvatar.textContent = firstLetter;
                
                // Create dropdown if it doesn't exist
                createUserDropdown();
            } else {
                // User is not logged in
                userProfile.style.display = 'none';
                loginBtn.style.display = 'inline-block';
                
                // Remove dropdown if exists
                const existingDropdown = document.getElementById('userDropdown');
                if (existingDropdown) {
                    existingDropdown.remove();
                }
            }
        }
        
        // Create dropdown menu
        function createUserDropdown() {
            const userProfile = document.getElementById('userProfile');
            const userEmail = localStorage.getItem('userEmail');
            
            // Remove existing dropdown if any
            const existingDropdown = document.getElementById('userDropdown');
            if (existingDropdown) {
                existingDropdown.remove();
            }
            
            // Create dropdown menu
            const dropdown = document.createElement('div');
            dropdown.id = 'userDropdown';
            dropdown.className = 'user-dropdown';
            dropdown.innerHTML = `
                <div class="dropdown-item" id="accountInfo">
                    <i class="fas fa-user-circle"></i>
                    <div class="account-details">
                        <div class="account-name">${userEmail.split('@')[0]}</div>
                        <div class="account-email">${userEmail}</div>
                    </div>
                </div>
                <div class="dropdown-divider"></div>
                <div class="dropdown-item" id="logoutBtn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </div>
            `;
            
            userProfile.appendChild(dropdown);
            
            // Add dropdown styles
            if (!document.getElementById('dropdown-styles')) {
                const style = document.createElement('style');
                style.id = 'dropdown-styles';
                style.textContent = `
                    .user-profile {
                        position: relative;
                        cursor: pointer;
                    }
                    
                    .user-dropdown {
                        position: absolute;
                        top: 50px;
                        right: 0;
                        background: white;
                        border-radius: 10px;
                        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
                        width: 220px;
                        padding: 15px 0;
                        z-index: 1001;
                        display: none;
                        border: 1px solid #e0e0e0;
                        animation: fadeIn 0.2s ease;
                    }
                    
                    .user-dropdown.active {
                        display: block;
                    }
                    
                    .dropdown-item {
                        padding: 12px 20px;
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        color: var(--text-dark);
                        text-decoration: none;
                    }
                    
                    #accountInfo {
                        cursor: default;
                        padding-bottom: 10px;
                    }
                    
                    #accountInfo:hover {
                        background-color: transparent;
                    }
                    
                    .account-details {
                        display: flex;
                        flex-direction: column;
                    }
                    
                    .account-name {
                        font-weight: 600;
                        font-size: 14px;
                        color: var(--text-dark);
                    }
                    
                    .account-email {
                        font-size: 12px;
                        color: #666;
                        margin-top: 2px;
                    }
                    
                    .dropdown-divider {
                        height: 1px;
                        background: #e0e0e0;
                        margin: 8px 0;
                    }
                    
                    .dropdown-item:not(#accountInfo):hover {
                        background-color: #f8f9fa;
                    }
                    
                    .dropdown-item i {
                        color: var(--red);
                        width: 16px;
                        text-align: center;
                        font-size: 16px;
                    }
                    
                    .user-avatar {
                        cursor: pointer;
                        transition: all 0.3s ease;
                        border: 2px solid transparent;
                    }
                    
                    .user-avatar:hover {
                        transform: scale(1.05);
                        border-color: var(--yellow);
                    }
                    
                    @keyframes fadeIn {
                        from { opacity: 0; transform: translateY(-10px); }
                        to { opacity: 1; transform: translateY(0); }
                    }
                `;
                document.head.appendChild(style);
            }
            
            // Toggle dropdown on avatar click
            const userAvatar = document.getElementById('userAvatar');
            userAvatar.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('active');
            });
            
            // Logout functionality
            document.getElementById('logoutBtn').addEventListener('click', function() {
                if (confirm('Are you sure you want to logout?')) {
                    localStorage.removeItem('userEmail');
                    checkLoginStatus();
                    dropdown.classList.remove('active');
                    // Show success message
                    alert('You have been logged out successfully!');
                }
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function() {
                dropdown.classList.remove('active');
            });
            
            // Prevent dropdown from closing when clicking inside
            dropdown.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
        
        // Check login status on page load
        checkLoginStatus();
        
        // Page navigation
        const navLinks = document.querySelectorAll('.nav-link, .footer-links a[data-page]');
        const pages = document.querySelectorAll('.page');
        
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetPage = this.getAttribute('data-page');
                
                // Update active nav link
                navLinks.forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
                
                // Show target page
                pages.forEach(page => {
                    page.classList.remove('active');
                    if (page.id === targetPage) {
                        page.classList.add('active');
                        page.classList.add('fade-in');
                    }
                });
                
                // Close mobile menu if open
                const navLinksContainer = document.querySelector('.nav-links');
                if (navLinksContainer.classList.contains('active')) {
                    navLinksContainer.classList.remove('active');
                }
                
                // Close user dropdown if open
                const userDropdown = document.getElementById('userDropdown');
                if (userDropdown) {
                    userDropdown.classList.remove('active');
                }
                
                // Scroll to top
                window.scrollTo(0, 0);
            });
        });
        
        // Mobile menu toggle
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinksContainer = document.querySelector('.nav-links');
        
        menuToggle.addEventListener('click', function() {
            navLinksContainer.classList.toggle('active');
        });
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Category filter
        const categoryBtns = document.querySelectorAll('.category-btn');
        const menuCards = document.querySelectorAll('.menu-card');
        
        categoryBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                categoryBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const category = this.getAttribute('data-category');
                
                menuCards.forEach(card => {
                    if (category === 'all' || card.getAttribute('data-category') === category) {
                        card.style.display = 'block';
                        card.classList.add('fade-in');
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
        
        // Add click event to menu cards for lightbox
        menuCards.forEach(card => {
            card.addEventListener('click', function() {
                const imageUrl = this.getAttribute('data-image');
                openLightbox(imageUrl);
            });
        });
        
        // Lightbox functionality
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.querySelector('.lightbox-img');
        const lightboxClose = document.querySelector('.lightbox-close');
        const lightboxPrev = document.querySelector('.lightbox-prev');
        const lightboxNext = document.querySelector('.lightbox-next');
        
        let currentImageIndex = 0;
        let lightboxImages = [];
        
        function openLightbox(imageUrl) {
            // Get all images that can be shown in lightbox
            lightboxImages = [];
            document.querySelectorAll('.menu-card').forEach(item => {
                const img = item.getAttribute('data-image');
                if (img) lightboxImages.push(img);
            });
            
            // Find current image index
            currentImageIndex = lightboxImages.indexOf(imageUrl);
            if (currentImageIndex === -1) currentImageIndex = 0;
            
            // Show lightbox with current image
            lightboxImg.src = lightboxImages[currentImageIndex];
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeLightbox() {
            lightbox.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        
        function showNextImage() {
            currentImageIndex = (currentImageIndex + 1) % lightboxImages.length;
            lightboxImg.src = lightboxImages[currentImageIndex];
        }
        
        function showPrevImage() {
            currentImageIndex = (currentImageIndex - 1 + lightboxImages.length) % lightboxImages.length;
            lightboxImg.src = lightboxImages[currentImageIndex];
        }
        
        // Lightbox event listeners
        lightboxClose.addEventListener('click', closeLightbox);
        lightboxNext.addEventListener('click', showNextImage);
        lightboxPrev.addEventListener('click', showPrevImage);
        
        // Close lightbox when clicking outside the image
        lightbox.addEventListener('click', function(e) {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });
        
        // Keyboard navigation for lightbox
        document.addEventListener('keydown', function(e) {
            if (lightbox.classList.contains('active')) {
                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowRight') showNextImage();
                if (e.key === 'ArrowLeft') showPrevImage();
            }
        });
        
        // Contact form submission
        const contactForm = document.getElementById('contactForm');
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We will get back to you soon.');
            contactForm.reset();
        });
        
        // Contact buttons
        const callBtn = document.querySelector('.contact-buttons .btn-red');
        const whatsappBtn = document.querySelector('.contact-buttons .btn-yellow');
        
        callBtn.addEventListener('click', function() {
            alert('Calling 095109 31838...');
        });
        
        whatsappBtn.addEventListener('click', function() {
            alert('Opening WhatsApp...');
        });
        
        // Order buttons
        const swiggyBtn = document.querySelector('.hero-buttons .btn-red');
        const zomatoBtn = document.querySelector('.hero-buttons .btn-yellow');
        
        swiggyBtn.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Redirecting to Swiggy...');
        });
        
        zomatoBtn.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Redirecting to Zomato...');
        });
        
        // Handle login redirect
        function handleLoginRedirect() {
            const urlParams = new URLSearchParams(window.location.search);
            const loggedIn = urlParams.get('loggedin');
            const email = urlParams.get('email');
            
            if (loggedIn === 'true' && email) {
                localStorage.setItem('userEmail', email);
                checkLoginStatus();
                
                // Remove the parameters from URL
                const url = new URL(window.location);
                url.searchParams.delete('loggedin');
                url.searchParams.delete('email');
                window.history.replaceState({}, '', url);
                
                // Show welcome message
                setTimeout(() => {
                    alert(`Welcome back! You are now logged in as ${email}`);
                }, 500);
            }
        }
        
        // Run the login handler
        handleLoginRedirect();
    });
</script>
</body>
</html>