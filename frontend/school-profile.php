<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduBridge School Profile</title>
    <meta name="description" content="Professional school profile for EduBridge.">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/navbar.css">
    <style>
        body {
            font-family: 'Montserrat', 'Roboto', system-ui, sans-serif;
            background: #f4f6fb;
            color: #0d3b66;
        }

        .profile-hero {
            background: linear-gradient(135deg, rgba(13, 59, 102, 0.9), rgba(16, 185, 129, 0.9)), url('gallery/school.jpg') center/cover;
            padding: 120px 0 80px;
            color: white;
        }

        .profile-hero h1 {
            font-size: clamp(2.5rem, 4vw, 3.5rem);
            margin-bottom: 16px;
            font-weight: 700;
        }

        .profile-hero p {
            font-size: 1.05rem;
            max-width: 640px;
            margin-bottom: 16px;
        }

        .profile-container {
            max-width: 1200px;
            margin: -80px auto 60px;
            padding: 0 20px;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .profile-media {
            background: white;
            border-radius: 25px;
            padding: 24px;
            box-shadow: 0 20px 60px goldenrod rgba(13, 59, 102, 0.1);
        }

        .profile-media img {
            width: 100%;
            border-radius: 16px;
            height: 260px;
            object-fit: cover;
            margin-bottom: 16px;
        }

        .media-section-label {
            text-transform: uppercase;
            letter-spacing: 0.2em;
            font-size: 0.75rem;
            color: #475569;
            margin: 18px 0 8px;
        }

        .gallery-marquee {
            display: grid;
            overflow: hidden;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.25);
            padding: 10px;
        }

        .gallery-track {
            display: flex;
            align-items: center;
            gap: 10px;
            width: max-content;
            animation: gallery-marquee 26s linear infinite;
            will-change: transform;
        }

        .gallery-marquee:hover .gallery-track {
            animation-play-state: paused;
        }

        @keyframes gallery-marquee {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .gallery-thumb {
            appearance: none;
            border: 0;
            background: transparent;
            padding: 0;
            cursor: pointer;
            border-radius: 14px;
            overflow: hidden;
            flex: 0 0 auto;
        }

        .gallery-thumb img {
            width: 160px;
            height: 120px;
            object-fit: cover;
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.18);
            display: block;
            transition: transform 0.25s ease;
        }

        .gallery-thumb:hover img,
        .gallery-thumb:focus-visible img {
            transform: scale(1.05);
        }

        .gallery-thumb:focus-visible {
            outline: 3px solid rgba(212, 175, 55, 0.9);
            outline-offset: 2px;
        }

        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
        }

        .video-card {
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.2);
            background: #0f172a;
        }

        .video-card video {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: block;
        }

        .video-placeholder {
            border-radius: 18px;
            padding: 18px;
            background: rgba(255, 255, 255, 0.25);
            color: #94a3b8;
            font-size: 0.9rem;
            text-align: center;
        }

        .btn-circular {
            background: #0d3b66;
            border: 1px solid #d4af37;
            color: #ffffff;
            box-shadow: 0 12px 28px rgba(212, 175, 55, 0.18);
        }

        .btn-circular:hover,
        .btn-circular:focus {
            background: #0b2f52;
            border-color: #f1c232;
            color: #ffffff;
        }

        .image-lightbox {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.92);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 18px;
        }

        .image-lightbox.is-open {
            display: flex;
        }

        .image-lightbox-inner {
            width: min(1100px, 100%);
            position: relative;
        }

        .image-lightbox-img {
            width: 100%;
            height: auto;
            max-height: calc(100vh - 90px);
            object-fit: contain;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.06);
            box-shadow: 0 40px 120px rgba(0, 0, 0, 0.45);
        }

        .image-lightbox-close {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 42px;
            height: 42px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(13, 59, 102, 0.85);
            color: #ffffff;
            display: grid;
            place-items: center;
            cursor: pointer;
        }

        .image-lightbox-close:hover,
        .image-lightbox-close:focus {
            background: rgba(13, 59, 102, 1);
            border-color: rgba(212, 175, 55, 0.9);
            color: #ffffff;
        }

        .logo-headline {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 18px;
        }

        .logo-circle {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid rgba(255, 255, 255, 0.8);
            background: white;
        }

        .logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .rating-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 4px;
        }

        .rating-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgb(255, 138, 4);
            color: #0f172a;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid rgba(15, 23, 42, 0.15);
            color: #0f172a;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .verified-badge.verified {
            background: rgba(16, 185, 129, 0.15);
            border-color: rgba(16, 185, 129, 0.4);
            color: #047857;
        }

        .profile-details {
            background: white;
            border-radius: 22px;
            padding: 32px;
            box-shadow: 0 20px 60px rgba(13, 59, 102, 0.1);
        }

        .profile-details h2 {
            margin-bottom: 6px;
            font-size: 1.7rem;
            font-weight: 700;
        }

        .profile-details .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 0.95rem;
            color: #314158;
        }

        .profile-details .meta span {
            background: #eef2ff;
            padding: 6px 14px;
            border-radius: 30px;
            font-weight: 600;
        }

        .contact-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 18px 0 26px;
        }

        .contact-row div {
            flex: 1;
            min-width: 200px;
            font-size: 0.95rem;
        }

        .contact-row a {
            color: #0d3b66;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-outline-cta {
            border-radius: 999px;
            border: 1px solid white;
        }

        .profile-sections {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 40px;
        }

        .profile-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(13, 59, 102, 0.08);
        }

        .profile-card h3 {
            margin-bottom: 14px;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .profile-card p {
            color: #475569;
            line-height: 1.6;
        }

        .profile-description {
            margin-top: 30px;
            background: white;
            border-radius: 26px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(13, 59, 102, 0.08);
        }

        .profile-description h3 {
            margin-bottom: 18px;
            font-size: 1.4rem;
            font-weight: 600;
        }

        .profile-description ul {
            padding-left: 20px;
            color: #475569;
        }

        .map-frame {
            width: 100%;
            border-radius: 18px;
            border: none;
            height: 260px;
            margin-top: 18px;
        }

        .back-link {
            color: #10b981;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        @media (max-width: 600px) {
            .contact-row {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/partials/navbar.php'; ?>

    <section class="profile-hero">
        <div class="container text-white">
            <p class="lead text-uppercase tracking-widest" style="letter-spacing: 0.3em;">EduBridge / School Profile</p>
            <h1 id="profileTitle">Loading school detailsÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦</h1>
            <p id="profileSubtitle">We are fetching the latest data from the EduBridge school registry.</p>
            <a class="btn btn-outline-light btn-outline-cta mt-3" href="schools.php">Back to Schools Directory</a>
        </div>
    </section>

    <div class="profile-container">
        <div class="profile-grid">
            <div class="profile-media">
                <img id="profileImage" src="gallery/school.jpg" alt="School Image">
                <p class="media-section-label">Gallery</p>
                <div class="gallery-marquee" aria-label="School gallery">
                    <div class="gallery-track" id="galleryGrid"></div>
                </div>
                <p class="media-section-label">Campus stories & videos</p>
                <div class="video-grid" id="videoGrid"></div>
                <div class="profile-actions d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <p class="mb-1 text-muted" style="font-size: 0.85rem;">Share profile</p>
                        <button class="btn btn-sm btn-primary" onclick="copyProfileLink()">Copy link</button>
                    </div>
                    <div class="d-flex gap-2">
                        <a id="websiteLink" class="btn btn-sm btn-outline-primary" href="#" target="_blank" rel="noreferrer">School website</a>
                    </div>
                </div>
            </div>

                        <div class="profile-details">
                <div class="logo-headline">
                    <div class="logo-circle">
                        <img id="schoolLogoCircle" src="gallery/logo2.png" alt="School Logo">
                    </div>
                    <div>
                        <h2 id="schoolName">Loading...</h2>
                        <div class="meta">
                            <span id="schoolCategory">Category</span>
                            <span id="schoolCity">City</span>
                            <span id="schoolCountry">Country</span>
                        </div>
                        <div class="rating-row">
                            <span id="schoolRatingBadge" class="rating-pill">0.0 &#9733;</span>
                            <span id="schoolVerifiedBadge" class="verified-badge">Pending verification</span>
                        </div>
                    </div>
                </div>
                <div class="contact-row">
                    <div><strong>Location:</strong> <span id="schoolLocation">Loading...</span></div>
                    <div><strong>Address:</strong> <span id="schoolAddressText">Loading...</span></div>
                </div>
                <div class="contact-row">
                    <div><strong>Students:</strong> <span id="schoolStudents">0</span></div>
                    <div><strong>Faculty:</strong> <span id="schoolFaculty">0</span></div>
                </div>
                <div class="contact-row">
                    <div><i class="fas fa-envelope"></i> <a id="schoolEmail" href="mailto:">contact@school</a></div>
                    <div><i class="fas fa-phone"></i> <a id="schoolPhone" href="tel:">+256 700 000 000</a></div>
                </div>
                <div class="mt-2">
                    <a id="circularLink" class="btn btn-sm btn-circular" href="#" style="display:none;">
                        <i class="fas fa-file-pdf me-1"></i>Download Circular (PDF)
                    </a>
                </div>
            </div>

            <div class="profile-sections">
            <div class="profile-card">
                <h3>About the School</h3>
                <p id="schoolDescription">Loading school descriptionÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦</p>
            </div>
            <div class="profile-card">
                <h3>Programs & Focus</h3>
                <ul id="programList">
                    <li>Loading programsÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦</li>
                </ul>
            </div>
            <div class="profile-card">
                <h3>Visit & Contact</h3>
                <p id="mapAddressText">Schedule a campus visit or contact admissions via email or phone.</p>
                <iframe id="mapFrame" class="map-frame" src="https://maps.google.com/maps?q=Uganda&output=embed" aria-label="School location map"></iframe>
            </div>
        </div>

        <div class="profile-description" id="overview">
            <h3>Additional Details</h3>
            <p>We source the latest school data directly from the EduBridge admin dashboard. Every profile is automatically refreshed when the admin adds or updates a school.</p>
            <p>If you want to explore the school offer, contact the admissions office or visit the landing page using the buttons above.</p>
            <a class="back-link" href="schools.php"><i class="fas fa-arrow-left"></i> Back to school directory</a>
        </div>
    </div>

    <div id="imageLightbox" class="image-lightbox" role="dialog" aria-modal="true" aria-label="Image preview">
        <div class="image-lightbox-inner">
            <button type="button" class="image-lightbox-close" id="imageLightboxClose" aria-label="Close image preview">×</button>
            <img id="imageLightboxImg" class="image-lightbox-img" src="" alt="">
        </div>
    </div>

    <script>
        const params = new URLSearchParams(window.location.search);
        const schoolId = params.get('id');
        const defaultGallery = ['gallery/sch.png'];

        function copyProfileLink() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => alert('Link copied to clipboard')).catch(() => {
                prompt('Copy this link', url);
            });
        }

        const lightboxEl = document.getElementById('imageLightbox');
        const lightboxImgEl = document.getElementById('imageLightboxImg');
        const lightboxCloseEl = document.getElementById('imageLightboxClose');

        function openLightbox(src, altText) {
            if (!src) return;
            lightboxImgEl.src = src;
            lightboxImgEl.alt = altText || 'Gallery image';
            lightboxEl.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            lightboxCloseEl.focus();
        }

        function closeLightbox() {
            lightboxEl.classList.remove('is-open');
            lightboxImgEl.src = '';
            document.body.style.overflow = '';
        }

        lightboxCloseEl.addEventListener('click', closeLightbox);
        lightboxEl.addEventListener('click', (e) => {
            if (e.target === lightboxEl) closeLightbox();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && lightboxEl.classList.contains('is-open')) {
                closeLightbox();
            }
        });

        function renderGalleryMarquee(trackEl, images) {
            const unique = Array.from(new Set((images || []).filter(Boolean)));
            const base = unique.slice(0, 5);
            const loop = base.concat(base);

            trackEl.innerHTML = '';

            // Keep marquee speed roughly proportional to image count.
            const duration = Math.max(18, base.length * 6);
            trackEl.style.animationDuration = `${duration}s`;

            const frag = document.createDocumentFragment();
            loop.forEach((src, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'gallery-thumb';
                btn.setAttribute('data-src', src);

                const img = document.createElement('img');
                img.src = src;
                img.alt = `Gallery photo ${((idx % (base.length || 1)) + 1)}`;
                img.loading = 'lazy';
                btn.appendChild(img);

                btn.addEventListener('click', () => openLightbox(src, img.alt));
                frag.appendChild(btn);
            });

            trackEl.appendChild(frag);
        }

        function pickStableImage(images, seed) {
            const list = (images || []).filter(Boolean);
            if (!list.length) return '';
            const str = String(seed ?? '');
            let hash = 0;
            for (let i = 0; i < str.length; i++) {
                hash = (hash * 31 + str.charCodeAt(i)) >>> 0;
            }
            return list[hash % list.length];
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (!schoolId) {
                document.getElementById('profileSubtitle').textContent = 'No school was selected.';
                return;
            }

            fetch(`get-school.php?id=${encodeURIComponent(schoolId)}`)
                .then(res => res.json())
                                .then(({ school }) => {
                    if (!school) throw new Error('School data missing');

                    const heroTitle = document.getElementById('profileTitle');
                    const profileSubtitleEl = document.getElementById('profileSubtitle');
                    const nameEl = document.getElementById('schoolName');
                    const categoryEl = document.getElementById('schoolCategory');
                    const cityEl = document.getElementById('schoolCity');
                    const locationEl = document.getElementById('schoolLocation');
                    const countryEl = document.getElementById('schoolCountry');
                    const addressTextEl = document.getElementById('schoolAddressText');
                    const studentsEl = document.getElementById('schoolStudents');
                    const facultyEl = document.getElementById('schoolFaculty');
                    const emailEl = document.getElementById('schoolEmail');
                    const phoneEl = document.getElementById('schoolPhone');
                    const descEl = document.getElementById('schoolDescription');
                    const progList = document.getElementById('programList');
                    const imageEl = document.getElementById('profileImage');
                    const galleryGrid = document.getElementById('galleryGrid');
                    const videoGrid = document.getElementById('videoGrid');
                    const websiteLink = document.getElementById('websiteLink');
                    const circularLink = document.getElementById('circularLink');
                    const mapFrame = document.getElementById('mapFrame');
                    const ratingBadge = document.getElementById('schoolRatingBadge');
                    const verifiedBadge = document.getElementById('schoolVerifiedBadge');
                    const logoCircle = document.getElementById('schoolLogoCircle');
                    const mapAddressText = document.getElementById('mapAddressText');

                    const displayName = school.name || 'Unnamed School';
                    const category = (school.category || 'unknown').replace(/\\b\\w/g, c => c.toUpperCase());
                    const location = school.location || school.city || 'Location not specified';
                    const city = school.city || 'City not specified';
                    const country = school.country || 'Uganda';
                    const address = school.address || location;
                    const students = school.students ? new Intl.NumberFormat().format(school.students) : 'N/A';
                    const faculty = school.faculty ? new Intl.NumberFormat().format(school.faculty) : '0';
                    const ratingValue = typeof school.rating === 'number' ? school.rating : parseFloat(school.rating) || 0;
                    const description = school.description || 'Details will be added soon by our team.';
                    const email = school.contact_email || 'admissions@edubridge.ug';
                    const phone = school.contact_phone || '+256 700 000 000';
                    const gallery = (school.gallery_images && school.gallery_images.length > 0)
                        ? school.gallery_images
                        : defaultGallery;
                    const videos = (school.gallery_videos && school.gallery_videos.length > 0)
                        ? school.gallery_videos.filter(Boolean)
                        : [];
                    const website = school.website || 'https://edubridge.ug/';
                    const verified = Number(school.is_verified || 0) === 1;

                    heroTitle.textContent = `${displayName} - ${category} - ${city}`;
                    profileSubtitleEl.textContent = `Updated from the EduBridge registry - located at ${address}.`;
                    nameEl.textContent = displayName;
                    categoryEl.textContent = category;
                    cityEl.textContent = city;
                    countryEl.textContent = country;
                    locationEl.textContent = location;
                    addressTextEl.textContent = address;
                    studentsEl.textContent = students;
                    facultyEl.textContent = faculty;
                    ratingBadge.textContent = `${ratingValue.toFixed(1)} â˜…`;
                    ratingBadge.setAttribute('data-rating', ratingValue.toFixed(1));
                    if (verified) {
                        verifiedBadge.textContent = 'Verified partner';
                        verifiedBadge.classList.add('verified');
                    } else {
                        verifiedBadge.textContent = 'Pending verification';
                        verifiedBadge.classList.remove('verified');
                    }
                    descEl.textContent = description;
                    emailEl.textContent = email;
                    emailEl.href = `mailto:${email}`;
                    phoneEl.textContent = phone;
                    phoneEl.href = `tel:${phone.replace(/\s+/g, '')}`;
                    websiteLink.href = website;
                    websiteLink.textContent = website.replace(/^https?:\/\//, '');

                    const galleryList = Array.from(new Set(gallery.filter(Boolean)));
                    const finalGallery = galleryList.length ? galleryList : defaultGallery;
                    const heroImage = pickStableImage(finalGallery, `${school.id || schoolId}-${displayName}`) || finalGallery[0];
                    imageEl.src = heroImage;
                    logoCircle.src = school.logo || finalGallery[1] || finalGallery[0];
                    renderGalleryMarquee(galleryGrid, finalGallery);

                    if (videos.length) {
                        videoGrid.innerHTML = videos.slice(0, 2).map(src => `<div class="video-card"><video src="${src}" controls preload="metadata"></video></div>`).join('');
                    } else {
                        videoGrid.innerHTML = '<div class="video-placeholder">No promo videos uploaded yet.</div>';
                    }

                    if (school.upload_circular) {
                        circularLink.href = `download-circular.php?id=${encodeURIComponent(school.id || schoolId)}`;
                        circularLink.setAttribute('download', '');
                        circularLink.style.display = 'inline-flex';
                    } else {
                        circularLink.style.display = 'none';
                    }

                    const campusAddress = address;
                    mapAddressText.textContent = campusAddress;
                    mapFrame.src = `https://maps.google.com/maps?q=${encodeURIComponent(campusAddress)}&output=embed`;

                    if (school.programs && Array.isArray(school.programs) && school.programs.length) {
                        progList.innerHTML = '';
                        school.programs.slice(0, 4).forEach(program => {
                            const li = document.createElement('li');
                            li.textContent = program;
                            progList.appendChild(li);
                        });
                    } else {
                        progList.innerHTML = `
                            <li>Holistic curriculum across academics, sports, and the arts</li>
                            <li>Dedicated advisory and mentorship teams</li>
                            <li>Modern labs and safe boarding options</li>
                        `;
                    }
                })                .catch((err) => {
                    document.getElementById('profileSubtitle').textContent = 'Unable to load school details.';
                    console.error(err);
                });
        });

        function scrollToSection(id) {
            const el = document.getElementById(id);
            if (el) {
                window.scrollTo({ top: el.offsetTop - 80, behavior: 'smooth' });
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
