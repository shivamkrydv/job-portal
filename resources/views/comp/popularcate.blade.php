<div class="popular-categories-section">
    <div class="container-fluid">
        
        <!-- Section Title -->
        <div class="section-title-wrapper">
            <h2 class="section-title">Popular Categories</h2>
            <p class="section-subtitle">
                <i class="ri-fire-line"></i> Explore jobs by category and find your perfect match
            </p>
        </div>
        
        <!-- Categories Grid -->
        <div class="categories-grid">
            
            <!-- Developer Category -->
            <a href="{{ route('jobs.category', 'developer') }}" class="category-card">
                <div class="category-icon">
                    <i class="ri-code-s-slash-line"></i>
                </div>
                <div class="category-title">Developer</div>
                <div class="category-arrow">
                    <i class="ri-arrow-right-line"></i>
                </div>
            </a>

            <!-- Finance Category -->
            <a href="{{ route('jobs.category', 'finance') }}" class="category-card">
                <div class="category-icon">
                    <i class="ri-bar-chart-fill"></i>
                </div>
                <div class="category-title">Finance</div>
                <div class="category-arrow">
                    <i class="ri-arrow-right-line"></i>
                </div>
            </a>

            <!-- Technology Category -->
            <a href="{{ route('jobs.category', 'technology') }}" class="category-card">
                <div class="category-icon">
                    <i class="ri-macbook-line"></i>
                </div>
                <div class="category-title">Technology</div>
                <div class="category-arrow">
                    <i class="ri-arrow-right-line"></i>
                </div>
            </a>

            <!-- Government Category -->
            <a href="{{ route('jobs.category', 'govt') }}" class="category-card">
                <div class="category-icon">
                    <i class="ri-government-fill"></i>
                </div>
                <div class="category-title">Government</div>
                <div class="category-arrow">
                    <i class="ri-arrow-right-line"></i>
                </div>
            </a>

            <!-- Education Category -->
            <a href="{{ route('jobs.category', 'education') }}" class="category-card">
                <div class="category-icon">
                    <i class="ri-graduation-cap-fill"></i>
                </div>
                <div class="category-title">Education</div>
                <div class="category-arrow">
                    <i class="ri-arrow-right-line"></i>
                </div>
            </a>

        </div>
        
    </div>
</div>