<?php
$page_title = "Playlists - MusicStream";
include 'header.php';
include 'check_session.php';
include 'layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>


    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">

            <!-- Page Header -->
            <div class="page-header-playlists">
                <div class="header-content-playlists">
                    <h1 class="page-title-playlists">Your Playlists</h1>
                    <p class="page-subtitle-playlists">Create and manage your music collections</p>
                </div>
                <button class="btn-create-playlist" id="btnCreatePlaylist">
                    <i class="fas fa-plus me-2"></i>Create Playlist
                </button>
            </div>

            <!-- Filters & Actions Bar -->
            <div class="filters-bar-playlists">
                <div class="filters-left-playlists">
                    <div class="category-filters">
                        <button class="btn-category active" data-category="all">All Playlists</button>
                        <button class="btn-category" data-category="my">My Playlists</button>
                        <button class="btn-category" data-category="following">Following</button>
                        <button class="btn-category" data-category="public">Public</button>
                    </div>
                </div>
                <div class="filters-right-playlists">
                    <div class="search-box-playlists">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search playlists..." id="searchPlaylists">
                    </div>
                    <div class="view-toggle-playlists">
                        <button class="btn-view-playlists active" data-view="grid" title="Grid View">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="btn-view-playlists" data-view="list" title="List View">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Playlists Container -->
            <div class="playlists-container grid-view" id="playlistsContainer">
                <div class="w-100 text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Create Playlist Modal -->
<div class="modal fade" id="createPlaylistModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="background: rgba(30, 30, 30, 0.85); backdrop-filter: blur(25px); border: 1px solid rgba(255, 255, 255, 0.1) !important; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.6);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-white fw-bold ps-2 pt-2">Create Playlist</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="createPlaylistForm">
                    <div class="d-flex gx-4 mb-4" style="gap: 20px;">
                        <!-- Cover Upload -->
                        <div class="playlist-cover-upload" style="width: 150px; height: 150px; flex-shrink: 0; border-radius: 12px; background: rgba(255,255,255,0.05); border: 2px dashed rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; position: relative; overflow: hidden;">
                            <input type="file" id="playlistCover" accept="image/*" style="opacity: 0; position: absolute; inset: 0; cursor: pointer; z-index: 2;">
                            <div class="text-center text-secondary" style="position: relative; z-index: 1;">
                                <i class="fas fa-camera fa-2x mb-2"></i>
                                <span class="d-block" style="font-size: 0.8rem;">Choose Image</span>
                            </div>
                            <img id="coverPreview" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: none; z-index: 1;">
                        </div>
                        
                        <!-- Inputs -->
                        <div class="flex-grow-1">
                            <div class="mb-3">
                                <input type="text" class="form-control" id="playlistName" placeholder="Playlist Name" required style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 10px; padding: 12px;">
                                <style>
                                    #playlistName:focus, #playlistDescription:focus {
                                        background: rgba(255, 255, 255, 0.1) !important;
                                        border-color: #8B5CF6 !important;
                                        outline: none;
                                        box-shadow: 0 0 15px rgba(139, 92, 246, 0.3) !important;
                                        color: white;
                                    }
                                    #playlistName::placeholder, #playlistDescription::placeholder { color: rgba(255, 255, 255, 0.5); }
                                </style>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" id="playlistDescription" rows="3" placeholder="Add an optional description" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 10px; padding: 12px; resize: none;"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Privacy Toggle -->
                    <div class="d-flex align-items-center justify-content-between p-3 mb-3" style="background: rgba(255,255,255,0.05); border-radius: 10px; border: 1px solid rgba(255,255,255,0.05);">
                        <div>
                            <div class="text-white fw-semibold mb-1">Public Playlist</div>
                            <div class="text-secondary" style="font-size: 0.85rem;">Let everyone discover and listen to your playlist</div>
                        </div>
                        <div class="form-check form-switch" style="font-size: 1.5rem; margin: 0;">
                            <input class="form-check-input" type="checkbox" role="switch" id="playlistPrivacy" checked style="cursor: pointer; background-color: rgba(255,255,255,0.2); border-color: transparent;">
                        </div>
                    </div>

                    <!-- Collaborative Toggle -->
                    <div class="d-flex align-items-center justify-content-between p-3 mb-4" style="background: rgba(255,255,255,0.05); border-radius: 10px; border: 1px solid rgba(255,255,255,0.05);">
                        <div>
                            <div class="text-white fw-semibold mb-1">Collaborative</div>
                            <div class="text-secondary" style="font-size: 0.85rem;">Allow other users to add or remove songs</div>
                        </div>
                        <div class="form-check form-switch" style="font-size: 1.5rem; margin: 0;">
                            <input class="form-check-input" type="checkbox" role="switch" id="playlistCollaborative" style="cursor: pointer; background-color: rgba(255,255,255,0.2); border-color: transparent;">
                        </div>
                    </div>
                    
                    <!-- Submit -->
                    <div class="text-end mt-2">
                        <button type="button" class="btn btn-link text-secondary text-decoration-none me-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4 py-2" style="background: linear-gradient(135deg, #8B5CF6, #ff7a18); border: none; border-radius: 50px; font-weight: 600;">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .form-check-input:checked {
        background-color: #8f4bff !important;
        border-color: #8f4bff !important;
    }
</style>

<!-- Sticky Music Player -->
<?php include_once 'musicplayer.php'; ?>

<script>
    const API_BASE = 'http://localhost:5000/api';
    let allPlaylists = [];
    
    $(document).ready(function() {
        loadAllData();
    });

    async function loadAllData() {
        $('#playlistsContainer').html('<div class="w-100 text-center py-5"><div class="spinner-border text-primary" role="status"></div></div>');
        
        let headers = {};
        if (window.authToken) headers['Authorization'] = 'Bearer ' + window.authToken;

        try {
            // 1. Fetch public playlists
            const publicRes = await $.ajax({ 
                url: API_BASE + '/playlists?limit=100', 
                type: 'GET', 
                xhrFields: { withCredentials: true } 
            });
            
            let loaded = publicRes.playlists || publicRes.data || [];

            // 2. Fetch my playlists if logged in
            if (window.isLoggedIn) {
                const myRes = await $.ajax({ 
                    url: API_BASE + '/playlists/me', 
                    type: 'GET', 
                    xhrFields: { withCredentials: true },
                    headers: headers 
                });
                const myPlaylists = myRes.playlists || myRes.data || [];
                
                // Merge and deduplicate by playlist_id
                const merged = [...loaded, ...myPlaylists];
                const uniqueMap = new Map();
                merged.forEach(p => uniqueMap.set(p.playlist_id, p));
                loaded = Array.from(uniqueMap.values());
            }

            allPlaylists = loaded;
            filterPlaylists();

        } catch (error) {
            console.error(error);
            $('#playlistsContainer').html('<p class="text-danger text-center w-100 py-4">Failed to fetch playlists.</p>');
        }
    }

    function renderPlaylists(playlists) {
        if (!playlists || playlists.length === 0) {
            $('#playlistsContainer').html('<p class="text-secondary text-center w-100 py-4">No playlists found.</p>');
            return;
        }

        let html = '';
        const gradients = [
            'linear-gradient(135deg, #ff7a18, #ffb347)',
            'linear-gradient(135deg, #8f4bff, #b794f6)',
            'linear-gradient(135deg, #3B82F6, #60A5FA)',
            'linear-gradient(135deg, #22C55E, #4ade80)'
        ];

        playlists.forEach((pl, i) => {
            const grad = gradients[i % gradients.length];
            // Format fallback and cover image precisely
            let coverUrl = pl.cover_image 
                ? (pl.cover_image.startsWith('http') ? pl.cover_image : `http://localhost:5000/${pl.cover_image}`)
                : null;
                
            const coverHtml = coverUrl
                ? `<img src="${coverUrl}" alt="Cover" style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0;">` 
                : `<div style="background:${grad}; width:100%; height:100%; position:absolute; inset:0; display:flex; align-items:center; justify-content:center;"><i class="fas fa-music text-white" style="font-size:3rem; opacity:0.5;"></i></div>`;

            const userId = window.userData ? (window.userData.id || window.userData.user_id) : null;
            const isOwner = window.isLoggedIn && userId && (userId == pl.user_id);

            html += `
            <div class="playlist-card" data-id="${pl.playlist_id}" style="cursor:pointer;" onclick="window.location.href='playlist_detail.php?id=${pl.playlist_id}'">
                <div class="playlist-card-image" style="position:relative; overflow:hidden;">
                    ${coverHtml}
                    <div class="playlist-card-overlay">
                        <button class="btn-play-playlist" onclick="event.stopPropagation(); window.location.href='playlist_detail.php?id=${pl.playlist_id}'">
                            <i class="fas fa-play"></i>
                        </button>
                    </div>
                    ${isOwner ? `
                    <button class="btn-delete-playlist-card" onclick="event.stopPropagation(); deletePlaylist(${pl.playlist_id})" title="Delete Playlist">
                        <i class="fas fa-trash"></i>
                    </button>` : ''}
                </div>
                <div class="playlist-card-content">
                    <h3 class="playlist-card-name">${pl.playlist_name}</h3>
                    <p class="playlist-card-owner">By ${pl.username || pl.creator_name || 'System'}</p>
                    <div class="playlist-card-meta">
                        <span><i class="fas fa-music me-1"></i>${pl.total_songs || 0} songs</span>
                    </div>
                </div>
            </div>`;
        });

        $('#playlistsContainer').html(html);
    }

    window.deletePlaylist = function(id) {
        if (!confirm('Are you sure you want to delete this playlist? This action cannot be undone.')) return;

        $.ajax({
            url: API_BASE + '/playlists/' + id,
            type: 'DELETE',
            xhrFields: { withCredentials: true },
            headers: window.authToken ? { 'Authorization': 'Bearer ' + window.authToken } : {},
            success: function(response) {
                if (response.success) {
                    if (typeof toast !== 'undefined') toast.success('Playlist deleted!');
                    else alert('Playlist deleted successfully!');
                    loadAllData(); // Refresh list
                } else {
                    alert('Deletion failed: ' + response.message);
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Server error';
                alert('An error occurred during deletion: ' + msg);
            }
        });
    };

    function filterPlaylists() {
        const searchInput = document.getElementById('searchPlaylists');
        const activeCategoryBtn = document.querySelector('.btn-category.active');
        const activeCategory = activeCategoryBtn ? activeCategoryBtn.getAttribute('data-category').toLowerCase() : 'all';
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';

        const userId = window.userData ? (window.userData.id || window.userData.user_id) : null;

        const filtered = allPlaylists.filter(pl => {
            const pName = pl.playlist_name || '';
            const uName = pl.username || '';
            const cName = pl.creator_name || '';
            
            const matchesSearch = pName.toLowerCase().includes(searchTerm) || 
                                  uName.toLowerCase().includes(searchTerm) ||
                                  cName.toLowerCase().includes(searchTerm);
            
            let matchesCategory = true;
            if (activeCategory === 'my') {
                matchesCategory = (pl.user_id == userId);
            } else if (activeCategory === 'public') {
                matchesCategory = (pl.visibility === 'public');
            } else if (activeCategory === 'following') {
                // Not implemented deeply in API, mock fallback if property doesn't exist
                matchesCategory = pl.is_followed === true; 
            }
            
            return matchesSearch && matchesCategory;
        });

        renderPlaylists(filtered);
    }

    function initPlaylist() {
        loadAllData();

        // Search Filter
        const searchInput = document.getElementById('searchPlaylists');
        if (searchInput) {
            searchInput.removeEventListener('input', filterPlaylists);
            searchInput.addEventListener('input', filterPlaylists);
        }

        // Category Filter
        const categoryButtons = document.querySelectorAll('.btn-category');
        categoryButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                categoryButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                filterPlaylists(); 
            });
        });

        // View Toggle
        const viewButtons = document.querySelectorAll('.btn-view-playlists');
        const playlistsContainer = document.getElementById('playlistsContainer');

        viewButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const view = btn.getAttribute('data-view');
                viewButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                if (view === 'grid') {
                    playlistsContainer.classList.remove('list-view');
                    playlistsContainer.classList.add('grid-view');
                } else {
                    playlistsContainer.classList.remove('grid-view');
                    playlistsContainer.classList.add('list-view');
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPlaylist);
    } else {
        initPlaylist();
    }

    // Modal behavior
    const btnCreatePlaylist = document.getElementById('btnCreatePlaylist');
    if(btnCreatePlaylist) {
        btnCreatePlaylist.addEventListener('click', () => {
            new bootstrap.Modal(document.getElementById('createPlaylistModal')).show();
        });
    }

    // Cover Preview
    document.getElementById('playlistCover').addEventListener('change', function(e) {
        if(e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                document.getElementById('coverPreview').src = evt.target.result;
                document.getElementById('coverPreview').style.display = 'block';
            }
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    document.getElementById('createPlaylistForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';
        btn.disabled = true;

        const pName = document.getElementById('playlistName').value.trim();
        const pDesc = document.getElementById('playlistDescription').value.trim();
        const pPrivacy = document.getElementById('playlistPrivacy').checked ? 'public' : 'private';
        const pCollab = document.getElementById('playlistCollaborative').checked;

        if (!pName) {
            alert('Please enter a playlist name.');
            btn.innerHTML = originalText;
            btn.disabled = false;
            return;
        }

        const formData = new FormData();
        formData.append('name', pName);
        formData.append('description', pDesc);
        formData.append('visibility', pPrivacy);
        formData.append('is_collaborative', pCollab);
        
        const coverFile = document.getElementById('playlistCover').files[0];
        if (coverFile) {
            formData.append('playlistImage', coverFile);
        }

        const headers = {};
        if (window.authToken) {
            headers['Authorization'] = 'Bearer ' + window.authToken;
        }

        $.ajax({
            url: 'http://localhost:5000/api/playlists',
            type: 'POST',
            xhrFields: { withCredentials: true },
            processData: false,
            contentType: false,
            headers: headers,
            data: formData,
            success: function(response) {
                if(response.success) {
                    bootstrap.Modal.getInstance(document.getElementById('createPlaylistModal')).hide();
                    document.getElementById('createPlaylistForm').reset();
                    document.getElementById('coverPreview').style.display = 'none';
                    
                    const activeCategoryBtn = document.querySelector('.btn-category.active');
                    const activeCategory = activeCategoryBtn ? activeCategoryBtn.getAttribute('data-category') : 'all';
                    loadPlaylists(activeCategory);
                    
                    if (typeof toast !== 'undefined' && toast.success) {
                        toast.success('Playlist created successfully!');
                    } else {
                        alert('Playlist created successfully!');
                    }
                } else {
                    alert('Failed to create playlist: ' + response.message);
                }
            },
            error: function(xhr) {
                console.error("Create playlist error:", xhr);
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Server error';
                if (xhr.status === 401) {
                    alert('You are not logged in or your session has expired. Please log in again.');
                    window.location.href = 'login.php';
                } else if (xhr.status === 404) {
                    alert('API endpoint not found. Please restart the backend server.');
                } else {
                    alert('An error occurred: ' + msg);
                }
            },
            complete: function() {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });
    });
</script>

<?php 
include 'layout-end.php';
include 'footer.php'; ?>
