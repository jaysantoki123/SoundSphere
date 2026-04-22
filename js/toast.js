/**
 * Cosmic Toast Notifications
 * Custom toast notification system for MusicStream
 * No dependencies required
 */

if (typeof CosmicToast === 'undefined') {
    const CosmicToast = {
    
    // Configuration
    config: {
        duration: 3000,        // Default duration in milliseconds
        position: 'top-right', // Position: top-right, top-left, bottom-right, bottom-left, top-center, bottom-center
        maxToasts: 5,          // Maximum number of toasts to show at once
        progressBar: true,     // Show progress bar
        closeButton: true,     // Show close button
        pauseOnHover: true,    // Pause auto-dismiss on hover
        newestOnTop: true,     // Show newest toast on top
        animation: 'slide'     // Animation: slide, fade, bounce
    },

    // Container element
    container: null,

    // Active toasts
    toasts: [],

    /**
     * Initialize toast container
     */
    init() {
        if (!this.container) {
            this.container = document.createElement('div');
            this.container.className = 'toast-container';
            this.updatePosition();
            document.body.appendChild(this.container);
        }
    },

    /**
     * Update container position
     */
    updatePosition() {
        if (!this.container) return;
        
        const positions = {
            'top-right': { top: '20px', right: '20px', left: 'auto', bottom: 'auto' },
            'top-left': { top: '20px', left: '20px', right: 'auto', bottom: 'auto' },
            'bottom-right': { bottom: '20px', right: '20px', left: 'auto', top: 'auto' },
            'bottom-left': { bottom: '20px', left: '20px', right: 'auto', top: 'auto' },
            'top-center': { top: '20px', left: '50%', transform: 'translateX(-50%)', right: 'auto', bottom: 'auto' },
            'bottom-center': { bottom: '20px', left: '50%', transform: 'translateX(-50%)', right: 'auto', top: 'auto' }
        };

        const pos = positions[this.config.position] || positions['top-right'];
        Object.assign(this.container.style, pos);
    },

    /**
     * Show toast notification
     */
    show(options) {
        this.init();

        // Default options
        const defaults = {
            type: 'info',           // success, error, warning, info, primary
            title: '',              // Toast title
            message: '',            // Toast message
            duration: this.config.duration,
            icon: null,             // Custom icon (HTML or class)
            onClick: null,          // Click callback
            onClose: null           // Close callback
        };

        const opts = { ...defaults, ...options };

        // Remove oldest toast if limit reached
        if (this.toasts.length >= this.config.maxToasts) {
            this.remove(this.toasts[0]);
        }

        // Create toast element
        const toast = this.createToast(opts);

        // Add to DOM
        if (this.config.newestOnTop) {
            this.container.insertBefore(toast, this.container.firstChild);
        } else {
            this.container.appendChild(toast);
        }

        // Trigger show animation
        setTimeout(() => toast.classList.add('show'), 10);

        // Store toast reference
        this.toasts.push(toast);

        // Auto dismiss
        if (opts.duration > 0) {
            this.startAutoDismiss(toast, opts.duration);
        }

        return toast;
    },

    /**
     * Create toast element
     */
    createToast(opts) {
        const toast = document.createElement('div');
        toast.className = `cosmic-toast ${opts.type}`;
        
        // Get icon
        const icon = this.getIcon(opts.type, opts.icon);

        // Build HTML
        toast.innerHTML = `
            <div class="toast-content">
                <div class="toast-icon">${icon}</div>
                <div class="toast-text">
                    ${opts.title ? `<div class="toast-title">${opts.title}</div>` : ''}
                    ${opts.message ? `<div class="toast-message">${opts.message}</div>` : ''}
                </div>
            </div>
            ${this.config.closeButton ? '<button class="toast-close" aria-label="Close">×</button>' : ''}
            ${this.config.progressBar ? '<div class="toast-progress"></div>' : ''}
        `;

        // Close button event
        if (this.config.closeButton) {
            const closeBtn = toast.querySelector('.toast-close');
            closeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.remove(toast);
                if (opts.onClose) opts.onClose();
            });
        }

        // Click event
        if (opts.onClick) {
            toast.style.cursor = 'pointer';
            toast.addEventListener('click', () => opts.onClick(toast));
        }

        // Pause on hover
        if (this.config.pauseOnHover && opts.duration > 0) {
            toast.addEventListener('mouseenter', () => {
                if (toast.dismissTimer) {
                    clearTimeout(toast.dismissTimer);
                }
                if (toast.progressBar) {
                    toast.progressBar.style.animationPlayState = 'paused';
                }
            });

            toast.addEventListener('mouseleave', () => {
                const remaining = toast.getAttribute('data-remaining');
                if (remaining) {
                    this.startAutoDismiss(toast, parseInt(remaining));
                }
            });
        }

        return toast;
    },

    /**
     * Get icon for toast type
     */
    getIcon(type, customIcon) {
        if (customIcon) return customIcon;

        const icons = {
            success: '<i class="fas fa-check-circle"></i>',
            error: '<i class="fas fa-times-circle"></i>',
            warning: '<i class="fas fa-exclamation-triangle"></i>',
            info: '<i class="fas fa-info-circle"></i>',
            primary: '<i class="fas fa-music"></i>'
        };

        return icons[type] || icons.info;
    },

    /**
     * Start auto dismiss timer
     */
    startAutoDismiss(toast, duration) {
        const startTime = Date.now();

        // Progress bar animation
        if (this.config.progressBar) {
            const progressBar = toast.querySelector('.toast-progress');
            if (progressBar) {
                toast.progressBar = progressBar;
                progressBar.style.width = '100%';
                progressBar.style.transition = `width ${duration}ms linear`;
                setTimeout(() => progressBar.style.width = '0%', 10);
            }
        }

        // Set dismiss timer
        toast.dismissTimer = setTimeout(() => {
            this.remove(toast);
        }, duration);

        // Store remaining time for pause functionality
        toast.setAttribute('data-remaining', duration);
        
        // Update remaining time
        const updateRemaining = setInterval(() => {
            const elapsed = Date.now() - startTime;
            const remaining = Math.max(0, duration - elapsed);
            toast.setAttribute('data-remaining', remaining);
            
            if (remaining <= 0) {
                clearInterval(updateRemaining);
            }
        }, 100);
    },

    /**
     * Remove toast
     */
    remove(toast) {
        if (!toast || !toast.parentElement) return;

        // Clear timers
        if (toast.dismissTimer) {
            clearTimeout(toast.dismissTimer);
        }

        // Hide animation
        toast.classList.remove('show');
        toast.classList.add('hide');

        // Remove from DOM after animation
        setTimeout(() => {
            if (toast.parentElement) {
                toast.parentElement.removeChild(toast);
            }
            
            // Remove from toasts array
            const index = this.toasts.indexOf(toast);
            if (index > -1) {
                this.toasts.splice(index, 1);
            }
        }, 400);
    },

    /**
     * Remove all toasts
     */
    clear() {
        const toastsCopy = [...this.toasts];
        toastsCopy.forEach(toast => this.remove(toast));
    },

    /**
     * Helper methods for common toast types
     */
    success(message, title = 'Success', options = {}) {
        return this.show({
            type: 'success',
            title: title,
            message: message,
            ...options
        });
    },

    error(message, title = 'Error', options = {}) {
        return this.show({
            type: 'error',
            title: title,
            message: message,
            ...options
        });
    },

    warning(message, title = 'Warning', options = {}) {
        return this.show({
            type: 'warning',
            title: title,
            message: message,
            ...options
        });
    },

    info(message, title = 'Info', options = {}) {
        return this.show({
            type: 'info',
            title: title,
            message: message,
            ...options
        });
    },

    primary(message, title = 'Notice', options = {}) {
        return this.show({
            type: 'primary',
            title: title,
            message: message,
            ...options
        });
    },

    /**
     * Update configuration
     */
    configure(options) {
        Object.assign(this.config, options);
        if (this.container) {
            this.updatePosition();
        }
    }
};

// Export for use in modules (optional)
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CosmicToast;
}

// Make globally available
    window.CosmicToast = CosmicToast;
    window.toast = CosmicToast; // Shorthand
}