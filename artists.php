<?php
$page_title = "Artists - MusicStream";
include 'header.php';
include 'check_session.php';
include 'layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Artists Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">

            <!-- Page Header -->
            <div class="page-header-artists">
                <div class="header-content-artists">
                    <h1 class="page-title-artists">Artists</h1>
                    <p class="page-subtitle-artists">Discover amazing artists and their music</p>
                </div>
            </div>

            <!-- Filters & Actions Bar -->
            <div class="filters-bar">
                <div class="filters-left">
                    <div class="genre-filters" id="genreFiltersContainer">
                        <button class="btn-genre active" data-genre="all">All</button>
                    </div>
                </div>
                <div class="filters-right">
                    <div class="search-box-artists">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search artists..." id="searchArtists">
                    </div>
                    <div class="view-toggle-artists">
                        <button class="btn-view-artists active" data-view="grid" title="Grid View">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="btn-view-artists" data-view="list" title="List View">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                    <div class="dropdown">
                        <button class="btn-sort-artists">
                            <i class="fas fa-sort-amount-down me-2"></i>
                            Sort
                        </button>
                    </div>
                </div>
            </div>

            <!-- Artists Container -->
            <div class="artists-container grid-view" id="artistsContainer">
                <!-- Data will be loaded here via JS -->
                <div class="loading-state py-5 text-center w-100">
                    <div class="spinner-border text-orange" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Discovering amazing artists...</p>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include_once 'musicplayer.php'; ?>

<script>
    let allArtists = [];

    async function fetchArtists() {
        try {
            const response = await fetch('http://localhost:5000/api/artists');
            const data = await response.json();
            if (data.success) {
                allArtists = data.artists;
                renderGenreFilters(allArtists);
                renderArtists(allArtists);
            } else {
                showError("Failed to load artists");
            }
        } catch (error) {
            console.error("Fetch Error:", error);
            showError("Server connection error");
        }
    }

    function renderArtists(artists) {
        const container = document.getElementById('artistsContainer');
        if (artists.length === 0) {
            container.innerHTML = `
                <div class="no-results py-5 text-center w-100">
                    <i class="fas fa-search fa-3x mb-3 text-muted"></i>
                    <p class="text-muted">No artists found matching your criteria.</p>
                </div>`;
            return;
        }

        container.innerHTML = artists.map(artist => {
            const genres = artist.genres ? artist.genres.split(',').join(' • ') : 'Music Artist';
            const followers = formatCount(artist.total_followers) + ' followers';
            const plays = formatCount(artist.total_plays) + ' plays';
            const image = artist.profile_image ? `http://localhost:5000/images/artist_profile_image/${artist.profile_image}` : 'https://i.pravatar.cc/300?img=' + (artist.artist_id % 70);

            return `
                <div class="artist-card" onclick="window.location.href='artist_detail.php?id=${artist.artist_id}'" data-genre="${artist.genres || ''}">
                    <div class="artist-card-image">
                        <img src="${image}" alt="${artist.artist_name}">
                        <div class="artist-card-overlay">
                            <button class="btn-play-artist">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                    </div>
                    <div class="artist-card-content">
                        <h3 class="artist-card-name">
                            ${artist.artist_name}
                            ${artist.is_verified ? '<i class="fas fa-check-circle verified-badge ms-1" style="color: #60a5fa; font-size: 0.9rem;"></i>' : ''}
                        </h3>
                        <p class="artist-card-genre">${genres}</p>
                        <div class="artist-card-stats">
                            <span><i class="fas fa-users me-1"></i>${followers}</span>
                            <span><i class="fas fa-music me-1"></i>${plays}</span>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function formatCount(count) {
        if (count >= 1000000) return (count / 1000000).toFixed(1) + 'M';
        if (count >= 1000) return (count / 1000).toFixed(1) + 'K';
        return count;
    }

    function showError(msg) {
        document.getElementById('artistsContainer').innerHTML = `
            <div class="error-state py-5 text-center w-100">
                <i class="fas fa-exclamation-circle fa-3x mb-3 text-danger"></i>
                <p class="text-white">${msg}</p>
                <button onclick="fetchArtists()" class="btn btn-sm btn-outline-orange mt-2">Retry</button>
            </div>`;
    }

    function renderGenreFilters(artists) {
        const genreSet = new Set();
        artists.forEach(a => {
            if (a.genres) {
                a.genres.split(',').forEach(g => {
                    const clean = g.trim();
                    if(clean) genreSet.add(clean);
                });
            }
        });
        
        const genreContainer = document.getElementById('genreFiltersContainer');
        if (!genreContainer) return;
        
        let html = '<button class="btn-genre active" data-genre="all">All</button>';
        
        const sortedGenres = Array.from(genreSet).sort();
        sortedGenres.forEach(g => {
            const display = g.charAt(0).toUpperCase() + g.slice(1);
            html += `<button class="btn-genre" data-genre="${g.toLowerCase()}">${display}</button>`;
        });
        
        genreContainer.innerHTML = html;
        
        // Reattach listeners
        const genreButtons = document.querySelectorAll('.btn-genre');
        genreButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                genreButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                filterArtists();
            });
        });
    }

    function filterArtists() {
        const searchInput = document.getElementById('searchArtists');
        const activeGenreBtn = document.querySelector('.btn-genre.active');
        const activeGenre = activeGenreBtn ? activeGenreBtn.getAttribute('data-genre').toLowerCase() : 'all';
        const searchTerm = searchInput && searchInput.value ? searchInput.value.toLowerCase() : '';

        const filtered = allArtists.filter(artist => {
            const searchBase = artist.artist_name || '';
            const matchesSearch = searchBase.toLowerCase().includes(searchTerm);
            const matchesGenre = activeGenre === 'all' || (artist.genres && artist.genres.toLowerCase().includes(activeGenre));
            return matchesSearch && matchesGenre;
        });

        renderArtists(filtered);
    }

    function initArtists() {
        // Initial Load
        fetchArtists();

        // View Toggle
        const viewButtons = document.querySelectorAll('.btn-view-artists');
        const artistsContainer = document.getElementById('artistsContainer');

        viewButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const view = btn.getAttribute('data-view');
                viewButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                if (view === 'grid') {
                    artistsContainer.classList.add('grid-view');
                    artistsContainer.classList.remove('list-view');
                } else {
                    artistsContainer.classList.add('list-view');
                    artistsContainer.classList.remove('grid-view');
                }
            });
        });

        // Search Filter
        const searchInput = document.getElementById('searchArtists');
        if (searchInput) {
            searchInput.removeEventListener('input', filterArtists);
            searchInput.addEventListener('input', filterArtists);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initArtists);
    } else {
        initArtists();
    }
</script>

<?php
include 'layout-end.php';
include 'footer.php'; ?>
