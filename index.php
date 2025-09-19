<?php
// index.php
// Main landing page for the platform.
$page_title = 'Welcome to FreelanceFlow';
include 'includes/layout.php';
?>

<div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white py-20 px-4">
    <div class="container mx-auto text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
            Find the perfect freelance services for your business.
        </h1>
        <p class="mt-4 text-xl md:text-2xl opacity-90 max-w-2xl mx-auto">
            Get it done with confidence. The platform connects you with top talent.
        </p>
        <div class="mt-8 flex justify-center space-x-4">
            <a href="register.php"
                class="bg-white text-indigo-600 font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-gray-100 transition-colors">
                Get Started
            </a>
            <a href="login.php"
                class="bg-indigo-700 text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-indigo-800 transition-colors">
                Login
            </a>
        </div>
    </div>
</div>

<div class="py-16 px-4">
    <div class="container mx-auto text-center">
        <h2 class="text-3xl font-bold text-gray-800">How it Works</h2>
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="text-4xl font-bold text-indigo-500">1</div>
                <h3 class="mt-4 text-xl font-semibold">Post a Job</h3>
                <p class="mt-2 text-gray-600">Clients describe their needs and post their projects for free.</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="text-4xl font-bold text-indigo-500">2</div>
                <h3 class="mt-4 text-xl font-semibold">Find Talent</h3>
                <p class="mt-2 text-gray-600">Freelancers browse jobs and submit proposals.</p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="text-4xl font-bold text-indigo-500">3</div>
                <h3 class="mt-4 text-xl font-semibold">Get it Done</h3>
                <p class="mt-2 text-gray-600">Clients hire the best fit and get the work completed.</p>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials Section -->
<div class="py-16 px-4 bg-gray-100">
    <div class="container mx-auto text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-10">Testimonials from Users</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            <!-- Testimonial Card 1 -->
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-center text-center">
                <img src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=600&q=80"
                    alt="Sophia M." class="rounded-full w-20 h-20 object-cover mb-4 shadow-md">
                <h4 class="font-semibold text-lg text-indigo-600">Sophia M.</h4>
                <p class="text-gray-600 mt-2 italic">"This talent search app helped me discover amazing job
                    opportunities quickly. The personalized matches made all the difference!"</p>
            </div>
            <!-- Testimonial Card 2 -->
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-center text-center">
                <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=600&q=80"
                    alt="Liam K." class="rounded-full w-20 h-20 object-cover mb-4 shadow-md">
                <h4 class="font-semibold text-lg text-indigo-600">Liam K.</h4>
                <p class="text-gray-600 mt-2 italic">"Easy to use and very effective. Found a great match for my skills
                    within a week. Highly recommend for job seekers."</p>
            </div>
            <!-- Testimonial Card 3 -->
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-center text-center">
                <img src="https://images.unsplash.com/photo-1520813792240-56fc4a3765a7?auto=format&fit=crop&w=600&q=80"
                    alt="Emma T." class="rounded-full w-20 h-20 object-cover mb-4 shadow-md">
                <h4 class="font-semibold text-lg text-indigo-600">Emma T.</h4>
                <p class="text-gray-600 mt-2 italic">"The app’s user interface is smooth and the application process was
                    seamless. It really boosted my career search experience."</p>
            </div>
            <!-- Testimonial Card 4 -->
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-center text-center">
                <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80"
                    alt="Olivia W." class="rounded-full w-20 h-20 object-cover mb-4 shadow-md">
                <h4 class="font-semibold text-lg text-indigo-600">Olivia W.</h4>
                <p class="text-gray-600 mt-2 italic">"I love how the app customizes recommendations based on my profile.
                    It truly feels personalized and effective."</p>
            </div>
            <!-- Testimonial Card 5 -->
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-center text-center">
                <img src="https://images.unsplash.com/photo-1511367461989-f85a21fda167?auto=format&fit=crop&w=600&q=80"
                    alt="Ethan L." class="rounded-full w-20 h-20 object-cover mb-4 shadow-md">
                <h4 class="font-semibold text-lg text-indigo-600">Ethan L.</h4>
                <p class="text-gray-600 mt-2 italic">"The interview scheduling feature saved me so much time. The app is
                    intuitive and recruiter communication is excellent."</p>
            </div>
            <!-- Testimonial Card 6 -->
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-center text-center">
                <img src="https://images.unsplash.com/photo-1527980965255-d3b416303d12?auto=format&fit=crop&w=600&q=80"
                    alt="Adam R." class="rounded-full w-20 h-20 object-cover mb-4 shadow-md">
                <h4 class="font-semibold text-lg text-indigo-600">Adam R.</h4>
                <p class="text-gray-600 mt-2 italic">"Found roles that matched my skill set perfectly. The app helped me
                    showcase my talents in the best light. So thankful!"</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>

</html>