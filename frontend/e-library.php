<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edu Bridge - School Management System</title>
    <meta name="description"
        content="EduBridge — connecting students and schools with a clear, modern visual identity inspired by leading university sites.">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- External CSS (embedded for completeness) -->
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/navbar.css">
    <link rel="stylesheet" href="styles/home.css">
</head>
<body>

<?php include __DIR__ . '/partials/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(135deg, rgba(17, 42, 102, 0.7) 0%, rgba(30, 91, 168, 0.7) 100%), url('gallery/lib.jpg') center/cover no-repeat;">
        <div class="hero-particles" id="particles"></div>
        <div class="hero-container">
            <div class="hero-content">
                <h1>
                E-Library EduBridge
                </h1>
                <p class="hero-description">
                Access our extensive collection of past papers, study guides, and learning materials for academic excellence at all levels.
                </p>
                <div class="hero-buttons">
                    <a href="schools.php" class="btn btn-primary">
                        Browse Schools <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="contact.php" class="btn btn-outline-light">
                        Get in Touch <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

        <!-- Quick Access Section -->
        <section class="quick-access">
            <div class="container">
                <div class="section-header">
                    <p class="section-subtitle">Quick Access</p>
                    <h2 class="section-title">Find Your <span>Path</span></h2>
                </div>
                <div class="quick-grid">
                    <a href="schools.php?level=kindergarten" class="quick-card">
                        <h3>Kindergarten</h3>
                        <p>Ages 3-5 • 50+ Schools</p>
                    </a>
                    <a href="schools.php?level=nursery" class="quick-card">
                        <h3>Nursery</h3>
                        <p>Ages 2-4 • 45+ Schools</p>
                    </a>
                    <a href="schools.php?level=primary" class="quick-card">
                        <h3>Primary</h3>
                        <p>Grade 1-6 • 120+ Schools</p>
                    </a>
                    <a href="schools.php?level=secondary" class="quick-card">
                        <h3>Secondary</h3>
                        <p>Form 1-4 • 85+ Schools</p>
                    </a>
                    <a href="schools.php?level=technical" class="quick-card">
                        <h3>Technical</h3>
                        <p>Vocational • 30+ Institutes</p>
                    </a>
                    <a href="schools.php?level=university" class="quick-card">
                        <h3>University</h3>
                        <p>Bachelor's+ • 25+ Universities</p>
                    </a>
                </div>
            </div>
        </section>

        <!-- E-Library Content Placeholder -->
        <section id="library" class="about-section" style="padding: 60px 0;">
            <div class="container-fluid">
                <div class="section-intro">
                    <h2>Learning Resources</h2>
                    <p>Comprehensive educational materials to support your academic journey</p>
                </div>

                <div class="features-grid">
                    <div class="feature-block">
                        <div class="icon"><i class="fas fa-file-pdf"></i></div>
                        <div>
                            <h4>Past Papers</h4>
                            <p>Access previous examination papers for all subjects and levels to prepare effectively.</p>
                        </div>
                    </div>
                    <div class="feature-block">
                        <div class="icon"><i class="fas fa-question-circle"></i></div>
                        <div>
                            <h4>Practice Questions</h4>
                            <p>Extensive question sets with solutions for self-assessment and practice.</p>
                        </div>
                    </div>
                    <div class="feature-block">
                        <div class="icon"><i class="fas fa-lightbulb"></i></div>
                        <div>
                            <h4>Learning Tips</h4>
                            <p>Expert advice and strategies to enhance your learning experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Past Papers Search Container -->
        <section class="about-section" style="padding: 60px 0; background: #f7f9fc;">
            <div class="container-fluid">
                <div class="section-intro">
                    <h2>Find Past Papers</h2>
                    <p>Search our comprehensive database to find the papers you need</p>
                </div>

                <div style="background: white; padding: 40px; border-radius: 12px; border: 3px solid #f39c12; box-shadow: 0 8px 16px rgba(0,0,0,0.1); max-width: 900px; margin: 0 auto;">
                    <form id="pastPapersSearch" style="display: flex; flex-direction: column; gap: 20px;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                            <div>
                                <label style="display: block; font-weight: 600; color: #1e5ba8; margin-bottom: 8px;">
                                    <i class="fas fa-graduation-cap" style="color: #f39c12;"></i> Level
                                </label>
                                <select name="level" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 6px; font-size: 14px;">
                                    <option value="">Select Level</option>
                                    <option value="ple">PLE</option>
                                    <option value="o-level">O-Level</option>
                                    <option value="a-level">A-Level</option>
                                    <option value="primary">Primary</option>
                                    <option value="secondary">Secondary</option>
                                </select>
                            </div>

                            <div>
                                <label style="display: block; font-weight: 600; color: #1e5ba8; margin-bottom: 8px;">
                                    <i class="fas fa-book" style="color: #f39c12;"></i> Subject
                                </label>
                                <input type="text" name="subject" placeholder="e.g. Math, English, Physics" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 6px; font-size: 14px;">
                            </div>

                            <div>
                                <label style="display: block; font-weight: 600; color: #1e5ba8; margin-bottom: 8px;">
                                    <i class="fas fa-calendar" style="color: #f39c12;"></i> Year
                                </label>
                                <select name="year" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 6px; font-size: 14px;">
                                    <option value="">Select Year</option>
                                    <option value="2026">2026</option>
                                    <option value="2025">2025</option>
                                    <option value="2024">2024</option>
                                    <option value="2023">2023</option>
                                    <option value="2022">2022</option>
                                    <option value="2021">2021</option>
                                    <option value="2020">2020</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label style="display: block; font-weight: 600; color: #1e5ba8; margin-bottom: 8px;">
                                <i class="fas fa-search" style="color: #f39c12;"></i> Search by Paper Name
                            </label>
                            <input type="text" name="keyword" placeholder="Enter paper name or keywords..." style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 6px; font-size: 14px;">
                        </div>

                        <div style="display: flex; gap: 10px; justify-content: center;">
                            <button type="submit" style="background: #1e5ba8; color: white; border: none; padding: 12px 30px; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 15px;">
                                <i class="fas fa-search"></i> Search Papers
                            </button>
                            <button type="reset" style="background: #f39c12; color: white; border: none; padding: 12px 30px; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 15px;">
                                <i class="fas fa-redo"></i> Clear
                            </button>
                        </div>
                    </form>
                    <div id="searchResults" style="margin-top: 20px; display: none;">
                        <div id="resultsContent"></div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/partials/footer.php'; ?>
    <?php if (false) { ?>
    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add scroll effect to navbar
        window.addEventListener('scroll', function () {
            const navbar = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Past Papers Search Handler
        const searchForm = document.getElementById('pastPapersSearch');
        const searchResults = document.getElementById('searchResults');
        const resultsContent = document.getElementById('resultsContent');

        searchForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Get form values
            const level = (searchForm.elements['level']?.value || '').trim();
            const subject = (searchForm.elements['subject']?.value || '').trim();
            const year = (searchForm.elements['year']?.value || '').trim();
            const keyword = (searchForm.elements['keyword']?.value || '').trim();
            
            // Validate at least one field is filled
            if (!level && !subject && !year && !keyword) {
                alert('Please select at least one search criterion');
                return;
            }
            
            // Show loading state
            resultsContent.innerHTML = '<div style="text-align: center; padding: 20px;"><i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #1e5ba8;"></i> Searching database...</div>';
            searchResults.style.display = 'block';
            
            try {
                // Build query string
                const queryParams = new URLSearchParams();
                if (level) queryParams.append('level', level);
                if (subject) queryParams.append('subject', subject);
                if (year) queryParams.append('year', year);
                if (keyword) queryParams.append('keyword', keyword);
                
                // Query DB-backed endpoint (school_system.past_papers)
                queryParams.append('type', 'papers');
                const response = await fetch(`connect.php?${queryParams.toString()}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                
                if (!response.ok) {
                    throw new Error('Search failed');
                }
                
                const data = await response.json();
                
                // Display results
                if (data.papers && data.papers.length > 0) {
                    let resultsHTML = `<div style="padding: 20px; background: #f7f9fc; border-radius: 8px;">`;
                    resultsHTML += `<h5 style="color: #1e5ba8; margin-bottom: 15px;"><i class="fas fa-file-pdf" style="color: #f39c12;"></i> Found ${data.papers.length} paper(s)</h5>`;
                    resultsHTML += `<div style="display: grid; gap: 10px;">`;
                    
                    data.papers.forEach(paper => {
                        const paperId = paper.paper_id || paper.id;
                        resultsHTML += `
                            <div style="background: white; padding: 15px; border-left: 4px solid #f39c12; border-radius: 4px;">
                                <h6 style="color: #1e5ba8; margin: 0 0 8px 0;">${paper.subject || 'Past Paper'}</h6>
                                <p style="margin: 0 0 8px 0; color: #666; font-size: 13px;">
                                    <strong>Level:</strong> ${paper.level || 'N/A'} | 
                                    <strong>Year:</strong> ${paper.year || 'N/A'} | 
                                    <strong>School:</strong> ${paper.school || 'N/A'}
                                </p>
                                <a href="download-paper.php?paper_id=${encodeURIComponent(paperId)}" class="btn btn-sm" style="background: #1e5ba8; color: white; text-decoration: none; padding: 6px 12px; border-radius: 4px; font-size: 12px;">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        `;
                    });
                    resultsHTML += `</div></div>`;
                    resultsContent.innerHTML = resultsHTML;
                } else {
                    resultsContent.innerHTML = `<div style="background: #fff3cd; padding: 15px; border-radius: 6px; color: #856404; text-align: center;">
                        <i class="fas fa-info-circle"></i> No papers found matching your criteria. Try different search options.
                    </div>`;
                }
            } catch (error) {
                resultsContent.innerHTML = `<div style="background: #f8d7da; padding: 15px; border-radius: 6px; color: #721c24; text-align: center;">
                    <i class="fas fa-exclamation-circle"></i> Error searching database. Please try again later.
                </div>`;
                console.error('Search error:', error);
            }
        });
    </script>
    <script src="script.js"></script>
</body>

</html>


