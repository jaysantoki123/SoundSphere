/**
 * PJAX - Seamless page transitions for SoundSphere
 * This keeps the music player playing across page changes.
 */

$(document).ready(function() {
    // Configuration
    const containerSelector = '#mainContent';
    const linkSelector = 'a:not([target="_blank"]):not([data-no-pjax])';
    
    // Check if browser supports history API
    if (!window.history || !window.history.pushState) return;

    // Handle internal link clicks
    $(document).on('click', linkSelector, function(e) {
        const href = $(this).attr('href');
        
        // Skip if empty, hash, or external
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || !isInternal(href)) {
            return;
        }

        // Special handling for logout or other pages that should reload fully
        if (href.includes('logout.php') || href.includes('Admin/')) {
            return;
        }

        e.preventDefault();
        loadPage(href, true);
    });

    // Handle back/forward buttons
    window.onpopstate = function(e) {
        loadPage(window.location.href, false);
    };

    function isInternal(url) {
        if (!url) return false;
        const host = window.location.host;
        const a = document.createElement('a');
        a.href = url;
        // Handle relative URLs
        return a.host === host || !a.host;
    }

    async function loadPage(url, push = true) {
        const currentContent = document.querySelector(containerSelector);
        if (!currentContent) {
            if (push) window.location.href = url;
            return;
        }

        $(containerSelector).css('transition', 'opacity 0.2s ease');
        $(containerSelector).css('opacity', '0.5');

        try {
            const response = await fetch(url);
            if (!response.ok) throw new Error('Network response was not ok');
            const html = await response.text();
            
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            const newContent = doc.querySelector(containerSelector);
            
            if (newContent) {
                // 1. Update Title
                document.title = doc.title;
                
                // 2. Sync Stylesheets
                syncStylesheets(doc);

                // 3. Update Content
                currentContent.innerHTML = newContent.innerHTML;
                
                // 4. Update URL if needed
                if (push) {
                    window.history.pushState({ pjax: true }, doc.title, url);
                }

                // 5. Execute Scripts
                executeNewScripts(doc);

                // 6. Finalize
                window.scrollTo(0, 0);
                $(containerSelector).css('opacity', '1');
                
                // Trigger events for re-initialization
                window.dispatchEvent(new CustomEvent('pageChanged', { detail: { url: url } }));
                
                // Also trigger jQuery ready if present
                if (window.jQuery) {
                    window.jQuery(document).trigger('ready');
                }

                // Manually trigger DOMContentLoaded for scripts that use it
                setTimeout(() => {
                    document.dispatchEvent(new Event('DOMContentLoaded', {
                        bubbles: true,
                        cancelable: true
                    }));
                }, 100);
            } else {
                window.location.href = url;
            }
        } catch (err) {
            console.error('PJAX Error:', err);
            window.location.href = url;
        }
    }

    function syncStylesheets(newDoc) {
        const newLinks = Array.from(newDoc.querySelectorAll('link[rel="stylesheet"]'));
        const currentLinks = Array.from(document.querySelectorAll('link[rel="stylesheet"]'));
        const currentHrefs = currentLinks.map(l => l.href);

        newLinks.forEach(link => {
            const href = link.href;
            if (href && !currentHrefs.includes(href)) {
                const newLink = document.createElement('link');
                newLink.rel = 'stylesheet';
                newLink.href = href;
                
                // If it's a local stylesheet, add a cache buster to ensure it loads
                if (href.includes(window.location.host) && href.endsWith('.css')) {
                    newLink.href = href + (href.includes('?') ? '&' : '?') + 't=' + Date.now();
                }
                
                document.head.appendChild(newLink);
            }
        });
    }

    function executeNewScripts(newDoc) {
        const scripts = newDoc.querySelectorAll('script');
        const shellScriptSrcs = Array.from(document.querySelectorAll('script[src]')).map(s => s.src);

        // Track and remove old page-specific scripts to avoid memory leaks and conflicts
        const oldPageScripts = document.querySelectorAll('script[data-page-script="true"]');
        oldPageScripts.forEach(s => s.remove());

        scripts.forEach(script => {
            const src = script.src;
            
            // Skip core shell scripts
            if (src && (
                src.includes('jquery') || 
                src.includes('bootstrap') || 
                src.includes('pjax.js') || 
                src.includes('toast.js') ||
                src.includes('mouse-interaction.js')
            )) return;

            const isPageSpecific = src && (src.includes('js/songs.js') || src.includes('js/artists.js'));
            if (src && !isPageSpecific && shellScriptSrcs.includes(src)) return;

            const newScript = document.createElement('script');
            newScript.setAttribute('data-page-script', 'true'); // Mark as page-specific
            
            if (src) {
                newScript.src = src + (src.includes('?') ? '&' : '?') + 't=' + Date.now();
                newScript.async = false; // Maintain execution order
            } else {
                newScript.textContent = script.textContent;
            }
            
            Array.from(script.attributes).forEach(attr => {
                if (attr.name !== 'src') newScript.setAttribute(attr.name, attr.value);
            });

            document.body.appendChild(newScript);
        });
    }
});
