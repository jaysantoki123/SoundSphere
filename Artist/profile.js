// Tab Switching
const settingsTabs = document.querySelectorAll('.settings-tab');
const settingsPanels = document.querySelectorAll('.settings-panel');

function switchTab(tabId) {
    // Update tabs
    settingsTabs.forEach(tab => {
        if (tab.getAttribute('data-tab') === tabId) {
            tab.classList.add('active');
        } else {
            tab.classList.remove('active');
        }
    });

    // Update panels
    settingsPanels.forEach(panel => {
        if (panel.id === tabId) {
            panel.classList.add('active');
        } else {
            panel.classList.remove('active');
        }
    });
}

settingsTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        const tabId = tab.getAttribute('data-tab');
        switchTab(tabId);
    });
});

// Toggle Password Visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = input.nextElementSibling;
    const icon = button.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Password Validation
const newPasswordInput = document.getElementById('newPassword');
const confirmPasswordInput = document.getElementById('confirmPassword');
const passwordMatchMsg = document.getElementById('passwordMatchMsg');

if (newPasswordInput) {
    newPasswordInput.addEventListener('input', () => {
        validatePassword();
        updatePasswordStrength();
    });
}

if (confirmPasswordInput) {
    confirmPasswordInput.addEventListener('input', checkPasswordMatch);
}

function validatePassword() {
    const password = newPasswordInput.value;
    const lengthValid = password.length >= 8;
    document.getElementById('req-length').classList.toggle('valid', lengthValid);


    const uppercaseValid = /[A-Z]/.test(password);
    document.getElementById('req-uppercase').classList.toggle('valid', uppercaseValid);

    const lowercaseValid = /[a-z]/.test(password);
    document.getElementById('req-lowercase').classList.toggle('valid', lowercaseValid);


    const numberValid = /[0-9]/.test(password);
    document.getElementById('req-number').classList.toggle('valid', numberValid);

    // Special character check
    const specialValid = /[!@#$%^&*(),.?":{}|<>]/.test(password);
    document.getElementById('req-special').classList.toggle('valid', specialValid);

    checkPasswordMatch();
}

function checkPasswordMatch() {
    if (!confirmPasswordInput || !newPasswordInput) return;
    const match = confirmPasswordInput.value === newPasswordInput.value && confirmPasswordInput.value !== '';
    if (passwordMatchMsg) {
        passwordMatchMsg.textContent = match ? 'Passwords match' : 'Passwords do not match';
        passwordMatchMsg.className = 'password-match-msg ' + (match ? 'match' : 'no-match');
    }
}

function updatePasswordStrength() {
    const password = newPasswordInput.value;
    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');

    if (!strengthFill || !strengthText) return;

    if (!password) {
        strengthFill.style.width = '0%';
        strengthFill.className = 'strength-fill';
        strengthText.textContent = 'Enter a password to check strength';
        strengthText.className = 'strength-text';
        return;
    }

    let strength = 0;

    // Check length
    if (password.length >= 8) strength++;
    if (password.length >= 12) strength++;

    // Check character types
    if (/[A-Z]/.test(password)) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;

    // Set strength level
    if (strength <= 2) {
        strengthFill.className = 'strength-fill weak';
        strengthText.textContent = 'Weak Password';
        strengthText.className = 'strength-text weak';
    } else if (strength <= 4) {
        strengthFill.className = 'strength-fill medium';
        strengthText.textContent = 'Medium Password';
        strengthText.className = 'strength-text medium';
    } else {
        strengthFill.className = 'strength-fill strong';
        strengthText.textContent = 'Strong Password';
        strengthText.className = 'strength-text strong';
    }
}

// ============================================
// EDIT PROFILE FORM SUBMISSION
// ============================================
$('#editProfileForm').submit(async function (e) {
    e.preventDefault();
    if (!currentUserId || currentUserId === 'null') {
        toast.error('Not logged in.', 'Error');
        return;
    }

    let profilePictureFilename = null;
    const fileInput = document.getElementById('profileImage');
    const file = fileInput.files[0];

    // 1. Upload image if selected
    if (file) {
        const formData = new FormData();
        formData.append('profileImage', file);

        try {
            const uploadResponse = await $.ajax({
                url: 'http://localhost:5000/api/upload/avatar',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                xhrFields: {
                    withCredentials: true
                }
            });

            if (uploadResponse.success) {
                profilePictureFilename = uploadResponse.filename;
            } else {
                toast.error('Failed to upload image.', 'Error');
                return;
            }
        } catch (xhr) {
            const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to upload image.';
            toast.error(msg, 'Error');
            return;
        }
    }

    // 2. Update Profile
    const payload = {
        firstname: $('#fullName').val(),
        lastname: $('#lastName').val(),
        username: $('#username').val(),
        date_of_birth: $('#date_of_birth').val(),
        phone: $('#phoneEdit').val(),
        gender: $('#gender').val(),
        bio: $('#bio').val(),
        country: $('#country').val(),
        city: $('#city').val(),
        email: $('#emailEdit').val()
    };

    if (profilePictureFilename) {
        payload.profile_picture = profilePictureFilename;
    }

    $.ajax({
        url: `http://localhost:5000/api/users/${currentUserId}`,
        type: 'PUT',
        contentType: 'application/json',
        data: JSON.stringify(payload),
        xhrFields: {
            withCredentials: true
        },
        success: function (response) {
            if (response.success) {
                toast.success(response.message || 'Profile updated successfully!', 'Success');
                fetchUserProfile(); // Refresh profile data
                switchTab('profile-view');
                // Clear file input
                fileInput.value = '';
            } else {
                toast.error(response.message || 'Failed to update profile.', 'Error');
            }
        },
        error: function (xhr) {
            const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to update profile.';
            toast.error(msg, 'Error');
        }
    });
});

// ============================================
// CHANGE PASSWORD FORM
// ============================================
// CHANGE PASSWORD FORM (using $.ajax)
// ============================================
$('#changePasswordForm').submit(function (e) {
    e.preventDefault();
    if (!currentUserId || currentUserId === 'null') {
        toast.error('Not logged in.', 'Error');
        return;
    }

    const currentPassword = $('#currentPassword').val();
    const newPassword = $('#newPassword').val();
    const confirmPassword = $('#confirmPassword').val();

    // Basic Validation
    if (!currentPassword || !newPassword || !confirmPassword) {
        toast.error('All fields are required.', 'Error');
        return;
    }

    if (newPassword !== confirmPassword) {
        toast.error('New passwords do not match!', 'Error');
        return;
    }

    // Password requirements validation
    const lengthValid = newPassword.length >= 8;
    const uppercaseValid = /[A-Z]/.test(newPassword);
    const lowercaseValid = /[a-z]/.test(newPassword);
    const numberValid = /[0-9]/.test(newPassword);
    const specialValid = /[!@#$%^&*(),.?":{}|<>]/.test(newPassword);

    if (!(lengthValid && uppercaseValid && lowercaseValid && numberValid && specialValid)) {
        toast.error('Please meet all password requirements.', 'Error');
        return;
    }

    $.ajax({
        url: `http://localhost:5000/api/users/${currentUserId}/change-password`,
        type: 'PUT',
        contentType: 'application/json',
        data: JSON.stringify({
            currentPassword: currentPassword, // Sent though not yet used in backend
            password: newPassword
        }),
        xhrFields: {
            withCredentials: true
        },
        success: function (response) {
            if (response.success) {
                toast.success(response.message || 'Password updated successfully!', 'Success');
                $('#changePasswordForm')[0].reset();
                // Reset password requirements display
                $('.password-req-list li').removeClass('valid');
                if (typeof passwordMatchMsg !== 'undefined' && passwordMatchMsg) {
                    passwordMatchMsg.textContent = '';
                    passwordMatchMsg.className = 'password-match-msg';
                }
                switchTab('profile-view');
            } else {
                toast.error(response.message || 'Failed to update password.', 'Error');
            }
        },
        error: function (xhr) {
            const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to update password. Please try again.';
            toast.error(msg, 'Error');
        }
    });
});

// ============================================
// FETCH AND DISPLAY USER PROFILE (using $.ajax)
// ============================================
function fetchUserProfile() {
    if (!currentUserId || currentUserId === 'null') return;

    $.ajax({
        url: `http://localhost:5000/api/users/${currentUserId}`,
        type: 'GET',
        xhrFields: {
            withCredentials: true
        },
        success: function (response) {
            if (response.success && response.user) {
                const user = response.user;

                // ---- Profile View Tab ----
                const fullName = [user.firstname, user.lastname].filter(Boolean).join(' ') || user.username || 'No Name';
                $('#displayName').text(fullName);
                $('#displayUsername').text(user.username ? '@' + user.username : '');
                $('#displayBio').text(user.bio || 'No bio yet');
                $('#displayEmail').text(user.email || 'No Email');
                $('#displayPhone').text(user.phone || 'No Phone');

                if (user.city || user.country) {
                    $('#displayLocation').text([user.city, user.country].filter(Boolean).join(', ') || 'Location not set');
                } else {
                    $('#displayLocation').text('Location not set');
                }

                let avatarUrl = 'https://i.pravatar.cc/200?img=33';
                if (user.profile_picture) {
                     // Check if it's already a full URL (like from Google login)
                    if (user.profile_picture.startsWith('http')) {
                        avatarUrl = user.profile_picture;
                    } else {
                        avatarUrl = `http://localhost:5000/images/profile_pictures/${user.user_profile_puc || user.profile_picture}`;
                    }
                }
                
                $('#displayAvatar').attr('src', avatarUrl);

                // ---- Edit Profile Tab - Populate ALL form fields ----
                $('#fullName').val(user.firstname || '');
                $('#lastName').val(user.lastname || '');
                $('#username').val(user.username || '');
                $('#emailEdit').val(user.email || '');
                $('#phoneEdit').val(user.phone || '');
                $('#bio').val(user.bio || '');
             
                 if (user.date_of_birth) {
                    const dateObj = new Date(user.date_of_birth);
                    if (!isNaN(dateObj.getTime())) {
                        const year = dateObj.getFullYear();
                        const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                        const day = String(dateObj.getDate()).padStart(2, '0');
                        $('#date_of_birth').val(`${year}-${month}-${day}`);
                    }
                }

                // Capitalize first letter to match select options (e.g. "male" -> "Male")
                if (user.gender) {
                    const capitalizedGender = user.gender.charAt(0).toUpperCase() + user.gender.slice(1).toLowerCase();
                    $('#gender').val(capitalizedGender);
                } else {
                    $('#gender').val('');
                }

                $('#country').val(user.country || '');
                $('#city').val(user.city || '');

                // Avatar preview in edit form
                $('#avatarPreview').attr('src', avatarUrl);

                // Update Stats in sidebar card
                const listeningHours = Math.floor(user.listening_hours || 0);
                const songsPlayed = user.songs_played || 0;
                $('#displayListeningTime').text(listeningHours + 'h');
                $('#displaySongsPlayed').text(songsPlayed.toLocaleString());

                // Fetch additional content
                fetchUserStats();
                fetchRecentlyLikedSongs();
                fetchUserPlaylists();
            }
        },
        error: function (xhr) {
            console.error('Error fetching profile:', xhr);
        }
    });
}

function fetchUserStats() {
    $.ajax({
        url: `http://localhost:5000/api/users/${currentUserId}/liked-songs`,
        type: 'GET',
        xhrFields: { withCredentials: true },
        success: function(res) {
            if (res.success) $('#totalLikedCount').text(res.count || 0);
        }
    });

    $.ajax({
        url: `http://localhost:5000/api/users/${currentUserId}/playlists`,
        type: 'GET',
        xhrFields: { withCredentials: true },
        success: function(res) {
            if (res.success) $('#totalPlaylistCount').text(res.count || 0);
        }
    });
}

function fetchRecentlyLikedSongs() {
    $.ajax({
        url: `http://localhost:5000/api/users/${currentUserId}/liked-songs?limit=5`,
        type: 'GET',
        xhrFields: { withCredentials: true },
        success: function(res) {
            const container = $('#recentlyLikedSongs');
            container.empty();
            
            if (res.success && res.likedSongs && res.likedSongs.length > 0) {
                res.likedSongs.forEach(song => {
                    const cover = song.cover_image ? `http://localhost:5000/images/song_covers/${song.cover_image}` : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=100';
                    container.append(`
                        <div class="song-item-simple">
                            <img src="${cover}" alt="${song.song_title}">
                            <div class="song-details-simple">
                                <div class="song-name-simple">${song.song_title}</div>
                                <div class="song-artist-simple">${song.artist_name || 'Unknown'}</div>
                            </div>
                            <button class="btn-play-simple" onclick="playSong(${song.song_id})">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                    `);
                });
            } else {
                container.append('<div class="text-center py-4 text-secondary">No liked songs yet</div>');
            }
        },
        error: function() {
            $('#recentlyLikedSongs').html('<div class="text-center py-4 text-danger">Failed to load liked songs</div>');
        }
    });
}

function fetchUserPlaylists() {
    $.ajax({
        url: `http://localhost:5000/api/users/${currentUserId}/playlists?limit=5`,
        type: 'GET',
        xhrFields: { withCredentials: true },
        success: function(res) {
            const container = $('#myPlaylists');
            container.empty();
            
            if (res.success && res.playlists && res.playlists.length > 0) {
                const colors = [
                    'linear-gradient(135deg, #ff7a18, #ffb347)',
                    'linear-gradient(135deg, #8f4bff, #b794f6)',
                    'linear-gradient(135deg, #22C55E, #4ade80)',
                    'linear-gradient(135deg, #3B82F6, #60A5FA)',
                    'linear-gradient(135deg, #ec4899, #f472b6)'
                ];
                
                res.playlists.forEach((playlist, index) => {
                    const coverImg = playlist.cover_image ? `http://localhost:5000/images/playlist_cover_image/${playlist.cover_image}` : null;
                    const color = colors[index % colors.length];
                    const duration = playlist.total_duration ? Math.floor(playlist.total_duration / 60) + 'm' : '0m';
                    
                    container.append(`
                        <div class="playlist-item-simple" onclick="window.location.href='playlist_detail.php?id=${playlist.playlist_id}'">
                            <div class="playlist-cover" style="${coverImg ? `background-image: url(${coverImg}); background-size: cover;` : `background: ${color};`}">
                                ${!coverImg ? '<i class="fas fa-music"></i>' : ''}
                            </div>
                            <div class="playlist-details-simple">
                                <div class="playlist-name-simple">${playlist.playlist_name}</div>
                                <div class="playlist-meta-simple">${playlist.total_songs || 0} songs • ${duration}</div>
                            </div>
                            <button class="btn-play-simple">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                    `);
                });
            } else {
                container.append('<div class="text-center py-4 text-secondary">No playlists yet</div>');
            }
        },
        error: function() {
            $('#myPlaylists').html('<div class="text-center py-4 text-danger">Failed to load playlists</div>');
        }
    });
}

function playSong(id) {
    console.log('Playing song:', id);
    if (window.playTrack) window.playTrack(id);
}

// Handle previewing selected image
const profileImageInput = document.getElementById('profileImage');
if (profileImageInput) {
    profileImageInput.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const avatarPreview = document.getElementById('avatarPreview');
                if (avatarPreview) avatarPreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
}

document.addEventListener('DOMContentLoaded', fetchUserProfile);
